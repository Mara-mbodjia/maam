@extends('layouts.app', ['seoTitre' => $page->seo_titre, 'seoDescription' => $page->seo_description, 'seoImage' => $page->image])

@section('contenu')
    <x-en-tete-page surtitre="Qui sommes-nous" :titre="$page->titre" :sous-titre="$page->sous_titre" :image="$page->image" :fil="['Qui sommes-nous' => null]" />

    {{-- Mission --}}
    <section class="py-20 sm:py-28" aria-labelledby="mission-titre">
        <div class="conteneur grid gap-10 lg:grid-cols-[0.9fr_1.1fr] lg:gap-20">
            <div class="reveal">
                <p class="surtitre">{{ $page->c('mission.titre') }}</p>
                <h2 id="mission-titre" class="titre-section mt-4">{{ $page->c('mission.accroche') }}</h2>
                <span class="filet mt-6"></span>
            </div>
            <div class="reveal">
                <p class="texte text-lg">{{ $page->c('mission.texte') }}</p>
                <div class="encadre mt-8">
                    <p class="font-semibold">Présentation de MAAM INGÉNIERIE</p>
                    <p class="mt-2 text-acier">Bureau d’études techniques en calcul de structures, spécialiste de la réhabilitation des bâtiments existants. MAAM INGÉNIERIE réalise aussi des études de structures neuves.</p>
                </div>
            </div>
        </div>
    </section>

    {{-- Fondatrice --}}
    <section class="bg-sable py-20 sm:py-28" aria-labelledby="fondatrice-titre">
        <div class="conteneur grid items-start gap-12 lg:grid-cols-[0.8fr_1.2fr] lg:gap-20">
            <div class="reveal">
                @if($settings->fondatrice_photo)
                    <img src="{{ media_url($settings->fondatrice_photo, 800) }}" alt="Portrait de {{ $settings->fondatrice_nom }}" loading="lazy" class="aspect-[4/5] w-full max-w-sm object-cover">
                @else
                    <div class="flex aspect-[4/5] w-full max-w-sm flex-col items-center justify-center gap-4 border border-dashed border-acier/40 bg-white p-8 text-center">
                        <img src="{{ asset('images/logos/MAAM_icone_detaillee_couleur.svg') }}" alt="" width="96" height="96" class="w-24" loading="lazy">
                        <p class="text-sm text-acier">Photo de la fondatrice à ajouter dans l’espace d’administration.</p>
                    </div>
                @endif
            </div>
            <div class="reveal">
                <p class="surtitre">{{ $page->c('fondatrice.titre') }}</p>
                <h2 id="fondatrice-titre" class="titre-section mt-4">{{ $settings->fondatrice_nom }}</h2>
                <p class="mt-2 font-semibold text-terre">{{ $settings->fondatrice_titre }}</p>
                <span class="filet mt-6"></span>
                <p class="texte mt-6 text-lg">{{ $page->c('fondatrice.texte') }}</p>
            </div>
        </div>
    </section>

    {{-- Méthode --}}
    <section class="py-20 sm:py-28" aria-labelledby="methode-titre">
        <div class="conteneur">
            <div class="reveal">
                <p class="surtitre">Comment nous travaillons</p>
                <h2 id="methode-titre" class="titre-section mt-4">{{ $page->c('methode.titre') }}</h2>
                <span class="filet mt-6"></span>
            </div>
            <ol class="mt-12 grid gap-6 md:grid-cols-2 lg:grid-cols-4">
                @foreach($page->c('methode.etapes', []) as $i => $etape)
                    <li class="reveal relative border-t-[3px] border-terre bg-white pt-6">
                        <p class="text-sm font-semibold uppercase tracking-[0.14em] text-acier">Étape {{ $i + 1 }}</p>
                        <p class="mt-3 text-lg font-semibold leading-snug">{{ $etape['texte'] ?? '' }}</p>
                    </li>
                @endforeach
            </ol>
        </div>
    </section>

    {{-- Valeurs + zone --}}
    <section class="bg-marine py-20 text-white sm:py-28" aria-labelledby="valeurs-titre">
        <div class="conteneur grid gap-14 lg:grid-cols-[1.3fr_0.7fr]">
            <div>
                <h2 id="valeurs-titre" class="reveal text-[1.75rem] font-extrabold text-white sm:text-[2.25rem]">{{ $page->c('valeurs.titre') }}</h2>
                <span class="filet-clair mt-6"></span>
                <div class="mt-10 grid gap-8 sm:grid-cols-3">
                    @foreach($page->c('valeurs.items', []) as $valeur)
                        <div class="reveal">
                            <h3 class="relative pl-4 text-xl font-bold text-white before:absolute before:left-0 before:top-[0.2em] before:h-[1.05em] before:w-[5px] before:bg-terre-claire">{{ $valeur['titre'] ?? '' }}</h3>
                            <p class="mt-3 text-white/80">{{ $valeur['texte'] ?? '' }}</p>
                        </div>
                    @endforeach
                </div>
            </div>
            <div class="reveal border border-white/20 p-8">
                <p class="text-[0.78rem] font-semibold uppercase tracking-[0.14em] text-terre-claire">{{ $page->c('zone.titre') }}</p>
                <p class="mt-4 text-2xl font-bold text-white">Tout le Sénégal</p>
                <p class="mt-3 text-white/80">{{ $page->c('zone.texte') }}</p>
                <p class="mt-6 text-sm text-white/70">{{ $settings->adresse }}</p>
            </div>
        </div>
    </section>

    <x-bandeau-cta titre="Parlons de votre projet" texte="Décrivez votre situation et joignez quelques photos : nous revenons vers vous." />
@endsection
