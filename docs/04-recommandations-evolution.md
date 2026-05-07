# 📈 Recommandations d'évolution — DWC Site Manager

Ce document trace une roadmap réaliste post-V1, les chantiers techniques de stabilisation, et les axes de monétisation SaaS.

---

## 1. V1.1 — Stabilisation (4 semaines)

Objectif : passer du MVP à un produit de production fiable.

### 1.1 Qualité & robustesse

- **Tests E2E** : ajouter Dusk ou Pest Browser sur les 5 parcours critiques (inscription, vérif e-mail, création projet, info form, attribution PM).
- **Couverture tests unitaires** : viser 70 % sur `Services/`, 100 % sur `Policies/`.
- **Mutation testing** : un run mensuel via Infection PHP pour mesurer la qualité réelle des tests.
- **Static analysis** : intégrer **Larastan niveau 8** dans la CI.
- **CI/CD** : pipeline GitHub Actions = lint Pint → static → tests → build assets → déploiement staging.

### 1.2 Performance

- Index BDD : valider en charge avec `EXPLAIN` les requêtes des dashboards.
- Cache : passer `cache.default` à Redis dès staging.
- N+1 : audit Telescope + ajout `with()` partout où nécessaire.
- Image conversions : déplacer en queue dédiée `media`.
- Pagination cursor-based pour les listings > 1000 éléments (prévu V2).

### 1.3 Accessibilité

- Audit WCAG 2.1 niveau AA sur les parcours principaux.
- Navigation clavier 100 % fonctionnelle.
- Contrastes Tailwind validés (utiliser le plugin `tailwindcss-a11y`).
- Labels ARIA sur les widgets Livewire (drag & drop d'arborescence notamment).
- Compatibilité lecteurs d'écran (NVDA + VoiceOver test).

### 1.4 Observabilité

- **Sentry** ou **Bugsnag** pour les erreurs en production.
- **Telescope** activé en local uniquement (paquet déjà disponible).
- **Logs structurés** JSON en production, parsing par stack ELK ou Datadog.
- **Dashboard métriques** : Prometheus + Grafana ou New Relic APM.
- **Healthcheck** étendu : `/health` vérifie DB, queue, storage, Redis, dépendance Google OAuth.

### 1.5 Sécurité

- Audit OWASP Top 10 par un tiers.
- Rotation de `APP_KEY` documentée.
- Politiques de mot de passe configurables (souple par défaut, durcie pour admin).
- Header de sécurité : `Content-Security-Policy`, `X-Frame-Options`, `Strict-Transport-Security`.
- 2FA pour les rôles `admin` et `collaborator` (paquet `pragmarx/google2fa-laravel`).

---

## 2. V1.2 — Workflow avancé (6 semaines)

Objectif : passer d'un formulaire moderne à une vraie plateforme de production collaborative.

### 2.1 Système de validation par étapes

- Workflow : `client_in_progress` → `client_submitted` → `pm_in_review` → `pm_approved` → `delivered`.
- À chaque transition : qui peut, quels champs deviennent en lecture seule, quelles notifications.
- Implémentation : machine à états (paquet `spatie/laravel-model-states`).

### 2.2 Commentaires & messagerie projet

- Module commentaires polymorphique déjà en BDD (`comments`).
- UI Livewire : panneau latéral attaché à chaque page / contenu / projet.
- Mentions `@user` avec notification.
- Pièces jointes via MediaLibrary.
- Marquer comme résolu pour archivage.

### 2.3 Export PDF du brief

- Endpoint `GET /client/projects/{id}/export.pdf`.
- Rendu via `barryvdh/laravel-dompdf` ou `spatie/browsershot` (Puppeteer).
- Mise en page corporate DWC, logo, signature électronique optionnelle.
- Inclure : entreprise, dirigeant, brief site, arborescence, contenus principaux.

### 2.4 Upload massif de médias

- Drag-drop zone Livewire (paquet `livewire/livewire-tmpfile`).
- Conversion automatique : webp + resize 4 tailles.
- Tagging par drag-drop dans collections.
- Bibliothèque centrale par projet (`media-library` UI).

### 2.5 Notifications cloche temps réel

- Activer Laravel Reverb (WebSocket natif Laravel 11).
- Composant Livewire `NotificationsBell` polling → push.
- Préférences user : e-mail / in-app / les deux.

### 2.6 Génération de mentions légales

- Templates par forme juridique + secteur d'activité.
- Variables auto-remplies depuis `Company` + `ProjectInfo`.
- Édition finale possible avant export.

---

## 3. V2.0 — SaaS commercial (8 semaines)

Objectif : ouvrir DWC Site Manager à d'autres agences web ou en mode self-service direct PME.

### 3.1 Multi-tenancy

- Activation du paquet **`stancl/tenancy`** ou **`tenancyforlaravel/multi-tenant`**.
- Stratégie : **single database, shared schema** avec `tenant_id` (déjà en BDD).
- Sous-domaines : `{tenant}.dwc-sites.fr`.
- Trait `BelongsToTenant` (déjà créé) → activé dans tous les modèles métier.
- Migration data V1 → V2 : `UPDATE * SET tenant_id = 1 WHERE tenant_id IS NULL` (déjà préparé).

### 3.2 Plans & facturation

- Intégration **Laravel Cashier (Stripe)**.
- Plans :

| Plan | Prix/mois | Limites |
|---|---|---|
| Free trial | 0 € — 14 jours | 1 projet, 5 pages |
| Starter | 29 € | 3 projets, pages illimitées, 1 chargé projet |
| Pro | 79 € | 10 projets, 5 chargés projet, API |
| Enterprise | sur devis | illimité, SSO, SLA |

- Quotas en BDD (`tenants.max_projects`, `tenants.max_pages_per_project`).
- Middleware `EnforceQuota` qui bloque la création au-delà des limites.
- Facturation auto + relances + portail client Stripe.

### 3.3 Onboarding self-service

- Tunnel inscription tenant → wizard 3 étapes (entreprise + plan + paiement).
- Choix sous-domaine instantané.
- Tour guidé interactif (paquet `livewire/intro` ou Driver.js).

### 3.4 SSO entreprise (plan Enterprise)

- SAML 2.0 via `socialiteproviders/saml2`.
- Provisioning automatique des utilisateurs SCIM.
- Audit log des connexions SSO.

### 3.5 White-label

- Custom domain par tenant (`app.agence-cliente.fr`).
- Logo + couleurs configurables par tenant.
- Templates e-mails personnalisables.

### 3.6 Marketplace de templates

- Bibliothèque de structures de pages prêtes à l'emploi par secteur (boulangerie, médecin, restaurant…).
- Import/clonage en 1 clic depuis le wizard de création de projet.

---

## 4. V2.1 — Génération automatique des sites (12 semaines)

Objectif : tenir la promesse initiale du cahier des charges — passer du brief à un site livré sans intervention manuelle.

### 4.1 Connecteur WordPress

- Job `GenerateWordPressSite` : provisionne un site WP via REST API.
- Crée pages, menus, paragraphes via WP REST.
- Upload des médias.
- Applique un thème (Astra ou template custom DWC).

### 4.2 Connecteur générateur statique

- Pour les sites vitrines : génération **Astro** ou **Hugo**.
- Builder qui produit un site statique optimisé, déployable sur Netlify / Vercel.
- Hooks de re-build à chaque modification du brief.

### 4.3 Suggestions IA

- Génération de slogans, descriptions, méta-descriptions via OpenAI / Anthropic.
- Suggestions d'arborescence basées sur le secteur d'activité.
- Génération d'images placeholder via Leonardo / Midjourney API.

### 4.4 Connecteur Sellsy (CRM)

- Sync bidirectionnel : prospect Sellsy → client DWC, projet livré → opportunity gagnée.
- Webhooks Sellsy → mise à jour temps réel.

### 4.5 Workflow de qualité avant publication

- Checklist auto-générée : tous champs obligatoires remplis ? mentions légales conformes ? logo en HD ?
- Score "site prêt à 87 %" affiché au client.
- Bloquer génération si score < 80 %.

---

## 5. Backlog technique permanent

| Item | Priorité | Effort |
|---|---|---|
| Migration vers PHP 8.4 dès LTS | M | S |
| Migration vers Tailwind 4 (quand stable) | M | M |
| Passage queues `database` → Redis | H | S |
| Mise à jour Laravel à chaque LTS | H | M |
| Audit RGPD complet + DPA fournisseurs | H | M |
| Migration stockage local → S3 | M | S |
| Cron Windows → Linux serveur dédié | H | M |
| Internationalisation (i18n) FR/EN | M | M |
| Mode sombre | L | S |
| Application mobile native | L | XL |

---

## 6. Métriques business à suivre

### 6.1 Indicateurs produit

- **Activation** : % de comptes créés ayant complété leur entreprise (cible > 80 %).
- **Engagement** : % de projets passés au statut `validated` en moins de 14 jours (cible > 60 %).
- **Rétention** : MAU / DAU sur les rôles client.
- **NPS** : enquête trimestrielle (cible > 40).

### 6.2 Indicateurs business (en V2 SaaS)

- **MRR** : revenu récurrent mensuel.
- **Churn** : taux de désabonnement mensuel (cible < 3 %).
- **LTV / CAC** : valeur vie client / coût d'acquisition (cible > 3:1).
- **Time-to-value** : temps moyen entre inscription et premier projet validé (cible < 7 jours).

### 6.3 Indicateurs techniques

- **Uptime** : > 99,5 %.
- **TTFB p95** : < 400 ms.
- **Erreurs serveur** : < 0,1 % des requêtes.
- **Time to deploy** : < 10 min.

---

## 7. Risques identifiés & mitigations

| Risque | Impact | Probabilité | Mitigation |
|---|---|---|---|
| Reprise difficile des données Sheets | Élevé | Moyenne | Script d'import CSV + double-saisie 1 mois |
| Adoption client lente | Élevé | Moyenne | Onboarding assisté + tutoriels vidéo |
| Performance dégradée à 100+ projets | Moyen | Faible (V1) | Index BDD + cache Redis + pagination cursor |
| Vendor lock-in Google OAuth | Faible | Faible | Auth e-mail toujours dispo, abstraction Socialite |
| RGPD non conforme | Élevé | Faible | Registre des traitements + DPA + audit annuel |
| Concurrence (Notion, Webflow, Wix) | Moyen | Élevée | Différenciation : workflow agence + métier site |

---

## 8. Architecture cible long terme (vision V3)

```
┌─────────────────┐      ┌──────────────────┐      ┌─────────────┐
│  Client portal  │────→│  DWC Site Manager  │←───→│  Agency hub │
│  (mobile/SPA)   │      │  (Laravel API)     │      │  (admin)   │
└─────────────────┘      └────────┬─────────┘      └─────────────┘
                                   │
              ┌────────────────────┼────────────────────┐
              ▼                    ▼                    ▼
      ┌──────────────┐    ┌────────────────┐    ┌──────────────┐
      │  Site Builder │    │  IA Assistant │    │  CRM Connector│
      │  (Astro/WP)   │    │  (Claude API)  │    │  (Sellsy/HS) │
      └──────────────┘    └────────────────┘    └──────────────┘
```

DWC Site Manager devient **le hub central** entre le client final, l'agence, l'IA, et les outils de production. C'est ce qui constitue la valeur défendable face aux concurrents généralistes.
