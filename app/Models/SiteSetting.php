<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Cache;

class SiteSetting extends Model
{
    protected $guarded = ['id'];

    public static function current(): self
    {
        $attributs = Cache::rememberForever('site_settings', fn () => static::query()->first()?->getAttributes() ?? []);

        return $attributs ? (new static())->newFromBuilder($attributs) : new static();
    }

    protected static function booted(): void
    {
        static::saved(fn () => Cache::forget('site_settings'));
    }

    /** Numéro au format international sans espaces, pour tel: et wa.me */
    public function telephoneLien(): ?string
    {
        return $this->telephone ? preg_replace('/[^0-9+]/', '', $this->telephone) : null;
    }

    public function whatsappLien(): ?string
    {
        if (! $this->whatsapp) {
            return null;
        }

        return 'https://wa.me/'.ltrim(preg_replace('/\D/', '', $this->whatsapp), '0');
    }

    /** Adresse de réception des demandes : paramètre admin, sinon .env */
    public function emailReception(): ?string
    {
        return $this->email_reception ?: config('maam.email_reception');
    }
}
