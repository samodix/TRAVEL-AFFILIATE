# 01 — Cahier des charges

## Morocco Trip Finder — Plateforme d'affiliation touristique Maroc

---

### 1. Présentation générale

**Nom du projet :** Morocco Trip Finder  
**Type :** Site web d'affiliation touristique  
**CMS :** WordPress  
**Hébergement cible :** Serveur mutualisé ou cloud (SiteGround / Kinsta / WP Engine)  
**Statut :** En phase de conception (LOT 0)

Le site permet aux voyageurs internationaux de préparer leur voyage au Maroc (hébergements, activités, circuits, transport, eSIM, assurance) et de réserver via des liens d'affiliation.

---

### 2. Objectifs du site

#### Objectifs business

1. Générer des revenus via commissions d'affiliation (hébergement, activités, vols, etc.)
2. Atteindre 50 000 visiteurs mensuels à 12 mois
3. Convertir 3 à 5 % du trafic en clics affiliés
4. Déployer le site en 4 langues à 12 mois

#### Objectifs utilisateur

1. Trouver rapidement les meilleures offres d'hébergement, activités et circuits au Maroc
2. Comparer les options avec des tableaux objectifs
3. Planifier un itinéraire complet sans naviguer sur 10 sites différents
4. Réserver en toute confiance via des partenaires de confiance

#### Objectifs SEO

1. Atteindre la première page Google pour 50 mots-clés cibles à 12 mois
2. Couvrir les intentions informationnelle, commerciale et transactionnelle
3. Obtenir la certification Core Web Vitals
4. Bâtir une autorité thématique sur le tourisme au Maroc

---

### 3. Cibles utilisateurs

#### Persona 1 — Léa (France, 32 ans)

- **Profil :** Cadre en entreprise, part en couple, budget 800–1500 €
- **Besoins :** Trouver un riad charmant pas cher, réserver une excursion dans le désert, conseils restaurants
- **Comportement :** Compare sur 3-4 sites avant de réserver, lit les avis
- **Langue :** Français

#### Persona 2 — James (UK, 45 ans)

- **Profil :** Touriste en winter sun, voyage seul, budget moyen+
- **Besoins :** Vol direct UK → Marrakech, surf à Taghazout, riad avec piscine
- **Comportement :** Réserve vite, recherche pratique (transfert aéroport, WiFi)
- **Langue :** Anglais

#### Persona 3 — Sarah & Mike (USA, 38-40 ans)

- **Profil :** Couple américain, voyage 2 semaines, budget élevé (3000-5000 $)
- **Besoins :** Circuit privé Marrakech → Désert → Fès → Chefchaouen, guide anglophone, assurance voyage
- **Comportement :** Planifie des mois à l'avance, recherche authenticité et sécurité
- **Langue :** Anglais

#### Persona 4 — Hans (Allemagne, 55 ans)

- **Profil :** Retraité actif, voyage en couple, randonneur
- **Besoins :** Trek dans l'Atlas, location de voiture, hébergements confortables, itinéraire nature
- **Comportement :** Préparation minutieuse, lit des guides papier + web
- **Langue :** Allemand

---

### 4. Besoins utilisateurs

| Besoin | Solution proposée |
|---|---|
| Trouver un hébergement | Pages destinations + comparateur hébergements avec liens Booking.com |
| Réserver une activité | Pages activités avec liens Klook / GetYourGuide |
| Planifier un itinéraire | Guides itinérance + formulaire personnalisé (phase 2) |
| Comparer les offres | Tableaux comparatifs avec notes, prix, caractéristiques |
| Réserver un vol | Widget Skyscanner intégré |
| Louer une voiture | Pages transport + liens DiscoverCars |
| Acheter une eSIM | Pages conseils + liens Airalo / Holafly |
| Souscrire une assurance | Pages conseils + liens HeyMondo / Chapka |
| Avoir des conseils pratiques | Guides par thème (budget, sécurité, climat, transport) |

---

### 5. Fonctionnalités principales

| Fonctionnalité | Priorité MVP |
|---|---|
| Homepage multilingue | Haute |
| Pages destinations (3 minimum) | Haute |
| Guides hébergements avec liens affiliés | Haute |
| Pages activités avec liens affiliés | Haute |
| Blog SEO | Haute |
| Mentions légales et transparence affiliation | Haute |
| Tracking (GA4 + MonsterInsights) | Haute |
| Pages comparateurs | Moyenne |
| Guides par pays d'origine (FR, UK, US, DE, ES) | Moyenne |
| Widget Skyscanner | Moyenne |
| Formulaire itinéraire personnalisé | Faible (phase 2) |
| Programme affilié propriétaire | Faible (phase 2) |
| Avis utilisateurs | Faible (phase 2) |

---

### 6. Contraintes techniques

- **CMS :** WordPress 6.x dernière version stable
- **PHP :** 8.1 ou supérieur
- **Base de données :** MySQL 8.x ou MariaDB 10.x
- **Hébergement :** Serveur avec cache serveur (Nginx + FastCGI recommandé)
- **Thème :** Thème enfant basé sur Astra (parent léger et compatible)
- **Page builder :** Elementor Pro (pour les landing pages et comparateurs)
- **Multilingue :** WPML (meilleur SEO multilingue, hreflang)
- **Sécurité :** Certificat SSL, Wordfence, désactivation XML-RPC, changements préfixes DB

---

### 7. Contraintes SEO

- Respect des guidelines Google E-E-A-T (Experience, Expertise, Authoritativeness, Trustworthiness)
- Core Web Vitals optimisés (LCP < 2.5s, FID < 100ms, CLS < 0.1)
- Schema markup JSON-LD (Article, Product, FAQ, BreadcrumbList, LocalBusiness)
- Structure en silos thématiques
- URLs propres et descriptives
- Maillage interne systématique
- Fichier robots.txt et sitemap XML dynamique

---

### 8. Contraintes multilingues

- 4 langues : français (par défaut), anglais, allemand, espagnol
- Structure URL : `/{lang}/{cpt}/{slug}/` (ex : `/fr/destinations/marrakech/`)
- Balises hreflang sur chaque page
- Traductions uniques (pas de contenu dupliqué via traduction automatique seule)
- Slugs traduits par langue
- Médias (images) : textes alternatifs traduits par langue
- Navigation et menus : WPML Menu Sync

---

### 9. Contraintes légales

#### Affiliation

- Mention obligatoire sur chaque lien affilié : « Cet article contient des liens d'affiliation. Si vous réservez via ces liens, nous percevons une commission sans frais supplémentaires pour vous. »
- Page « Mentions légales » dédiée
- Page « Politique d'affiliation » détaillée
- Conformité FTC (USA) : disclosure claire et visible
- Conformité RGPD (Europe) : consentement cookies, politique de confidentialité

#### Cookies et tracking

- Bannière cookies conforme RGPD (via Complianz ou Cookiebot)
- Consentement obligatoire avant dépôt des cookies de suivi (GA4, Facebook Pixel, partenaires affiliation)
- Durée de conservation des données utilisateur maximale 13 mois (recommandation CNIL)

#### Propriété intellectuelle

- Images : banques libres de droits (Unsplash, Pexels, Pixabay) ou achetées (Adobe Stock, Shutterstock)
- Contenu textuel : original, pas de copie de concurrents
- Marque : vérification disponibilité nom « Morocco Trip Finder »

---
