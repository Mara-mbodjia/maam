<?php

namespace App\Providers;

use App\Models\Service;
use App\Models\SiteSetting;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\URL;
use Illuminate\Support\Facades\View;
use Illuminate\Support\ServiceProvider;
use Illuminate\Validation\Rules\Password;

class AppServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        //
    }

    public function boot(): void
    {
        // Derrière Nginx Proxy Manager (HTTPS terminé au proxy)
        if (str_starts_with((string) config('app.url'), 'https://')) {
            URL::forceScheme('https');
        }

        // Mots de passe robustes pour l'administration
        Password::defaults(fn () => Password::min(12)->mixedCase()->numbers()->symbols()->uncompromised());

        // Paramètres et menu des services partagés avec toutes les vues du site
        View::composer(['layouts.*', 'partials.*', 'pages.*', 'components.*', 'errors.*'], function ($view) {
            static $partage;
            $partage ??= Schema::hasTable('site_settings') ? [
                'settings' => SiteSetting::current(),
                'servicesNav' => Service::publie()->get(['id', 'slug', 'titre', 'icone', 'est_principal']),
            ] : ['settings' => new SiteSetting(), 'servicesNav' => collect()];
            $view->with($partage);
        });
    }
}
