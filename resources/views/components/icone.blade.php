@props(['nom'])
@php
    $marine = '#09273F'; $terre = '#B4532A';
@endphp
@switch($nom)
    @case('fissure')
        <svg {{ $attributes }} viewBox="0 0 48 48" fill="none" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
            <rect x="7" y="6" width="34" height="36" rx="2" stroke="{{ $marine }}"/>
            <path d="M24 6l-4 9 6 6-5 8 5 6-3 7" stroke="{{ $terre }}"/>
        </svg>
        @break
    @case('restructuration')
        <svg {{ $attributes }} viewBox="0 0 48 48" fill="none" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
            <path d="M6 42V8h36v34" stroke="{{ $marine }}"/>
            <path d="M17 42V22h14v20" stroke="{{ $marine }}"/>
            <path d="M13 18h22" stroke="{{ $terre }}" stroke-width="3"/>
        </svg>
        @break
    @case('surelevation')
        <svg {{ $attributes }} viewBox="0 0 48 48" fill="none" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
            <path d="M9 26v16h30V26z" stroke="{{ $marine }}"/>
            <path d="M9 22v-6h4m6 0h4m6 0h4m6 0h-2v6" stroke="{{ $marine }}" stroke-dasharray="0"/>
            <path d="M24 13V4m-4 4 4-4 4 4" stroke="{{ $terre }}"/>
        </svg>
        @break
    @case('charge')
        <svg {{ $attributes }} viewBox="0 0 48 48" fill="none" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
            <path d="M16 6v14m-4-4 4 4 4-4M32 6v14m-4-4 4 4 4-4" stroke="{{ $terre }}"/>
            <rect x="6" y="24" width="36" height="7" rx="1" stroke="{{ $marine }}"/>
            <path d="M10 31v11m28-11v11" stroke="{{ $marine }}"/>
        </svg>
        @break
    @case('renforcement')
        <svg {{ $attributes }} viewBox="0 0 48 48" fill="none" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
            <path d="M12 6v36M36 6v36" stroke="{{ $marine }}"/>
            <path d="M4 24h40" stroke="{{ $terre }}" stroke-width="3"/>
            <rect x="9" y="17" width="6" height="14" rx="1" stroke="{{ $marine }}"/>
            <rect x="33" y="17" width="6" height="14" rx="1" stroke="{{ $marine }}"/>
        </svg>
        @break
    @case('neuf')
        <svg {{ $attributes }} viewBox="0 0 48 48" fill="none" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
            <path d="M8 42h32M12 42V16h24v26M12 29h24M24 16v26" stroke="{{ $marine }}"/>
            <path d="M8 10h32" stroke="{{ $terre }}" stroke-width="3"/>
        </svg>
        @break
    @case('rapport')
        <svg {{ $attributes }} viewBox="0 0 48 48" fill="none" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
            <rect x="11" y="5" width="27" height="38" rx="2" stroke="{{ $marine }}"/>
            <path d="M11 6v36" stroke="{{ $terre }}" stroke-width="4"/>
            <path d="M18 16h13M18 23h13M18 30h13" stroke="{{ $marine }}"/>
        </svg>
        @break
    @case('telephone')
        <svg {{ $attributes }} viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M22 16.9v3a2 2 0 0 1-2.2 2 19.8 19.8 0 0 1-8.6-3.1 19.5 19.5 0 0 1-6-6A19.8 19.8 0 0 1 2.1 4.2 2 2 0 0 1 4.1 2h3a2 2 0 0 1 2 1.7c.1 1 .4 1.9.7 2.8a2 2 0 0 1-.5 2.1L8 9.9a16 16 0 0 0 6 6l1.3-1.3a2 2 0 0 1 2.1-.4c.9.3 1.8.6 2.8.7a2 2 0 0 1 1.7 2z"/></svg>
        @break
    @case('whatsapp')
        <svg {{ $attributes }} viewBox="0 0 24 24" fill="currentColor" aria-hidden="true"><path d="M12 2a10 10 0 0 0-8.6 15.1L2 22l5-1.3A10 10 0 1 0 12 2zm0 18.2a8.2 8.2 0 0 1-4.2-1.1l-.3-.2-3 .8.8-2.9-.2-.3A8.2 8.2 0 1 1 12 20.2zm4.5-6.1c-.2-.1-1.5-.7-1.7-.8-.2-.1-.4-.1-.6.1l-.8 1c-.1.2-.3.2-.5.1a6.7 6.7 0 0 1-3.3-2.9c-.3-.4.2-.4.7-1.4.1-.2 0-.3 0-.4l-.8-1.8c-.2-.5-.4-.4-.6-.4h-.5a1 1 0 0 0-.7.3 3 3 0 0 0-.9 2.2 5.2 5.2 0 0 0 1.1 2.7 11.8 11.8 0 0 0 4.5 4c1.7.7 2.4.8 3.2.6.5 0 1.5-.6 1.7-1.2.2-.6.2-1.1.2-1.2-.1-.1-.3-.2-.5-.3z"/></svg>
        @break
    @case('rapport-simple')
        <svg {{ $attributes }} viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8z"/><path d="M14 2v6h6M8 13h8M8 17h5"/></svg>
        @break
    @case('fleche')
        <svg {{ $attributes }} viewBox="0 0 20 20" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M4 10h12m-5-5 5 5-5 5"/></svg>
        @break
    @default
        <svg {{ $attributes }} viewBox="0 0 48 48" fill="none" stroke="{{ $marine }}" stroke-width="2" aria-hidden="true"><rect x="8" y="8" width="32" height="32" rx="2"/></svg>
@endswitch
