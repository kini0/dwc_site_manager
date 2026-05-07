# 📘 Cahier des charges fonctionnel — Version 2.0 (enrichie)

**Projet :** Plateforme SaaS de gestion de création de sites web — *DWC Site Manager*
**Commanditaire :** Dijon Web Conseil (DWC)
**Chef de projet :** Kini KONIN
**Version :** 2.0 — refonte complète post-analyse Google Sheets
**Date :** 2026-05

---

## 1. Résumé exécutif

DWC pilote aujourd'hui la production de sites web clients via un fichier **Google Sheets** centralisé : collecte des informations entreprise, choix du type de site, recueil des contenus, puis production manuelle par les équipes techniques.

Cette approche présente cinq limites structurelles qui **freinent la croissance** :

1. **Pas de contrôle de saisie** — données incomplètes, formats incohérents, doublons
2. **Pas de workflow** — aucun statut, aucune validation, aucune traçabilité
3. **Sécurité faible** — partage par lien, pas de RGPD, pas d'audit
4. **Pas de collaboration structurée** — un seul fichier, conflits d'édition, pas de rôles
5. **Production manuelle** — copier-coller depuis Sheets vers WordPress/HTML

L'objectif est de remplacer ce dispositif par une **plateforme web Laravel 11**, multi-rôles, qui :

- guide chaque client dans un parcours en 4 phases (entreprise → projet → structure → contenus),
- centralise toutes les données dans une base relationnelle,
- expose une **API REST** pour brancher des générateurs de sites automatisés,
- prépare le terrain pour une commercialisation **SaaS multi-tenant**.

---

## 2. Analyse du système actuel (Google Sheets)

### 2.1 Logique métier extraite

L'analyse du document existant et des annexes a permis d'identifier le processus métier réel :

| Étape | Acteur | Outil actuel | Limite identifiée |
|---|---|---|---|
| Prospection | Commercial | Téléphone / mail | Données dispersées |
| Recueil fiche entreprise | Client + commercial | Google Doc Modèle Client | Pas de validation, format libre |
| Recueil projet site | Client | Google Sheet (1RjKVBZ...) | Saisie laborieuse, pas de logique conditionnelle |
| Définition arborescence | Client + chargé projet | Google Doc 1WOxoctmd... | Pas de visualisation |
| Brief créatif | Client | Google Doc 1P4s1ibt... | Document texte non exploitable par script |
| Production du site | Développeur DWC | WordPress / code custom | Copier-coller fastidieux |
| Suivi | Chargé projet | Email | Aucun statut centralisé |

### 2.2 Champs détectés (mapping vers entités)

Le cahier original liste plus de **120 champs** répartis sur 4 phases. Ils se regroupent en 7 entités métier naturelles :

- **Company** (entreprise) — 11 champs
- **Director** (dirigeant) — 7 champs
- **Project** (projet site) — métadonnées + type
- **ProjectInfo** (infos site) — coordonnées affichées, activité, domaine, réseaux sociaux, charte graphique, mentions légales
- **Page** (arborescence) — hiérarchie père/enfant + ordre
- **Slide** (diaporama d'accueil)
- **Content** (paragraphes, médias, galeries)

### 2.3 Limites du système actuel à corriger

- **Authentification absente** — fichier partagé en clair
- **Pas de versioning** — modifications écrasées
- **Pas de notifications** — chargé projet pas alerté
- **Pas de check-list de validation** — critères du cahier en cases à cocher manuelles
- **Pas d'export structuré** — impossible d'attaquer le contenu via code
- **Pas de gestion des médias** — images en pièces jointes mail
- **Pas de RGPD** — aucun mécanisme de suppression sur demande

---

## 3. Vision produit cible

### 3.1 Positionnement

**DWC Site Manager** est un *Customer Onboarding & Web-Brief Platform* B2B. Il occupe l'espace entre :

- un CRM commercial (en amont — Sellsy, intégration prévue),
- un CMS (en aval — WordPress, Webflow, ou générateur sur-mesure).

Sa **valeur unique** : transformer un brief client en **package de données structuré, validé, exportable** prêt à alimenter un générateur de site.

### 3.2 Personas

| Persona | Besoin principal | Critère de succès |
|---|---|---|
| **Marie, dirigeante PME** (cliente) | Décrire son projet sans jargon technique | Termine le brief en < 90 minutes, sans rappeler DWC |
| **Thomas, chargé de projet DWC** | Suivre 15 projets en parallèle | Voit en un coup d'œil quels briefs sont incomplets |
| **Sarah, collaboratrice DWC** | Intervenir en SAV sans accès complet | Trouve le brief client en < 30 secondes |
| **Alex, admin DWC** | Piloter la prod, l'équipe, la sécurité | Restaure une sauvegarde en < 5 minutes |
| **Céline, prospect en évaluation** | Tester avant de signer | Crée son compte sans appel |

### 3.3 User stories prioritaires (MoSCoW)

#### MUST HAVE — V1
- En tant que **client**, je veux créer un compte par e-mail ou Google pour ne pas perdre de temps.
- En tant que **client**, je veux remplir mon profil entreprise étape par étape avec sauvegarde automatique pour ne rien reperdre.
- En tant que **client**, je veux créer un projet site, choisir son type, et l'attribuer à un chargé de projet.
- En tant que **client**, je veux organiser visuellement l'arborescence de mes pages.
- En tant que **client**, je veux rédiger les contenus de chaque page avec un éditeur WYSIWYG.
- En tant que **chargé projet**, je reçois une notification dès qu'un projet m'est attribué.
- En tant qu'**admin**, je peux voir un dashboard et gérer les utilisateurs.
- En tant qu'**admin**, je peux exposer les données projets via une API REST sécurisée par token.

#### SHOULD HAVE — V1.1
- Logique conditionnelle dans le formulaire (ex : "Domaine existant ?" déclenche les champs identifiants).
- Aperçu visuel de l'arborescence du site (treeview).
- Système de commentaires entre client et chargé projet sur chaque section.
- Export PDF du brief complet.
- Sauvegardes quotidiennes automatisées + restauration.

#### COULD HAVE — V1.2
- Module support tickets (mentionné optionnel dans cahier original).
- Génération automatique de mentions légales depuis modèle.
- Connecteur Sellsy CRM.
- Connecteur générateur WordPress (création auto du site).

#### WON'T HAVE — V1
- Génération entièrement automatique du site final (V2 — IA + templates).
- Multi-tenancy par base séparée (préparation faite, activation V2 SaaS).
- Application mobile native.

### 3.4 Réponses aux retours client (M. Prospa) du cahier original

Le cahier original incluait des annotations de validation client. Voici comment elles sont traitées :

| Retour client | Décision V2 |
|---|---|
| Mot de passe simple accepté (ex : 123456) | **Validé.** Politique souple, min 6 caractères, pas de complexité forcée. |
| Auto-login après vérification e-mail | **Implémenté.** Plus de re-saisie après clic sur lien d'activation. |
| Connexion Google ne fonctionne pas | **Implémenté via Laravel Socialite.** |
| Attribution de rôle non testée | **Implémenté.** Spatie Laravel Permission. |
| Réinitialisation mot de passe non testée | **Implémenté.** Flow Breeze standard. |

---

## 4. Périmètre fonctionnel

### 4.1 Modules livrés en V1

| # | Module | Sous-modules | État V1 |
|---|---|---|---|
| 1 | **Authentification & Utilisateurs** | Login, Register, Reset, OAuth Google, Profil, Rôles | Complet |
| 2 | **Clients & Projets** | Phase 1 Entreprise, Phase 2 Projet+attribution, Phase 3 Structure, Phase 4 Contenus | Complet |
| 3 | **Administration** | Dashboard, gestion users, backups, logs, support | Complet sauf support (optionnel) |
| 4 | **API REST** | Auth Sanctum, CRUD lecture sites/pages/contents, clés API | Complet |
| 5 | **Notifications** *(transverse)* | E-mail + cloche in-app | Complet |
| 6 | **Audit & RGPD** *(transverse)* | Logs activité, export données, suppression compte | Complet |

### 4.2 Hors périmètre V1

- Génération automatique HTML/WordPress du site final
- Paiement / facturation intégrés
- Application mobile
- Multi-langue (i18n prévu mais textes seulement en français)

---

## 5. Critères d'acceptation transverses

- **Performance** : 95° percentile des pages < 800 ms en charge nominale (50 utilisateurs concurrents).
- **Disponibilité** : 99,5 % sur jours ouvrés (engagement Laragon/serveur dédié).
- **Sécurité** : conforme OWASP Top 10, audit sécurité avant mise en prod.
- **Accessibilité** : niveau AA WCAG 2.1 sur les parcours principaux.
- **RGPD** : registre des traitements, export data, suppression sur demande, DPA si sous-traitance.
- **Compatibilité** : Chrome / Edge / Firefox / Safari (-2 versions), iOS Safari, Android Chrome.

---

## 6. Indicateurs de succès business

| KPI | Cible 6 mois |
|---|---|
| Temps moyen de remplissage d'un brief complet | < 90 min (vs 2-3 semaines actuellement) |
| Taux de briefs validés du premier coup | > 70 % |
| Nombre de relances chargé projet → client | divisé par 3 |
| Time-to-site (brief validé → site livré) | divisé par 2 |
| NPS client sur l'expérience plateforme | > 50 |

---

## 7. Roadmap macro

| Phase | Durée | Contenu |
|---|---|---|
| **V1.0 — MVP** *(livré)* | — | Modules 1-4 livrés |
| **V1.1 — Stabilisation** | 4 sem | Bugfixes, perf, accessibilité, monitoring |
| **V1.2 — Workflow avancé** | 6 sem | Commentaires, validation par étapes, export PDF |
| **V2.0 — SaaS commercial** | 8 sem | Multi-tenancy stancl/tenancy, billing Stripe, plans |
| **V2.1 — Génération auto** | 12 sem | Connecteur WordPress + templates IA |
