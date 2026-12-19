@extends('layouts.app', ['seoTitre' => $page->seo_titre, 'seoDescription' => $page->seo_description])

@section('contenu')
    <x-en-tete-page :titre="$page->titre" :fil="[$page->titre => null]" />
    <div class="conteneur py-14 sm:py-20">
        <div class="prose-maam texte">{!! $page->c('html', '') !!}</div>

        @if(! empty($credits))
            <section class="texte mt-14 border-t border-trait pt-10" aria-labelledby="credits">
                <h2 id="credits" class="intertitre">Crédits photographiques</h2>
                <p class="mt-4 text-acier">Les photographies d’illustration proviennent de Wikimedia Commons. Elles ne présentent pas des missions de MAAM INGÉNIERIE.</p>
                <ul class="mt-5 space-y-2 text-[0.92rem]">
                    @foreach($credits as $c)
                        <li><a href="{{ $c['source'] }}" class="underline" rel="noopener" target="_blank">{{ $c['titre'] }}</a>, {{ $c['auteur'] }}, {{ $c['licence'] }}@if($c['licence_url']) (<a href="{{ $c['licence_url'] }}" class="underline" rel="noopener" target="_blank">licence</a>)@endif</li>
                    @endforeach
                </ul>
            </section>
        @endif
    </div>
@endsection
