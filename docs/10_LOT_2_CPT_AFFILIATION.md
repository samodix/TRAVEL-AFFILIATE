# LOT 2 — Custom Post Types & Système d'Affiliation

- **Branche :** `lot-2-cpt-affiliation`
- **Statut :** ✅ Terminé
- **Dépendances :** LOT 1 (structure WordPress), `mtaf-core` plugin
- **Prérequis :** ACF Pro (optionnel — les groupes de champs se chargent via PHP)

---

## Objectif

Mettre en place l'architecture de données complète : 7 Custom Post Types, 7 taxonomies, groupes ACF, templates front-end, colonnes d'administration, et helpers d'affiliation.

---

## CPT créés

| CPT | Slug | Description |
|---|---|---|
| Destination | `destination` | Villes et régions marocaines |
| Activity | `activity` | Activités touristiques (randonnée, surf, etc.) |
| Tour | `tour` | Circuits organisés multi-jours |
| Hotel Partner | `hotel_partner` | Hébergements partenaires |
| Travel Guide | `travel_guide` | Guides de voyage par cible |
| Comparison | `comparison` | Comparatifs (hébergement, transport, etc.) |
| Affiliate Offer | `affiliate_offer` | Offres promotionnelles affiliées |

## Taxonomies créées

| Taxonomy | Slug | Associée à |
|---|---|---|
| Country Target | `country_target` | Tous les CPT |
| City | `city` | destination, activity, hotel_partner |
| Travel Style | `travel_style` | destination, tour, travel_guide |
| Budget Level | `budget_level` | destination, hotel_partner, affiliate_offer |
| Duration | `duration` | tour, activity, travel_guide |
| Season | `season` | destination, tour, activity |
| Language Market | `language_market` | Tous les CPT |

## ACF Field Groups (7 groupes)

Chaque groupe est lié à un CPT avec `function_exists('acf_add_local_field_group')` — sans ACF Pro, les champs sont silencieusement ignorés.

| Groupe | CPT cible | Champs clés |
|---|---|---|
| Destination Fields | destination | best_time, average_budget, highlights, transport_options, affil_url |
| Activity Fields | activity | duration, price_from, location, difficulty, includes, affil_url |
| Tour Fields | tour | duration_days, start_city, end_city, price_from, itinerary, affil_url |
| Hotel Fields | hotel_partner | city, price_from, stars, best_for, amenities, booking_url |
| Travel Guide Fields | travel_guide | target_country, duration, travel_style, main_cta_url |
| Comparison Fields | comparison | option_a, option_b, winner, pros_a, cons_a, pros_b, cons_b, cta_url |
| Affiliate Offer Fields | affiliate_offer | partner_name, category, price_from, rating, discount_code, affil_url |

## Templates créés (14 fichiers)

Chaque CPT dispose de deux templates :
- `archive-{cpt}.php` — grille de cartes dynamiques
- `single-{cpt}.php` — article complet avec badges, CTA et disclaimer d'affiliation

### Template parts
- `template-parts/content-card.php` — carte réutilisable pour les archives
- `template-parts/affiliate-disclosure.php` — mention légale d'affiliation

## Helpers PHP (`mtaf-core/includes/helpers.php`)

- `mtaf_get_field($key, $post_id)` — wrapper `get_field()` avec fallback
- `mtaf_get_affiliate_url($post_id, $field_key)` — URL affiliée
- `mtaf_get_cta_label($post_id, $field_key, $default)` — label de bouton CTA
- `mtaf_is_acf_active()` — détecte ACF Pro

## Colonnes d'administration

Fichier : `mtaf-core/includes/admin-columns.php`

Colonnes personnalisées ajoutées pour 5 CPT (destination, activity, tour, hotel_partner, affiliate_offer) avec fallback "—" si ACF absent.

## CSS ajouté

- `.single-meta` / `.meta-badge` — badges d'information (durée, prix, difficulté)
- `.single-cta` — zone du bouton CTA
- `.affiliate-disclosure` — disclaimer d'affiliation
- `.comparison-options` / `.comparison-vs` / `.comparison-winner` — layout comparateur
- `.archive-card__image` / `__title` / `__excerpt` / `__link` — carte d'archive
- `.single-thumbnail` — image mise en avant

---

## Fichiers modifiés / créés

```
wp-content/plugins/mtaf-core/
├── mtaf-core.php                     # modifié : hooks activation/désactivation
└── includes/
    ├── post-types.php                # NOUVEAU
    ├── taxonomies.php                # NOUVEAU
    ├── acf-fields.php                # NOUVEAU
    ├── helpers.php                   # modifié : nouveaux wrappers
    └── admin-columns.php             # NOUVEAU

wp-content/themes/morocco-trip-finder/
├── assets/css/main.css               # modifié : styles LOT 2
├── template-parts/
│   ├── content-card.php              # NOUVEAU
│   └── affiliate-disclosure.php      # NOUVEAU
├── archive-destination.php           # NOUVEAU
├── single-destination.php            # NOUVEAU
├── archive-activity.php              # NOUVEAU
├── single-activity.php               # NOUVEAU
├── archive-tour.php                  # NOUVEAU
├── single-tour.php                   # NOUVEAU
├── archive-hotel_partner.php         # NOUVEAU
├── single-hotel_partner.php          # NOUVEAU
├── archive-travel_guide.php          # NOUVEAU
├── single-travel_guide.php           # NOUVEAU
├── archive-comparison.php            # NOUVEAU
├── single-comparison.php             # NOUVEAU
├── archive-affiliate_offer.php       # NOUVEAU
└── single-affiliate_offer.php        # NOUVEAU

docs/
└── 10_LOT_2_CPT_AFFILIATION.md       # NOUVEAU (ce fichier)
```
