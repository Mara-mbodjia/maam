<footer class="bg-marine text-white">
    <div class="conteneur grid gap-12 py-16 md:grid-cols-2 lg:grid-cols-[1.3fr_1fr_1fr_1fr]">
        <div>
            {{-- Logo principal, version fond bleu --}}
            <img src="{{ asset('images/logos/MAAM_logo_principal_fond-bleu.svg') }}" alt="Logo MAAM INGÉNIERIE" width="220" height="70" class="h-auto w-[210px]" loading="lazy">
            <p class="mt-6 max-w-xs text-[0.95rem] text-white/80">Bureau d’études structures, spécialiste de la réhabilitation des bâtiments existants.</p>
        </div>
        <div>
            <p class="text-sm font-semibold uppercase tracking-[0.14em] text-terre-claire">Nos services</p>
            <ul class="mt-4 space-y-2 text-[0.95rem]">
                @foreach($servicesNav as $s)
                    <li><a href="{{ route('service', $s) }}" class="text-white/85 hover:text-white">{{ $s->titre }}</a></li>
                @endforeach
            </ul>
        </div>
        <div>
            <p class="text-sm font-semibold uppercase tracking-[0.14em] text-terre-claire">Contact</p>
            <address class="mt-4 space-y-2 text-[0.95rem] not-italic text-white/85">
                <p>{{ $settings->adresse }}</p>
                @if($settings->telephone)<p><a href="tel:{{ $settings->telephoneLien() }}" class="hover:text-white">{{ $settings->telephone }}</a></p>@endif
                @if($settings->email_contact)<p><a href="mailto:{{ $settings->email_contact }}" class="hover:text-white">{{ $settings->email_contact }}</a></p>@endif
            </address>
            <a href="{{ route('demande') }}" class="mt-5 inline-flex items-center gap-2 font-semibold text-terre-claire hover:text-white">Demander un avis <span aria-hidden="true">→</span></a>
        </div>
        <div>
            <p class="text-sm font-semibold uppercase tracking-[0.14em] text-terre-claire">Ressources</p>
            <ul class="mt-4 space-y-2 text-[0.95rem]">
                <li><a href="{{ route('qui-sommes-nous') }}" class="text-white/85 hover:text-white">Qui sommes-nous</a></li>
                @if($settings->plaquette_path)<li><a href="{{ route('plaquette') }}" class="text-white/85 hover:text-white">Télécharger la plaquette (PDF)</a></li>@endif
                @if($settings->linkedin_url)<li><a href="{{ $settings->linkedin_url }}" target="_blank" rel="noopener" class="text-white/85 hover:text-white">LinkedIn</a></li>@endif
                <li><a href="{{ route('mentions-legales') }}" class="text-white/85 hover:text-white">Mentions légales</a></li>
                <li><a href="{{ route('confidentialite') }}" class="text-white/85 hover:text-white">Politique de confidentialité</a></li>
                @if($settings->analytics_script_url)<li><a href="#" data-gerer-cookies class="text-white/85 hover:text-white">Gérer la mesure d’audience</a></li>@endif
            </ul>
        </div>
    </div>
    {{-- Tirant : filet terre cuite claire avec plaques --}}
    <div class="relative h-6" aria-hidden="true">
        <span class="absolute inset-x-0 top-1/2 h-[5px] -translate-y-1/2 bg-terre-claire"></span>
        <span class="absolute left-[8%] top-0 h-6 w-2 bg-terre-claire"></span>
        <span class="absolute right-[8%] top-0 h-6 w-2 bg-terre-claire"></span>
    </div>
    <div class="conteneur flex flex-col gap-2 py-6 text-[0.82rem] text-white/65 sm:flex-row sm:justify-between">
        <p>© {{ now()->year }} MAAM INGÉNIERIE. Tous droits réservés.</p>
        <p>Dakar, Sénégal</p>
    </div>
</footer>
