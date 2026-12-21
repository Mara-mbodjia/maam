@php
    $titreSeo = trim(($seoTitre ?? null) ?: ($settings->seo_titre_defaut ?: 'MAAM INGÉNIERIE'));
    $titreComplet = str_contains($titreSeo, 'MAAM') ? $titreSeo : $titreSeo.' | MAAM INGÉNIERIE';
    $description = ($seoDescription ?? null) ?: $settings->seo_description_defaut;
    $imageOg = ($seoImage ?? null) ? media_url($seoImage) : ($settings->seo_image ? media_url($settings->seo_image) : asset('images/logos/MAAM_logo_principal_couleur.png'));
    $tel = $settings->telephoneLien();
    $wa = $settings->whatsappLien();
@endphp
<!DOCTYPE html>
<html lang="fr" class="no-js">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>{{ $titreComplet }}</title>
    <meta name="description" content="{{ $description }}">
    <link rel="canonical" href="{{ $canonical ?? url()->current() }}">
    @unless(app()->isProduction())<meta name="robots" content="noindex, nofollow">@endunless
    @if($settings->google_verification)<meta name="google-site-verification" content="{{ $settings->google_verification }}">@endif
    <meta name="theme-color" content="#09273F">
    <meta property="og:type" content="website">
    <meta property="og:locale" content="fr_SN">
    <meta property="og:site_name" content="MAAM INGÉNIERIE">
    <meta property="og:title" content="{{ $titreComplet }}">
    <meta property="og:description" content="{{ $description }}">
    <meta property="og:url" content="{{ url()->current() }}">
    <meta property="og:image" content="{{ $imageOg }}">
    <meta name="twitter:card" content="summary_large_image">
    <link rel="icon" href="{{ asset('images/logos/MAAM_icone_simplifiee_couleur.svg') }}" type="image/svg+xml">
    <link rel="icon" href="{{ asset('images/logos/MAAM_icone_simplifiee_couleur.png') }}" type="image/png">
    <link rel="apple-touch-icon" href="{{ asset('images/logos/MAAM_icone_simplifiee_couleur.png') }}">
    @stack('preload')
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <script type="application/ld+json">{!! json_encode(array_filter([
        '@context' => 'https://schema.org',
        '@type' => 'ProfessionalService',
        '@id' => url('/').'#organisation',
        'name' => 'MAAM INGÉNIERIE',
        'description' => 'Bureau d’études techniques en calcul de structures, spécialiste de la réhabilitation des bâtiments existants.',
        'url' => url('/'),
        'logo' => asset('images/logos/MAAM_logo_principal_couleur.png'),
        'image' => $imageOg,
        'telephone' => $settings->telephone ?: null,
        'email' => $settings->email_contact ?: null,
        'address' => ['@type' => 'PostalAddress', 'streetAddress' => 'Yoff Cité Biagui', 'addressLocality' => 'Dakar', 'addressCountry' => 'SN'],
        'areaServed' => ['@type' => 'Country', 'name' => 'Sénégal'],
        'founder' => ['@type' => 'Person', 'name' => $settings->fondatrice_nom, 'jobTitle' => $settings->fondatrice_titre],
        'knowsAbout' => ['Diagnostic structurel', 'Réhabilitation de bâtiments', 'Calcul de structures', 'Renforcement structurel', 'Surélévation'],
        'sameAs' => array_values(array_filter([$settings->linkedin_url])),
    ]), JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES) !!}</script>
    @stack('jsonld')
</head>
<body>
    <a href="#contenu" class="sr-only focus:not-sr-only focus:fixed focus:left-4 focus:top-4 focus:z-[100] focus:bg-white focus:px-4 focus:py-2 focus:font-semibold">Aller au contenu</a>

    @include('partials.header')

    <main id="contenu">
        @yield('contenu')
    </main>

    @include('partials.footer')

    {{-- Actions permanentes sur mobile : appel, WhatsApp, demande --}}
    <nav aria-label="Contact rapide" class="fixed inset-x-0 bottom-0 z-40 grid grid-cols-3 border-t border-trait bg-white lg:hidden">
        @if($tel)
            <a href="tel:{{ $tel }}" class="flex min-h-[4.25rem] flex-col items-center justify-center gap-1 text-[0.78rem] font-semibold text-marine">
                <x-icone nom="telephone" class="size-6" />Appeler
            </a>
        @else
            <a href="{{ route('demande') }}#coordonnees" class="flex min-h-[4.25rem] flex-col items-center justify-center gap-1 text-[0.78rem] font-semibold text-acier">
                <x-icone nom="telephone" class="size-6" />Appeler
            </a>
        @endif
        @if($wa)
            <a href="{{ $wa }}" target="_blank" rel="noopener" class="flex min-h-[4.25rem] flex-col items-center justify-center gap-1 text-[0.78rem] font-semibold text-marine">
                <x-icone nom="whatsapp" class="size-6 text-[#1f9d55]" />WhatsApp
            </a>
        @else
            <a href="{{ route('demande') }}#coordonnees" class="flex min-h-[4.25rem] flex-col items-center justify-center gap-1 text-[0.78rem] font-semibold text-acier">
                <x-icone nom="whatsapp" class="size-6" />WhatsApp
            </a>
        @endif
        <a href="{{ route('demande') }}" class="flex min-h-[4.25rem] flex-col items-center justify-center gap-1 bg-terre text-[0.78rem] font-semibold text-white">
            <x-icone nom="rapport-simple" class="size-6" />Demander un avis
        </a>
    </nav>

    {{-- Bouton WhatsApp flottant (ordinateur ; sur mobile il est dans la barre du bas) --}}
    @if($wa)
        <a href="{{ $wa }}" target="_blank" rel="noopener" aria-label="Écrire à MAAM INGÉNIERIE sur WhatsApp"
           class="fixed bottom-6 right-6 z-40 hidden size-14 items-center justify-center rounded-full bg-[#1f9d55] text-white shadow-lg transition-transform hover:scale-105 lg:flex">
            <x-icone nom="whatsapp" class="size-7" />
        </a>
    @endif

    {{-- Consentement : seulement si un outil de mesure d'audience est configuré --}}
    @if($settings->analytics_script_url)
        <div data-consentement data-script="{{ $settings->analytics_script_url }}"
             @if(str_contains($settings->analytics_script_url, 'umami')) data-website-id="{{ $settings->analytics_domaine }}" @else data-domaine="{{ $settings->analytics_domaine }}" @endif
             class="hidden fixed inset-x-3 bottom-[5.25rem] z-50 border border-trait bg-white p-5 shadow-xl sm:left-auto sm:right-6 sm:max-w-sm lg:bottom-6" role="dialog" aria-label="Mesure d’audience">
            <p class="text-sm">Nous aimerions mesurer la fréquentation du site, de façon anonyme, pour l’améliorer. Acceptez-vous ?</p>
            <div class="mt-4 flex gap-3">
                <button type="button" data-choix="oui" class="btn btn-primaire min-h-10 flex-1 px-4 py-2">Accepter</button>
                <button type="button" data-choix="non" class="btn btn-contour min-h-10 flex-1 px-4 py-2">Refuser</button>
            </div>
        </div>
    @endif
</body>
</html>
