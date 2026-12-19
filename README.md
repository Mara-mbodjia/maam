# MAAM INGÉNIERIE — site vitrine

Site du bureau d'études structures **MAAM INGÉNIERIE** (Yoff Cité Biagui, Dakar), spécialisé dans le diagnostic, la restructuration, la surélévation, la vérification de capacité et le renforcement de bâtiments existants.

- **Site public** : Laravel 13 (Blade + Tailwind CSS 4, police Montserrat auto-hébergée)
- **Administration** : Filament 5 sur `/admin` (double authentification TOTP)
- **Hébergement** : Docker — PHP-FPM 8.4, Nginx, PostgreSQL 17, Nginx Proxy Manager (HTTPS)

## Contenu

| Page | Adresse |
|---|---|
| Accueil | `/` |
| Qui sommes-nous | `/qui-sommes-nous` |
| Nos services + 6 fiches | `/nos-services`, `/nos-services/{slug}` |
| Demander un avis (formulaire + photos) | `/demander-un-avis` |
| Mentions légales, confidentialité | `/mentions-legales`, `/politique-de-confidentialite` |
| Plan du site, robots | `/sitemap.xml`, `/robots.txt` |

Les textes proviennent du document officiel `02_MAAM_Textes_site_internet`. Les informations manquantes (téléphone, e-mail, WhatsApp, photo de la fondatrice, mentions légales) apparaissent comme **« À communiquer » / « [à compléter] »** et se renseignent dans l'administration.

## Démarrer en local (sans Docker)

Prérequis : PHP 8.3+, Composer 2, Node 22.

```bash
composer install
cp .env.example .env          # puis : APP_ENV=local, DB_CONNECTION=sqlite, MAIL_MAILER=log, MAAM_2FA_OBLIGATOIRE=false
php artisan key:generate
php artisan migrate --seed    # contenu initial + premier admin (ADMIN_EMAIL / ADMIN_PASSWORD)
php artisan storage:link
npm ci && npm run build
php artisan serve
```

Tests : `php artisan test`

## Démarrer avec Docker

```bash
cp .env.example .env          # remplir APP_KEY, DB_PASSWORD, SMTP, ADMIN_EMAIL / ADMIN_PASSWORD
docker compose up -d --build
```

Puis configurer Nginx Proxy Manager (port 81) : voir **[docs/DEPLOIEMENT.md](docs/DEPLOIEMENT.md)**.

Test complet sur un poste (avec boîte mail de test Mailpit) :

```bash
docker compose --env-file .env.docker --profile dev up -d --build
# site : http://localhost:8080 — Mailpit : http://localhost:8025 — Proxy Manager : http://localhost:8181
```

## Documentation

- [docs/DEPLOIEMENT_CPANEL.md](docs/DEPLOIEMENT_CPANEL.md) — **hébergement actuel** : déploiement automatique GitHub Actions vers cPanel (maam-ingenierie.sn)
- [docs/DEPLOIEMENT.md](docs/DEPLOIEMENT.md) — variante VPS : Docker, Nginx Proxy Manager, HTTPS, sauvegardes
- [docs/DOCUMENTATION_TECHNIQUE.md](docs/DOCUMENTATION_TECHNIQUE.md) — architecture, choix techniques, sécurité, SEO
- [docs/GUIDE_ADMINISTRATION.md](docs/GUIDE_ADMINISTRATION.md) — guide de l'administration pour l'équipe MAAM

## Règles à respecter

- Le logo officiel (`public/images/logos/`) ne doit jamais être redessiné, déformé ou modifié.
- Aucun contenu commercial, prix, référence, garantie ou certification non validé par MAAM INGÉNIERIE.
- Les photos actuelles sont des **illustrations sous licence libre** (Wikimedia Commons, crédits dans les mentions légales) et ne représentent pas des missions de MAAM : à remplacer par les photos de chantiers de MAAM dès que possible.
- Les comptes (domaine, hébergement, e-mail, GitHub) doivent appartenir à MAAM INGÉNIERIE.
