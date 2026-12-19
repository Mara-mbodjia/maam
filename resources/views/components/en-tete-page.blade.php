@props(['surtitre' => null, 'titre', 'sousTitre' => null, 'image' => null, 'fil' => []])
<section class="relative overflow-hidden bg-marine text-white">
    @if($image)
        <img src="{{ media_url($image) }}" srcset="{{ media_srcset($image) }}" sizes="100vw" alt="" fetchpriority="high" class="absolute inset-0 h-full w-full object-cover opacity-30">
        <div class="absolute inset-0 bg-gradient-to-r from-marine via-marine/90 to-marine/40" aria-hidden="true"></div>
    @endif
    <div class="conteneur relative py-16 sm:py-24">
        @if($fil)
            <nav aria-label="Fil d’Ariane" class="mb-8 text-sm text-white/75">
                <ol class="flex flex-wrap items-center gap-2">
                    <li><a href="{{ route('accueil') }}" class="hover:text-white">Accueil</a></li>
                    @foreach($fil as $libelle => $url)
                        <li aria-hidden="true">/</li>
                        <li>@if($url)<a href="{{ $url }}" class="hover:text-white">{{ $libelle }}</a>@else<span aria-current="page" class="text-white">{{ $libelle }}</span>@endif</li>
                    @endforeach
                </ol>
            </nav>
        @endif
        @if($surtitre)<p class="text-[0.78rem] font-semibold uppercase tracking-[0.14em] text-terre-claire">{{ $surtitre }}</p>@endif
        <h1 class="mt-3 max-w-3xl text-[2.1rem] font-extrabold leading-[1.12] text-white sm:text-5xl">{{ $titre }}</h1>
        <span class="filet-clair mt-6"></span>
        @if($sousTitre)<p class="mt-6 max-w-2xl text-lg text-white/85 sm:text-xl">{{ $sousTitre }}</p>@endif
        {{ $slot }}
    </div>
</section>
