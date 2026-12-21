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
        return view('pages.legal', ['page' => Page::cle($cle)]);
    }

    public function plaquette(): StreamedResponse
    {
        $path = SiteSetting::current()->plaquette_path;
        abort_unless($path && Storage::disk('public')->exists($path), 404);

        return Storage::disk('public')->download($path, 'MAAM-INGENIERIE-plaquette.pdf');
    }
}
