# 06 — Stratégie SEO et multilingue

## Morocco Trip Finder — Référencement et internationalisation

---

### 1. Structure multilingue recommandée

**Choix : sous-dossiers (subdirectories)**

```
/                         → Redirection vers langue détectée ou page de sélection
/fr/                      → Français (langue par défaut)
/en/                      → Anglais
/de/                      → Allemand
/es/                      → Espagnol
```

**Justification :**
- Les sous-dossiers sont recommandés par Google pour le SEO multilingue
- Ils concentrent l'autorité de domaine sur un seul nom de domaine
- Plus simples à configurer avec WPML que les sous-domaines
- Pas de coût supplémentaire de certificat SSL

**Configuration WPML :**
- Différents slugs par langue : `/fr/`, `/en/`, `/de/`, `/es/`
- Traductions synchronisées : médias, taxonomies, menus
- Mode de traduction : manuel (pas de traduction automatique)
- URL format : `{lang}/{cpt}/{slug}/`

---

### 2. Balises hreflang

WPML génère automatiquement les balises hreflang pour chaque page traduite.

**Exemple pour une page destination Marrakech :**

```html
<link rel="alternate" hreflang="fr" href="https://moroccotripfinder.com/fr/destinations/marrakech/" />
<link rel="alternate" hreflang="en" href="https://moroccotripfinder.com/en/destinations/marrakech/" />
<link rel="alternate" hreflang="de" href="https://moroccotripfinder.com/de/destinations/marrakech/" />
<link rel="alternate" hreflang="es" href="https://moroccotripfinder.com/es/destinations/marrakech/" />
<link rel="alternate" hreflang="x-default" href="https://moroccotripfinder.com/fr/destinations/marrakech/" />
```

- `x-default` pointe vers la version française (langue par défaut)
- Sitemap XML multilingue : WPML génère un sitemap avec les annotations hreflang

---

### 3. Schema.org (données structurées)

Implémenté via Rank Math PRO (JSON-LD) :

| Type Schema | Pages concernées | Données |
|---|---|---|
| `Article` | Blog, guides | Titre, auteur, date, image |
| `Product` | Comparatifs, offres | Nom, prix, note, disponibilité |
| `FAQPage` | Articles avec FAQ | Questions/réponses |
| `BreadcrumbList` | Toutes les pages | Fil d'Ariane |
| `LocalBusiness` | Pages destination | Nom, ville, région, note |
| `ItemList` | Top listes | Liste ordonnée d'éléments |
| `TouristDestination` | Pages destination | Destination touristique |
| `TouristAttraction` | Pages activité | Activité, lieu, description |
| `Organization` | Site entier | Nom, logo, contact |

---

### 4. Maillage interne

**Stratégie : silos thématiques avec liens en étoile.**

```
Homepage
├── Destinations (pilier)
│   ├── Marrakech (cluster)
│   │   ├── Hébergements Marrakech
│   │   ├── Activités Marrakech
│   │   ├── Circuits depuis Marrakech
│   │   └── Budget Marrakech
│   ├── Fès (cluster)
│   └── Chefchaouen (cluster)
├── Hébergements (pilier)
│   ├── Top 10 Riads Marrakech
│   ├── Meilleurs hôtels Fès
│   └── Guide choix riad vs hôtel
├── Activités (pilier)
│   ├── Excursion désert
│   ├── Hammam Marrakech
│   └── Surf Taghazout
└── Guides par pays (pilier)
    ├── Depuis la France
    ├── From the UK
    └── Desde España
```

**Règles de maillage :**

- Chaque article contient au moins 3 liens internes
- Les pages piliers (guides destinations) lient vers les pages satellites
- Les pages satellites lient vers la page pilier (lien retour)
- Les articles de blog lient vers les pages commerciales
- Liens contextuels (dans le corps du texte), pas seulement en fin d'article

---

### 5. Pages piliers

Les pages piliers sont les pages les plus importantes du site. Elles doivent :
- Couvrir un sujet de manière exhaustive
- Être le point d'entrée principal pour un cluster thématique
- Lier vers toutes les pages satellites du cluster
- Avoir un contenu long (2000–4000 mots)
- Être optimisées pour les featured snippets

**Pages piliers prévues :**

| Pilier | Sujet | Langues |
|---|---|---|
| Guide Marrakech | Destination complète | FR, EN, DE, ES |
| Guide Fès | Destination complète | FR, EN, DE, ES |
| Guide Chefchaouen | Destination complète | FR, EN, DE, ES |
| Guide hébergements Maroc | Types, budget, conseils | FR, EN |
| Guide activités Maroc | Que faire au Maroc | FR, EN |
| Voyage Maroc depuis la France | Spécifique FR | FR |
| Morocco Travel Guide | Spécifique EN | EN |
| Marokko Reiseführer | Spécifique DE | DE |
| Viaje a Marruecos | Spécifique ES | ES |

---

### 6. Stratégie blog

**Objectif :** Générer du trafic informationnel pour alimenter les pages commerciales via le maillage interne.

**Catégories de blog :**

- Guides pratiques (budget, climat, transport, formalités)
- Comparatifs (hébergements, activités, assurances)
- Retours d'expérience (récits de voyage)
- Actualités (nouvelles lignes aériennes, événements, Coupe du Monde 2030)
- Conseils par type de voyageur (solo, couple, famille, luxe, backpacker)

**Calendrier de publication :**

| Période | Articles/semaine | Répartition |
|---|---|---|
| Mois 1-3 | 4-5 | 60 % FR, 25 % EN, 10 % DE, 5 % ES |
| Mois 4-6 | 3-4 | 40 % FR, 30 % EN, 15 % DE, 15 % ES |
| Mois 7-12 | 2-3 | 30 % FR, 30 % EN, 20 % DE, 20 % ES |

---

### 7. Stratégie de backlinks

**Objectif :** 30–50 backlinks de qualité à 12 mois.

**Sources de backlinks :**

1. **Annuaires touristiques** : Lonely Planet, Rough Guides, TripAdvisor (pages partenaires)
2. **Blogs de voyage** : guest posts sur des blogs de voyage francophones et anglophones
3. **ONMT** : Office National Marocain du Tourisme — partenariat possible
4. **Partenaires locaux** : les opérateurs marocains (riads, agences) peuvent linker vers nos guides
5. **Médias** : articles invités sur des sites d'actualité touristique (Tourism News, le360, Médias24)
6. **Réseaux sociaux** : Pinterest (trafic visuel important pour le voyage), Instagram, YouTube

**Ne pas faire :**
- Achat de backlinks
- Commentaires spams
- Annuaires de faible qualité

---

### 8. Éviter le contenu dupliqué

WPML + règles éditoriales :

- **Traductions uniques** : chaque langue doit avoir un texte rédigé spécifiquement (pas de DeepL pur)
- **Balises canoniques** : chaque page a sa balise canonique pointant vers elle-même
- **Hreflang** : Google comprend que les traductions ne sont pas du duplicate content
- **Slugs différents** : les URLs sont traduites, pas de répétition

---

### 9. Core Web Vitals (cibles)

| Métrique | Cible | Action |
|---|---|---|
| LCP (Largest Contentful Paint) | < 2,5 s | WP Rocket + CDN + images optimisées |
| FID (First Input Delay) | < 100 ms | Thème léger + scripts différés |
| CLS (Cumulative Layout Shift) | < 0,1 | Dimensions fixes images, polices système |
| TTFB (Time to First Byte) | < 500 ms | Hébergement rapide + cache serveur |

---
