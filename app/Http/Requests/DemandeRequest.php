<?php

namespace App\Http\Requests;

use App\Models\Demande;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class DemandeRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        $max = config('maam.photos_max');
        // Les photos sont demandées (1 à 5), sauf pour une construction neuve où il n'y a pas encore d'ouvrage.
        $photosRequises = $this->input('motif') !== 'construction_neuve';

        return [
            'nom' => ['required', 'string', 'max:120'],
            'telephone' => ['required', 'string', 'max:30', 'regex:/^[0-9+().\s-]{7,30}$/'],
            'email' => ['required', 'email:rfc', 'max:160'],
            'type_ouvrage' => ['required', Rule::in(array_keys(Demande::TYPES_OUVRAGE))],
            'adresse_batiment' => ['required', 'string', 'max:255'],
            'motif' => ['required', Rule::in(array_keys(Demande::MOTIFS))],
            'message' => ['required', 'string', 'min:10', 'max:5000'],
            'photos' => [$photosRequises ? 'required' : 'nullable', 'array', 'min:1', "max:{$max}"],
            'photos.*' => ['file', 'mimes:jpg,jpeg,png,webp', 'mimetypes:image/jpeg,image/png,image/webp', 'max:'.config('maam.photo_max_ko'), 'dimensions:min_width=200,min_height=200,max_width=12000,max_height=12000'],
            'consentement' => ['accepted'],
        ];
    }

    public function attributes(): array
    {
        return [
            'nom' => 'nom et prénom',
            'telephone' => 'téléphone',
            'email' => 'e-mail',
            'type_ouvrage' => 'type d’ouvrage',
            'adresse_batiment' => 'adresse du bâtiment',
            'motif' => 'motif de la demande',
            'message' => 'votre message',
            'photos' => 'photos',
            'photos.*' => 'photo',
            'consentement' => 'consentement',
        ];
    }

    public function messages(): array
    {
        return [
            'required' => 'Le champ « :attribute » est obligatoire.',
            'photos.required' => 'Joignez au moins une photo (5 au maximum).',
            'photos.max' => 'Vous pouvez joindre 5 photos au maximum.',
            'photos.*.mimes' => 'Chaque photo doit être au format JPG, PNG ou WebP.',
            'photos.*.mimetypes' => 'Chaque photo doit être au format JPG, PNG ou WebP.',
            'photos.*.max' => 'Chaque photo doit peser moins de 10 Mo.',
            'photos.*.dimensions' => 'Une photo est trop petite ou trop grande.',
            'photos.*.uploaded' => 'Une photo n’a pas pu être envoyée (10 Mo maximum).',
            'email' => 'Indiquez une adresse e-mail valide.',
            'telephone.regex' => 'Indiquez un numéro de téléphone valide.',
            'message.min' => 'Décrivez votre situation en quelques mots (10 caractères minimum).',
            'consentement.accepted' => 'Merci d’accepter le traitement de vos données pour que nous puissions vous répondre.',
            'in' => 'Choisissez une valeur dans la liste.',
        ];
    }
}
