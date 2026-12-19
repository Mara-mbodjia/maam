<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\URL;

class DemandePhoto extends Model
{
    protected $guarded = ['id'];

    protected static function booted(): void
    {
        static::deleted(fn (self $photo) => Storage::disk('local')->delete($photo->path));
    }

    public function demande(): BelongsTo
    {
        return $this->belongsTo(Demande::class);
    }

    /** URL temporaire signée, réservée aux administrateurs connectés */
    public function urlAdmin(): string
    {
        return URL::temporarySignedRoute('admin.demande-photo', now()->addMinutes(30), ['photo' => $this->id]);
    }
}
