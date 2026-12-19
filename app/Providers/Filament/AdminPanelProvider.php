<?php

namespace App\Providers\Filament;

use App\Filament\Widgets\DemandesParMois;
use App\Filament\Widgets\DemandesParPrestation;
use App\Filament\Widgets\DernieresDemandes;
use App\Filament\Widgets\StatsDemandes;
use Filament\Auth\MultiFactor\App\AppAuthentication;
use Filament\Http\Middleware\Authenticate;
use Filament\Http\Middleware\AuthenticateSession;
use Filament\Http\Middleware\DisableBladeIconComponents;
use Filament\Http\Middleware\DispatchServingFilamentEvent;
use Filament\Navigation\NavigationItem;
use Filament\Pages\Dashboard;
use Filament\Panel;
use Filament\PanelProvider;
use Filament\Support\Colors\Color;
use Illuminate\Cookie\Middleware\AddQueuedCookiesToResponse;
use Illuminate\Cookie\Middleware\EncryptCookies;
use Illuminate\Foundation\Http\Middleware\PreventRequestForgery;
use Illuminate\Routing\Middleware\SubstituteBindings;
use Illuminate\Session\Middleware\StartSession;
use Illuminate\View\Middleware\ShareErrorsFromSession;

class AdminPanelProvider extends PanelProvider
{
    public function panel(Panel $panel): Panel
    {
        return $panel
            ->default()
            ->id('admin')
            ->path('admin')
            ->login()
            ->passwordReset()
            ->profile(isSimple: false)
            // Double authentification (application TOTP : Google Authenticator, Microsoft Authenticator…)
            ->multiFactorAuthentication(
                [AppAuthentication::make()->recoverable()],
                isRequired: (bool) config('maam.mfa_obligatoire', true),
            )
            ->brandName('MAAM INGÉNIERIE')
            ->brandLogo(asset('images/logos/MAAM_logo_petit-format_couleur.svg'))
            ->brandLogoHeight('2.4rem')
            ->favicon(asset('images/logos/MAAM_icone_simplifiee_couleur.svg'))
            ->colors([
                'primary' => Color::hex('#B4532A'),
                'gray' => Color::Slate,
            ])
            ->font('Montserrat')
            ->sidebarCollapsibleOnDesktop()
            ->navigationGroups(['Contenu du site', 'Réglages'])
            ->navigationItems([
                NavigationItem::make('Voir le site')->url('/', shouldOpenInNewTab: true)->icon('heroicon-o-globe-alt')->sort(99),
            ])
            ->databaseNotifications(false)
            ->discoverResources(in: app_path('Filament/Resources'), for: 'App\Filament\Resources')
            ->discoverPages(in: app_path('Filament/Pages'), for: 'App\Filament\Pages')
            ->pages([Dashboard::class])
            ->widgets([StatsDemandes::class, DemandesParPrestation::class, DemandesParMois::class, DernieresDemandes::class])
            ->middleware([
                DisableBladeIconComponents::class,
                EncryptCookies::class,
                AddQueuedCookiesToResponse::class,
                StartSession::class,
                ShareErrorsFromSession::class,
                PreventRequestForgery::class,
                AuthenticateSession::class,
                SubstituteBindings::class,
                DispatchServingFilamentEvent::class,
            ])
            ->authMiddleware([Authenticate::class]);
    }
}
