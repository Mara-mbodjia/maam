<?php

namespace App\Http\Controllers;

use App\Models\DemandePhoto;
use Illuminate\Support\Facades\Storage;

class PhotoDemandeController extends Controller
{
    public function __invoke(DemandePhoto $photo)
    {
        abort_unless(Storage::disk('local')->exists($photo->path), 404);

        return Storage::disk('local')->response($photo->path, $photo->nom_original, [
            'Cache-Control' => 'private, max-age=600',
            'X-Content-Type-Options' => 'nosniff',
        ]);
    }
}
