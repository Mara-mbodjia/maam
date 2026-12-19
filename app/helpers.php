<?php

use Illuminate\Support\Facades\Storage;

if (! function_exists('media_url')) {
    /**
     * URL publique d'une image gérée dans l'admin (disque "public").
     * Pour les photos livrées en double taille (xxx-1600.webp / xxx-800.webp),
     * $width = 800 renvoie la version légère.
     */
    function media_url(?string $path, int $width = 1600): string
    {
        if (! $path) {
            return '';
        }
        if ($width <= 800 && str_contains($path, '-1600.')) {
            $small = str_replace('-1600.', '-800.', $path);
            if (Storage::disk('public')->exists($small)) {
                $path = $small;
            }
        }

        return Storage::disk('public')->url($path);
    }
}

if (! function_exists('media_srcset')) {
    function media_srcset(?string $path): string
    {
        if (! $path || ! str_contains($path, '-1600.')) {
            return '';
        }

        return media_url($path, 800).' 800w, '.media_url($path).' 1600w';
    }
}
