<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Demande extends Model
{
    protected $guarded = ['id'];

    protected function casts(): array
    {
        return [
            'consentement_at' => 'datetime',
            'email_maam_envoye' => 'boolean',
            'accuse_envoye' => 'boolean',
        ];
    }

    public const STATUTS = [
        'nouvelle' => 'Nouvelle',
        'en_cours' => 'En cours',
        'traitee' => 'Traitée',
        'cloturee' => 'Clôturée',
    ];

    public const TYPES_OUVRAGE = [
        'villa' => 'Villa',
        'immeuble' => 'Immeuble',
        'local_commercial' => 'Local commercial',
        'batiment_public' => 'Bâtiment public',
        'autre' => 'Autre',
    ];

    /** Motifs (textes MAAM) et prestation associée pour les statistiques */
    public const MOTIFS = [
        'fissures' => ['Fissures ou désordres', 'diagnostic-structurel'],
        'transformation' => ['Transformation', 'restructuration'],
        'surelevation' => ['Surélévation ou extension', 'surelevation-et-extension'],
        'nouvelles_charges' => ['Nouvelles charges', 'capacite-structurelle'],
        'construction_neuve' => ['Construction neuve', 'etudes-de-structures-neuves'],
        'achat' => ['Achat d’un bien', 'diagnostic-structurel'],
        'autre' => ['Autre', null],
    ];

    public static function motifOptions(): array
    {
        return array_map(fn ($m) => $m[0], self::MOTIFS);
    }

    /** Motifs proposés sur le site : sans ceux dont la prestation est masquée dans l'admin. */
    public static function motifsProposes(): array
    {
        $masques = Service::query()->where('est_publie', false)->pluck('slug')->all();

        return array_map(fn ($m) => $m[0], array_filter(self::MOTIFS, fn ($m) => ! in_array($m[1], $masques, true)));
    }

    public function photos(): HasMany
    {
        return $this->hasMany(DemandePhoto::class);
    }

    public function service(): BelongsTo
    {
        return $this->belongsTo(Service::class);
    }

    public function motifLibelle(): string
    {
        return self::MOTIFS[$this->motif][0] ?? $this->motif;
    }

    public function typeOuvrageLibelle(): string
    {
        return self::TYPES_OUVRAGE[$this->type_ouvrage] ?? $this->type_ouvrage;
    }
}
