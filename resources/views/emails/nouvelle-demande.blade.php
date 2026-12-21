@extends('emails._layout', ['settings' => \App\Models\SiteSetting::current()])
@section('contenu')
<p style="margin:0 0 4px;font-size:12px;font-weight:600;letter-spacing:.12em;text-transform:uppercase;color:#B4532A;">Nouvelle demande d’avis</p>
<h1 style="margin:0 0 18px;font-size:20px;">{{ $demande->reference }} : {{ $demande->motifLibelle() }}</h1>
<table role="presentation" width="100%" cellpadding="6" cellspacing="0" style="border-collapse:collapse;font-size:14px;">
@foreach([
    'Nom et prénom' => $demande->nom,
    'Téléphone' => $demande->telephone,
    'E-mail' => $demande->email,
    'Type d’ouvrage' => $demande->typeOuvrageLibelle(),
    'Adresse du bâtiment' => $demande->adresse_batiment ?: 'Non précisée',
    'Motif' => $demande->motifLibelle(),
    'Reçue le' => $demande->created_at->timezone('Africa/Dakar')->format('d/m/Y à H:i'),
] as $libelle => $valeur)
<tr><td style="border-bottom:1px solid #E3DED5;color:#5B6770;width:170px;vertical-align:top;">{{ $libelle }}</td><td style="border-bottom:1px solid #E3DED5;font-weight:600;">{{ $valeur }}</td></tr>
@endforeach
</table>
<p style="margin:20px 0 6px;font-weight:700;">Message</p>
<div style="background:#F3EFE8;border-left:4px solid #B4532A;padding:14px 16px;white-space:pre-line;">{{ $demande->message }}</div>
<p style="margin:18px 0 0;color:#5B6770;font-size:13px;">{{ $demande->photos->count() }} photo(s) en pièce jointe. Répondez directement à cet e-mail pour écrire au demandeur. La demande est aussi enregistrée dans l’espace d’administration.</p>
@endsection
