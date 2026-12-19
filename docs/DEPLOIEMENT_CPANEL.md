# Déploiement automatique — GitHub Actions → hébergement cPanel

À chaque `git push` sur la branche `main`, GitHub :

1. lance les tests ;
2. s'ils passent, construit la version de production (dépendances PHP sans outils de développement, CSS/JS compilés) ;
3. l'envoie par SSH (rsync) dans `~/maam_app` sur le serveur ;
4. exécute `scripts/deploiement-cpanel.sh` : mise à jour de la base, contenu initial, caches.

`~/public_html` devient un lien vers `~/maam_app/public` (l'ancien contenu est conservé dans `public_html.avant-maam-…`). Les fichiers envoyés depuis l'administration et les photos des demandes restent dans `~/maam_app/storage`, jamais écrasé.

Hébergement : serveur `fatma` (138.199.142.78), compte cPanel `maaminge`, serveurs de noms `ns1.wanekoodns.net` / `ns2.wanekoodns.net`.

> Utiliser l'adresse **chiffrée** du cPanel : `https://138.199.142.78:2083` (le port 2082 n'est pas chiffré).

---

## Étape 1 — Domaine

Chez le bureau d'enregistrement du `.sn`, indiquer les serveurs de noms :

- `ns1.wanekoodns.net`
- `ns2.wanekoodns.net`

La zone DNS (A, MX, SPF, DKIM) est alors gérée dans cPanel > **Éditeur de zone**. Activer **DKIM** et **SPF** dans cPanel > **Délivrabilité des e-mails**.

## Étape 2 — Version de PHP

cPanel > **Sélectionner la version de PHP** (ou **MultiPHP Manager**) : **PHP 8.3 ou 8.4** pour `maam-ingenierie.sn`, avec les extensions : `intl`, `gd`, `zip`, `exif`, `fileinfo`, `pdo_mysql`, `mbstring`, `bcmath`, `opcache`.

## Étape 3 — Base de données MySQL

cPanel > **Bases de données MySQL** :

1. Créer la base `maaminge_site`.
2. Créer l'utilisateur `maaminge_site` avec un mot de passe généré (bouton « Générateur de mots de passe »), le noter.
3. **Ajouter l'utilisateur à la base** avec **tous les privilèges**.

## Étape 4 — Adresse e-mail d'envoi

cPanel > **Comptes de messagerie** : créer `site@maam-ingenierie.sn` (mot de passe fort), et l'adresse qui recevra les demandes (ex. `contact@maam-ingenierie.sn`) si elle n'existe pas. Le serveur SMTP est `mail.maam-ingenierie.sn`, port 465 (SSL).

## Étape 5 — Accès SSH pour GitHub

cPanel > **Accès SSH** > **Gérer les clés SSH** > **Importer une clé** :

- Nom : `github-actions`
- Clé publique : contenu du fichier `C:\Users\<vous>\.ssh\maam_deploy.pub`
- Puis **Gérer** > **Autoriser**.

Si le menu « Accès SSH » n'existe pas, demander à l'hébergeur (Wanekoo) d'activer l'accès SSH (shell) sur le compte `maaminge`.

## Étape 6 — Secrets GitHub

Dépôt GitHub > **Settings** > **Secrets and variables** > **Actions** > **New repository secret** :

| Secret | Valeur |
|---|---|
| `SSH_HOST` | `138.199.142.78` |
| `SSH_USER` | `maaminge` |
| `SSH_PORT` | `22` |
| `SSH_PRIVATE_KEY` | contenu complet du fichier `C:\Users\<vous>\.ssh\maam_deploy` (clé **privée**, lignes BEGIN/END comprises) |
| `SSH_KNOWN_HOSTS` | contenu du fichier `C:\Users\<vous>\.ssh\maam_known_hosts` (empreintes du serveur) |
| `ENV_PRODUCTION` | contenu complet du fichier `.env.production` du projet, **après l'avoir complété** (voir ci-dessous) |

À compléter dans `.env.production` avant de le copier dans le secret :

- `DB_PASSWORD` : mot de passe de l'utilisateur MySQL (étape 3) ;
- `MAIL_PASSWORD` : mot de passe de `site@maam-ingenierie.sn` (étape 4) ;
- `MAAM_EMAIL_RECEPTION` : adresse qui reçoit les demandes ;
- `ADMIN_EMAIL` et `ADMIN_PASSWORD` : premier compte d'administration (12 caractères minimum, majuscule, chiffre, symbole). Une fois connecté la première fois, **vider ces deux lignes** dans le secret.

Onglet **Variables** :

| Variable | Valeur | Rôle |
|---|---|---|
| `DEPLOIEMENT_ACTIF` | `true` | **obligatoire** : active le déploiement (tant qu'elle est absente, seuls les tests tournent) |
| `SITE_URL` | `https://maam-ingenierie.sn` | contrôle que le site répond après chaque déploiement |
| `PHP_BIN` | ex. `/opt/cpanel/ea-php83/root/usr/bin/php` | seulement si la détection automatique de PHP échoue |
| `APP_DIR` / `DOCROOT` | `maam_app` / `public_html` | à changer seulement pour un autre dossier |

## Étape 7 — Premier déploiement

GitHub > onglet **Actions** > **Tests et déploiement** > **Run workflow** (ou tout `git push` sur `main`).

Suivre le journal : chaque étape doit être verte. Puis :

1. cPanel > **SSL/TLS Status** > **Run AutoSSL** (certificat HTTPS gratuit, une fois le DNS propagé). Le site redirige automatiquement vers `https://maam-ingenierie.sn`.
2. Ouvrir `https://maam-ingenierie.sn/admin`, se connecter, configurer la double authentification.
3. Vider `ADMIN_EMAIL` / `ADMIN_PASSWORD` dans le secret `ENV_PRODUCTION`.
4. Administration > **Paramètres** : coordonnées, e-mail de réception, plaquette.
5. Envoyer une demande d'essai depuis `/demander-un-avis` et vérifier les deux e-mails.

## Dépannage

| Symptôme | Solution |
|---|---|
| `Permission denied (publickey)` | clé publique non importée ou non **autorisée** dans cPanel (étape 5) |
| `Connection refused` / délai dépassé | accès SSH non activé sur le compte : contacter l'hébergeur |
| `PHP 8.3 ou plus introuvable` | choisir PHP 8.3+ (étape 2) ou définir la variable `PHP_BIN` |
| `SQLSTATE[HY000] [1045]` | `DB_USERNAME` / `DB_PASSWORD` incorrects ou utilisateur non ajouté à la base |
| Erreur 500 sur le site | cPanel > Gestionnaire de fichiers > `maam_app/storage/logs/` (journal du jour) |
| E-mails non reçus | vérifier `MAIL_*`, et SPF/DKIM dans « Délivrabilité des e-mails » |

## Remarques

- La configuration Docker du projet (`docker-compose.yml`) sert pour un serveur VPS ; elle n'est pas utilisée sur cet hébergement mutualisé.
- Modifier `.env` en production = modifier le secret `ENV_PRODUCTION` puis relancer le workflow (**Run workflow**).
- Sauvegardes : cPanel > **Sauvegarde** (base `maaminge_site` + dossier `maam_app/storage`), à télécharger régulièrement.
