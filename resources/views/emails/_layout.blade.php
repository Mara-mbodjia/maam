<!DOCTYPE html>
<html lang="fr">
<head><meta charset="utf-8"><meta name="viewport" content="width=device-width"><title>MAAM INGÉNIERIE</title></head>
<body style="margin:0;background:#F3EFE8;font-family:Montserrat,Arial,sans-serif;color:#09273F;">
<table role="presentation" width="100%" cellpadding="0" cellspacing="0" style="background:#F3EFE8;padding:24px 12px;">
<tr><td align="center">
<table role="presentation" width="600" cellpadding="0" cellspacing="0" style="max-width:600px;width:100%;background:#ffffff;">
<tr><td style="padding:28px 32px 18px;border-bottom:3px solid #B4532A;">
<img src="{{ asset('images/logos/MAAM_logo_principal_couleur.png') }}" alt="Logo MAAM INGÉNIERIE" width="200" style="display:block;width:200px;height:auto;">
</td></tr>
<tr><td style="padding:28px 32px;font-size:15px;line-height:1.6;">@yield('contenu')</td></tr>
<tr><td style="padding:18px 32px;background:#09273F;color:#ffffff;font-size:12px;line-height:1.5;">
MAAM INGÉNIERIE, bureau d’études structures<br>{{ $settings->adresse }}
@if($settings->telephone)<br>{{ $settings->telephone }}@endif
</td></tr>
</table>
</td></tr>
</table>
</body>
</html>
