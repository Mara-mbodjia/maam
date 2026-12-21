@extends('layouts.app', [
    'seoTitre' => $service->seo_titre ?: $service->titre,
    'seoDescription' => $service->seo_description ?: $service->sous_titre,
    'seoImage' => $service->image,
])

@php
    $etapes = collect($service->etapes ?? [])->filter(fn ($e) => filled($e['titre'] ?? null));
    $livrables = $etapes->filter(fn ($e) => filled($e['livrable'] ?? null));
    $faq = collect($service->faq ?? [])->filter(fn ($f) => filled($f['question'] ?? null) && filled($f['reponse'] ?? null));
@endphp

@push('jsonld')
<script type="application/ld+json">{!! json_encode([
    '@context' => 'https://schema.org',
    '@graph' => array_values(array_filter([
        [
            '@type' => 'Service',
            'name' => $service->titre,
            'description' => $service->sous_titre,
            'serviceType' => $service->titre,
            'provider' => ['@id' => url('/').'#organisation'],
            'areaServed' => ['@type' => 'Country', 'name' => 'Sénégal'],
            'url' => route('service', $service),
        ],
        [
            '@type' => 'BreadcrumbList',
            'itemListElement' => [
                ['@type' => 'ListItem', 'position' => 1, 'name' => 'Accueil', 'item' => route('accueil')],
                ['@type' => 'ListItem', 'position' => 2, 'name' => 'Nos services', 'item' => route('services')],
                ['@type' => 'ListItem', 'position' => 3, 'name' => $service->titre, 'item' => route('service', $service)],
            ],
        ],
        $faq->isNotEmpty() ? [
            '@type' => 'FAQPage',
            'mainEntity' => $faq->map(fn ($f) => ['@type' => 'Question', 'name' => $f['question'], 'acceptedAnswer' => ['@type' => 'Answer', 'text' => $f['reponse']]])->values(),
        ] : null,
    ])),
], JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES) !!}</script>
@endpush

@section('contenu')
    <x-en-tete-page :surtitre="$service->est_principal ? 'Nos services' : 'Offre complémentaire'" :titre="$service->titre" :sous-titre="$service->sous_titre" :image="$service->image"
                    :fil="['Nos services' => route('services'), $service->titre => null]">
        <div class="mt-9 flex flex-col gap-3 sm:flex-row">
            <a href="{{ route('demande', ['service' => $service->slug]) }}" class="btn btn-primaire">Demander un avis</a>
        </div>
    </x-en-tete-page>

    <div class="conteneur grid gap-14 py-16 sm:py-24 lg:grid-cols-[1fr_320px] lg:gap-20">
        <div class="min-w-0 space-y-16">
            @if($service->introduction)
                <section class="reveal">
                    <p class="texte text-xl leading-relaxed">{{ $service->introduction }}</p>
                </section>
            @endif

            @if($service->quand)
                <section class="reveal" aria-labelledby="quand">
                    <h2 id="quand" class="intertitre text-2xl">Quand nous appeler ?</h2>
                    <p class="texte mt-5 text-lg">{{ $service->quand }}</p>
                </section>
            @endif

            @if(! empty($service->problematiques))
                <section class="reveal" aria-labelledby="problematiques">
                    <h2 id="problematiques" class="intertitre text-2xl">Les problématiques rencontrées</h2>
                    <ul class="mt-5 space-y-3">
                        @foreach($service->problematiques as $p)
                            <li class="flex gap-3"><span class="mt-2.5 h-[3px] w-4 shrink-0 bg-terre"></span><span>{{ $p['texte'] ?? '' }}</span></li>
                        @endforeach
                    </ul>
                </section>
            @endif

            @if(! empty($service->profils))
                <section class="reveal" aria-labelledby="profils">
                    <h2 id="profils" class="intertitre text-2xl">Pour qui ?</h2>
                    <ul class="mt-5 flex flex-wrap gap-3">
                        @foreach($service->profils as $p)
                            <li class="bg-sable px-4 py-2 font-semibold">{{ $p['texte'] ?? '' }}</li>
                        @endforeach
                    </ul>
                </section>
            @endif

            @if($etapes->isNotEmpty())
                <section class="reveal" aria-labelledby="deroulement">
                    <h2 id="deroulement" class="intertitre text-2xl">{{ $service->etapes_titre ?: 'Déroulement de l’intervention' }}</h2>
                    <ul role="list" class="mt-8 space-y-6">
                        @foreach($etapes as $i => $etape)
                            <li class="grid gap-5 border border-trait p-6 sm:grid-cols-[auto_1fr] sm:p-8">
                                @if($etapes->count() > 1)
                                    <span class="flex size-12 items-center justify-center bg-marine text-lg font-extrabold text-white">{{ $loop->iteration }}</span>
                                @else
                                    <x-icone :nom="$service->icone" class="size-12" />
                                @endif
                                <div>
                                    <h3 class="text-xl font-bold">{{ $etape['titre'] }}</h3>
                                    <p class="mt-3 text-marine/90">{{ $etape['texte'] ?? '' }}</p>
                                </div>
                            </li>
                        @endforeach
                    </ul>
                </section>
            @endif

            @if($livrables->isNotEmpty())
                <section class="reveal" aria-labelledby="livrables">
                    <h2 id="livrables" class="intertitre text-2xl">Ce que vous recevez</h2>
                    <ul class="mt-6 space-y-3">
                        @foreach($livrables as $e)
                            <li class="flex gap-4 bg-sable p-5"><x-icone nom="rapport" class="size-8 shrink-0" />
                                <span>@if($livrables->count() > 1)<strong class="block font-semibold">{{ $e['titre'] }}</strong>@endif{{ $e['livrable'] }}</span></li>
                        @endforeach
                    </ul>
                </section>
            @endif

            @if($service->bon_a_savoir)
                <section class="reveal" aria-labelledby="limites">
                    <div class="encadre">
                        <h2 id="limites" class="text-lg font-bold">Bon à savoir : les limites de la prestation</h2>
                        <p class="mt-3">{{ $service->bon_a_savoir }}</p>
                    </div>
                </section>
            @endif

            @if($faq->isNotEmpty())
                <section class="reveal" aria-labelledby="faq">
                    <h2 id="faq" class="intertitre text-2xl">Questions fréquentes</h2>
                    <div class="mt-6 divide-y divide-trait border-y border-trait">
                        @foreach($faq as $f)
                            <details class="group py-5">
                                <summary class="flex cursor-pointer list-none items-center justify-between gap-4 text-lg font-semibold">
                                    {{ $f['question'] }}
                                    <span class="text-2xl text-terre transition-transform group-open:rotate-45" aria-hidden="true">+</span>
                                </summary>
                                <p class="mt-3 text-marine/90">{{ $f['reponse'] }}</p>
                            </details>
                        @endforeach
                    </div>
                </section>
            @endif
        </div>

        {{-- Colonne latérale : appel à l'action toujours accessible --}}
        <aside class="lg:sticky lg:top-28 lg:self-start">
            <div class="border-t-[3px] border-terre bg-sable p-7">
                <p class="text-lg font-bold">Un projet sur un bâtiment existant ?</p>
                <p class="mt-3 text-[0.97rem] text-acier">Décrivez votre situation et joignez quelques photos : nous revenons vers vous pour comprendre votre besoin et vous proposer un devis.</p>
                <a href="{{ route('demande', ['service' => $service->slug]) }}" class="btn btn-primaire mt-6 w-full">Demander un avis</a>
                @if($settings->telephoneLien())
                    <a href="tel:{{ $settings->telephoneLien() }}" class="btn btn-contour mt-3 w-full"><x-icone nom="telephone" class="size-5" /> {{ $settings->telephone }}</a>
                @endif
            </div>
            @if($autres->isNotEmpty())
                <nav aria-label="Autres services" class="mt-10">
                    <p class="surtitre">Autres services</p>
                    <ul class="mt-4 divide-y divide-trait border-y border-trait">
                        @foreach($autres as $autre)
                            <li><a href="{{ route('service', $autre) }}" class="flex items-center gap-3 py-3.5 font-semibold transition-colors hover:text-terre">
                                <x-icone :nom="$autre->icone" class="size-7 shrink-0" />{{ $autre->titre }}</a></li>
                        @endforeach
                    </ul>
                </nav>
            @endif
        </aside>
    </div>

    <x-bandeau-cta :service="$service->slug" />
@endsection
