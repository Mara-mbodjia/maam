<?php

namespace App\Http\Controllers;

use App\Models\Service;

class SeoController extends Controller
{
    public function sitemap()
    {
        $urls = collect([
            ['loc' => route('accueil'), 'priority' => '1.0'],
            ['loc' => route('services'), 'priority' => '0.9'],
            ['loc' => route('demande'), 'priority' => '0.9'],
            ['loc' => route('qui-sommes-nous'), 'priority' => '0.7'],
        ])->merge(Service::publie()->get()->map(fn ($s) => [
            'loc' => route('service', $s), 'priority' => $s->est_principal ? '0.8' : '0.6', 'lastmod' => $s->updated_at?->toAtomString(),
        ]))->merge([
            ['loc' => route('mentions-legales'), 'priority' => '0.2'],
            ['loc' => route('confidentialite'), 'priority' => '0.2'],
        ]);

        return response()->view('seo.sitemap', ['urls' => $urls])->header('Content-Type', 'application/xml');
    }

    public function robots()
    {
        $lignes = app()->isProduction()
            ? ['User-agent: *', 'Disallow: /admin', 'Disallow: /livewire', '', 'Sitemap: '.route('sitemap')]
            : ['User-agent: *', 'Disallow: /'];

        return response(implode("\n", $lignes)."\n")->header('Content-Type', 'text/plain');
    }
}
