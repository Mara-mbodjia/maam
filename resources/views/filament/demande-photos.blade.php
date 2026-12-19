@php($photos = $getRecord()->photos)
@if($photos->isEmpty())
    <p style="color:#5B6770">Aucune photo jointe.</p>
@else
    <div style="display:grid;grid-template-columns:repeat(auto-fill,minmax(150px,1fr));gap:12px;">
        @foreach($photos as $photo)
            <a href="{{ $photo->urlAdmin() }}" target="_blank" rel="noopener" style="display:block;border:1px solid #E3DED5;">
                <img src="{{ $photo->urlAdmin() }}" alt="Photo {{ $loop->iteration }}" style="width:100%;aspect-ratio:1;object-fit:cover;display:block;" loading="lazy">
                <span style="display:block;padding:6px 8px;font-size:12px;color:#5B6770;overflow:hidden;text-overflow:ellipsis;white-space:nowrap;">{{ $photo->nom_original }}</span>
            </a>
        @endforeach
    </div>
@endif
