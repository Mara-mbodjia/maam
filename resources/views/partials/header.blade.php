@php
    $lien = 'relative whitespace-nowrap py-2 text-[0.93rem] font-semibold text-marine transition-colors hover:text-terre';
    $actif = fn ($r) => request()->routeIs($r) ? 'after:absolute after:inset-x-0 after:-bottom-0.5 after:h-[3px] after:bg-terre' : '';
@endphp
<header data-entete class="sticky top-0 z-50 transition-shadow">
    {{-- Fond flouté sur un calque à part : un backdrop-filter sur <header> enfermerait le menu mobile (position fixed) dans l'en-tête --}}
    <div aria-hidden="true" class="pointer-events-none absolute inset-0 -z-10 bg-white/95 backdrop-blur"></div>
    <div class="conteneur flex h-[4.5rem] items-center justify-between gap-6 lg:h-20">
        {{-- Logo petit format couleur, sur fond blanc, zone de protection respectée --}}
        <a href="{{ route('accueil') }}" class="shrink-0 py-3" aria-label="MAAM INGÉNIERIE, retour à l’accueil">
            <img src="{{ asset('images/logos/MAAM_logo_petit-format_couleur.svg') }}" alt="MAAM INGÉNIERIE" width="150" height="40" class="h-9 w-auto lg:h-10">
        </a>

        <nav aria-label="Navigation principale" class="hidden items-center gap-6 lg:flex xl:gap-8">
            <a href="{{ route('accueil') }}" class="{{ $lien }} {{ $actif('accueil') }}" @if(request()->routeIs('accueil')) aria-current="page" @endif>Accueil</a>
            <a href="{{ route('qui-sommes-nous') }}" class="{{ $lien }} {{ $actif('qui-sommes-nous') }}" @if(request()->routeIs('qui-sommes-nous')) aria-current="page" @endif>Qui sommes-nous</a>
            <div class="relative" data-sousmenu>
                <button type="button" aria-expanded="false" aria-controls="sousmenu-services" class="{{ $lien }} {{ $actif('service*') }} inline-flex items-center gap-1.5">
                    Nos services
                    <svg class="size-4" viewBox="0 0 20 20" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true"><path d="m5 8 5 5 5-5"/></svg>
                </button>
                <div id="sousmenu-services" data-sousmenu-liste class="hidden absolute left-1/2 top-full w-[22rem] -translate-x-1/2 pt-3">
                    <ul class="border-t-[3px] border-terre bg-white py-2 shadow-[0_18px_40px_-12px_rgba(9,39,63,.25)]">
                        @foreach($servicesNav as $s)
                            <li><a href="{{ route('service', $s) }}" class="flex items-center gap-3 px-5 py-2.5 text-[0.93rem] font-semibold hover:bg-sable">
                                <x-icone :nom="$s->icone" class="size-6 shrink-0" />{{ $s->titre }}</a></li>
                        @endforeach
                        <li class="mt-1 border-t border-trait"><a href="{{ route('services') }}" class="block px-5 py-3 text-[0.88rem] font-semibold text-terre hover:bg-sable">Voir tous nos services</a></li>
                    </ul>
                </div>
            </div>
            <a href="{{ route('demande') }}" class="{{ $lien }} {{ $actif('demande') }}" @if(request()->routeIs('demande')) aria-current="page" @endif>Demander un avis</a>
        </nav>

        <div class="flex items-center gap-3">
            <a href="{{ route('demande') }}" class="btn btn-primaire hidden lg:inline-flex">Demander un avis</a>
            <button type="button" data-menu-bouton aria-expanded="false" aria-controls="menu-mobile" class="inline-flex size-12 items-center justify-center lg:hidden">
                <span class="sr-only">Ouvrir le menu</span>
                <svg class="size-7" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true"><path d="M3 7h18M3 12h18M3 17h18"/></svg>
            </button>
        </div>
    </div>

    {{-- Menu mobile --}}
    <div id="menu-mobile" data-menu class="hidden fixed inset-x-0 top-[4.5rem] bottom-0 overflow-y-auto border-t border-trait bg-white lg:hidden">
        <nav aria-label="Navigation mobile" class="conteneur py-6">
            <ul class="divide-y divide-trait">
                <li><a href="{{ route('accueil') }}" class="block py-4 text-lg font-semibold">Accueil</a></li>
                <li><a href="{{ route('qui-sommes-nous') }}" class="block py-4 text-lg font-semibold">Qui sommes-nous</a></li>
                <li class="py-4">
                    <a href="{{ route('services') }}" class="text-lg font-semibold">Nos services</a>
                    <ul class="mt-3 space-y-1 border-l-[3px] border-terre pl-4">
                        @foreach($servicesNav as $s)
                            <li><a href="{{ route('service', $s) }}" class="block py-2 font-semibold text-marine/85">{{ $s->titre }}</a></li>
                        @endforeach
                    </ul>
                </li>
                <li><a href="{{ route('demande') }}" class="block py-4 text-lg font-semibold">Demander un avis</a></li>
            </ul>
            <a href="{{ route('demande') }}" class="btn btn-primaire mt-6 w-full">Demander un avis</a>
        </nav>
    </div>
</header>
