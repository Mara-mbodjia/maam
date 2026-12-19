@props(['titre' => 'Un doute sur votre structure ?', 'texte' => 'Envoyez-nous quelques photos, nous vous répondons.', 'service' => null])
<section class="bg-marine text-white" aria-labelledby="cta-titre">
    <div class="conteneur relative overflow-hidden py-16 sm:py-20">
        <div class="reveal grid items-center gap-8 lg:grid-cols-[1fr_auto]">
            <div>
                <span class="filet-clair"></span>
                <h2 id="cta-titre" class="mt-5 text-[1.75rem] font-extrabold leading-tight text-white sm:text-4xl">{{ $titre }}</h2>
                <p class="mt-4 max-w-2xl text-lg text-white/85">{{ $texte }}</p>
            </div>
            <div class="flex flex-col gap-3 sm:flex-row">
                <a href="{{ route('demande', $service ? ['service' => $service] : []) }}" class="btn btn-primaire">Demander un avis</a>
                @if($settings->whatsappLien())
                    <a href="{{ $settings->whatsappLien() }}" target="_blank" rel="noopener" class="btn btn-contour-clair"><x-icone nom="whatsapp" class="size-5" /> WhatsApp</a>
                @endif
            </div>
        </div>
    </div>
</section>
