@extends('layouts.app', ['seoTitre' => $page->seo_titre, 'seoDescription' => $page->seo_description])

@php
    $erreur = fn ($champ) => $errors->has($champ) ? 'aria-invalid=true aria-describedby='.$champ.'-erreur' : '';
    $envoyee = session('demande_envoyee');
    $tel = $settings->telephoneLien();
    $wa = $settings->whatsappLien();
    $turnstile = config('maam.turnstile_site_key') && config('maam.turnstile_secret_key');
@endphp

@if($turnstile)
    @push('preload')<script src="https://challenges.cloudflare.com/turnstile/v0/api.js" async defer></script>@endpush
@endif

@section('contenu')
    <x-en-tete-page surtitre="Demander un avis" :titre="$page->titre" :sous-titre="$page->sous_titre" :fil="['Demander un avis' => null]" />

    {{-- Processus de prise de contact --}}
    <section class="border-b border-trait bg-sable" aria-label="Comment se passe votre demande">
        <ul role="list" class="conteneur grid gap-6 py-10 sm:grid-cols-3">
            @foreach($page->c('processus', []) as $i => $etape)
                <li class="flex gap-4">
                    <span class="flex size-10 shrink-0 items-center justify-center bg-marine font-extrabold text-white">{{ $i + 1 }}</span>
                    <div>
                        <p class="font-bold">{{ $etape['titre'] ?? '' }}</p>
                        <p class="mt-1 text-[0.95rem] text-acier">{{ $etape['texte'] ?? '' }}</p>
                    </div>
                </li>
            @endforeach
        </ul>
    </section>

    <div class="conteneur grid gap-14 py-14 sm:py-20 lg:grid-cols-[1fr_360px] lg:gap-16">
        <section aria-labelledby="formulaire-titre">
            @if($envoyee)
                {{-- Confirmation affichée uniquement après transmission effective à MAAM --}}
                <div id="confirmation" class="border-l-4 border-[#1f7a4d] bg-[#eef7f1] p-7" role="status" tabindex="-1">
                    <p class="text-xl font-bold">{{ $page->c('message_succes') }}</p>
                    <p class="mt-3 text-marine/85">Référence de votre demande : <strong>{{ $envoyee }}</strong>. Un accusé de réception vous a été envoyé par e-mail.</p>
                    <a href="{{ route('accueil') }}" class="lien-fleche mt-6">Retour à l’accueil <x-icone nom="fleche" class="size-5" /></a>
                </div>
            @else
                <h2 id="formulaire-titre" class="intertitre text-2xl">Votre demande</h2>
                <p class="mt-3 text-acier">Les champs marqués d’un astérisque (<span class="text-terre">*</span>) sont obligatoires.</p>

                @if(session('echec_envoi'))
                    <div class="mt-6 border-l-4 border-terre bg-[#fbeee8] p-5" role="alert">
                        <p class="font-bold">Votre demande n’a pas pu être transmise.</p>
                        <p class="mt-1">Merci de réessayer dans quelques minutes{{ $tel || $wa ? ' ou de nous contacter directement par téléphone ou WhatsApp' : '' }}.</p>
                    </div>
                @endif
                @error('formulaire')
                    <div class="mt-6 border-l-4 border-terre bg-[#fbeee8] p-5" role="alert"><p class="font-semibold">{{ $message }}</p></div>
                @enderror
                @if($errors->any() && ! $errors->has('formulaire'))
                    <div class="mt-6 border-l-4 border-terre bg-[#fbeee8] p-5" role="alert">
                        <p class="font-semibold">Merci de corriger les champs signalés.</p>
                        @if($errors->has('photos') || $errors->has('photos.*'))<p class="mt-1 text-sm">Pensez à joindre à nouveau vos photos.</p>@endif
                    </div>
                @endif

                <form method="POST" action="{{ route('demande.envoyer') }}" enctype="multipart/form-data" class="mt-8 space-y-6" data-formulaire-avis novalidate>
                    @csrf
                    <input type="hidden" name="_jeton" value="{{ $jeton }}">
                    {{-- Pot de miel anti-robot : invisible pour les visiteurs --}}
                    <div class="absolute -left-[9999px]" aria-hidden="true">
                        <label for="site_web">Ne pas remplir</label>
                        <input type="text" id="site_web" name="site_web" tabindex="-1" autocomplete="off">
                    </div>

                    <div class="grid gap-6 sm:grid-cols-2">
                        <div class="sm:col-span-2">
                            <label for="nom" class="label">Nom et prénom <span class="text-terre">*</span></label>
                            <input id="nom" name="nom" type="text" autocomplete="name" required maxlength="120" value="{{ old('nom') }}" class="champ" {!! $erreur('nom') !!}>
                            @error('nom')<p id="nom-erreur" class="mt-1.5 text-sm font-semibold text-terre">{{ $message }}</p>@enderror
                        </div>
                        <div>
                            <label for="telephone" class="label">Téléphone <span class="text-terre">*</span></label>
                            <input id="telephone" name="telephone" type="tel" autocomplete="tel" inputmode="tel" required maxlength="30" placeholder="+221 …" value="{{ old('telephone') }}" class="champ" {!! $erreur('telephone') !!}>
                            @error('telephone')<p id="telephone-erreur" class="mt-1.5 text-sm font-semibold text-terre">{{ $message }}</p>@enderror
                        </div>
                        <div>
                            <label for="email" class="label">E-mail <span class="text-terre">*</span></label>
                            <input id="email" name="email" type="email" autocomplete="email" required maxlength="160" value="{{ old('email') }}" class="champ" {!! $erreur('email') !!}>
                            @error('email')<p id="email-erreur" class="mt-1.5 text-sm font-semibold text-terre">{{ $message }}</p>@enderror
                        </div>
                        <div>
                            <label for="type_ouvrage" class="label">Type d’ouvrage <span class="text-terre">*</span></label>
                            <select id="type_ouvrage" name="type_ouvrage" required class="champ" {!! $erreur('type_ouvrage') !!}>
                                <option value="">Choisir…</option>
                                @foreach(\App\Models\Demande::TYPES_OUVRAGE as $cle => $libelle)
                                    <option value="{{ $cle }}" @selected(old('type_ouvrage') === $cle)>{{ $libelle }}</option>
                                @endforeach
                            </select>
                            @error('type_ouvrage')<p id="type_ouvrage-erreur" class="mt-1.5 text-sm font-semibold text-terre">{{ $message }}</p>@enderror
                        </div>
                        <div>
                            <label for="motif" class="label">Motif de la demande <span class="text-terre">*</span></label>
                            <select id="motif" name="motif" required class="champ" {!! $erreur('motif') !!}>
                                <option value="">Choisir…</option>
                                @foreach(\App\Models\Demande::motifsProposes() as $cle => $libelle)
                                    <option value="{{ $cle }}" @selected(old('motif', $motifPreselectionne) === $cle)>{{ $libelle }}</option>
                                @endforeach
                            </select>
                            @error('motif')<p id="motif-erreur" class="mt-1.5 text-sm font-semibold text-terre">{{ $message }}</p>@enderror
                        </div>
                        <div class="sm:col-span-2">
                            <label for="adresse_batiment" class="label">Adresse du bâtiment <span class="font-normal text-acier">(facultatif)</span></label>
                            <input id="adresse_batiment" name="adresse_batiment" type="text" autocomplete="street-address" maxlength="255" placeholder="Quartier, ville" value="{{ old('adresse_batiment') }}" class="champ" {!! $erreur('adresse_batiment') !!}>
                            @error('adresse_batiment')<p id="adresse_batiment-erreur" class="mt-1.5 text-sm font-semibold text-terre">{{ $message }}</p>@enderror
                        </div>
                        <div class="sm:col-span-2">
                            <label for="message" class="label">Votre message <span class="text-terre">*</span></label>
                            <textarea id="message" name="message" rows="6" required maxlength="5000" placeholder="Décrivez votre situation : ce que vous observez, ce que vous envisagez…" class="champ" {!! $erreur('message') !!}>{{ old('message') }}</textarea>
                            @error('message')<p id="message-erreur" class="mt-1.5 text-sm font-semibold text-terre">{{ $message }}</p>@enderror
                        </div>
                        <div class="sm:col-span-2">
                            <span class="label">Photos <span class="font-normal text-acier">(facultatif, 5 au maximum)</span></span>
                            <label for="photos" class="mt-1.5 flex cursor-pointer flex-col items-center justify-center gap-2 border-2 border-dashed border-[#c9c3b8] bg-sable/60 px-6 py-8 text-center transition-colors hover:border-marine">
                                <svg class="size-9 text-terre" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true"><path d="M3 7h3l2-3h8l2 3h3v13H3z"/><circle cx="12" cy="13" r="4"/></svg>
                                <span class="font-semibold">Ajouter des photos</span>
                                <span class="text-sm text-acier">JPG, PNG ou WebP, 10 Mo maximum par photo. Fissures, vue d’ensemble, éléments concernés.</span>
                            </label>
                            <input id="photos" name="photos[]" type="file" accept="image/jpeg,image/png,image/webp" multiple
                                   data-max="{{ config('maam.photos_max') }}" data-max-ko="{{ config('maam.photo_max_ko') }}" class="sr-only" {!! $erreur('photos') !!} aria-describedby="photos-aide">
                            <p id="photos-aide" data-photos-message class="mt-2 text-sm text-acier" aria-live="polite"></p>
                            <ul data-apercu class="mt-3 grid grid-cols-5 gap-2"></ul>
                            @error('photos')<p id="photos-erreur" class="mt-1.5 text-sm font-semibold text-terre">{{ $message }}</p>@enderror
                            @foreach($errors->get('photos.*') as $messages)<p class="mt-1.5 text-sm font-semibold text-terre">{{ $messages[0] }}</p>@endforeach
                        </div>
                    </div>

                    <div class="flex gap-3">
                        <input id="consentement" name="consentement" type="checkbox" value="1" required @checked(old('consentement')) class="mt-1 size-5 shrink-0 accent-[#B4532A]" {!! $erreur('consentement') !!}>
                        <label for="consentement" class="text-[0.95rem]">
                            J’accepte que MAAM INGÉNIERIE utilise ces informations pour répondre à ma demande. <span class="text-terre">*</span>
                            <span class="block text-sm text-acier">{{ $page->c('mention') }} Voir notre <a href="{{ route('confidentialite') }}" class="underline">politique de confidentialité</a>.</span>
                        </label>
                    </div>
                    @error('consentement')<p id="consentement-erreur" class="text-sm font-semibold text-terre">{{ $message }}</p>@enderror

                    @if($turnstile)
                        <div class="cf-turnstile" data-sitekey="{{ config('maam.turnstile_site_key') }}" data-language="fr"></div>
                    @endif

                    <button type="submit" class="btn btn-primaire w-full sm:w-auto sm:px-10">
                        <span data-libelle>Envoyer ma demande</span>
                    </button>
                </form>
            @endif
        </section>

        {{-- Coordonnées --}}
        <aside id="coordonnees" aria-labelledby="coordonnees-titre" class="space-y-6 lg:sticky lg:top-28 lg:self-start">
            <div class="border-t-[3px] border-terre bg-sable p-7">
                <h2 id="coordonnees-titre" class="text-lg font-bold">{{ $page->c('joindre_titre') }}</h2>
                <dl class="mt-5 space-y-4 text-[0.97rem]">
                    <div>
                        <dt class="text-sm font-semibold uppercase tracking-[0.1em] text-acier">Téléphone et WhatsApp</dt>
                        <dd class="mt-1 font-semibold">
                            @if($settings->telephone)<a href="tel:{{ $tel }}" class="hover:text-terre">{{ $settings->telephone }}</a>@else<span class="text-acier">À communiquer</span>@endif
                        </dd>
                    </div>
                    <div>
                        <dt class="text-sm font-semibold uppercase tracking-[0.1em] text-acier">E-mail</dt>
                        <dd class="mt-1 font-semibold">
                            @if($settings->email_contact)<a href="mailto:{{ $settings->email_contact }}" class="break-all hover:text-terre">{{ $settings->email_contact }}</a>@else<span class="text-acier">À communiquer</span>@endif
                        </dd>
                    </div>
                    <div>
                        <dt class="text-sm font-semibold uppercase tracking-[0.1em] text-acier">Adresse</dt>
                        <dd class="mt-1 font-semibold">{{ $settings->adresse }}</dd>
                    </div>
                    @if($settings->delai_reponse)
                        <div>
                            <dt class="text-sm font-semibold uppercase tracking-[0.1em] text-acier">Délai de réponse</dt>
                            <dd class="mt-1 font-semibold">{{ $settings->delai_reponse }}</dd>
                        </div>
                    @endif
                </dl>
                <div class="mt-6 grid gap-3">
                    @if($tel)<a href="tel:{{ $tel }}" class="btn btn-contour"><x-icone nom="telephone" class="size-5" /> Appeler</a>@endif
                    @if($wa)<a href="{{ $wa }}" target="_blank" rel="noopener" class="btn bg-[#1f7a4d] text-white hover:bg-[#17633e]"><x-icone nom="whatsapp" class="size-5" /> Écrire sur WhatsApp</a>@endif
                </div>
            </div>

            {{-- Carte : chargée au clic --}}
            <div class="relative aspect-[4/3] overflow-hidden bg-marine" data-carte="https://maps.google.com/maps?q={{ urlencode($settings->carte_recherche) }}&z=15&output=embed">
                <div class="absolute inset-0 flex flex-col items-center justify-center gap-4 p-6 text-center text-white">
                    <svg class="size-10 text-terre-claire" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true"><path d="M12 22s7-6.2 7-12a7 7 0 1 0-14 0c0 5.8 7 12 7 12z"/><circle cx="12" cy="10" r="2.5"/></svg>
                    <p class="font-semibold">{{ $settings->adresse }}</p>
                    <button type="button" class="btn btn-contour-clair min-h-10 px-5 py-2">Afficher la carte</button>
                    <p class="text-xs text-white/65">La carte est fournie par Google Maps.</p>
                </div>
            </div>
        </aside>
    </div>
@endsection
