<?php

namespace App\Http\Controllers;

use App\Http\Requests\DemandeRequest;
use App\Mail\AccuseReceptionMail;
use App\Mail\NouvelleDemandeMail;
use App\Models\Demande;
use App\Models\Page;
use App\Models\Service;
use App\Models\SiteSetting;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Crypt;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\RateLimiter;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Illuminate\Validation\ValidationException;
use Intervention\Image\Encoders\JpegEncoder;
use Intervention\Image\Laravel\Facades\Image;
use Throwable;

class DemandeController extends Controller
{
    public function create(Request $request)
    {
        return view('pages.demande', [
            'page' => Page::cle('demander-un-avis'),
            'jeton' => Crypt::encryptString((string) now()->timestamp),
            'motifPreselectionne' => $this->motifDepuisService($request->query('service')),
        ]);
    }

    public function store(DemandeRequest $request)
    {
        $this->verifierAntiSpam($request);

        $settings = SiteSetting::current();
        $destinataire = $settings->emailReception();
        $data = $request->validated();
        $slugService = Demande::MOTIFS[$data['motif']][1];

        // 1. Enregistrement de la demande et des photos (traitées : EXIF retiré, 2000 px max)
        $demande = DB::transaction(function () use ($data, $request, $slugService) {
            $demande = Demande::create([
                'reference' => 'D-'.now()->format('Ymd').'-'.strtoupper(Str::random(5)),
                'nom' => $data['nom'],
                'telephone' => $data['telephone'],
                'email' => $data['email'],
                'type_ouvrage' => $data['type_ouvrage'],
                'adresse_batiment' => $data['adresse_batiment'] ?? null,
                'motif' => $data['motif'],
                'service_id' => $slugService ? Service::query()->where('slug', $slugService)->value('id') : null,
                'message' => $data['message'],
                'consentement_at' => now(),
                'ip' => $request->ip(),
                'user_agent' => Str::limit((string) $request->userAgent(), 490, ''),
            ]);

            foreach ($request->file('photos', []) as $i => $fichier) {
                $jpeg = Image::decodePath($fichier->getRealPath())->scaleDown(2000, 2000)->encode(new JpegEncoder(quality: 82));
                $path = "demandes/{$demande->id}/".($i + 1).'-'.Str::random(12).'.jpg';
                Storage::disk('local')->put($path, (string) $jpeg);
                $demande->photos()->create([
                    'path' => $path,
                    'nom_original' => Str::limit($fichier->getClientOriginalName(), 200, ''),
                    'taille' => strlen((string) $jpeg),
                ]);
            }

            return $demande;
        });

        // 2. Transmission à MAAM : la confirmation n'est affichée que si cet envoi réussit.
        try {
            if (! $destinataire) {
                throw new \RuntimeException('Aucune adresse de réception configurée (Paramètres > E-mail de réception).');
            }
            Mail::to($destinataire)->send(new NouvelleDemandeMail($demande->load('photos')));
            $demande->update(['email_maam_envoye' => true]);
        } catch (Throwable $e) {
            Log::error('Demande d’avis : échec de l’envoi à MAAM', ['demande' => $demande->reference, 'erreur' => $e->getMessage()]);

            return back()->withInput()->with('echec_envoi', true);
        }

        // 3. Accusé de réception au visiteur (un échec n'annule pas la demande, déjà transmise)
        try {
            Mail::to($demande->email)->send(new AccuseReceptionMail($demande));
            $demande->update(['accuse_envoye' => true]);
        } catch (Throwable $e) {
            Log::warning('Demande d’avis : échec de l’accusé de réception', ['demande' => $demande->reference, 'erreur' => $e->getMessage()]);
        }

        RateLimiter::hit($this->cleLimite($request), 3600);

        return redirect()->to(route('demande').'#confirmation')->with('demande_envoyee', $demande->reference);
    }

    private function verifierAntiSpam(DemandeRequest $request): void
    {
        $refus = fn (string $message) => throw ValidationException::withMessages(['formulaire' => $message]);

        // Pot de miel : champ invisible que seuls les robots remplissent
        if (filled($request->input('site_web'))) {
            $refus('Votre demande n’a pas pu être envoyée.');
        }

        // Délai minimal entre l'affichage et l'envoi
        try {
            $affiche = (int) Crypt::decryptString((string) $request->input('_jeton'));
        } catch (Throwable) {
            $affiche = 0;
        }
        if (! $affiche || now()->timestamp - $affiche < config('maam.delai_min_secondes')) {
            $refus('Votre demande n’a pas pu être envoyée. Merci de réessayer.');
        }

        if (RateLimiter::tooManyAttempts($this->cleLimite($request), config('maam.demandes_par_heure'))) {
            $refus('Trop de demandes envoyées depuis cette connexion. Merci de nous appeler ou de réessayer plus tard.');
        }

        // Cloudflare Turnstile, si configuré
        if ($secret = config('maam.turnstile_secret_key')) {
            $ok = rescue(fn () => Http::asForm()->timeout(8)->post('https://challenges.cloudflare.com/turnstile/v0/siteverify', [
                'secret' => $secret,
                'response' => $request->input('cf-turnstile-response'),
                'remoteip' => $request->ip(),
            ])->json('success'), false);
            if (! $ok) {
                $refus('La vérification anti-robot a échoué. Merci de réessayer.');
            }
        }
    }

    private function cleLimite(Request $request): string
    {
        return 'demande:'.$request->ip();
    }

    private function motifDepuisService(?string $slug): ?string
    {
        foreach (Demande::MOTIFS as $cle => [, $service]) {
            if ($slug && $service === $slug) {
                return $cle;
            }
        }

        return null;
    }
}
