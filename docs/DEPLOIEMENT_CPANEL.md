# Déploiement automatique — GitHub Actions → hébergement cPanel

À chaque `git push` sur la branche `main`, GitHub :

1. lance les tests ;
2. s'ils passent, construit la version de production (dépendances PHP sans outils de développement, CSS/JS compilés) ;
3. l'envoie dans `~/maam_app` sur le serveur, par SSH (archive tar, le serveur n'ayant pas rsync) ou par FTPS ;
4. exécute `scripts/deploiement-cpanel.sh` (directement en SSH, ou via une tâche cron cPanel en FTPS) : mise à jour de la base, contenu initial, caches.

`~/public_html` devient un lien vers `~/maam_app/public` (l'ancien contenu est conservé dans `public_html.avant-maam-…`). Les fichiers envoyés depuis l'administration et les photos des demandes restent dans `~/maam_app/storage`, jamais écrasé.

Hébergement : serveur `fatma` (138.199.142.78), compte cPanel `maaminge`, serveurs de noms `ns1.wanekoodns.net` / `ns2.wanekoodns.net`.

> Utiliser l'adresse **chiffrée** du cPanel : `https://fatma.wanekoohost.com:2083` (certificat valide ; le port 2082 n'est pas chiffré).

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

## Étape 5 — Mode d'envoi : SSH (conseillé) ou FTPS

Le workflow sait déployer de deux façons ; choisir avec la variable GitHub `DEPLOIEMENT_MODE` (étape 6).

| | **SSH** (`ssh`, par défaut) | **FTPS** (`ftp`, comme le guide Wanekoo) |
|---|---|---|
| Prérequis | accès SSH sur le compte cPanel | un compte FTP + une tâche cron |
| Envoi | archive tar par SSH, rapide | FTPS, plus lent au premier envoi (dossier `vendor`) |
| Mise à jour de la base, caches | immédiate, par GitHub | dans la minute, par la tâche cron cPanel |

### Option A — SSH

cPanel > **Accès SSH** > **Gérer les clés SSH** > **Importer une clé** :

- Nom : `github-actions`
- Clé publique : contenu du fichier `C:\Users\<vous>\.ssh\maam_deploy.pub`
- Puis **Gérer** > **Autoriser**.

Si le menu « Accès SSH » n'existe pas, demander à Wanekoo d'activer l'accès SSH (shell) sur le compte `maaminge`, ou utiliser l'option B.

### Option B — FTPS + tâche cron (sans SSH)

1. cPanel > **Comptes FTP** > créer `deploy@maam-ingenierie.sn` (mot de passe fort), **Répertoire : la racine du compte** (effacer `public_html/…` proposé par défaut), quota illimité.
2. cPanel > **Tâches cron** > *Ajouter une nouvelle tâche cron* :
   - Paramètre courant : **Une fois par minute** (`* * * * *`)
   - Commande :

     ```
     /bin/bash $HOME/maam_app/scripts/cron-deploiement.sh >/dev/null 2>&1
     ```

   La tâche ne fait rien tant que GitHub n'a pas envoyé de nouvelle version. Après chaque envoi, elle applique la mise à jour (base, caches, lien `public_html`) et écrit le résultat dans `maam_app/storage/logs/deploiement.log`.

## Étape 6 — Secrets GitHub

Dépôt GitHub > **Settings** > **Secrets and variables** > **Actions** > **New repository secret** :

| Secret | Valeur |
|---|---|
| **Mode SSH** | |
| `SSH_HOST` | `fatma.wanekoohost.com` (ou `138.199.142.78`) |
| `SSH_USER` | `maaminge` |
| `SSH_PORT` | `22` |
| `SSH_PRIVATE_KEY` | contenu complet du fichier `C:\Users\<vous>\.ssh\maam_deploy` (clé **privée**, lignes BEGIN/END comprises) |
| `SSH_KNOWN_HOSTS` | contenu du fichier `C:\Users\<vous>\.ssh\maam_known_hosts` (empreintes du serveur) |
| **Mode FTPS** | |
| `FTP_SERVER` | `fatma.wanekoohost.com` (nom couvert par le certificat FTPS du serveur ; ne pas mettre l'IP) |
| `FTP_USERNAME` | `deploy@maam-ingenierie.sn` (nom complet) |
| `FTP_PASSWORD` | mot de passe de ce compte FTP |
| **Les deux modes** | |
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
| `DEPLOIEMENT_MODE` | `ssh` ou `ftp` | mode d'envoi (étape 5) ; `ssh` par défaut |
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

## Travailler sur la branche « maintenance »

| Branche | Rôle | Ce que fait GitHub Actions |
|---|---|---|
| `maintenance` | Toutes les modifications en cours | Tests seulement, le site officiel n'est pas touché |
| `main` | Site officiel https://maam-ingenierie.sn | Tests puis mise en ligne automatique |

```bash
git checkout maintenance
# ... modifications ...
git commit -am "Description de la modification"
git push                       # tests sur GitHub, rien n'est mis en ligne
```

Après validation, mise en ligne :

- **par GitHub** (conseillé) : *Pull requests* > *New pull request*, base `main` <- `maintenance`, attendre les tests verts, puis *Merge* ;
- **en ligne de commande** : `git checkout main && git merge maintenance && git push && git checkout maintenance`.

## Dépannage

| Symptôme | Solution |
|---|---|
| `Permission denied (publickey)` | clé publique non importée ou non **autorisée** dans cPanel (étape 5) |
| `Connection refused` / délai dépassé | accès SSH non activé sur le compte : contacter l'hébergeur |
| FTPS : `Login authentication failed` | `FTP_USERNAME` doit être le nom complet (`deploy@maam-ingenierie.sn`) ; ressaisir le mot de passe sans espace final |
| FTPS : fichiers envoyés mais site inchangé | tâche cron absente ou erronée : voir `maam_app/storage/logs/deploiement.log` |
| `PHP 8.3 ou plus introuvable` | choisir PHP 8.3+ (étape 2) ou définir la variable `PHP_BIN` |
| `SQLSTATE[HY000] [1045]` | `DB_USERNAME` / `DB_PASSWORD` incorrects ou utilisateur non ajouté à la base |
| Erreur 500 sur le site | cPanel > Gestionnaire de fichiers > `maam_app/storage/logs/` (journal du jour) |
| E-mails non reçus | vérifier `MAIL_*`, et SPF/DKIM dans « Délivrabilité des e-mails » |

## Remarques

- La configuration Docker du projet (`docker-compose.yml`) sert pour un serveur VPS ; elle n'est pas utilisée sur cet hébergement mutualisé.
- Modifier `.env` en production = modifier le secret `ENV_PRODUCTION` puis relancer le workflow (**Run workflow**).
- Sauvegardes : cPanel > **Sauvegarde** (base `maaminge_site` + dossier `maam_app/storage`), à télécharger régulièrement.
