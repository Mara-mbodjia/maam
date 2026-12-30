<?php

namespace App\Support;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Crypt;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\RateLimiter;
use Illuminate\Support\Str;
use Illuminate\Validation\ValidationException;
use Throwable;

/** Filtre anti-spam du formulaire « Demander un avis », sans gêne pour les visiteurs (pas de captcha à résoudre). */
class AntiSpam
{
    private const JOUR = 86400;

    public function verifier(Request $request): void
    {
        // 1. Pot de miel : champ invisible que seuls les robots remplissent
        if (filled($request->input('site_web'))) {
            $this->refuser('pot de miel', 'Votre demande n’a pas pu être envoyée.');
        }

        // 2. Formulaire rempli trop vite, trop ancien ou sans jeton valable
        $jeton = (string) $request->input('_jeton');
        $affiche = (int) rescue(fn () => Crypt::decryptString($jeton), 0, false);
        $age = now()->timestamp - $affiche;
        if (! $affiche || $age < config('maam.delai_min_secondes') || $age > self::JOUR) {
            $this->refuser('jeton', 'Votre demande n’a pas pu être envoyée. Merci de réessayer.');
        }

        // 3. Trop de demandes depuis la même connexion ou pour la même adresse e-mail
        if (RateLimiter::tooManyAttempts($this->cleIp($request), config('maam.demandes_par_heure'))
            || RateLimiter::tooManyAttempts($this->cleEmail($request), config('maam.demandes_par_email_jour'))) {
            $this->refuser('limite', 'Trop de demandes envoyées. Merci de réessayer plus tard ou de nous écrire par e-mail.');
        }

        $this->verifierContenu($request);
        $this->verifierEmail($request);

        // 4. Message identique déjà reçu dans la journée
        if (Cache::has($this->cleMessage($request))) {
            $this->refuser('doublon', 'Nous avons déjà reçu ce message. Il est inutile de l’envoyer à nouveau.');
        }

        $this->verifierTurnstile($request);

        // 5. Un formulaire affiché ne sert qu'une fois (double clic, envoi rejoué par un robot)
        if (! Cache::add('demande:jeton:'.hash('sha256', $jeton), true, self::JOUR)) {
            $this->refuser('jeton rejoué', 'Ce formulaire a déjà été envoyé. Merci de réessayer.');
        }
    }

    /** À appeler une fois la demande transmise : alimente les limites et la détection des doublons. */
    public function enregistrer(Request $request): void
    {
        RateLimiter::hit($this->cleIp($request), 3600);
        RateLimiter::hit($this->cleEmail($request), self::JOUR);
        Cache::put($this->cleMessage($request), true, self::JOUR);
    }

    private function verifierContenu(Request $request): void
    {
        $message = (string) $request->input('message');
        $lien = '#https?://|www\.#i';

        if (preg_match($lien, $request->input('nom').' '.$request->input('adresse_batiment'))) {
            $this->refuser('lien dans le nom ou l’adresse', 'Merci de ne pas mettre de lien dans le nom ou l’adresse.');
        }
        // « https://www. » ne compte que pour un lien
        if (preg_match_all('#https?://|(?<!//)www\.#i', $message) > 2) {
            $this->refuser('liens', 'Votre message contient trop de liens (2 au maximum).');
        }
        if (preg_match('#<\s*/?\s*(a|script|iframe|img)\b|\[/?(url|link)\b#i', $message)) {
            $this->refuser('balises', 'Merci d’écrire votre message sans code ni balise.');
        }
        if (preg_match_all('/[\p{Cyrillic}\p{Han}\p{Hiragana}\p{Katakana}\p{Hangul}]/u', $message) > mb_strlen($message) * 0.3) {
            $this->refuser('alphabet', 'Merci d’écrire votre message en français.');
        }
    }

    private function verifierEmail(Request $request): void
    {
        $domaine = Str::lower(Str::afterLast((string) $request->input('email'), '@'));

        if (in_array($domaine, config('maam.emails_jetables'), true)) {
            $this->refuser('adresse jetable', 'Merci d’indiquer une adresse e-mail permanente pour que nous puissions vous répondre.');
        }
        // Domaine inexistant (faute de frappe ou robot). Le domaine témoin évite de bloquer tout le monde si le DNS est en panne.
        if (config('maam.verifier_domaine_email')
            && ! checkdnsrr($domaine.'.', 'MX') && ! checkdnsrr($domaine.'.', 'A') && checkdnsrr('gmail.com.', 'MX')) {
            $this->refuser('domaine inexistant', 'L’adresse e-mail semble incorrecte. Vérifiez ce qui suit le signe @.');
        }
    }

    /** Cloudflare Turnstile, si les deux clés sont configurées */
    private function verifierTurnstile(Request $request): void
    {
        $secret = config('maam.turnstile_secret_key');
        if (! $secret || ! config('maam.turnstile_site_key')) {
            return;
        }
        try {
            $ok = Http::asForm()->timeout(8)->post('https://challenges.cloudflare.com/turnstile/v0/siteverify', [
                'secret' => $secret,
                'response' => $request->input('cf-turnstile-response'),
                'remoteip' => $request->ip(),
            ])->json('success');
        } catch (Throwable) {
            $ok = false;
        }
        if (! $ok) {
            $this->refuser('turnstile', 'La vérification anti-robot a échoué. Merci de réessayer.');
        }
    }

    /** @throws ValidationException */
    private function refuser(string $motif, string $message): never
    {
        // Le motif seul est journalisé, sans donnée personnelle
        Log::notice("Demande d’avis refusée par l’anti-spam : {$motif}");

        throw ValidationException::withMessages(['formulaire' => $message]);
    }

    private function cleIp(Request $request): string
    {
        return 'demande:'.$request->ip();
    }

    private function cleEmail(Request $request): string
    {
        return 'demande:email:'.hash('sha256', Str::lower(trim((string) $request->input('email'))));
    }

    private function cleMessage(Request $request): string
    {
        return 'demande:message:'.hash('sha256', Str::lower(Str::squish((string) $request->input('message'))));
    }
}
