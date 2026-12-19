@props(['service', 'image' => true])
<article {{ $attributes->class('carte-service group relative flex flex-col bg-white') }}>
    @if($image && $service->image)
        <div class="aspect-[16/10] overflow-hidden bg-sable">
            <img src="{{ media_url($service->image, 800) }}" alt="" width="800" height="500" loading="lazy" decoding="async" class="h-full w-full object-cover">
        </div>
    @endif
    <div class="flex flex-1 flex-col border border-t-0 border-trait p-6 sm:p-7 {{ $image && $service->image ? '' : 'border-t' }}">
        <x-icone :nom="$service->icone" class="size-11" />
        <h3 class="mt-5 text-xl font-bold">{{ $service->titre }}</h3>
        <span class="filet mt-3"></span>
        <p class="mt-4 flex-1 text-[0.98rem] text-acier">{{ $service->resume }}</p>
        <a href="{{ route('service', $service) }}" class="lien-fleche mt-6 after:absolute after:inset-0">
            Découvrir<span class="sr-only"> : {{ $service->titre }}</span> <x-icone nom="fleche" class="size-5" />
        </a>
    </div>
</article>
