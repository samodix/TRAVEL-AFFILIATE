# ATLAS NOMAD — Morocco Trip Finder

[![Statut](https://img.shields.io/badge/statut-en%20d%C3%A9veloppement-blue)]()
[![Lot](https://img.shields.io/badge/lot-2.6-google%20cloud%20staging-green)]()

> **Marque publique :** ATLAS NOMAD — *Voyages immersifs au Maroc, entre désert, culture et élégance.*

**ATLAS NOMAD** (projet interne : TRAVEL-AFFILIATE) est une plateforme web WordPress dédiée à l'affiliation touristique pour le Maroc. Le site aide les voyageurs internationaux à organiser leur séjour (hébergements, activités, circuits, transferts, location de voiture, eSIM, assurance) en comparant les meilleures offres via des liens affiliés.

## Marchés cibles

- France
- Royaume-Uni
- États-Unis
- Allemagne
- Espagne

## Langues

Français · Anglais · Allemand · Espagnol

## Documentation

Toute la documentation du projet se trouve dans le dossier [`/docs`](docs/) :

| Fichier | Description |
|---|---|
| [00_PROJECT_BRIEF.md](docs/00_PROJECT_BRIEF.md) | Résumé exécutif et vision |
| [01_CAHIER_DES_CHARGES.md](docs/01_CAHIER_DES_CHARGES.md) | Cahier des charges complet |
| [02_FUNCTIONAL_SCOPE.md](docs/02_FUNCTIONAL_SCOPE.md) | Périmètre fonctionnel détaillé |
| [03_WORDPRESS_ARCHITECTURE.md](docs/03_WORDPRESS_ARCHITECTURE.md) | Architecture technique WordPress |
| [04_CONTENT_STRATEGY.md](docs/04_CONTENT_STRATEGY.md) | Stratégie de contenu par marché |
| [05_AFFILIATION_STRATEGY.md](docs/05_AFFILIATION_STRATEGY.md) | Stratégie d'affiliation et tracking |
| [06_SEO_MULTILINGUAL_STRATEGY.md](docs/06_SEO_MULTILINGUAL_STRATEGY.md) | SEO et stratégie multilingue |
| [07_ROADMAP_LOTS.md](docs/07_ROADMAP_LOTS.md) | Roadmap et lots de développement |
| [08_AI_WORKFLOW.md](docs/08_AI_WORKFLOW.md) | Workflow IA et règles de collaboration |
| [09_LOT_1_INSTALLATION_STRUCTURE.md](docs/09_LOT_1_INSTALLATION_STRUCTURE.md) | Installation WordPress et structure de base |
| [10_LOT_2_CPT_AFFILIATION.md](docs/10_LOT_2_CPT_AFFILIATION.md) | CPT, taxonomies, ACF, templates et affiliation |
| [11_LOCAL_WORDPRESS_SETUP.md](docs/11_LOCAL_WORDPRESS_SETUP.md) | Installation WordPress locale |
| [12_BRAND_GUIDELINES_ATLAS_NOMAD.md](docs/12_BRAND_GUIDELINES_ATLAS_NOMAD.md) | Charte graphique ATLAS NOMAD |
| [13_GOOGLE_CLOUD_STAGING_DEPLOYMENT.md](docs/13_GOOGLE_CLOUD_STAGING_DEPLOYMENT.md) | Déploiement staging Google Cloud |

## Lots de développement

Le projet est découpé en 10 lots numérotés de LOT 0 (documentation) à LOT 10 (pré-lancement).  
Chaque lot correspond à une branche Git dédiée nommée `lot-N-nom-du-lot`.

Voir la [roadmap complète](docs/07_ROADMAP_LOTS.md) pour le détail.

---

## Environnement staging

Un environnement de préproduction est prévu sur **Google Cloud Compute Engine** (VM e2-small, Ubuntu, Apache, PHP 8.1+, MariaDB).  
Voir le guide de déploiement : [docs/13_GOOGLE_CLOUD_STAGING_DEPLOYMENT.md](docs/13_GOOGLE_CLOUD_STAGING_DEPLOYMENT.md)

---

*Documentation générée dans le cadre du projet TRAVEL-AFFILIATE — Morocco Trip Finder.*
