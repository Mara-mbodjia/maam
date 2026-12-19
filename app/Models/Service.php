<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Service extends Model
{
    protected $guarded = ['id'];

    protected function casts(): array
    {
        return [
            'etapes' => 'array',
            'problematiques' => 'array',
            'profils' => 'array',
            'faq' => 'array',
            'est_principal' => 'boolean',
            'est_publie' => 'boolean',
        ];
    }

    public const ICONES = [
        'fissure' => 'Fissure',
        'restructuration' => 'Ouverture / porteur',
        'surelevation' => 'Surélévation',
        'charge' => 'Poutre et charge',
        'renforcement' => 'Renforcement (tirant)',
        'neuf' => 'Structure neuve',
        'rapport' => 'Rapport',
    ];

    public function scopePublie(Builder $q): Builder
    {
        return $q->where('est_publie', true)->orderBy('ordre');
    }

    public function demandes(): HasMany
    {
        return $this->hasMany(Demande::class);
    }

    public function imageUrl(int $width = 1600): string
    {
        return media_url($this->image, $width);
    }
}
