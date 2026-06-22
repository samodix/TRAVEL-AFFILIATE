# LOT 1 — Installation WordPress + Structure

## Morocco Trip Finder — Base technique du projet

---

### Objectif

Préparer une base WordPress propre et organisée pour le projet Morocco Trip Finder, en mettant en place :

- La structure de fichiers du thème custom
- Le plugin métier scaffold
- Les templates de base
- Le design system initial (variables CSS, composants)
- La configuration de sécurité minimale
- Le fichier `.gitignore` adapté à WordPress

---

### Branche

`lot-1-installation-structure`

---

### Fichiers créés

#### Racine du projet

| Fichier | Description |
|---|---|
| `.gitignore` | Exclusion des fichiers sensibles, caches, IDE, OS |

#### Thème — `wp-content/themes/morocco-trip-finder/`

| Fichier | Description |
|---|---|
| `style.css` | En-tête du thème (déclaration WordPress) |
| `functions.php` | Point d'entrée, inclusion des modules `inc/` |
| `index.php` | Template fallback générique |
| `header.php` | En-tête du site (balises, navigation sticky) |
| `footer.php` | Pied de page (footer nav, copyright) |
| `front-page.php` | Page d'accueil temporaire (hero, destinations, expériences, pourquoi Maroc, CTA) |
| `page.php` | Template page standard |
| `single.php` | Template article standard |
| `archive.php` | Template d'archive avec grille |
| `404.php` | Page d'erreur 404 |
| `inc/setup.php` | Configuration du thème (supports, menus, textdomain) |
| `inc/enqueue.php` | Chargement des assets CSS/JS |
| `inc/helpers.php` | Fonctions utilitaires (placeholder images, sanitize, labels) |
| `inc/security.php` | Hardening sécurité (version, XML-RPC, type attributes) |
| `template-parts/hero.php` | Section hero réutilisable |
| `template-parts/cards.php` | Grille de cartes (destinations/exemples) |
| `template-parts/cta.php` | Section call-to-action |
| `assets/css/main.css` | Design system complet (variables, layout, composants responsive) |
| `assets/js/main.js` | Script JS minimal (smooth scroll, placeholder) |
| `assets/images/` | Dossier pour images statiques (vide) |

#### Plugin — `wp-content/plugins/mtaf-core/`

| Fichier | Description |
|---|---|
| `mtaf-core.php` | Point d'entrée du plugin, inclusion des modules |
| `README.md` | Documentation interne du plugin |
| `includes/post-types.php` | **Scaffold** — TODO pour LOT 2 |
| `includes/taxonomies.php` | **Scaffold** — TODO pour LOT 2 |
| `includes/acf-fields.php` | **Scaffold** — TODO pour LOT 2 |
| `includes/affiliate-links.php` | **Scaffold** — TODO pour LOT 5 |
| `includes/helpers.php` | Utilitaires (version, asset URL) |

#### Documentation

| Fichier | Description |
|---|---|
| `docs/09_LOT_1_INSTALLATION_STRUCTURE.md` | Ce fichier |

---

### Architecture créée

```
travel-affiliate/
├── .gitignore
├── README.md                            ← mis à jour
├── docs/
│   ├── ...                              ← documentation existante
│   └── 09_LOT_1_INSTALLATION_STRUCTURE.md
└── wp-content/
    ├── themes/
    │   └── morocco-trip-finder/
    │       ├── style.css
    │       ├── functions.php
    │       ├── index.php
    │       ├── header.php
    │       ├── footer.php
    │       ├── front-page.php
    │       ├── page.php
    │       ├── single.php
    │       ├── archive.php
    │       ├── 404.php
    │       ├── inc/
    │       │   ├── setup.php
    │       │   ├── enqueue.php
    │       │   ├── helpers.php
    │       │   └── security.php
    │       ├── template-parts/
    │       │   ├── hero.php
    │       │   ├── cards.php
    │       │   └── cta.php
    │       └── assets/
    │           ├── css/
    │           │   └── main.css
    │           ├── js/
    │           │   └── main.js
    │           └── images/
    └── plugins/
        └── mtaf-core/
            ├── mtaf-core.php
            ├── README.md
            └── includes/
                ├── helpers.php
                ├── post-types.php
                ├── taxonomies.php
                ├── acf-fields.php
                └── affiliate-links.php
```

---

### Décisions techniques

| Décision | Choix | Justification |
|---|---|---|
| Thème | Custom (pas enfant Astra) | Base maîtrisée, pas de dépendance lourde pour le MVP. Astra/Elementor pourront être ajoutés ultérieurement si nécessaire. |
| Versionnement CSS | `filemtime()` | Cache busting automatique sans plugin |
| Sticky header | Oui | Bonne pratique UX pour navigation toujours accessible |
| Palette | Bleu nuit, sable, terracotta | Couleurs évocatrices du Maroc (nuit étoilée, désert, argile) |
| Grille CSS | CSS Grid native | Pas de framework CSS, léger et moderne |
| Plugin métier | Custom `mtaf-core` | Sépare la logique métier du thème, facilite la maintenance et la portabilité |
| Fichiers scaffold | Commentaires TODO | Préserve la structure sans implémenter avant LOT 2 |

---

### Ce qui n'a volontairement PAS été fait

- **Installation de WordPress** — sera fait manuellement en local ou sur serveur
- **CPT complets** — réservé au LOT 2 (seuls les fichiers scaffold existent)
- **Taxonomies complètes** — réservé au LOT 2
- **ACF groups complets** — réservé au LOT 2 (nécessite ACF Pro)
- **Affiliation réelle** — réservé au LOT 5 (plugin Lasso)
- **WPML** — sera installé et configuré au LOT 6 (SEO multilingue)
- **Astra / Elementor Pro** — dépendances payantes non incluses dans ce lot
- **Pages de contenu réel** — les pages destinations et articles seront créés dans LOT 4
- **Système de tracking** — réservé au LOT 5

---

### Instructions d'installation locale

1. Installer WordPress localement (via Local, Laragon, XAMPP, ou Docker).
2. Copier le dossier `wp-content/themes/morocco-trip-finder/` dans `/wp-content/themes/` de l'installation WordPress.
3. Copier le dossier `wp-content/plugins/mtaf-core/` dans `/wp-content/plugins/` de l'installation WordPress.
4. Activer le thème **Morocco Trip Finder** depuis l'admin WordPress (Apparence > Thèmes).
5. Activer le plugin **Morocco Trip Affiliate Core** depuis l'admin WordPress (Extensions > Extensions installées).
6. Créer un menu principal et un menu footer dans Apparence > Menus.
7. Définir une page d'accueil statique dans Réglages > Lecture.

**Configuration requise :**
- PHP 8.1+
- WordPress 6.0+
- MySQL 8.x ou MariaDB 10.x

---

### Prochaines étapes (LOT 2)

Le LOT 2 implémentera :

1. Les 7 Custom Post Types dans `mtaf-core/includes/post-types.php`
2. Les 6 taxonomies dans `mtaf-core/includes/taxonomies.php`
3. Les groupes de champs ACF dans `mtaf-core/includes/acf-fields.php`
4. Les templates single et archive spécifiques pour chaque CPT
5. Les cartes dynamiques (remplacer le contenu statique actuel)

---
