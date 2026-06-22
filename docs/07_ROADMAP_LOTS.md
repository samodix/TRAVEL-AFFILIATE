# 07 — Roadmap des lots

## Morocco Trip Finder — Planning de développement

---

### LOT 0 — Cahier des charges et documentation

**Objectif :** Définir le périmètre complet du projet.

**Livrables :**
- README.md présentant le projet
- 9 fichiers de documentation dans /docs

**Fichiers :**
- `README.md`
- `docs/00_PROJECT_BRIEF.md`
- `docs/01_CAHIER_DES_CHARGES.md`
- `docs/02_FUNCTIONAL_SCOPE.md`
- `docs/03_WORDPRESS_ARCHITECTURE.md`
- `docs/04_CONTENT_STRATEGY.md`
- `docs/05_AFFILIATION_STRATEGY.md`
- `docs/06_SEO_MULTILINGUAL_STRATEGY.md`
- `docs/07_ROADMAP_LOTS.md`
- `docs/08_AI_WORKFLOW.md`

**Critères de validation :**
- Documentation complète et approuvée
- Structure de projet validée

**Branche :** `lot-0-cahier-des-charges`
**Durée estimée :** 1 session

---

### LOT 1 — Installation WordPress + structure de base

**Objectif :** Mettre en place l'environnement WordPress avec le thème enfant, les plugins et la structure de contenus.

**Livrables :**
- WordPress installé et configuré
- Thème enfant `morocco-trip-finder` actif
- Plugins installés et activés
- CPT déclarés dans `functions.php`
- Taxonomies déclarées
- Champs ACF créés pour chaque CPT
- Structure de permaliens configurée
- WPML configuré (français par défaut + anglais activé)
- Menu de navigation principal + footer
- Page d'accueil statique et page blog configurées

**Fichiers probables :**
- `/wp-content/themes/morocco-trip-finder/style.css`
- `/wp-content/themes/morocco-trip-finder/functions.php`
- `/wp-content/themes/morocco-trip-finder/template-parts/`
- Fichiers de langues `.mo` / `.po`

**Critères de validation :**
- Back-office accessible
- CPT visibles dans l'admin
- ACF fields opérationnels
- WPML : deux langues actives
- Frontend : homepage s'affiche correctement

**Branche :** `lot-1-installation-structure`
**Durée estimée :** 2 sessions

---

### LOT 2 — Custom Post Types et modules d'affiliation

**Objectif :** Développer les templates des CPT pour l'affichage frontend.

**Livrables :**
- Templates single et archive pour chaque CPT
- Affichage des ACF fields sur le frontend
- Système de cartes (destination, activité, hébergement)
- Architecture de templates complète

**Fichiers probables :**
- `single-destination.php`
- `archive-destination.php`
- `single-activity.php`
- `archive-activity.php`
- `single-tour.php`
- `archive-tour.php`
- `single-hotel_partner.php`
- `archive-hotel_partner.php`
- `single-comparison.php`
- `archive-comparison.php`
- `single-travel_guide.php`
- `template-parts/destination-card.php`
- `template-parts/activity-card.php`
- `template-parts/hotel-card.php`

**Critères de validation :**
- Chaque CPT s'affiche correctement sur le frontend
- Les champs ACF sont visibles
- Les templates sont responsives
- Les liens de navigation entre CPT fonctionnent

**Branche :** `lot-2-cpt-affiliation`
**Durée estimée :** 2 sessions

---

### LOT 3 — Design UI de la homepage

**Objectif :** Créer la page d'accueil multilingue avec Elementor Pro.

**Livrables :**
- Maquette homepage FR
- Maquette homepage EN (adaptée)
- Sections : hero, destinations, top hébergements, top activités, guides par pays, newsletter
- Responsive design (mobile, tablette, desktop)
- Animations et transitions légères

**Fichiers probables :**
- Templates Elementor (enregistrés dans la base de données)
- `front-page.php` (template homepage)
- `assets/css/custom.css` (surcharges)
- `assets/js/custom.js`

**Critères de validation :**
- Homepage s'affiche en FR et EN
- Responsive (mobile first)
- Temps de chargement < 2s
- Liens vers les pages internes fonctionnels

**Branche :** `lot-3-design-homepage`
**Durée estimée :** 2 sessions

---

### LOT 4 — Pages destinations

**Objectif :** Créer les pages de destination pour Marrakech, Fès et Chefchaouen (FR + EN).

**Livrables :**
- 3 fiches destinations complètes (FR)
- 3 fiches destinations complètes (EN)
- Sections : présentation, hébergements, activités, circuits, conseils, galerie, carte
- Liens affiliés intégrés
- SEO on-page optimisé

**Fichiers probables :**
- Contenu saisi dans WP Admin
- `single-destination.php` (template si personnalisé)
- Éventuellement templates Elementor supplémentaires

**Critères de validation :**
- Pages accessibles et complètes
- Liens affiliés fonctionnels
- SEO : balises title, meta desc, schema
- WPML : traduction EN synchronisée

**Branche :** `lot-4-pages-destinations`
**Durée estimée :** 2 sessions

---

### LOT 5 — Système de liens affiliés

**Objectif :** Mettre en place Lasso et l'infrastructure de liens affiliés.

**Livrables :**
- Plugin Lasso installé et configuré
- Catégories d'offres créées
- Liens affiliés créés pour Booking.com, Skyscanner, Klook, etc.
- Cloaking des URLs fonctionnel
- Mentions de transparence automatiques
- Suivi des clics (Lasso + GA4)

**Fichiers probables :**
- Configuration Lasso dans l'admin
- `go/` ou `recommend/` comme base de cloaking

**Critères de validation :**
- Liens cloaked fonctionnels (ex : `site.com/go/riad-el-fenn`)
- Redirection correcte vers le partenaire
- Mention d'affiliation visible
- Clics enregistrés dans GA4

**Branche :** `lot-5-liens-affilies`
**Durée estimée :** 1 session

---

### LOT 6 — SEO multilingue

**Objectif :** Optimiser le site pour le SEO multilingue et la recherche organique.

**Livrables :**
- Rank Math configuré (toutes les langues)
- Hreflang actif et vérifié
- Sitemaps XML multilingues
- Schema markup sur toutes les pages
- Maillage interne stratégique
- Google Search Console configurée
- Fichier robots.txt optimisé

**Fichiers probables :**
- Configuration Rank Math
- Génération sitemap WPML
- `robots.txt` (personnalisé si besoin)

**Critères de validation :**
- Google Search Console valide les sitemaps
- Hreflang correct dans le code source
- Schema markup détecté par Google Rich Results Test
- Pages indexées dans les 4 langues

**Branche :** `lot-6-seo-multilingue`
**Durée estimée :** 2 sessions

---

### LOT 7 — Comparateurs

**Objectif :** Créer les pages de comparateurs avec tableaux de données.

**Livrables :**
- Comparateur hébergements (riads, hôtels)
- Comparateur activités (désert, hammam, surf)
- Comparateur circuits (3, 5, 7, 10 jours)
- Comparateur assurance voyage
- Filtres et tris fonctionnels

**Fichiers probables :**
- `single-comparison.php`
- `archive-comparison.php`
- `template-parts/comparison-table.php`
- CSS/JS pour les tableaux responsives

**Critères de validation :**
- Tableaux responsives (mobile friendly)
- Filtres opérationnels
- Liens affiliés dans chaque ligne
- Note moyenne calculée

**Branche :** `lot-7-comparateurs`
**Durée estimée :** 2 sessions

---

### LOT 8 — Formulaire itinéraire personnalisé

**Objectif :** Créer un quiz pour générer un itinéraire personnalisé.

**Livrables :**
- Formulaire multi-étapes (Fluent Forms)
- Questionnaire : budget, durée, style, centres d'intérêt
- Logique conditionnelle (questions adaptées selon réponses)
- Email automatique avec itinéraire
- Enregistrement des données en base (opt-in)

**Fichiers probables :**
- Configuration Fluent Forms
- `template-parts/trip-planner-form.php`
- `assets/js/trip-planner.js`

**Critères de validation :**
- Formulaire fonctionnel
- Logique conditionnelle correcte
- Email reçu avec le récapitulatif
- Données enregistrées (RGPD compliant)

**Branche :** `lot-8-formulaire-itineraire`
**Durée estimée :** 2 sessions

---

### LOT 9 — Optimisation de la vitesse

**Objectif :** Atteindre les Core Web Vitals et un temps de chargement < 2s.

**Livrables :**
- WP Rocket configuré (cache, minification, CDN)
- Images optimisées (WebP, lazy load, dimensions)
- Scripts différés et CSS critique
- Base de données optimisée
- CDN Cloudflare configuré
- Tests GTmetrix / PageSpeed Insights > 90/100

**Fichiers probables :**
- Configuration WP Rocket
- `assets/css/critical.css`
- Configuration Cloudflare

**Critères de validation :**
- PageSpeed Insights > 90/100 (mobile et desktop)
- GTmetrix : temps de chargement < 2s
- Core Web Vitals validés
- Aucune erreur de rendu

**Branche :** `lot-9-optimisation-vitesse`
**Durée estimée :** 1 session

---

### LOT 10 — Pré-lancement et mise en production

**Objectif :** Préparer le site pour le lancement public.

**Livrables :**
- SSL configuré et forcé
- Environnement de staging finalisé
- Tests de navigation complets (FR + EN)
- Corrections des bugs identifiés
- Sauvegarde complète
- Monitoring (GA4, Search Console, uptime)
- Plan de lancement (contenu, SEO, réseaux sociaux)

**Fichiers probables :**
- Check-list de pré-lancement
- Configuration monitoring

**Critères de validation :**
- Site accessible en HTTPS
- Pas de lien mort (vérifié avec broken link checker)
- PageSpeed > 90
- GA4 et Search Console connectés
- Plan de lancement validé

**Branche :** `lot-10-prelancement`
**Durée estimée :** 1 session

---

### Répartition par lots (résumé)

| Lot | Nom | Sessions | Dépend de |
|---|---|---|---|
| LOT 0 | Cahier des charges | 1 | — |
| LOT 1 | Installation WordPress | 2 | LOT 0 |
| LOT 2 | CPT affiliation | 2 | LOT 1 |
| LOT 3 | Design UI homepage | 2 | LOT 2 |
| LOT 4 | Pages destinations | 2 | LOT 2, LOT 3 |
| LOT 5 | Liens affiliés | 1 | LOT 2 |
| LOT 6 | SEO multilingue | 2 | LOT 1, LOT 4 |
| LOT 7 | Comparateurs | 2 | LOT 2, LOT 5 |
| LOT 8 | Formulaire itinéraire | 2 | LOT 2 |
| LOT 9 | Optimisation vitesse | 1 | LOT 3, LOT 6 |
| LOT 10 | Pré-lancement | 1 | LOT 4–9 |
| **Total** | | **18 sessions** | |

---
