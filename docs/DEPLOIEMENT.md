# Déploiement — Docker + Nginx Proxy Manager

## 1. Architecture

```
Internet ──► Nginx Proxy Manager (proxy)  :80 / :443   (HTTPS Let's Encrypt)
                     │                     :81         (interface d'administration du proxy)
                     ▼  réseau « proxy »
               Nginx interne (web)  :80   fichiers publics, cache, en-têtes de sécurité
                     │  réseau « interne »
                     ▼
               PHP-FPM (app) :9000  Laravel + Filament
                     │
                     ▼
               PostgreSQL (db)      volume « db »
```

Volumes persistants : `db` (base), `storage` (photos des demandes, images envoyées depuis l'admin, journaux), `npm_data` et `npm_letsencrypt` (configuration et certificats du proxy).

Au démarrage, le conteneur `app` attend la base, applique les migrations, installe le contenu initial s'il manque (sans rien écraser) puis met en cache la configuration.

## 2. Serveur

- VPS Linux (Ubuntu 24.04 LTS conseillé), 2 Go de RAM minimum, au nom de MAAM INGÉNIERIE.
- Installer Docker Engine + plugin Compose : <https://docs.docker.com/engine/install/ubuntu/>
- Pare-feu : ouvrir **80** et **443**. Le port **81** (admin du proxy) ne doit être accessible qu'à l'équipe (règle par IP ou tunnel SSH : `ssh -L 8181:localhost:81 serveur`).
- Domaine **`maam-ingenierie.sn`** : à enregistrer **au nom de MAAM INGÉNIERIE** (titulaire et contact administratif) auprès d'un bureau d'enregistrement agréé par le NIC Sénégal (registre du .sn). Conserver les accès au compte du registraire dans le gestionnaire de mots de passe de MAAM.
- DNS (zone du domaine chez le registraire) :

  | Type | Nom | Valeur |
  |---|---|---|
  | A | `@` (maam-ingenierie.sn) | IP du serveur |
  | A | `www` | IP du serveur |
  | MX | `@` | serveurs de la messagerie choisie (Google Workspace, Microsoft 365, Zoho, hébergeur…) |
  | TXT (SPF) | `@` | fourni par la messagerie, ex. `v=spf1 include:… ~all` |
  | TXT (DKIM) | fourni par la messagerie | clé DKIM de la messagerie |
  | TXT (DMARC) | `_dmarc` | `v=DMARC1; p=quarantine; rua=mailto:contact@maam-ingenierie.sn` |

  SPF, DKIM et DMARC sont indispensables pour que les e-mails du formulaire (envoyés depuis `site@maam-ingenierie.sn`) n'arrivent pas en indésirables. Attendre la propagation DNS (quelques minutes à 48 h) avant de demander le certificat HTTPS.

## 3. Installation

```bash
git clone <dépôt> /opt/maam && cd /opt/maam
cp .env.example .env
nano .env
```

À remplir dans `.env` :

| Variable | Valeur |
|---|---|
| `APP_KEY` | `echo "base64:$(openssl rand -base64 32)"` (copier le résultat) |
| `APP_URL` | `https://maam-ingenierie.sn` |
| `DB_PASSWORD` | mot de passe aléatoire long (`openssl rand -base64 32`) |
| `MAIL_*` | SMTP de la messagerie professionnelle de MAAM |
| `MAAM_EMAIL_RECEPTION` | adresse qui reçoit les demandes (modifiable ensuite dans l'admin) |
| `ADMIN_EMAIL`, `ADMIN_PASSWORD` | premier compte admin — **à vider après le premier démarrage** |

```bash
docker compose build
docker compose up -d
docker compose logs -f app      # vérifier « Compte administrateur créé » puis Ctrl+C
```

## 4. Nginx Proxy Manager

1. Ouvrir `http://IP_DU_SERVEUR:81` (ou via le tunnel SSH).
2. Première connexion : créer le compte administrateur du proxy (e-mail MAAM, mot de passe fort). Les versions récentes demandent de le créer à l'écran ; les plus anciennes utilisent `admin@example.com` / `changeme`, à changer immédiatement.
3. **Hosts → Proxy Hosts → Add Proxy Host**
   - Domain Names : `maam-ingenierie.sn`, `www.maam-ingenierie.sn`
   - Scheme : `http` — Forward Hostname : `web` — Forward Port : `80`
   - Cocher **Block Common Exploits** (laisser *Websockets* décoché)
4. Onglet **SSL** : *Request a new SSL Certificate* (Let's Encrypt), e-mail MAAM, cocher **Force SSL**, **HTTP/2**, **HSTS** et accepter les conditions de Let's Encrypt.
5. Onglet **Advanced** (taille des envois de photos) :

   ```nginx
   client_max_body_size 55M;
   proxy_read_timeout 60s;
   ```

6. Redirection `www` → domaine nu (facultatif) : retirer `www` du proxy host ci-dessus et créer **Hosts → Redirection Hosts** `www.maam-ingenierie.sn` → `maam-ingenierie.sn` (HTTP 301, SSL activé).

Laravel fait confiance au proxy (`trustProxies`) : les liens et cookies sont générés en HTTPS.

## 5. Après la mise en ligne

1. Se connecter sur `https://maam-ingenierie.sn/admin`, activer la **double authentification** (obligatoire).
2. Vider `ADMIN_EMAIL` et `ADMIN_PASSWORD` dans `.env`, puis `docker compose up -d`.
3. Administration → **Paramètres** : téléphone, WhatsApp, e-mails, plaquette, LinkedIn, vérification Google.
4. Envoyer une demande d'essai depuis `/demander-un-avis` et vérifier la réception des deux e-mails.
5. Déclarer le site dans Google Search Console et soumettre `https://maam-ingenierie.sn/sitemap.xml`.

## 6. Mises à jour

```bash
cd /opt/maam
git pull
docker compose build
docker compose up -d      # migrations appliquées automatiquement
```

## 7. Sauvegardes

`scripts/sauvegarde.sh` exporte la base et le dossier `storage` dans `backups/` (14 jours conservés).

```bash
chmod +x scripts/*.sh
./scripts/sauvegarde.sh
# tâche quotidienne à 2 h :
(crontab -l; echo "0 2 * * * cd /opt/maam && ./scripts/sauvegarde.sh >> backups/sauvegarde.log 2>&1") | crontab -
```

Restauration : `./scripts/restauration.sh backups/AAAA-MM-JJ_HHMM` (remplace la base et les fichiers actuels).
Copier régulièrement `backups/` hors du serveur (stockage de MAAM).

## 8. Commandes utiles

| Action | Commande |
|---|---|
| État des conteneurs | `docker compose ps` |
| Journaux | `docker compose logs -f app web` |
| Commande Laravel | `docker compose exec app php artisan …` |
| Créer un admin | `docker compose exec app php artisan make:filament-user` |
| Mode maintenance | `docker compose exec app php artisan down` / `up` |
