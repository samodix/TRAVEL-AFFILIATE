# 02 — Périmètre fonctionnel (Functional Scope)

## Morocco Trip Finder — Modules fonctionnels

---

### Module 1 — Homepage

**Objectif :** Présenter la plateforme, capter l'intention de recherche, orienter vers les contenus clés.

**Fonctionnalités :**
- Hero section avec visuel Maroc et titre accrocheur (par langue)
- Barre de recherche ou sélecteur rapide : « Que voulez-vous organiser ? » (hébergement, activité, circuit)
- Grille des destinations principales (Marrakech, Fès, Chefchaouen, Agadir, Essaouira)
- Sections : Top hébergements, Top activités, Guides par pays
- CTA vers comparateurs
- Footer multilingue : liens légaux, newsletter, plan du site

**Données nécessaires :**
- Visuels haute résolution optimisés WebP
- Extraits de contenu depuis les CPT destination, activity, hotel_partner

---

### Module 2 — Destinations

**Objectif :** Fournir un guide complet de chaque ville ou région marocaine.

**Fonctionnalités :**
- Fiche destination avec présentation, climat, quand partir, comment s'y rendre
- Section hébergements recommandés (liens Booking.com)
- Section activités incontournables (liens Klook / GetYourGuide)
- Section circuits et itinéraires
- Section conseils pratiques (budget, sécurité, transport local)
- Galerie photos
- Carte interactive (Google Maps embed)

**Pages prévues MVP :**
- Marrakech (FR + EN)
- Fès (FR + EN)
- Chefchaouen (FR + EN)

**Pages prévues post-MVP :**
- Agadir, Essaouira, Tanger, Désert Merzouga, Ouarzazate, Rabat, Casablanca, Atlas

---

### Module 3 — Activités

**Objectif :** Présenter et comparer les activités touristiques par destination.

**Fonctionnalités :**
- Page listing par catégorie (désert, trekking, surf, hammam, gastronomie, visites culturelles)
- Fiche activité : description, durée, prix indicatif, note, lien d'affiliation Klook/Viator
- Filtres : ville, type d'activité, budget, durée

---

### Module 4 — Circuits

**Objectif :** Proposer des itinéraires clé en main avec liens de réservation.

**Fonctionnalités :**
- Itinéraires de 3, 5, 7, 10 et 14 jours
- Présentation jour par jour
- Estimation budgétaire
- Liens vers hébergements, activités et transport pour chaque jour
- Option « Réserver ce circuit » (affiliation opérateur local)

---

### Module 5 — Guides par pays

**Objectif :** Adapter le contenu aux spécificités de chaque marché source.

**Fonctionnalités :**
- Page « Voyage au Maroc depuis [Pays] » (ex : depuis la France, depuis le Royaume-Uni)
- Informations : vols directs, durée, budget, formalités (visa), santé, sécurité
- Conseils culturels adaptés
- Témoignages de voyageurs du même pays

---

### Module 6 — Comparateurs

**Objectif :** Aider l'utilisateur à choisir la meilleure offre.

**Fonctionnalités :**
- Tableau comparatif hébergements (prix, note, localisation, équipements)
- Tableau comparatif activités (prix, durée, niveau, note)
- Tableau comparatif circuits (prix, durée, inclusions)
- Filtres et tris
- Boutons CTA vers réservation (liens affiliés)

---

### Module 7 — Liens affiliés

**Objectif :** Monétiser le trafic via des liens de réservation.

**Fonctionnalités :**
- Cloaking des liens (ex : `go/nom-offre`)
- Liens textuels et boutons CTA dans les articles et fiches
- Mention de transparence sur chaque lien
- Suivi des clics (GA4 + Lasso)

---

### Module 8 — Formulaire itinéraire personnalisé (phase 2)

**Objectif :** Proposer un quiz pour générer un itinéraire sur mesure.

**Fonctionnalités :**
- Questionnaire : budget, durée, type de voyage (couple, famille, solo), centres d'intérêt
- Génération automatique d'itinéraire avec liens affiliés
- Export PDF

---

### Module 9 — Blog SEO

**Objectif :** Générer du trafic organique via des articles informatifs et comparatifs.

**Fonctionnalités :**
- Articles par piliers thématiques
- Catégories : guides, comparatifs, conseils, actualités, retours d'expérience
- Liens internes vers pages destinations et produits affiliés
- FAQ pour featured snippets
- Schema Article et FAQ

---

### Module 10 — Pages légales

**Objectif :** Assurer la conformité juridique.

**Pages :**
- Mentions légales
- Politique de confidentialité (RGPD)
- Politique d'affiliation
- Conditions générales d'utilisation
- Contact

---

### Module 11 — Tracking

**Objectif :** Mesurer l'audience et les performances des liens affiliés.

**Fonctionnalités :**
- Google Analytics 4 (via MonsterInsights)
- Suivi des clics sortants (liens affiliés)
- Suivi des conversions (réservations si accessible via API)
- Tableau de bord personnalisé
- Objectifs de conversion GA4

---

### Tableau des priorités

| Module | Priorité | Dépend de |
|---|---|---|
| Homepage | Haute | — |
| Destinations | Haute | CPT destination |
| Hébergements (liens aff.) | Haute | CPT hotel_partner |
| Activités (liens aff.) | Haute | CPT activity |
| Blog SEO | Haute | CPT post |
| Pages légales | Haute | — |
| Tracking | Haute | GA4 config |
| Guides par pays | Moyenne | CPT travel_guide |
| Comparateurs | Moyenne | CPT comparison |
| Circuits | Moyenne | CPT tour |
| Formulaire itinéraire | Faible | Phase 2 |
| Programme affilié | Faible | Phase 2 |

---
