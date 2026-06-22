# 05 — Stratégie d'affiliation (Affiliation Strategy)

## Morocco Trip Finder — Programmes, tracking et conformité

---

### 1. Catégories d'affiliation

| Catégorie | Partenaires | Commission estimée | Cookie | Priorité |
|---|---|---|---|---|
| **Hôtels / Riads** | Booking.com, Expedia, Hotels.com | 3–6 % | 30–90 jours | Haute |
| **Activités / Excursions** | Klook, GetYourGuide, Viator | 5–12 % | 30 jours | Haute |
| **Circuits organisés** | Morocco Travel, Serenity Morocco, opérateurs locaux | 10 % ou $100/booking | 30 jours | Haute |
| **Vols** | Skyscanner, Kayak, Aviasales | Jusqu'à 20 % / $2 par vol | 30 jours | Haute |
| **Location de voiture** | DiscoverCars, Rentalcars.com, SunnyCars | 6–12 % | 30 jours | Moyenne |
| **eSIM** | Airalo, Holafly | 15–25 % | 30 jours | Moyenne |
| **Assurance voyage** | HeyMondo, Chapka, ACS | 10–30 % | 30 jours | Moyenne |
| **Transferts aéroport** | Welcome Pickups, GetTransfer, KiwiTaxi | 5–10 % | 30 jours | Moyenne |
| **Expériences locales** | Cookly (cuisine), TripAdvisor Experiences | 5–10 % | 14–30 jours | Faible |

---

### 2. Partenaires détaillés

#### Booking.com
- **Programme :** Booking.com Affiliate Partner Program
- **Commission :** 4 % hébergement, 6 % location voiture, 2 €/vol
- **Cookie :** Session (28 jours si extension)
- **Contenu :** 28 millions d'annonces, 45 langues
- **Intégration :** Lasso → lien direct ou API Search Box
- **ID affilié :** À créer sur booking.com/affiliates

#### Skyscanner
- **Programme :** Skyscanner Partners
- **Commission :** Jusqu'à 20 % sur vols, hôtels, location
- **Cookie :** 30 jours
- **Intégration :** Widget search box sur les pages destinations et guides pays
- **Outil :** Skyscanner Travel API ou widget iframe

#### Klook
- **Programme :** Klook Affiliate Program
- **Commission :** 5–12 % selon catégorie
- **Cookie :** 30 jours
- **Contenu :** Activités Maroc disponibles (désert, hammam, cascades, cuisine)
- **Intégration :** Liens directs via Lasso

#### Morocco Travel
- **Programme :** Morocco Travel Affiliates
- **Commission :** $100 par réservation confirmée (fixe)
- **Cookie :** 30 jours
- **Type :** Circuits et excursions
- **Intégration :** Liens directs via Lasso

#### Serenity Morocco Tours
- **Programme :** Serenity Morocco Affiliates
- **Commission :** 10 % du montant total
- **Cookie :** 30 jours
- **Type :** Circuits luxe, valeur moyenne $2 500+
- **Intégration :** Liens directs via Lasso

#### DiscoverCars
- **Programme :** DiscoverCars Affiliate Program
- **Commission :** 10–15 %
- **Cookie :** 30 jours
- **Intégration :** Liens + widget recherche

#### Airalo
- **Programme :** Airalo Affiliate Program
- **Commission :** 15–25 %
- **Cookie :** 30 jours
- **Intégration :** Liens directs vers eSIM Maroc

#### HeyMondo
- **Programme :** HeyMondo Affiliate Program
- **Commission :** 10–30 %
- **Cookie :** 30 jours
- **Type :** Assurance voyage
- **Intégration :** Liens directs

---

### 3. Logique de tracking

#### Solution de gestion : Lasso

Lasso est le standard pour les sites d'affiliation WordPress. Il offre :

- **Cloaking** : transformation des URLs longues en `votresite.com/go/offre-name`
- **Organisation** : catégories d'offres, notes, comparaisons
- **Affichage** : cartes, tableaux, boutons CTA, display links
- **Tracking** : clics intégrés (ou export vers GA4)

#### Workflow de création d'un lien affilié

1. Créer l'offre dans Lasso (nom, URL affiliée brute, commission, partenaire)
2. Lasso génère l'URL cloaked : `votresite.com/go/riad-el-fenn-booking`
3. Insérer le lien dans l'article via le shortcode Lasso ou le bouton Gutenberg
4. Ajouter la mention de transparence automatique (option Lasso)

#### Suivi des performances

- GA4 : suivi des clics sortants (event `click_affiliate`)
- Lasso Analytics : clics, impressions, revenus estimés
- Tableau de bord : MonsterInsights + rapports Lasso
- UTM automatiques : ajoutés par Lasso à chaque lien

---

### 4. Tableaux comparatifs

Les tableaux comparatifs sont le format le plus convertissant pour l'affiliation.

**Structure type :**

| Offre | Note | Prix | Caractéristiques | Réserver |
|---|---|---|---|---|
| Riad El Fenn | 9.5/10 | 150–300 €/nuit | Piscine, spa, centre | [Voir offre →] |
| Riad Le Jardin | 8.8/10 | 80–150 €/nuit | Jardin, rooftop, médina | [Voir offre →] |

- Le bouton « Voir offre » pointe vers le lien cloaked Lasso
- Les notes sont issues des avis voyageurs (Booking, TripAdvisor)
- Le prix est indicatif et mis à jour périodiquement

---

### 5. Mentions légales et transparence

#### Mention obligatoire (début d'article)

> **Transparence** : Certains liens sur cette page sont des liens d'affiliation. Si vous réservez via ces liens, nous touchons une commission sans frais supplémentaires pour vous. Cela nous permet de continuer à produire du contenu de qualité. Merci pour votre soutien.

#### Mention sur chaque lien (Lasso l'ajoute automatiquement)

> *Lien affilié*

#### Pages légales dédiées

- **Page « Affiliation »** : explication du principe, liste des partenaires, politique de transparence
- **Mentions légales** : conformité RGPD, hébergeur, éditeur
- **Politique de confidentialité** : cookies, données collectées, droits utilisateur

#### Conformité par pays

| Pays | Règle | Application |
|---|---|---|
| France (RGPD) | Information + consentement cookies | Bannière Complianz |
| UK (UK GDPR) | Information + consentement | Même règle que RGPD |
| USA (FTC) | Disclosure claire et visible | Mention début article + chaque lien |
| Allemagne (TMG) | Kennzeichnungspflicht | Mention « Werbelink » ou « Affiliate-Link » |
| Espagne (LSSI) | Información clara | Misma que RGPD |

---

### 6. Règles de transparence

1. **Ne jamais recommander un produit qu'on n'a pas testé ou vérifié**
2. **Toujours signaler un lien affilié** (texte discret mais visible)
3. **Ne pas manipuler les notes** pour favoriser une commission plus élevée
4. **Comparer objectivement** plusieurs offres, pas seulement celle qui paye le plus
5. **Mettre à jour les prix et disponibilités** régulièrement
6. **Ne pas cacher les frais ou mauvaises notes** d'un partenaire

---

### 7. Estimation des revenus

| Source | Trafic mensuel estimé (12 mois) | Taux de clic | Commission moyenne | Revenu estimé |
|---|---|---|---|---|
| Hébergements | 20 000 visites | 5 % | 5 €/réservation | 5 000 € |
| Vols | 10 000 visites | 4 % | 2 €/vol | 800 € |
| Activités | 8 000 visites | 6 % | 3 €/réservation | 1 440 € |
| Circuits | 5 000 visites | 3 % | 50 €/réservation | 7 500 € |
| Location voiture | 3 000 visites | 4 % | 8 €/réservation | 960 € |
| eSIM | 3 000 visites | 5 % | 2 €/vente | 300 € |
| Assurance | 2 000 visites | 3 % | 10 €/vente | 600 € |
| **Total** | **51 000 visites** | — | — | **~16 600 €/mois** |

*Estimation conservative à 12 mois, basée sur 50 000 visites/mois et les taux de conversion standards du secteur.*

---
