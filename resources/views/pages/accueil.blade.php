@extends('layouts.app', ['seoTitre' => $page->seo_titre, 'seoDescription' => $page->seo_description, 'seoImage' => $page->image])

@push('preload')
    @if($page->image)<link rel="preload" as="image" href="{{ media_url($page->image, 800) }}" imagesrcset="{{ media_srcset($page->image) }}" imagesizes="(min-width: 1024px) 50vw, 100vw">@endif
@endpush

@section('contenu')
    {{-- 1. Hero --}}
    <section class="relative bg-white">
        <div class="grid lg:min-h-[calc(100svh-5rem)] lg:grid-cols-2">
            <div class="conteneur flex flex-col justify-center py-14 sm:py-20 lg:mr-0 lg:max-w-[600px] lg:py-24 lg:pr-14">
                <p class="surtitre">Bureau d’études structures · Dakar</p>
                <h1 class="mt-4 text-[2.2rem] font-extrabold leading-[1.1] sm:text-5xl lg:text-[3.35rem]">{{ $page->titre }}</h1>
                <span class="filet mt-7"></span>
                <p class="mt-7 max-w-xl text-lg text-acier sm:text-xl">{{ $page->sous_titre }}</p>
                <div class="mt-10 flex flex-col gap-3 sm:flex-row">
                    <a href="{{ route('services') }}" class="btn btn-contour">Découvrir nos services</a>
                    <a href="{{ route('demande') }}" class="btn btn-primaire">Demander un avis</a>
                </div>
            </div>
            <div class="relative min-h-[320px] bg-sable sm:min-h-[440px] lg:min-h-0">
                @if($page->image)
                    <img src="{{ media_url($page->image) }}" srcset="{{ media_srcset($page->image) }}" sizes="(min-width: 1024px) 50vw, 100vw"
                         alt="{{ $page->c('hero_alt', '') }}" fetchpriority="high" class="absolute inset-0 h-full w-full object-cover">
                @endif
                {{-- Le tirant : élément de la marque, en bas de l'image --}}
                <div class="absolute inset-x-0 bottom-10 h-6" aria-hidden="true">
                    <span class="absolute inset-x-0 top-1/2 h-[5px] -translate-y-1/2 bg-terre"></span>
                    <span class="absolute left-[12%] top-0 h-6 w-2 bg-terre"></span>
                    <span class="absolute right-[12%] top-0 h-6 w-2 bg-terre"></span>
                </div>
            </div>
        </div>
    </section>

    {{-- 2. Expertise : bâtiments existants --}}
    <section class="bg-sable py-20 sm:py-28" aria-labelledby="expertise-titre">
        <div class="conteneur grid items-center gap-12 lg:grid-cols-[1fr_1.1fr] lg:gap-20">
            @if($page->c('expertise.image'))
                <div class="reveal order-2 lg:order-1">
                    <img src="{{ media_url($page->c('expertise.image'), 800) }}" srcset="{{ media_srcset($page->c('expertise.image')) }}" sizes="(min-width: 1024px) 45vw, 100vw"
                         alt="{{ $page->c('expertise.image_alt', '') }}" loading="lazy" class="aspect-[4/3] w-full object-cover">
                </div>
            @endif
            <div class="reveal order-1 lg:order-2">
                <p class="surtitre">Spécialiste de l’existant</p>
                <h2 id="expertise-titre" class="titre-section mt-4">{{ $page->c('expertise.titre') }}</h2>
                <span class="filet mt-6"></span>
                <p class="texte mt-6 text-lg">{{ $page->c('expertise.texte') }}</p>
                <a href="{{ route('qui-sommes-nous') }}" class="lien-fleche mt-8">Notre approche <x-icone nom="fleche" class="size-5" /></a>
            </div>
        </div>
    </section>

    {{-- 3. Nos services --}}
    <section class="py-20 sm:py-28" aria-labelledby="services-titre">
        <div class="conteneur">
            <div class="reveal flex flex-col justify-between gap-6 sm:flex-row sm:items-end">
                <div>
                    <p class="surtitre">Ce que nous faisons</p>
                    <h2 id="services-titre" class="titre-section mt-4">{{ $page->c('services.titre', 'Nos services') }}</h2>
                    <span class="filet mt-6"></span>
                </div>
                <a href="{{ route('services') }}" class="lien-fleche">Tous nos services <x-icone nom="fleche" class="size-5" /></a>
            </div>
            <div class="mt-12 grid gap-6 sm:grid-cols-2 lg:grid-cols-3">
                @foreach($services as $service)
                    <x-carte-service :service="$service" class="reveal" />
                @endforeach
                <div class="reveal flex flex-col justify-center bg-marine p-8 text-white">
                    <span class="filet-clair"></span>
                    <p class="mt-5 text-xl font-bold text-white">Vous ne savez pas quel service choisir ?</p>
                    <p class="mt-3 text-white/80">Décrivez-nous votre situation, nous vous orientons.</p>
                    <a href="{{ route('demande') }}" class="btn btn-primaire mt-7 self-start">Demander un avis</a>
                </div>
            </div>
        </div>
    </section>

    {{-- Réhabilitation : avant / pendant / après --}}
    @if($page->c('rehabilitation.afficher') && $page->c('rehabilitation.avant') && $page->c('rehabilitation.apres'))
        <section class="bg-marine py-20 text-white sm:py-28" aria-labelledby="rehab-titre">
            <div class="conteneur">
                <div class="reveal max-w-3xl">
                    <p class="text-[0.78rem] font-semibold uppercase tracking-[0.14em] text-terre-claire">{{ $page->c('rehabilitation.surtitre') }}</p>
                    <h2 id="rehab-titre" class="mt-4 text-[1.75rem] font-extrabold leading-tight text-white sm:text-[2.25rem]">{{ $page->c('rehabilitation.titre') }}</h2>
                    <span class="filet-clair mt-6"></span>
                    <p class="mt-6 text-lg text-white/85">{{ $page->c('rehabilitation.texte') }}</p>
                </div>

                <div class="reveal mt-12">
                    <div class="comparateur aspect-[4/3] bg-marine-700 sm:aspect-[16/9]" data-comparateur>
                        <img src="{{ media_url($page->c('rehabilitation.avant')) }}" alt="Avant : façade dégradée d’un bâtiment ancien" loading="lazy" class="absolute inset-0 h-full w-full object-cover">
                        <img src="{{ media_url($page->c('rehabilitation.apres')) }}" alt="Après : la même façade réhabilitée" loading="lazy" class="apres h-full w-full object-cover">
                        <span class="absolute left-4 top-4 bg-marine/85 px-3 py-1.5 text-xs font-semibold uppercase tracking-[0.12em] text-white">Avant</span>
                        <span class="absolute right-4 top-4 bg-terre px-3 py-1.5 text-xs font-semibold uppercase tracking-[0.12em] text-white">Après</span>
                        <div class="poignee" aria-hidden="true">
                            <span class="flex size-11 items-center justify-center rounded-full bg-white text-marine shadow-lg">
                                <svg class="size-5" viewBox="0 0 20 20" fill="none" stroke="currentColor" stroke-width="2"><path d="m7 5-5 5 5 5M13 5l5 5-5 5"/></svg>
                            </span>
                        </div>
                        <label class="sr-only" for="comparateur-curseur">Faire glisser pour comparer avant et après</label>
                        <input id="comparateur-curseur" type="range" min="0" max="100" value="50">
                    </div>

                    @if($page->c('rehabilitation.pendant'))
                        <ol class="mt-6 grid gap-4 sm:grid-cols-3">
                            @foreach(['avant' => ['1', 'L’existant dégradé'], 'pendant' => ['2', 'Les travaux de réhabilitation'], 'apres' => ['3', 'Le bâtiment conservé et transformé']] as $cle => [$num, $libelle])
                                <li class="flex items-center gap-4 bg-marine-700 p-3">
                                    <img src="{{ media_url($page->c('rehabilitation.'.$cle), 800) }}" alt="" loading="lazy" class="size-16 shrink-0 object-cover sm:size-20">
                                    <p class="text-sm font-semibold"><span class="text-terre-claire">{{ $num }}.</span> {{ $libelle }}</p>
                                </li>
                            @endforeach
                        </ol>
                    @endif
                    @if(count($page->c('rehabilitation.galerie', [])))
                        <h3 class="mt-16 text-xl font-bold text-white">{{ $page->c('rehabilitation.galerie_titre') }}</h3>
                        <span class="filet-clair mt-4"></span>
                        <ul class="mt-8 grid gap-4 sm:grid-cols-2 lg:grid-cols-4">
                            @foreach($page->c('rehabilitation.galerie', []) as $photo)
                                @continue(empty($photo['image']))
                                <li class="reveal group">
                                    <figure>
                                        <div class="aspect-[4/3] overflow-hidden"><img src="{{ media_url($photo['image'], 800) }}" alt="{{ $photo['legende'] ?? '' }}" loading="lazy" class="h-full w-full object-cover transition-transform duration-700 group-hover:scale-105"></div>
                                        <figcaption class="mt-3 border-l-[3px] border-terre-claire pl-3 text-sm text-white/80">{{ $photo['legende'] ?? '' }}</figcaption>
                                    </figure>
                                </li>
                            @endforeach
                        </ul>
                    @endif
                    <p class="mt-8 text-[0.82rem] text-white/60">{{ $page->c('rehabilitation.legende') }}</p>
                </div>
            </div>
        </section>
    @endif

    {{-- 5. Pourquoi MAAM --}}
    <section class="py-20 sm:py-28" aria-labelledby="pourquoi-titre">
        <div class="conteneur">
            <div class="reveal">
                <p class="surtitre">Nos engagements</p>
                <h2 id="pourquoi-titre" class="titre-section mt-4">{{ $page->c('pourquoi.titre') }}</h2>
                <span class="filet mt-6"></span>
            </div>
            <div class="mt-12 grid gap-px bg-trait sm:grid-cols-3">
                @foreach($page->c('pourquoi.items', []) as $i => $item)
                    <div class="reveal bg-white p-7 sm:p-9">
                        <p class="text-4xl font-extrabold text-terre">0{{ $i + 1 }}</p>
                        <h3 class="mt-5 text-xl font-bold">{{ $item['titre'] ?? '' }}</h3>
                        <p class="mt-3 text-acier">{{ $item['texte'] ?? '' }}</p>
                    </div>
                @endforeach
            </div>
        </div>
    </section>

    {{-- 6. La fondatrice --}}
    <section class="bg-sable py-20 sm:py-28" aria-labelledby="fondatrice-titre">
        <div class="conteneur grid items-center gap-12 lg:grid-cols-[0.8fr_1.2fr] lg:gap-20">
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
                <a href="{{ route('qui-sommes-nous') }}" class="btn btn-contour mt-8">En savoir plus</a>
            </div>
        </div>
    </section>

    {{-- 7. Appel à l'action --}}
    <x-bandeau-cta :titre="$page->c('bandeau.titre')" :texte="$page->c('bandeau.texte')" />
@endsection
