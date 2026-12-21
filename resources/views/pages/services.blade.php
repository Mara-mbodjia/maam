@extends('layouts.app', ['seoTitre' => $page->seo_titre, 'seoDescription' => $page->seo_description, 'seoImage' => $page->image])

@section('contenu')
    <x-en-tete-page surtitre="Bureau d’études structures" :titre="$page->titre" :sous-titre="$page->sous_titre" :image="$page->image" :fil="['Nos services' => null]" />

    <section class="py-16 sm:py-24">
        <div class="conteneur">
            <div class="reveal encadre max-w-3xl">
                <p class="text-lg">{{ $page->c('introduction') }}</p>
            </div>

            <h2 class="sr-only">Nos prestations</h2>
            <div class="mt-14 grid gap-6 sm:grid-cols-2 lg:grid-cols-3">
                @foreach($principaux as $service)
                    <x-carte-service :service="$service" class="reveal" />
                @endforeach
            </div>

            @if($secondaires->isNotEmpty())
                <div class="mt-16 border-t border-trait pt-14">
                    <p class="surtitre">Également</p>
                    <div class="mt-6 grid gap-6 lg:grid-cols-2">
                        @foreach($secondaires as $service)
                            <article @class(['carte-service reveal group relative grid overflow-hidden border border-trait', 'sm:grid-cols-[0.9fr_1.1fr]' => $service->image])>
                                @if($service->image)
                                    <div class="aspect-[16/10] overflow-hidden sm:aspect-auto"><img src="{{ media_url($service->image, 800) }}" alt="" loading="lazy" class="h-full w-full object-cover"></div>
                                @endif
                                <div class="flex flex-col p-7">
                                    <x-icone :nom="$service->icone" class="size-11" />
                                    <h3 class="mt-5 text-xl font-bold">{{ $service->titre }}</h3>
                                    <span class="filet mt-3"></span>
                                    <p class="mt-4 flex-1 text-acier">{{ $service->resume }}</p>
                                    <a href="{{ route('service', $service) }}" class="lien-fleche mt-6 after:absolute after:inset-0">Découvrir<span class="sr-only"> : {{ $service->titre }}</span> <x-icone nom="fleche" class="size-5" /></a>
                                </div>
                            </article>
                        @endforeach
                    </div>
                </div>
            @endif
        </div>
    </section>

    <x-bandeau-cta titre="Besoin d’être orienté ?" :texte="$page->c('phrase_bas')" />
@endsection
