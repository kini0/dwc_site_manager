# 🗄 Modèle de données — DWC Site Manager

## 1. Diagramme entités-relations (ERD)

```mermaid
erDiagram
    USERS ||--o{ COMPANIES : owns
    USERS ||--o{ PROJECTS : creates
    USERS }o--o{ PROJECTS : assigned_via_pivot
    USERS ||--o{ NOTIFICATIONS : receives
    USERS ||--o{ ACTIVITY_LOGS : performs
    USERS ||--o{ API_KEYS : owns
    USERS }o--|| ROLES : has

    COMPANIES ||--|| DIRECTORS : has_one
    COMPANIES ||--o{ PROJECTS : contains

    PROJECTS ||--|| PROJECT_INFOS : describes
    PROJECTS ||--o{ PAGES : contains
    PROJECTS ||--o{ SLIDES : has_homepage_slides
    PROJECTS ||--o{ MEDIA : has_assets
    PROJECTS ||--o{ COMMENTS : discusses

    PAGES ||--o{ PAGES : has_children
    PAGES ||--o{ CONTENTS : holds
    CONTENTS ||--o{ MEDIA : illustrates

    PROJECTS }o--|| PROJECT_TYPES : typed_as

    USERS ||--o{ SUPPORT_TICKETS : opens
    SUPPORT_TICKETS ||--o{ SUPPORT_TICKET_REPLIES : has_replies
```

## 2. Conventions

- Toutes les tables ont `id` (BIGINT auto-increment), `created_at`, `updated_at`.
- Soft deletes (`deleted_at`) sur entités métier importantes (`companies`, `projects`, `pages`, `contents`).
- `tenant_id` (BIGINT nullable) sur toutes les tables business → **prêt SaaS multi-tenant**.
- Énumérations stockées en `VARCHAR(32)` indexé (et matérialisées en PHP enum côté code).
- Timestamps en UTC, affichés en `Europe/Paris`.
- Slug systématique sur entités nommées (génération via Observer).

## 3. Tables — détail

### 3.1 `users`

| Colonne | Type | Index | Description |
|---|---|---|---|
| id | BIGINT PK | | |
| tenant_id | BIGINT | idx | Préparation SaaS, défaut 1 |
| first_name | VARCHAR(100) | | |
| last_name | VARCHAR(100) | | |
| email | VARCHAR(180) | unique | |
| email_verified_at | TIMESTAMP NULL | | |
| password | VARCHAR(255) | | bcrypt, nullable si OAuth pur |
| google_id | VARCHAR(64) NULL | unique | Pour OAuth |
| avatar_url | VARCHAR(255) NULL | | |
| phone | VARCHAR(30) NULL | | |
| status | VARCHAR(16) | idx | active, suspended, archived |
| last_login_at | TIMESTAMP NULL | | |
| remember_token | VARCHAR(100) NULL | | |
| created_at, updated_at, deleted_at | | | |

**Relations** : `belongsToMany(Role)` via `model_has_roles` (Spatie), `hasMany(Company)`, `hasMany(Project)`.

### 3.2 `roles` (Spatie permissions standard)

Géré par `spatie/laravel-permission`. Rôles seedés : `admin`, `collaborator`, `project_manager`, `client`.

### 3.3 `companies`

| Colonne | Type | Description |
|---|---|---|
| id | BIGINT PK | |
| tenant_id | BIGINT | |
| owner_user_id | BIGINT FK users | Le client propriétaire |
| legal_name | VARCHAR(180) | Raison sociale |
| trade_name | VARCHAR(180) NULL | Nom commercial |
| legal_form | VARCHAR(40) | SARL, SAS, EI, etc. |
| siret | CHAR(14) | unique tenant |
| hq_address | TEXT | Siège social |
| billing_address | TEXT NULL | |
| commercial_contact | JSON | nom, email, tel |
| accounting_contact | JSON NULL | |
| secretariat_contact | JSON NULL | |
| payment_method | VARCHAR(40) | virement, prélèvement, CB |
| billing_frequency | VARCHAR(20) | monthly, yearly, other |
| billing_frequency_other | VARCHAR(60) NULL | |
| created_at, updated_at, deleted_at | | |

### 3.4 `directors` (1-1 avec `companies`)

| Colonne | Type | Description |
|---|---|---|
| id | BIGINT PK | |
| company_id | BIGINT FK unique | |
| civility | VARCHAR(10) | M, Mme, Mx |
| first_name | VARCHAR(100) | |
| last_name | VARCHAR(100) | |
| birth_date | DATE | |
| email | VARCHAR(180) | |
| phone_landline | VARCHAR(30) NULL | |
| phone_mobile | VARCHAR(30) | |

### 3.5 `project_types`

Table de référence (seedée), pas modifiable par client.

| Colonne | Type | Description |
|---|---|---|
| id | BIGINT PK | |
| code | VARCHAR(40) unique | `vitrine`, `dynamique`, `ecommerce`, `sur_mesure` |
| label | VARCHAR(120) | |
| description | TEXT | |
| features_json | JSON | Capabilities : has_products, has_blog, etc. |
| is_active | BOOLEAN | |

### 3.6 `projects`

| Colonne | Type | Description |
|---|---|---|
| id | BIGINT PK | |
| tenant_id | BIGINT | |
| company_id | BIGINT FK | |
| project_type_id | BIGINT FK | |
| name | VARCHAR(180) | |
| slug | VARCHAR(180) unique tenant | |
| status | VARCHAR(24) idx | draft, in_progress, in_review, validated, delivered, archived |
| created_by_user_id | BIGINT FK users | |
| project_manager_id | BIGINT FK users NULL | Chargé de projet (DWC ou client) |
| comment | TEXT NULL | |
| started_at | DATE NULL | |
| target_delivery_at | DATE NULL | |
| created_at, updated_at, deleted_at | | |

**Pivot** `project_user` (collaborateurs additionnels) : `project_id`, `user_id`, `role_in_project` (e.g. `viewer`, `editor`).

### 3.7 `project_infos` (1-1 avec `projects`)

Toutes les informations qui composent le brief site. Centralisé en une table large + JSON pour flexibilité.

| Colonne | Type | Description |
|---|---|---|
| id | BIGINT PK | |
| project_id | BIGINT FK unique | |
| **— Coordonnées site —** | | |
| display_address | TEXT | À afficher sur le site |
| display_phone | VARCHAR(30) | |
| display_email | VARCHAR(180) | |
| form_email | VARCHAR(180) | Pour réception formulaires |
| opening_hours | JSON NULL | Structure jours/heures |
| **— Activité —** | | |
| business_sector | VARCHAR(120) | |
| products_services | TEXT | |
| business_started_on | DATE NULL | |
| labels_certifications | TEXT NULL | |
| slogan | VARCHAR(255) NULL | |
| affiliations | TEXT NULL | Groupements, fédérations |
| partners | TEXT NULL | |
| professional_network | TEXT NULL | |
| **— Domaine —** | | |
| has_existing_site | BOOLEAN | |
| existing_site_url | VARCHAR(255) NULL | |
| existing_domain | VARCHAR(255) NULL | |
| domain_attachment_wish | VARCHAR(255) NULL | |
| owns_domain | BOOLEAN NULL | |
| domain_manager_email | VARCHAR(180) NULL | |
| existing_site_credentials_encrypted | TEXT NULL | Chiffré Crypt facade |
| **— Réseaux sociaux —** | | |
| social_facebook | VARCHAR(255) NULL | |
| social_twitter | VARCHAR(255) NULL | |
| social_linkedin | VARCHAR(255) NULL | |
| social_instagram | VARCHAR(255) NULL | |
| **— Design —** | | |
| color_dominant | CHAR(7) NULL | hex `#RRGGBB` |
| color_secondary | CHAR(7) NULL | |
| color_standard | CHAR(7) NULL | |
| typography_titles | VARCHAR(120) NULL | |
| typography_body | VARCHAR(120) NULL | |
| typography_size | VARCHAR(40) NULL | |
| typography_color | CHAR(7) NULL | |
| icon_style | VARCHAR(60) NULL | |
| strong_points | TEXT NULL | |
| liked_websites | TEXT NULL | |
| disliked_websites | TEXT NULL | |
| has_google_maps | BOOLEAN | |
| **— Légal —** | | |
| insee_code | VARCHAR(10) NULL | |
| legal_mentions_mode | VARCHAR(20) | template / custom |
| legal_mentions_text | LONGTEXT NULL | |

### 3.8 `pages` (arborescence)

| Colonne | Type | Description |
|---|---|---|
| id | BIGINT PK | |
| project_id | BIGINT FK | |
| parent_id | BIGINT FK pages NULL | hiérarchie |
| name | VARCHAR(180) | |
| slug | VARCHAR(180) | unique par project_id |
| position | INT | ordre dans le menu |
| is_in_main_menu | BOOLEAN | |
| is_in_footer_menu | BOOLEAN | |
| meta_description | VARCHAR(255) NULL | |
| status | VARCHAR(20) idx | draft, ready, published |
| created_at, updated_at, deleted_at | | |

Index composé : `(project_id, parent_id, position)`.

### 3.9 `slides` (slideshow d'accueil)

| Colonne | Type | Description |
|---|---|---|
| id | BIGINT PK | |
| project_id | BIGINT FK | |
| position | INT | |
| title | VARCHAR(180) | |
| description | TEXT NULL | |
| created_at, updated_at | | |

Image associée via `media` (collection `slide`).

### 3.10 `contents` (paragraphes / images / galeries)

| Colonne | Type | Description |
|---|---|---|
| id | BIGINT PK | |
| page_id | BIGINT FK | |
| position | INT | |
| type | VARCHAR(20) idx | `text`, `image`, `gallery`, `video`, `embed` |
| title | VARCHAR(255) NULL | |
| subtitle | VARCHAR(255) NULL | |
| body | LONGTEXT NULL | HTML WYSIWYG sanitisé |
| caption | VARCHAR(255) NULL | légende image principale |
| note | TEXT NULL | remarque interne |
| metadata_json | JSON NULL | options par type |
| created_at, updated_at, deleted_at | | |

Médias rattachés via `media` (collections `main_image`, `gallery_images`).

### 3.11 `media` (Spatie MediaLibrary)

Géré par le package, table `media` standard avec `model_type`, `model_id`, `collection_name`, `file_name`, `mime_type`, `disk`, `size`, conversions, `custom_properties` JSON.

### 3.12 `comments`

| Colonne | Type | Description |
|---|---|---|
| id | BIGINT PK | |
| commentable_type | VARCHAR(180) | morphTo |
| commentable_id | BIGINT | |
| user_id | BIGINT FK | |
| body | TEXT | |
| resolved_at | TIMESTAMP NULL | |
| created_at, updated_at | | |

Polymorphic : commentaires sur `Project`, `Page`, ou `Content`.

### 3.13 `notifications` (Laravel standard)

Table `notifications` standard (`id` UUID, `type`, `notifiable`, `data` JSON, `read_at`).

### 3.14 `api_keys`

| Colonne | Type | Description |
|---|---|---|
| id | BIGINT PK | |
| owner_user_id | BIGINT FK | |
| name | VARCHAR(120) | |
| key_hash | VARCHAR(255) unique | hash SHA-256 |
| prefix | CHAR(8) | les 8 premiers caractères, affichés pour identification |
| abilities | JSON | scopes autorisés |
| last_used_at | TIMESTAMP NULL | |
| expires_at | TIMESTAMP NULL | |
| revoked_at | TIMESTAMP NULL | |
| created_at, updated_at | | |

### 3.15 `support_tickets` *(optionnel V1)*

| Colonne | Type | Description |
|---|---|---|
| id | BIGINT PK | |
| user_id | BIGINT FK | |
| project_id | BIGINT FK NULL | |
| subject | VARCHAR(180) | |
| body | TEXT | |
| priority | VARCHAR(20) | low, normal, high |
| status | VARCHAR(20) | open, in_progress, resolved, closed |
| assigned_to_user_id | BIGINT FK NULL | |
| created_at, updated_at | | |

`support_ticket_replies` : `id`, `ticket_id`, `user_id`, `body`, `created_at`.

### 3.16 `activity_log` (Spatie standard)

Géré par `spatie/laravel-activitylog`.

## 4. Indexes critiques

| Table | Index | Justification |
|---|---|---|
| `users` | `(email)` unique | Login |
| `users` | `(google_id)` unique | OAuth |
| `companies` | `(tenant_id, siret)` unique | SIRET unique par tenant |
| `projects` | `(company_id, status)` | Listing client |
| `projects` | `(project_manager_id, status)` | Tableau du chargé projet |
| `pages` | `(project_id, parent_id, position)` | Construction de l'arbre |
| `pages` | `(project_id, slug)` unique | URL unique par projet |
| `contents` | `(page_id, position)` | Ordre dans la page |
| `media` | `(model_type, model_id, collection_name)` | Lookup standard Spatie |
| `notifications` | `(notifiable_type, notifiable_id, read_at)` | Cloche in-app |

## 5. Stratégie de suppression

| Entité | Stratégie |
|---|---|
| `users` | Soft delete + anonymisation RGPD sur demande |
| `companies` | Soft delete |
| `projects` | Soft delete + cascade `pages`, `contents`, `media` |
| `pages` | Soft delete + cascade `contents` enfants |
| `contents` | Soft delete |
| `media` | Suppression immédiate fichier physique |
| `notifications` | TRUNCATE > 90 jours |
| `activity_log` | Purge > 1 an |

## 6. Volumes attendus (estimation 12 mois post-lancement)

| Table | Lignes | Croissance |
|---|---|---|
| users | 500 | +50/mois |
| companies | 400 | |
| projects | 800 | +60/mois |
| pages | 6 000 | |
| contents | 25 000 | |
| media | 15 000 | |
| activity_log | 200 000 | volumineux, cap nécessaire |

Aucune table critique > 1M lignes en V1 → pas besoin de partitionnement.

## 7. Sécurité données

- **Chiffrement applicatif** (Laravel `Crypt`) sur : `existing_site_credentials_encrypted`.
- **Hashing** : bcrypt sur `password`, SHA-256 sur `api_keys.key_hash`.
- **PII** : champs `email`, `phone`, `siret`, `birth_date` → identifiés pour RGPD export/effacement.
- **Backups chiffrés** au repos (option `encryption` Spatie Backup).

## 8. Évolution V2 — multi-tenancy

Activation du package `stancl/tenancy` :
- Le champ `tenant_id` existant devient la clé de tenant.
- Migration data : `UPDATE * SET tenant_id = 1 WHERE tenant_id IS NULL`.
- Trait `BelongsToTenant` activé → global scope.
- Aucune refonte schéma nécessaire.
