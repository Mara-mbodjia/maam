@extends('layouts.app', ['seoTitre' => $page->seo_titre, 'seoDescription' => $page->seo_description])

@section('contenu')
    <x-en-tete-page :titre="$page->titre" :fil="[$page->titre => null]" />
    <div class="conteneur py-14 sm:py-20">
        <div class="prose-maam texte">{!! $page->c('html', '') !!}</div>
    </div>
@endsection
