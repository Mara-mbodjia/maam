<?php

return [
    // Adresse de réception par défaut (remplacée par le paramètre saisi dans l'admin)
    'email_reception' => env('MAAM_EMAIL_RECEPTION'),

    // Anti-spam : Cloudflare Turnstile (optionnel, actif si les deux clés sont renseignées)
    'turnstile_site_key' => env('TURNSTILE_SITE_KEY'),
    'turnstile_secret_key' => env('TURNSTILE_SECRET_KEY'),

    // Pièces jointes du formulaire
    'photos_max' => 5,
    'photo_max_ko' => 10240,

    // Limite d'envois par adresse IP et par heure
    'demandes_par_heure' => (int) env('MAAM_DEMANDES_PAR_HEURE', 5),

    // Délai minimum (secondes) entre l'affichage du formulaire et l'envoi (anti-robot)
    'delai_min_secondes' => 4,

    // Double authentification obligatoire pour l'administration
    'mfa_obligatoire' => (bool) env('MAAM_2FA_OBLIGATOIRE', true),

    // Premier compte administrateur (créé seulement si aucun compte n'existe)
    'admin' => [
        'name' => env('ADMIN_NAME', 'Administrateur MAAM'),
        'email' => env('ADMIN_EMAIL'),
        'password' => env('ADMIN_PASSWORD'),
    ],
];
