# Documentation technique — site MAAM INGÉNIERIE

## 1. Choix techniques

| Besoin du cahier des charges | Réponse |
|---|---|
| Site vitrine rapide, référencé, entièrement en français | Laravel 13, pages Blade rendues côté serveur, Tailwind CSS 4 compilé par Vite |
| Administration sans connaissance technique | **Filament 5** : textes, photos, services, demandes, documents, paramètres, SEO |
| Formulaire fiable avec photos, e-mails et suivi | Contrôleur Laravel + stockage privé + 2 e-mails + tableau de suivi |
| Sécurité de l'administration | Mots de passe forts imposés, double authentification TOTP obligatoire, réinitialisation par lien |
| Hébergement maîtrisé par MAAM | Docker (PHP-FPM, Nginx, PostgreSQL) derrière Nginx Proxy Manager |

**Pourquoi Laravel + Filament plutôt qu'un CMS générique (WordPress…)** : pas d'extensions tierces à maintenir, une surface d'attaque réduite, un formulaire de demande et un suivi des statuts conçus exactement pour le besoin, et une administration limitée aux contenus réellement modifiables (pas de risque de casser la mise en page ou la charte).

## 2. Organisation du code

```
app/
  Http/Controllers/   SiteController (pages, plaquette), DemandeController (formulaire),
                      SeoController (sitemap, robots), PhotoDemandeController (photos privées)
  Http/Requests/      DemandeRequest (règles et messages de validation)
  Mail/               NouvelleDemandeMail (vers MAAM, photos jointes), AccuseReceptionMail
  Models/             SiteSetting, Page, Service, Demande, DemandePhoto, Document, User
  Filament/           Ressources Services, Demandes, Pages, Documents, Administrateurs ;
                      page Paramètres ; widgets du tableau de bord
config/maam.php       réglages du formulaire, anti-spam, 2FA, premier admin
database/seeders/     ContenuSiteSeeder : textes officiels et services (idempotent)
resources/views/      layouts, partials (en-tête, pied), components, pages, emails
resources/css|js      charte (couleurs, Montserrat), menu, comparateur avant/après, formulaire
docker/               php.ini, php-fpm, nginx, entrypoint
```

## 3. Données

- `site_settings` : une ligne — coordonnées, e-mail de réception, fondatrice, plaquette, SEO par défaut, mesure d'audience. Mise en cache, cache vidé à chaque enregistrement.
- `pages` : une ligne par page (`cle`), titres, image, champs SEO et contenu structuré en JSON (`contenu`).
- `services` : fiches services (texte, étapes, problématiques, profils, FAQ, image, ordre, publication). `est_principal = false` pour « Études de structures neuves » (fiche dépubliée au lancement, à republier dans l'admin).
- `demandes` + `demande_photos` : demandes reçues, statut (`nouvelle`, `en_cours`, `traitee`, `cloturee`), notes internes, traces d'envoi des e-mails.
- `documents` : fichiers et images mis à disposition depuis l'administration.

## 4. Formulaire « Demander un avis »

1. Validation (`DemandeRequest`) : nom, téléphone, e-mail, type d'ouvrage, motif, message, adresse (facultative), 0 à 5 photos JPG/PNG/WebP de 10 Mo maximum, consentement.
2. Anti-spam (`app/Support/AntiSpam.php`) : champ piège, jeton chiffré à usage unique (4 s à 24 h), 5 envois par heure et par IP, 3 par jour et par e-mail, doublons, liens (2 maximum), balises, alphabets cyrillique et asiatiques, adresses jetables, domaine e-mail inexistant, Cloudflare Turnstile en option.
3. Enregistrement en transaction ; photos ré-encodées en JPEG (suppression des métadonnées EXIF/GPS) dans `storage/app/private/demandes/{id}` — jamais accessibles publiquement ; l'admin les voit via des liens signés valables 30 minutes.
4. E-mail à MAAM (photos jointes, réponse directe au demandeur). **Si cet envoi échoue, aucun message de confirmation n'est affiché** : le visiteur est invité à réessayer ou à appeler ; la demande reste enregistrée dans l'admin.
5. Accusé de réception au demandeur (un échec est journalisé sans bloquer).

## 5. Référencement

- Titre et description par page et par service (modifiables), URL canonique, Open Graph.
- Données structurées JSON-LD : `ProfessionalService` (toutes pages), `Service`, `BreadcrumbList`, `FAQPage` (fiches services).
- `sitemap.xml` dynamique ; `robots.txt` interdit `/admin` en production et tout le site hors production ; balise `noindex` hors production.
- Images WebP en deux tailles (`srcset`), chargement différé, police auto-hébergée.

## 6. Sécurité

- Administration : `/admin`, mots de passe de 12 caractères minimum (majuscules, chiffres, symboles, vérification de fuite), 2FA TOTP obligatoire (`MAAM_2FA_OBLIGATOIRE`), codes de secours.
- Secrets 2FA chiffrés en base ; sessions chiffrées et cookies sécurisés en production.
- Nginx : en-têtes `X-Content-Type-Options`, `X-Frame-Options`, `Referrer-Policy`, `Permissions-Policy`, aucun script PHP exécutable hors `index.php`.
- Mesure d'audience chargée uniquement après consentement (bandeau affiché seulement si un script est configuré).
- Aucun mot de passe ne doit être transmis par e-mail ou WhatsApp : chaque administrateur utilise « Mot de passe oublié ».

## 7. Tests

`php artisan test` (SQLite en mémoire) : pages publiques, structures neuves masquées, envoi complet d'une demande avec photos et e-mails, absence de confirmation si l'e-mail n'a pas pu partir, règles des photos, anti-spam, protection de l'admin.

## 8. Points à compléter par MAAM INGÉNIERIE

- Téléphone, WhatsApp, e-mails, LinkedIn, plaquette PDF, photo de la fondatrice.
- Mentions légales et politique de confidentialité (RCCM, NINEA, hébergeur, déclaration CDP — loi n° 2008-12) à faire valider.
- Photos de chantiers de MAAM pour remplacer les illustrations sous licence libre.
- Compte SMTP de la messagerie professionnelle, domaine et serveur au nom de MAAM.
