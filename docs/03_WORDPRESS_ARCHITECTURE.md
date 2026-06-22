# 03 — Architecture WordPress

## Morocco Trip Finder — Stack technique et organisation

---

### 1. Thème

**Parent :** Astra (thème officiel, léger ~50 Ko, compatible Elementor)  
**Enfant :** `morocco-trip-finder` (thème enfant personnalisé)

**Arborescence du thème enfant :**

```
/wp-content/themes/morocco-trip-finder/
├── style.css              # En-tête du thème enfant + styles
├── functions.php          # Déclarations CPT, taxonomies, scripts
├── template-parts/
│   ├── hero.php           # Section hero homepage
│   ├── destination-card.php
│   ├── activity-card.php
│   ├── comparison-table.php
│   └── affiliate-cta.php  # Bouton CTA lien affilié
├── single-destination.php # Template single CPT destination
├── single-activity.php    # Template single CPT activity
├── single-tour.php        # Template single CPT tour
├── single-hotel_partner.php
├── single-comparison.php
├── archive-destination.php
├── archive-activity.php
├── 404.php
└── assets/
    ├── css/
    │   └── custom.css     # Surcharges Astra
    ├── js/
    │   └── custom.js      # Scripts personnalisés
    └── img/               # Images statiques (logo, favicon, etc.)
```

---

### 2. Plugins recommandés

#### Obligatoires

| Plugin | Version | Utilité |
|---|---|---|
| **Astra Pro** | Dernière | Fonctionnalités avancées Astra |
| **Elementor Pro** | Dernière | Page builder, landing pages |
| **WPML** | Dernière | Multilingue + hreflang SEO |
| **WPML String Translation** | Bundle WPML | Traduction chaînes thème/plugins |
| **Advanced Custom Fields (ACF) Pro** | Dernière | Champs personnalisés pour CPT |
| **Rank Math PRO** | Dernière | SEO, schema, sitemaps |
| **Lasso** | Dernière | Gestion et cloaking liens affiliés |
| **WP Rocket** | Dernière | Cache, minification, CDN |
| **Wordfence Security** | Dernière | Pare-feu, scan sécurité |
| **Complianz** | Dernière | Bannière cookies RGPD |
| **MonsterInsights Pro** | Dernière | Google Analytics 4 |
| **Flying Images** | Dernière | Optimisation images (WebP, lazy load) |
| **Fluent Forms Pro** | Dernière | Formulaires (contact, quiz voyage) |

#### Recommandés

| Plugin | Utilité |
|---|---|
| **Redirection** | Gestion des redirections SEO |
| **UpdraftPlus** | Sauvegardes automatiques |
| **Loco Translate** | Traduction des fichiers du thème |
| **WP Travel Engine** | Gestion des circuits (si réservation directe intégrée) |
| **FluentCRM** | Email marketing (phase 2) |
| **ReviewX** | Avis utilisateurs (phase 2) |

---

### 3. Custom Post Types (CPT)

#### CPT `destination`
- **Slug :** `destination`
- **URL :** `/{lang}/destinations/{slug}/`
- **Supports :** titre, éditeur, extrait, image mise en avant, revisions
- **ACF fields :**
  - `region` (taxonomie) — région marocaine
  - `main_city` (taxonomie city)
  - `best_time_to_visit` (texte) — meilleure période
  - `how_to_get_there` (WYSIWYG) — comment s'y rendre
  - `budget_estimate` (texte) — budget estimé
  - `gallery` (galerie) — photos
  - `map_embed` (texte) — embed Google Maps
  - `highlights` (repeater) — points d'intérêt

#### CPT `activity`
- **Slug :** `activity`
- **URL :** `/{lang}/activites/{slug}/`
- **ACF fields :**
  - `city` (taxonomie city)
  - `activity_type` (taxonomie travel_style)
  - `duration_hours` (nombre)
  - `price_range` (texte)
  - `difficulty` (select : facile, modéré, difficile)
  - `affiliate_link_kook` (url) — lien Klook
  - `affiliate_link_viator` (url) — lien Viator
  - `affiliate_link_getyourguide` (url) — lien GetYourGuide
  - `rating` (nombre) — note /5
  - `highlights` (WYSIWYG)

#### CPT `tour`
- **Slug :** `tour`
- **URL :** `/{lang}/circuits/{slug}/`
- **ACF fields :**
  - `duration_days` (nombre)
  - `cities` (taxonomie city, multiple)
  - `itinerary` (repeater : jour, titre, description)
  - `included` (WYSIWYG) — inclus
  - `not_included` (WYSIWYG) — non inclus
  - `price_per_person` (texte)
  - `affiliate_link` (url)
  - `partner_name` (texte) — nom de l'opérateur
  - `rating` (nombre)

#### CPT `hotel_partner`
- **Slug :** `hotel`
- **URL :** `/{lang}/hebergements/{slug}/`
- **ACF fields :**
  - `city` (taxonomie city)
  - `hotel_type` (select : riad, hôtel, villa, auberge)
  - `stars` (nombre) — nombre d'étoiles
  - `price_range` (texte)
  - `affiliate_link_booking` (url)
  - `affiliate_link_expedia` (url)
  - `rating` (nombre)
  - `amenities` (checkbox list) — équipements
  - `highlights` (WYSIWYG)

#### CPT `travel_guide`
- **Slug :** `guide`
- **URL :** `/{lang}/guides/{slug}/`
- **ACF fields :**
  - `country_target` (taxonomie country_target)
  - `guide_type` (select : pratique, culturel, budget, transport)
  - `related_destination` (relation CPT destination)

#### CPT `comparison`
- **Slug :** `comparaison`
- **URL :** `/{lang}/comparatifs/{slug}/`
- **ACF fields :**
  - `comparison_type` (select : hôtel, activité, circuit, assurance, eSIM)
  - `items` (repeater : nom, description, prix, note, lien affilié, image)

#### CPT `affiliate_offer`
- **Slug :** `offre`
- **URL :** `/{lang}/offres/{slug}/`
- **ACF fields :**
  - `offer_type` (select : hébergement, activité, circuit, transport, eSIM, assurance)
  - `partner` (texte)
  - `commission_rate` (texte)
  - `affiliate_link` (url)
  - `promo_code` (texte)
  - `expiry_date` (date)

---

### 4. Taxonomies

| Taxonomie | Type | Associée à | Description |
|---|---|---|---|
| `country_target` | hiérarchique | travel_guide | Pays de provenance du touriste |
| `city` | hiérarchique | destination, activity, tour, hotel_partner | Ville marocaine |
| `travel_style` | non hiérarchique | destination, activity, tour | Style : aventure, luxe, famille, culture |
| `budget_level` | non hiérarchique | hotel_partner, activity, tour | Budget : économique, moyen, premium, luxe |
| `duration` | non hiérarchique | tour, activity | Durée : 1/2 journée, 1 jour, 2-3 jours, etc. |
| `season` | non hiérarchique | destination, activity, tour | Haute saison, moyenne, basse |

---

### 5. Structure URL

```
/                                          → Homepage (redirection vers langue)
/fr/                                       → Homepage FR
/fr/destinations/                          → Archive destinations FR
/fr/destinations/marrakech/                → Single destination Marrakech
/fr/activites/                             → Archive activités
/fr/activites/excursion-desert-3-jours/    → Single activité
/fr/hebergements/                          → Archive hébergements
/fr/hebergements/riad-el-fenn/             → Single hôtel
/fr/circuits/                              → Archive circuits
/fr/circuits/marrakech-desert-7-jours/     → Single circuit
/fr/comparatifs/                           → Archive comparatifs
/fr/guides/                                → Archive guides
/fr/guides/voyage-maroc-depuis-france/     → Single guide
/fr/blog/                                  → Blog
/en/                                       → Homepage EN
/de/                                       → Homepage DE
/es/                                       → Homepage ES
```

---

### 6. Organisation des fichiers WordPress

```
/
├── wp-content/
│   ├── themes/
│   │   └── morocco-trip-finder/           # Thème enfant
│   ├── plugins/
│   │   ├── astra-addon/                   # Astra Pro
│   │   ├── elementor-pro/
│   │   ├── sitepress-multilingual-cms/    # WPML
│   │   ├── advanced-custom-fields-pro/    # ACF
│   │   ├── seo-by-rank-math-pro/
│   │   ├── lasso/
│   │   ├── wp-rocket/
│   │   ├── wordfence/
│   │   ├── complianz-gdpr/
│   │   ├── google-analytics-for-wordpress/ # MonsterInsights
│   │   └── fluentform/
│   ├── uploads/
│   │   ├── 2026/                          # Médias par année
│   │   └── wpml/                          # Traductions WPML
│   └── languages/                         # Fichiers .mo / .po
├── wp-config.php                          # Config avec préfixe table personnalisé
└── .htaccess                              # Règles de réécriture + sécurité
```

---

### 7. Sécurité de base

- Préfixe de table WordPress personnalisé (ex : `mtf_`)
- Désactivation du XML-RPC (sauf si nécessaire)
- Désactivation de l'édition de fichiers dans l'admin
- Limitation des tentatives de connexion (Wordfence)
- Authentification à deux facteurs pour les admins (Wordfence)
- SSL strict (redirection HTTP → HTTPS)
- Headers de sécurité (X-Frame-Options, X-Content-Type-Options, HSTS)
- Sauvegardes automatiques quotidiennes (UpdraftPlus → cloud)
- Mises à jour automatiques des plugins mineurs

---
