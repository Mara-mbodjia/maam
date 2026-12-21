@extends('emails._layout', ['settings' => $s = \App\Models\SiteSetting::current()])
@section('contenu')
<p style="margin:0 0 16px;">Bonjour {{ $demande->nom }},</p>
<p style="margin:0 0 16px;">Merci, votre demande a bien été reçue. Nous revenons vers vous rapidement pour comprendre votre besoin et vous proposer un devis.</p>
<div style="background:#F3EFE8;border-left:4px solid #B4532A;padding:14px 16px;margin:0 0 16px;font-size:14px;">
Référence : <strong>{{ $demande->reference }}</strong><br>
Motif : {{ $demande->motifLibelle() }}<br>
@if($demande->adresse_batiment)
Adresse du bâtiment : {{ $demande->adresse_batiment }}<br>
@endif
Photos jointes : {{ $demande->photos()->count() }}
</div>
<p style="margin:0 0 16px;">Cet e-mail est un accusé de réception automatique ; il ne vaut pas avis technique.</p>
<p style="margin:0;">L’équipe de MAAM INGÉNIERIE</p>
@endsection
