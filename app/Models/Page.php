<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Arr;

class Page extends Model
{
    protected $guarded = ['id'];

    protected function casts(): array
    {
        return ['contenu' => 'array'];
    }

    public static function cle(string $cle): self
    {
        return static::query()->where('cle', $cle)->firstOrFail();
    }

    /** Lecture d'un champ du contenu structuré : $page->c('hero.titre') */
    public function c(string $key, mixed $default = null): mixed
    {
        return Arr::get($this->contenu ?? [], $key, $default);
    }
}
