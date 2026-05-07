# 🏛 Architecture technique — DWC Site Manager

## 1. Stack technologique

| Couche | Technologie | Version | Justification |
|---|---|---|---|
| Langage backend | PHP | 8.3 | Performance, types stricts, support Laravel 11 |
| Framework | **Laravel** | 11.x | LTS, écosystème mature, ORM, queues, broadcasting |
| Frontend rendu | **Livewire** | 3.x | Pas de SPA inutile, formulaires multi-étapes natifs |
| CSS | **Tailwind CSS** | 3.x | Design system rapide, purge CSS |
| Interactivité légère | Alpine.js | 3.x | Embarqué avec Livewire, pas de framework lourd |
| Build | Vite | 5.x | Hot reload, build optimisé |
| BDD | **MySQL** | 8.0+ / MariaDB 10.6+ | Compatible Laragon, mature |
| Cache & sessions | Redis (prod) / file (dev) | 7.x | Performance |
| Queue | database (V1) / Redis (V2) | — | Notifications, jobs longs |
| Recherche | Laravel Scout + DB driver | — | Suffisant V1, Meilisearch en V2 |
| Auth | Laravel Breeze + Socialite | — | Auto-login, OAuth Google |
| Permissions | spatie/laravel-permission | 6.x | Rôles + permissions, mature |
| Médias | spatie/laravel-medialibrary | 11.x | Conversions, collections, S3-ready |
| API | Laravel Sanctum | 4.x | Tokens API simples, abilities |
| Backups | spatie/laravel-backup | 9.x | DB + fichiers, S3-ready |
| Activity log | spatie/laravel-activitylog | 4.x | Audit complet |
| Tests | Pest 3.x | — | Syntaxe lisible, parallèle |

## 2. Architecture en couches (Clean / DDD léger)

```
┌────────────────────────────────────────────────────────────────────┐
│  PRÉSENTATION  (Blade + Livewire + Alpine)                         │
│   • Vues Blade            • Composants Livewire (form wizards)     │
│   • Composants UI partagés • Alpine.js pour micro-interactions     │
└──────────────────────────────────┬─────────────────────────────────┘
                                   │
┌──────────────────────────────────▼─────────────────────────────────┐
│  APPLICATION  (HTTP + Console + Livewire)                          │
│   • Controllers HTTP/API   • Form Requests (validation)            │
│   • Policies (autorisation) • Resources API (sérialisation)        │
│   • Livewire components    • Artisan Commands (backups, cleanup)  │
└──────────────────────────────────┬─────────────────────────────────┘
                                   │
┌──────────────────────────────────▼─────────────────────────────────┐
│  DOMAIN / SERVICES                                                 │
│   • Services métier       • Actions (single-purpose)               │
│     - ProjectCreator        - AttachProjectManagerAction            │
│     - SiteStructureBuilder  - GenerateApiKeyAction                  │
│   • Events & Listeners    • Jobs (async)                           │
│   • Notifications         • DTOs (Spatie Data)                     │
└──────────────────────────────────┬─────────────────────────────────┘
                                   │
┌──────────────────────────────────▼─────────────────────────────────┐
│  PERSISTENCE                                                       │
│   • Modèles Eloquent      • Repositories (optionnels)              │
│   • Migrations            • Seeders / Factories                    │
│   • Observers             • Soft deletes + activity log            │
└──────────────────────────────────┬─────────────────────────────────┘
                                   │
┌──────────────────────────────────▼─────────────────────────────────┐
│  INFRASTRUCTURE                                                    │
│   MySQL  •  Redis  •  Stockage local/S3  •  SMTP  •  Google OAuth │
└────────────────────────────────────────────────────────────────────┘
```

## 3. Design patterns appliqués

| Pattern | Usage |
|---|---|
| **Service Layer** | Toute logique métier hors controllers (`App\Services\*`) |
| **Action classes** | 1 classe = 1 cas d'usage atomique (`App\Actions\*`) |
| **Form Request** | Validation HTTP centralisée |
| **Policy** | Autorisation par modèle (`User can update Project ?`) |
| **Repository (light)** | Pour les requêtes complexes uniquement, pas systématique |
| **Observer** | Hooks Eloquent (génération de slugs, audit) |
| **Event/Listener** | Découplage : `ProjectAssigned` → `NotifyProjectManager` |
| **DTO** | Transport entre couches (Spatie Data, optionnel V2) |
| **Strategy** | Type de projet (vitrine / e-commerce / sur-mesure) → comportement de génération |
| **Factory + Seeder** | Données de démo réalistes |
| **Queue Jobs** | E-mails, exports, backups, conversions médias |
| **Repository Tenancy-ready** | Trait `BelongsToCompany` pour faciliter migration multi-tenant |

## 4. Découpage des dossiers (au-delà du défaut Laravel)

```
app/
├── Actions/               # Cas d'usage atomiques
│   ├── Auth/
│   ├── Project/
│   └── Page/
├── Console/Commands/      # Artisan commands custom
├── Enums/                 # Énumérations PHP 8.1+
│   ├── UserRole.php
│   ├── ProjectStatus.php
│   ├── ProjectType.php
│   └── ContentType.php
├── Events/
├── Exceptions/
├── Http/
│   ├── Controllers/
│   │   ├── Auth/
│   │   ├── Client/        # Espace client
│   │   ├── Admin/         # Espace admin
│   │   └── Api/V1/        # API versionnée
│   ├── Middleware/
│   ├── Requests/          # Form requests par contexte
│   │   ├── Client/
│   │   └── Admin/
│   └── Resources/Api/V1/  # API Resources
├── Jobs/
├── Listeners/
├── Livewire/              # Composants Livewire
│   ├── Auth/
│   ├── Client/
│   │   ├── Company/
│   │   ├── Project/
│   │   ├── Pages/
│   │   └── Content/
│   └── Admin/
├── Mail/
├── Models/
├── Notifications/
├── Observers/
├── Policies/
├── Providers/
├── Services/              # Services métier transverses
│   ├── ProjectService.php
│   ├── SiteStructureService.php
│   ├── BackupService.php
│   └── ApiKeyService.php
├── Support/               # Helpers, traits, value objects
│   └── Traits/
│       └── BelongsToCompany.php
└── View/Components/       # Blade components partagés
```

## 5. Authentification & autorisation

### 5.1 Mécanismes

| Cas | Mécanisme | Garde |
|---|---|---|
| Connexion web e-mail | Breeze (session) | `web` |
| Connexion web Google | Socialite + session | `web` |
| Reset password | Token e-mail | — |
| API mobile / front Vue | Sanctum personal access token | `sanctum` |
| API serveur-serveur | Clé API + middleware custom | `api.key` |

### 5.2 Auto-login post vérification

Le `EmailVerificationController` est custom : après clic sur le lien d'activation, l'utilisateur est **automatiquement connecté** et redirigé vers son dashboard (réponse au retour M. Prospa).

### 5.3 Modèle de rôles

```
Role
 ├── admin           → DWC, accès complet
 ├── collaborator    → DWC, SAV, lecture + édition limitée
 ├── project_manager → DWC ou client, gère ses projets
 └── client          → Client final, ses projets uniquement
```

Les **Policies** Laravel arbitrent l'accès par modèle. Un `client` ne peut accéder qu'aux `Company` et `Project` qu'il possède (vérifié via `company_id` ou pivot `project_user`).

## 6. Sécurité

| Risque | Contre-mesure |
|---|---|
| SQL injection | Eloquent ORM + paramètres bindés |
| XSS | Échappement Blade `{{ }}`, `Purifier` sur WYSIWYG |
| CSRF | Token Laravel sur tous formulaires |
| Mass assignment | `$fillable` strict, pas de `$guarded = []` |
| Privilege escalation | Policies systématiques, pas d'authorisation in-controller |
| Brute force login | Throttle Laravel (5 tentatives / 5 min), captcha optionnel |
| Session hijacking | `secure`, `httpOnly`, `SameSite=Lax`, rotation au login |
| File upload abus | Validation MIME stricte, antivirus optionnel V2, stockage hors webroot |
| Rate limiting API | `throttle:api` middleware (60 req/min/token) |
| Confidentialité | TLS imposé en prod, clés en `.env`, secrets jamais en dur |
| Logs sensibles | `LogContextFilter` pour ne jamais logger mot de passe / token |

## 7. Stockage des médias

- Disque par défaut **`public`** (dev) ou **`s3`** (prod recommandé V2).
- Spatie MediaLibrary gère collections (`logo`, `gallery`, `attachments`).
- Conversions auto :
  - logo → 4 tailles (200, 400, 800, original)
  - gallery → thumbnails 300x300
  - PDF → preview JPG première page
- Limite par fichier : 10 Mo (config), formats whitelistés (JPG, PNG, WEBP, PDF, PSD).

## 8. Backups

- Cron Laragon → `php artisan schedule:run` chaque minute.
- Tâche `backup:run --only-db` quotidien à 02:00.
- Tâche `backup:run` (DB + fichiers) hebdomadaire dimanche 03:00.
- Rétention : 7 daily + 4 weekly + 3 monthly.
- Notification si backup échoue (mail + Slack optionnel V2).
- Restauration via `backup:list` + script custom `db:restore`.

## 9. Notifications

- Channel `mail` pour événements importants (assignation projet, brief validé).
- Channel `database` pour cloche in-app (Livewire affiche en temps réel).
- Files queue `notifications` pour ne pas bloquer la requête HTTP.

## 10. API REST — design

### 10.1 Versioning

Routes préfixées `/api/v1/...`. Une nouvelle version majeure = nouveau préfixe `/api/v2/...`, ancienne maintenue 6 mois.

### 10.2 Format réponses (succès)

```json
{
  "data": { ... },
  "meta": { "page": 1, "per_page": 20, "total": 156 }
}
```

### 10.3 Format réponses (erreur — RFC 7807-ish)

```json
{
  "message": "Validation failed",
  "errors": { "field": ["message"] },
  "code": "VALIDATION_FAILED"
}
```

### 10.4 Endpoints V1

| Méthode | Endpoint | Auth | Description |
|---|---|---|---|
| POST | `/auth/login` | — | Récupère un token Sanctum |
| POST | `/auth/refresh` | sanctum | Rafraîchit le token |
| POST | `/auth/logout` | sanctum | Révoque le token |
| GET | `/me` | sanctum | Utilisateur courant |
| GET | `/sites` | sanctum/api-key | Liste paginée des projets sites |
| GET | `/sites/{id}` | sanctum/api-key | Détail d'un projet |
| GET | `/sites/{id}/pages` | sanctum/api-key | Pages du site |
| GET | `/pages/{id}` | sanctum/api-key | Détail d'une page |
| GET | `/pages/{id}/contents` | sanctum/api-key | Contenus de la page |
| GET | `/contents/{id}` | sanctum/api-key | Détail d'un contenu |

V1 expose **lecture seule** (le brief est saisi via le portail web). Les écritures en API sont prévues V2 pour les connecteurs IA.

## 11. Préparation multi-tenant (V2 SaaS)

Toutes les tables métier reçoivent un champ `tenant_id` (nullable en V1, alimenté `1` par défaut). Les modèles utilisent un trait `BelongsToTenant` qui :

- ajoute un global scope filtrant par tenant courant ;
- remplit automatiquement `tenant_id` à la création.

En V1, la seule valeur de tenant est `1` (DWC). En V2, l'activation de `stancl/tenancy` réutilisera ce champ — **aucune migration de schéma nécessaire**.

## 12. Observabilité

- **Logs applicatifs** : channel `daily` 14 jours, format JSON pour parsing.
- **Activity log** : Spatie ActivityLog, table `activity_log`, conservé 1 an.
- **Erreurs** : Sentry / Bugsnag prévu V1.1 (optionnel).
- **Performance** : Laravel Telescope en local uniquement.
- **Healthcheck** : route `/health` publique → vérifie DB + storage + queue.

## 13. Environnements

| Env | URL exemple | DB | Cache | Mail |
|---|---|---|---|---|
| local | `http://gestion-site-dijon.test` (Laragon) | MariaDB Laragon | file | log |
| staging | `https://staging.dwc-sites.fr` | MySQL dédié | redis | mailpit |
| production | `https://app.dwc-sites.fr` | MySQL dédié | redis | SES / SMTP |

## 14. Déploiement

- Script `deploy.sh` standard : `git pull && composer install --no-dev && php artisan migrate --force && php artisan optimize && npm run build`.
- Mode maintenance Laravel automatique (`php artisan down` / `up`).
- Zero-downtime envisagé V2 (Laravel Vapor ou symlinks à la Capistrano).
