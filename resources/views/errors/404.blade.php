@extends('layouts.app', ['seoTitre' => 'Page introuvable'])
@section('contenu')
    <section class="conteneur py-24 sm:py-32">
        <p class="surtitre">Erreur 404</p>
        <h1 class="mt-4 text-4xl font-extrabold sm:text-5xl">Cette page est introuvable</h1>
        <span class="filet mt-6"></span>
        <p class="mt-6 max-w-xl text-lg text-acier">L’adresse a peut-être changé. Vous pouvez revenir à l’accueil ou consulter nos services.</p>
        <div class="mt-10 flex flex-col gap-3 sm:flex-row">
            <a href="{{ route('accueil') }}" class="btn btn-contour">Retour à l’accueil</a>
            <a href="{{ route('services') }}" class="btn btn-primaire">Nos services</a>
        </div>
    </section>
@endsection
