<?php

namespace App\Http\Controllers;

use App\Models\Page;
use App\Models\Service;
use App\Models\SiteSetting;
use Illuminate\Support\Facades\Storage;
use Symfony\Component\HttpFoundation\StreamedResponse;

class SiteController extends Controller
{
    public function accueil()
    {
        return view('pages.accueil', [
            'page' => Page::cle('accueil'),
            'services' => Service::publie()->where('est_principal', true)->get(),
        ]);
    }

    public function quiSommesNous()
    {
        return view('pages.qui-sommes-nous', ['page' => Page::cle('qui-sommes-nous')]);
    }

    public function services()
    {
        $services = Service::publie()->get();

        return view('pages.services', [
            'page' => Page::cle('nos-services'),
            'principaux' => $services->where('est_principal', true),
            'secondaires' => $services->where('est_principal', false),
        ]);
    }

    public function service(Service $service)
    {
        abort_unless($service->est_publie, 404);

        return view('pages.service', [
            'service' => $service,
            'autres' => Service::publie()->whereKeyNot($service->id)->get(),
        ]);
    }

    public function legal(string $cle)
    {
        return view('pages.legal', ['page' => Page::cle($cle), 'credits' => $cle === 'mentions-legales' ? $this->creditsPhotos() : []]);
    }

    public function plaquette(): StreamedResponse
    {
        $path = SiteSetting::current()->plaquette_path;
        abort_unless($path && Storage::disk('public')->exists($path), 404);

        return Storage::disk('public')->download($path, 'MAAM-INGENIERIE-plaquette.pdf');
    }

    /** Crédits des photos d'illustration encore utilisées sur le site (licences Creative Commons). */
    private function creditsPhotos(): array
    {
        $credits = json_decode(file_get_contents(resource_path('photo-credits.json')), true) ?? [];
        $utilisees = collect([Page::query()->pluck('image'), Page::query()->pluck('contenu'), Service::query()->pluck('image')])
            ->flatten()->filter()->map(fn ($v) => is_string($v) ? $v : json_encode($v, JSON_UNESCAPED_SLASHES))->implode(' ');

        return collect($credits)->filter(fn ($c, $cle) => str_contains($utilisees, "site/{$cle}-1600"))->values()->all();
    }
}
