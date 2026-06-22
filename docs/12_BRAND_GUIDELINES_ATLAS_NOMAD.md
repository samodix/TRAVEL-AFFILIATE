# Charte Graphique — ATLAS NOMAD

> **Marque publique :** ATLAS NOMAD
> **Slogan :** *Voyages immersifs au Maroc, entre désert, culture et élégance.*
> **Projet interne :** TRAVEL-AFFILIATE / Morocco Trip Finder

---

## Positionnement

| Axe | Valeur |
|---|---|
| Type d'offre | Voyage premium et immersif |
| Thèmes clés | Désert, culture, hospitalité, aventure |
| Cible | Voyageurs francophones et internationaux |
| Promesse | Authenticité maîtrisée, élégance, découverte |
| Ton | Chaleureux, inspirant, premium, jamais trop formel |

---

## Logo (concept)

- Éléments graphiques : soleil, dunes, symbole marocain (étoile ou motif géométrique)
- Couleurs dominantes : Sable désert (#C96E30) et Ivoire (#F7F2EA)
- Typographie titre : Cinzel (serif élégant)
- Format principal : SVG (à créer dans LOT 3)

---

## Palette de couleurs

| Rôle | Nom | Code Hex | Usage |
|---|---|---|---|
| **Primaire** | Sable désert | `#C96E30` | Boutons CTA, liens, accents forts |
| **Secondaire** | Bleu oasis | `#2E8C99` | Header, footer, éléments interactifs |
| **Accent** | Terracotta | `#D9B38C` | Badges, bordures, éléments décoratifs |
| **Nature** | Vert palmier | `#4F6B4A` | Témoignages, validations, nature |
| **Fond** | Ivoire | `#F7F2EA` | Arrière-plan principal |
| **Texte** | Charbon | `#1F2937` | Corps de texte, titres |

### Correspondance avec les variables CSS

```css
--mtaf-color-sable:       #C96E30;
--mtaf-color-terracotta:  #D9B38C;
--mtaf-color-oasis:       #2E8C99;
--mtaf-color-palm:        #4F6B4A;
--mtaf-color-ivory:       #F7F2EA;
--mtaf-color-charcoal:    #1F2937;

--mtaf-color-primary:     #C96E30;   /* Sable désert */
--mtaf-color-secondary:   #2E8C99;   /* Bleu oasis */
--mtaf-color-accent:      #D9B38C;   /* Terracotta */
--mtaf-color-background:  #F7F2EA;   /* Ivoire */
--mtaf-color-text:        #1F2937;   /* Charbon */
```

---

## Typographies

| Usage | Police | Fallback | Poids |
|---|---|---|---|
| Titres (h1-h4) | `Cinzel`, `Cinzel Sans` | Georgia, serif | 600-700 |
| Corps de texte | `Montserrat` | Arial, sans-serif | 300-500 |
| Navigation | `Montserrat` | Arial, sans-serif | 500 |
| Boutons CTA | `Montserrat` | Arial, sans-serif | 600 |

```css
--mtaf-font-heading: "Cinzel", "Cinzel Sans", Georgia, serif;
--mtaf-font-body:   "Montserrat", Arial, sans-serif;
```

---

## Univers visuel

Les visuels doivent évoquer :

1. **Désert & horizons** — dunes, couchers de soleil, oasis, ciel infini
2. **Aventure & nature** — randonnées, vallées, montagnes, gorges
3. **Culture & patrimoine** — médinas, mosquées, riads, souks
4. **Couleurs & lieux** — la ville rouge, la ville bleue, la ville blanche
5. **Artisanat & savoir-faire** — tapis, poterie, cuir, zellige
6. **Élégance & hospitalité** — riads de charme, thé à la menthe, hammams

---

## Ton de marque

| Caractéristique | Description |
|---|---|
| **Authentique** | Pas de promesses vides, ancré dans la réalité marocaine |
| **Chaleureux** | Hospitalité marocaine, accueil, thé à la menthe |
| **Premium** | Qualité avant quantité, sélection rigoureuse |
| **Aventure maîtrisée** | Dépaysement sans risque, conseils d'expert |
| **Immersif** | Le voyageur vit le Maroc, il ne le visite pas |

### Exemples de phrases

- « Explorez le Maroc autrement. Entre dunes et médinas, chaque instant est une découverte. »
- « L'élégance du désert, l'authenticité d'un riad, la chaleur d'un thé à la menthe. »
- « Votre voyage immersif commence ici. »

---

## Règles UI

| Élément | Règle |
|---|---|
| Boutons CTA | Fond `#C96E30`, texte blanc, coins arrondis (8px), hover plus foncé |
| Fonds de section | `#F7F2EA` (ivoire) ou blanc, jamais de fonds criards |
| Texte | `#1F2937` (charbon), jamais noir pur `#000` |
| Badges | Arrondis (999px), fond `#D9B38C` ou `#F7F2EA` |
| Cartes | Fond blanc, ombre légère, photo immersive en haut, hover lift |
| Header | Sticky, fond `#2E8C99` (oasis) ou `#1F2937` (charbon) |
| Liens | `#C96E30` au hover, soulignés ou non selon contexte |
| Mobile-first | Toutes les maquettes commencent par mobile (375px) |

---

## Référence visuelle source

Un fichier source graphique est présent à la racine du projet :
- `55d3906f-5bc6-4a30-ab75-20daadc4df2d.png`
- Contient une planche graphique (logo, couleurs, univers visuel) pour la marque ATLAS NOMAD.
- Ce fichier est versionné dans le dépôt et sert de référence pour les décisions de design.
- **Recommandation :** le déplacer vers `docs/assets/atlas-nomad-brand-board.png` dans un prochain lot de refactoring.

## Évolution

Cette charte est un document vivant. Elle sera enrichie dans LOT 3 (design final de la homepage) avec :

- Maquettes Figma / Adobe XD
- Variations du logo
- Bibliothèque de composants UI
- États de hover, focus, active
- Breakpoints responsive détaillés
- Guide photo (type d'images, tons, retouches)
