<?php
/**
 * ACF Field Groups for Morocco Trip Finder.
 *
 * Requires Advanced Custom Fields PRO plugin.
 * Safe if ACF is not installed (uses function_exists).
 *
 * @package MTAF_Core
 * @since 0.2.0
 */

defined('ABSPATH') || exit;

/**
 * Register local ACF field groups.
 */
function mtaf_register_acf_fields(): void {

    if (!function_exists('acf_add_local_field_group')) {
        return;
    }

    // --- Destination ---
    acf_add_local_field_group(array(
        'key'      => 'group_destination',
        'title'    => __('Informations destination', 'mtaf-core'),
        'fields'   => array(
            array(
                'key'   => 'field_destination_country',
                'label' => __('Pays / région', 'mtaf-core'),
                'name'  => 'destination_country',
                'type'  => 'text',
            ),
            array(
                'key'   => 'field_destination_best_time',
                'label' => __('Meilleure période', 'mtaf-core'),
                'name'  => 'destination_best_time',
                'type'  => 'text',
            ),
            array(
                'key'   => 'field_destination_average_budget',
                'label' => __('Budget moyen', 'mtaf-core'),
                'name'  => 'destination_average_budget',
                'type'  => 'text',
            ),
            array(
                'key'   => 'field_destination_hero_subtitle',
                'label' => __('Sous-titre hero', 'mtaf-core'),
                'name'  => 'destination_hero_subtitle',
                'type'  => 'textarea',
                'rows'  => 3,
            ),
            array(
                'key'   => 'field_destination_map_url',
                'label' => __('Lien Google Maps', 'mtaf-core'),
                'name'  => 'destination_map_url',
                'type'  => 'url',
            ),
            array(
                'key'   => 'field_destination_featured_badge',
                'label' => __('Badge éditorial', 'mtaf-core'),
                'name'  => 'destination_featured_badge',
                'type'  => 'text',
            ),
        ),
        'location' => array(
            array(
                array(
                    'param'    => 'post_type',
                    'operator' => '==',
                    'value'    => 'destination',
                ),
            ),
        ),
    ));

    // --- Activity ---
    acf_add_local_field_group(array(
        'key'      => 'group_activity',
        'title'    => __('Informations activité', 'mtaf-core'),
        'fields'   => array(
            array(
                'key'   => 'field_activity_duration',
                'label' => __('Durée', 'mtaf-core'),
                'name'  => 'activity_duration',
                'type'  => 'text',
            ),
            array(
                'key'   => 'field_activity_price_from',
                'label' => __('Prix à partir de', 'mtaf-core'),
                'name'  => 'activity_price_from',
                'type'  => 'text',
            ),
            array(
                'key'   => 'field_activity_location',
                'label' => __('Lieu', 'mtaf-core'),
                'name'  => 'activity_location',
                'type'  => 'text',
            ),
            array(
                'key'   => 'field_activity_difficulty',
                'label' => __('Difficulté', 'mtaf-core'),
                'name'  => 'activity_difficulty',
                'type'  => 'text',
            ),
            array(
                'key'   => 'field_activity_best_season',
                'label' => __('Meilleure saison', 'mtaf-core'),
                'name'  => 'activity_best_season',
                'type'  => 'text',
            ),
            array(
                'key'   => 'field_activity_affiliate_url',
                'label' => __('URL affiliée principale', 'mtaf-core'),
                'name'  => 'activity_affiliate_url',
                'type'  => 'url',
            ),
            array(
                'key'   => 'field_activity_cta_label',
                'label' => __('Texte bouton CTA', 'mtaf-core'),
                'name'  => 'activity_cta_label',
                'type'  => 'text',
                'default_value' => __('Réserver cette activité', 'mtaf-core'),
            ),
        ),
        'location' => array(
            array(
                array(
                    'param'    => 'post_type',
                    'operator' => '==',
                    'value'    => 'activity',
                ),
            ),
        ),
    ));

    // --- Tour ---
    acf_add_local_field_group(array(
        'key'      => 'group_tour',
        'title'    => __('Informations circuit', 'mtaf-core'),
        'fields'   => array(
            array(
                'key'   => 'field_tour_duration_days',
                'label' => __('Durée en jours', 'mtaf-core'),
                'name'  => 'tour_duration_days',
                'type'  => 'number',
            ),
            array(
                'key'   => 'field_tour_start_city',
                'label' => __('Ville de départ', 'mtaf-core'),
                'name'  => 'tour_start_city',
                'type'  => 'text',
            ),
            array(
                'key'   => 'field_tour_end_city',
                'label' => __('Ville d\'arrivée', 'mtaf-core'),
                'name'  => 'tour_end_city',
                'type'  => 'text',
            ),
            array(
                'key'   => 'field_tour_price_from',
                'label' => __('Prix à partir de', 'mtaf-core'),
                'name'  => 'tour_price_from',
                'type'  => 'text',
            ),
            array(
                'key'   => 'field_tour_itinerary_summary',
                'label' => __('Résumé itinéraire', 'mtaf-core'),
                'name'  => 'tour_itinerary_summary',
                'type'  => 'textarea',
                'rows'  => 5,
            ),
            array(
                'key'   => 'field_tour_affiliate_url',
                'label' => __('URL affiliée principale', 'mtaf-core'),
                'name'  => 'tour_affiliate_url',
                'type'  => 'url',
            ),
            array(
                'key'   => 'field_tour_cta_label',
                'label' => __('Texte bouton CTA', 'mtaf-core'),
                'name'  => 'tour_cta_label',
                'type'  => 'text',
                'default_value' => __('Réserver ce circuit', 'mtaf-core'),
            ),
        ),
        'location' => array(
            array(
                array(
                    'param'    => 'post_type',
                    'operator' => '==',
                    'value'    => 'tour',
                ),
            ),
        ),
    ));

    // --- Hotel Partner ---
    acf_add_local_field_group(array(
        'key'      => 'group_hotel_partner',
        'title'    => __('Informations hébergement', 'mtaf-core'),
        'fields'   => array(
            array(
                'key'   => 'field_hotel_city',
                'label' => __('Ville', 'mtaf-core'),
                'name'  => 'hotel_city',
                'type'  => 'text',
            ),
            array(
                'key'   => 'field_hotel_price_from',
                'label' => __('Prix à partir de', 'mtaf-core'),
                'name'  => 'hotel_price_from',
                'type'  => 'text',
            ),
            array(
                'key'   => 'field_hotel_stars',
                'label' => __('Étoiles', 'mtaf-core'),
                'name'  => 'hotel_stars',
                'type'  => 'number',
                'max'   => 5,
                'min'   => 1,
            ),
            array(
                'key'   => 'field_hotel_booking_url',
                'label' => __('Lien Booking.com', 'mtaf-core'),
                'name'  => 'hotel_booking_url',
                'type'  => 'url',
            ),
            array(
                'key'   => 'field_hotel_best_for',
                'label' => __('Idéal pour', 'mtaf-core'),
                'name'  => 'hotel_best_for',
                'type'  => 'text',
            ),
            array(
                'key'   => 'field_hotel_cta_label',
                'label' => __('Texte bouton CTA', 'mtaf-core'),
                'name'  => 'hotel_cta_label',
                'type'  => 'text',
                'default_value' => __('Voir l\'offre', 'mtaf-core'),
            ),
        ),
        'location' => array(
            array(
                array(
                    'param'    => 'post_type',
                    'operator' => '==',
                    'value'    => 'hotel_partner',
                ),
            ),
        ),
    ));

    // --- Travel Guide ---
    acf_add_local_field_group(array(
        'key'      => 'group_travel_guide',
        'title'    => __('Informations guide', 'mtaf-core'),
        'fields'   => array(
            array(
                'key'   => 'field_guide_target_country',
                'label' => __('Pays cible', 'mtaf-core'),
                'name'  => 'guide_target_country',
                'type'  => 'text',
            ),
            array(
                'key'   => 'field_guide_duration',
                'label' => __('Durée recommandée', 'mtaf-core'),
                'name'  => 'guide_duration',
                'type'  => 'text',
            ),
            array(
                'key'   => 'field_guide_travel_style',
                'label' => __('Style de voyage', 'mtaf-core'),
                'name'  => 'guide_travel_style',
                'type'  => 'text',
            ),
            array(
                'key'   => 'field_guide_summary',
                'label' => __('Résumé court', 'mtaf-core'),
                'name'  => 'guide_summary',
                'type'  => 'textarea',
                'rows'  => 3,
            ),
            array(
                'key'   => 'field_guide_main_cta_url',
                'label' => __('URL CTA principale', 'mtaf-core'),
                'name'  => 'guide_main_cta_url',
                'type'  => 'url',
            ),
        ),
        'location' => array(
            array(
                array(
                    'param'    => 'post_type',
                    'operator' => '==',
                    'value'    => 'travel_guide',
                ),
            ),
        ),
    ));

    // --- Comparison ---
    acf_add_local_field_group(array(
        'key'      => 'group_comparison',
        'title'    => __('Informations comparateur', 'mtaf-core'),
        'fields'   => array(
            array(
                'key'   => 'field_comparison_option_a',
                'label' => __('Option A', 'mtaf-core'),
                'name'  => 'comparison_option_a',
                'type'  => 'text',
            ),
            array(
                'key'   => 'field_comparison_option_b',
                'label' => __('Option B', 'mtaf-core'),
                'name'  => 'comparison_option_b',
                'type'  => 'text',
            ),
            array(
                'key'   => 'field_comparison_winner',
                'label' => __('Gagnant recommandé', 'mtaf-core'),
                'name'  => 'comparison_winner',
                'type'  => 'text',
            ),
            array(
                'key'   => 'field_comparison_summary',
                'label' => __('Résumé comparatif', 'mtaf-core'),
                'name'  => 'comparison_summary',
                'type'  => 'textarea',
                'rows'  => 5,
            ),
            array(
                'key'   => 'field_comparison_cta_url',
                'label' => __('URL CTA', 'mtaf-core'),
                'name'  => 'comparison_cta_url',
                'type'  => 'url',
            ),
        ),
        'location' => array(
            array(
                array(
                    'param'    => 'post_type',
                    'operator' => '==',
                    'value'    => 'comparison',
                ),
            ),
        ),
    ));

    // --- Affiliate Offer ---
    acf_add_local_field_group(array(
        'key'      => 'group_affiliate_offer',
        'title'    => __('Informations offre affiliée', 'mtaf-core'),
        'fields'   => array(
            array(
                'key'   => 'field_offer_partner_name',
                'label' => __('Nom du partenaire', 'mtaf-core'),
                'name'  => 'offer_partner_name',
                'type'  => 'text',
            ),
            array(
                'key'   => 'field_offer_category',
                'label' => __('Catégorie', 'mtaf-core'),
                'name'  => 'offer_category',
                'type'  => 'text',
            ),
            array(
                'key'   => 'field_offer_affiliate_url',
                'label' => __('URL affiliée', 'mtaf-core'),
                'name'  => 'offer_affiliate_url',
                'type'  => 'url',
            ),
            array(
                'key'   => 'field_offer_commission_note',
                'label' => __('Note commission (interne)', 'mtaf-core'),
                'name'  => 'offer_commission_note',
                'type'  => 'text',
            ),
            array(
                'key'   => 'field_offer_price_from',
                'label' => __('Prix à partir de', 'mtaf-core'),
                'name'  => 'offer_price_from',
                'type'  => 'text',
            ),
            array(
                'key'   => 'field_offer_rating',
                'label' => __('Note', 'mtaf-core'),
                'name'  => 'offer_rating',
                'type'  => 'number',
                'min'   => 1,
                'max'   => 10,
                'step'  => 0.5,
            ),
            array(
                'key'   => 'field_offer_cta_label',
                'label' => __('Texte bouton CTA', 'mtaf-core'),
                'name'  => 'offer_cta_label',
                'type'  => 'text',
                'default_value' => __('Voir l\'offre', 'mtaf-core'),
            ),
            array(
                'key'   => 'field_offer_disclosure',
                'label' => __('Mention affiliation', 'mtaf-core'),
                'name'  => 'offer_disclosure',
                'type'  => 'text',
                'default_value' => __('Lien affilié — nous touchons une commission sans frais pour vous.', 'mtaf-core'),
            ),
        ),
        'location' => array(
            array(
                array(
                    'param'    => 'post_type',
                    'operator' => '==',
                    'value'    => 'affiliate_offer',
                ),
            ),
        ),
    ));
}

add_action('acf/init', 'mtaf_register_acf_fields');
