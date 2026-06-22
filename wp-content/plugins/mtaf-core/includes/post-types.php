<?php
/**
 * Custom Post Types for Morocco Trip Finder.
 *
 * @package MTAF_Core
 * @since 0.2.0
 */

defined('ABSPATH') || exit;

/**
 * Register all Custom Post Types.
 */
function mtaf_register_post_types(): void {

    // 1. Destination.
    register_post_type('destination', array(
        'labels'              => array(
            'name'                  => __('Destinations', 'mtaf-core'),
            'singular_name'         => __('Destination', 'mtaf-core'),
            'add_new'               => __('Ajouter une destination', 'mtaf-core'),
            'add_new_item'          => __('Ajouter une nouvelle destination', 'mtaf-core'),
            'edit_item'             => __('Modifier la destination', 'mtaf-core'),
            'view_item'             => __('Voir la destination', 'mtaf-core'),
            'search_items'          => __('Rechercher des destinations', 'mtaf-core'),
            'not_found'             => __('Aucune destination trouvée', 'mtaf-core'),
            'not_found_in_trash'    => __('Aucune destination dans la corbeille', 'mtaf-core'),
            'all_items'             => __('Toutes les destinations', 'mtaf-core'),
            'menu_name'             => __('Destinations', 'mtaf-core'),
        ),
        'public'              => true,
        'has_archive'         => true,
        'show_in_rest'        => true,
        'menu_icon'           => 'dashicons-admin-site',
        'supports'            => array('title', 'editor', 'excerpt', 'thumbnail', 'revisions'),
        'rewrite'             => array('slug' => 'destinations', 'with_front' => true),
        'show_in_menu'        => true,
        'publicly_queryable'  => true,
        'capability_type'     => 'post',
    ));

    // 2. Activity.
    register_post_type('activity', array(
        'labels'              => array(
            'name'                  => __('Activités', 'mtaf-core'),
            'singular_name'         => __('Activité', 'mtaf-core'),
            'add_new'               => __('Ajouter une activité', 'mtaf-core'),
            'add_new_item'          => __('Ajouter une nouvelle activité', 'mtaf-core'),
            'edit_item'             => __('Modifier l\'activité', 'mtaf-core'),
            'view_item'             => __('Voir l\'activité', 'mtaf-core'),
            'search_items'          => __('Rechercher des activités', 'mtaf-core'),
            'not_found'             => __('Aucune activité trouvée', 'mtaf-core'),
            'not_found_in_trash'    => __('Aucune activité dans la corbeille', 'mtaf-core'),
            'all_items'             => __('Toutes les activités', 'mtaf-core'),
            'menu_name'             => __('Activités', 'mtaf-core'),
        ),
        'public'              => true,
        'has_archive'         => true,
        'show_in_rest'        => true,
        'menu_icon'           => 'dashicons-tickets-alt',
        'supports'            => array('title', 'editor', 'excerpt', 'thumbnail', 'revisions'),
        'rewrite'             => array('slug' => 'activites', 'with_front' => true),
        'show_in_menu'        => true,
        'publicly_queryable'  => true,
        'capability_type'     => 'post',
    ));

    // 3. Tour.
    register_post_type('tour', array(
        'labels'              => array(
            'name'                  => __('Circuits', 'mtaf-core'),
            'singular_name'         => __('Circuit', 'mtaf-core'),
            'add_new'               => __('Ajouter un circuit', 'mtaf-core'),
            'add_new_item'          => __('Ajouter un nouveau circuit', 'mtaf-core'),
            'edit_item'             => __('Modifier le circuit', 'mtaf-core'),
            'view_item'             => __('Voir le circuit', 'mtaf-core'),
            'search_items'          => __('Rechercher des circuits', 'mtaf-core'),
            'not_found'             => __('Aucun circuit trouvé', 'mtaf-core'),
            'not_found_in_trash'    => __('Aucun circuit dans la corbeille', 'mtaf-core'),
            'all_items'             => __('Tous les circuits', 'mtaf-core'),
            'menu_name'             => __('Circuits', 'mtaf-core'),
        ),
        'public'              => true,
        'has_archive'         => true,
        'show_in_rest'        => true,
        'menu_icon'           => 'dashicons-location-alt',
        'supports'            => array('title', 'editor', 'excerpt', 'thumbnail', 'revisions'),
        'rewrite'             => array('slug' => 'circuits', 'with_front' => true),
        'show_in_menu'        => true,
        'publicly_queryable'  => true,
        'capability_type'     => 'post',
    ));

    // 4. Hotel Partner.
    register_post_type('hotel_partner', array(
        'labels'              => array(
            'name'                  => __('Hébergements', 'mtaf-core'),
            'singular_name'         => __('Hébergement', 'mtaf-core'),
            'add_new'               => __('Ajouter un hébergement', 'mtaf-core'),
            'add_new_item'          => __('Ajouter un nouvel hébergement', 'mtaf-core'),
            'edit_item'             => __('Modifier l\'hébergement', 'mtaf-core'),
            'view_item'             => __('Voir l\'hébergement', 'mtaf-core'),
            'search_items'          => __('Rechercher des hébergements', 'mtaf-core'),
            'not_found'             => __('Aucun hébergement trouvé', 'mtaf-core'),
            'not_found_in_trash'    => __('Aucun hébergement dans la corbeille', 'mtaf-core'),
            'all_items'             => __('Tous les hébergements', 'mtaf-core'),
            'menu_name'             => __('Hébergements', 'mtaf-core'),
        ),
        'public'              => true,
        'has_archive'         => true,
        'show_in_rest'        => true,
        'menu_icon'           => 'dashicons-building',
        'supports'            => array('title', 'editor', 'excerpt', 'thumbnail', 'revisions'),
        'rewrite'             => array('slug' => 'hebergements', 'with_front' => true),
        'show_in_menu'        => true,
        'publicly_queryable'  => true,
        'capability_type'     => 'post',
    ));

    // 5. Travel Guide.
    register_post_type('travel_guide', array(
        'labels'              => array(
            'name'                  => __('Guides voyage', 'mtaf-core'),
            'singular_name'         => __('Guide voyage', 'mtaf-core'),
            'add_new'               => __('Ajouter un guide', 'mtaf-core'),
            'add_new_item'          => __('Ajouter un nouveau guide', 'mtaf-core'),
            'edit_item'             => __('Modifier le guide', 'mtaf-core'),
            'view_item'             => __('Voir le guide', 'mtaf-core'),
            'search_items'          => __('Rechercher des guides', 'mtaf-core'),
            'not_found'             => __('Aucun guide trouvé', 'mtaf-core'),
            'not_found_in_trash'    => __('Aucun guide dans la corbeille', 'mtaf-core'),
            'all_items'             => __('Tous les guides', 'mtaf-core'),
            'menu_name'             => __('Guides voyage', 'mtaf-core'),
        ),
        'public'              => true,
        'has_archive'         => true,
        'show_in_rest'        => true,
        'menu_icon'           => 'dashicons-book',
        'supports'            => array('title', 'editor', 'excerpt', 'thumbnail', 'revisions'),
        'rewrite'             => array('slug' => 'guides-voyage', 'with_front' => true),
        'show_in_menu'        => true,
        'publicly_queryable'  => true,
        'capability_type'     => 'post',
    ));

    // 6. Comparison.
    register_post_type('comparison', array(
        'labels'              => array(
            'name'                  => __('Comparateurs', 'mtaf-core'),
            'singular_name'         => __('Comparateur', 'mtaf-core'),
            'add_new'               => __('Ajouter un comparateur', 'mtaf-core'),
            'add_new_item'          => __('Ajouter un nouveau comparateur', 'mtaf-core'),
            'edit_item'             => __('Modifier le comparateur', 'mtaf-core'),
            'view_item'             => __('Voir le comparateur', 'mtaf-core'),
            'search_items'          => __('Rechercher des comparateurs', 'mtaf-core'),
            'not_found'             => __('Aucun comparateur trouvé', 'mtaf-core'),
            'not_found_in_trash'    => __('Aucun comparateur dans la corbeille', 'mtaf-core'),
            'all_items'             => __('Tous les comparateurs', 'mtaf-core'),
            'menu_name'             => __('Comparateurs', 'mtaf-core'),
        ),
        'public'              => true,
        'has_archive'         => true,
        'show_in_rest'        => true,
        'menu_icon'           => 'dashicons-chart-bar',
        'supports'            => array('title', 'editor', 'excerpt', 'thumbnail', 'revisions'),
        'rewrite'             => array('slug' => 'comparatifs', 'with_front' => true),
        'show_in_menu'        => true,
        'publicly_queryable'  => true,
        'capability_type'     => 'post',
    ));

    // 7. Affiliate Offer.
    register_post_type('affiliate_offer', array(
        'labels'              => array(
            'name'                  => __('Offres affiliées', 'mtaf-core'),
            'singular_name'         => __('Offre affiliée', 'mtaf-core'),
            'add_new'               => __('Ajouter une offre', 'mtaf-core'),
            'add_new_item'          => __('Ajouter une nouvelle offre', 'mtaf-core'),
            'edit_item'             => __('Modifier l\'offre', 'mtaf-core'),
            'view_item'             => __('Voir l\'offre', 'mtaf-core'),
            'search_items'          => __('Rechercher des offres', 'mtaf-core'),
            'not_found'             => __('Aucune offre trouvée', 'mtaf-core'),
            'not_found_in_trash'    => __('Aucune offre dans la corbeille', 'mtaf-core'),
            'all_items'             => __('Toutes les offres', 'mtaf-core'),
            'menu_name'             => __('Offres affiliées', 'mtaf-core'),
        ),
        'public'              => true,
        'has_archive'         => true,
        'show_in_rest'        => true,
        'menu_icon'           => 'dashicons-tag',
        'supports'            => array('title', 'editor', 'excerpt', 'thumbnail', 'revisions'),
        'rewrite'             => array('slug' => 'offres-affiliees', 'with_front' => true),
        'show_in_menu'        => true,
        'publicly_queryable'  => true,
        'capability_type'     => 'post',
    ));
}

add_action('init', 'mtaf_register_post_types');
