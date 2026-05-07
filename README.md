# DWC Site Manager

Plateforme web Laravel 11 de gestion de création de sites web pour **Dijon Web Conseil**, conçue pour remplacer le processus Google Sheets.

## Stack

PHP 8.2+ · Laravel 11 · Livewire 3 · Tailwind CSS · MySQL/MariaDB · Sanctum · Spatie (Permission, MediaLibrary, Activitylog, Backup)

## Pré-requis

- Laragon (PHP 8.2+) — testé avec votre installation `C:\laragon`
- Composer 2.x
- Node.js 20+ et npm
- MySQL/MariaDB (livré avec Laragon)
- Extension PHP : `pdo_mysql`, `mbstring`, `gd`, `zip`, `fileinfo`, `xml`

## Installation

Depuis votre terminal Laragon (Cmder ou PowerShell), placez-vous dans le dossier du projet :

```bash
cd C:\laragon\www\Gestion-Site-Dijon
```

### 1. Dépendances PHP

```bash
composer install
```

### 2. Configuration environnement

```bash
copy .env.example .env
php artisan key:generate
```

Éditez `.env` :
- `DB_DATABASE=dwc_site_manager` (créez la base via Laragon → MySQL → HeidiSQL)
- `GOOGLE_CLIENT_ID=` et `GOOGLE_CLIENT_SECRET=` (optionnel — depuis Google Cloud Console)
- `MAIL_MAILER=log` (en dev) ou `smtp` (en prod)

### 3. Migrations + données initiales

```bash
php artisan migrate --seed
php artisan storage:link
```

Cela crée les tables et les comptes :
- `admin@dwc-sites.fr` / `password` — Admin
- `pm@dwc-sites.fr` / `password` — Chargé de projet
- `client@example.com` / `password` — Client de test

### 4. Dépendances JS + assets

```bash
npm install
npm run build         # production
# ou
npm run dev           # hot reload en dev
```

### 5. Hôte virtuel Laragon

Laragon détecte automatiquement les dossiers de `C:\laragon\www\`. Le projet est accessible à :

```
http://gestion-site-dijon.test
```

Si le pretty URL ne s'active pas : `Menu Laragon → Apache → Auto Virtual Hosts (cocher)`.

### 6. Lancer le scheduler (backups, cleanup)

Sous Windows, créez une tâche planifiée appelant chaque minute :

```
php C:\laragon\www\Gestion-Site-Dijon\artisan schedule:run
```

### 7. Queues (notifications)

Démarrez le worker en parallèle :

```bash
php artisan queue:work
```

## Structure du projet

```
app/
├── Actions/                    # cas d'usage atomiques
├── Enums/                      # UserRole, ProjectStatus, ProjectType, ContentType
├── Events/ Listeners/          # ProjectAssigned, NotifyProjectManager
├── Http/
│   ├── Controllers/Auth/       # auth Breeze custom + Google OAuth
│   ├── Controllers/Api/V1/     # API REST V1
│   ├── Middleware/             # EnsureUserHasRole, AuthenticateApiKey, TrackLastSeen
│   ├── Requests/               # Form Requests
│   └── Resources/Api/V1/       # API Resources (sérialisation)
├── Livewire/
│   ├── Auth/
│   ├── Client/
│   │   ├── Company/            # Wizard profil entreprise
│   │   ├── Project/            # Création, liste, fiche, infos site
│   │   ├── Pages/              # Arborescence
│   │   └── Content/            # Éditeur WYSIWYG
│   └── Admin/                  # Dashboard, users, logs
├── Models/                     # User, Company, Director, Project, ProjectInfo, Page, Content...
├── Notifications/              # ProjectAssignedNotification (mail + database)
├── Policies/                   # ProjectPolicy, CompanyPolicy, PagePolicy
├── Providers/                  # App, Auth, Event
├── Services/                   # ProjectService, SiteStructureService, ApiKeyService
└── Support/Traits/             # BelongsToTenant (préparation SaaS)

config/dwc.php                  # configuration métier centralisée
database/migrations/            # toutes les tables (BD relationnelle complète)
database/seeders/               # rôles, types projets, comptes de démo
docs/                           # cahier des charges v2, architecture, MCD, recommandations
resources/views/                # layouts, auth, livewire, profile
routes/                         # web.php, api.php, console.php (scheduler)
tests/                          # Pest 3 — Feature & Unit
```

## Premiers pas

1. Connectez-vous à `http://gestion-site-dijon.test/login` avec `client@example.com` / `password`.
2. Cliquez sur **Compléter mon profil entreprise**, remplissez les 2 sections.
3. Créez un projet via **Mes projets → Nouveau projet**.
4. Complétez les 6 sections d'informations site (sauvegarde auto).
5. Organisez l'arborescence via **Pages**.
6. Pour chaque page, cliquez pour entrer dans l'éditeur de contenu.
7. Connectez-vous en `admin@dwc-sites.fr` pour voir le dashboard administrateur.

## API REST

```bash
# Authentification
curl -X POST http://gestion-site-dijon.test/api/v1/auth/login \
  -H "Content-Type: application/json" \
  -d '{"email":"client@example.com","password":"password"}'

# Lister les sites
curl http://gestion-site-dijon.test/api/v1/sites \
  -H "Authorization: Bearer {token}"

# Pages d'un site
curl http://gestion-site-dijon.test/api/v1/sites/1/pages \
  -H "Authorization: Bearer {token}"
```

Pour les intégrations serveur-serveur, l'admin peut générer une **clé API** (à venir UI). Header :

```
X-API-Key: dwc_xxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxx
```

## Tests

```bash
php artisan test
# ou
./vendor/bin/pest
```

## Déploiement production

Voir `docs/02-architecture-technique.md` § 14.

## Documentation

- `docs/01-cahier-des-charges-v2.md` — Cahier des charges enrichi v2
- `docs/02-architecture-technique.md` — Architecture technique
- `docs/03-modele-de-donnees.md` — Modèle de données complet (ERD + tables)
- `docs/04-recommandations-evolution.md` — Roadmap V1.1, V1.2, V2

## Licence

Propriétaire — Dijon Web Conseil. Tous droits réservés.
