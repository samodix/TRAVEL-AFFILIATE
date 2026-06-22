<?php
/**
 * Taxonomies for Morocco Trip Finder.
 *
 * @package MTAF_Core
 * @since 0.2.0
 */

defined('ABSPATH') || exit;

/**
 * Register all taxonomies.
 */
function mtaf_register_taxonomies(): void {

    $common_post_types = array('destination', 'activity', 'tour', 'hotel_partner', 'travel_guide', 'comparison', 'affiliate_offer');

    // 1. Country Target.
    register_taxonomy('country_target', $common_post_types, array(
        'labels'            => array(
            'name'              => __('Marchés cibles', 'mtaf-core'),
            'singular_name'     => __('Marché cible', 'mtaf-core'),
            'search_items'      => __('Rechercher des marchés', 'mtaf-core'),
            'all_items'         => __('Tous les marchés', 'mtaf-core'),
            'edit_item'         => __('Modifier le marché', 'mtaf-core'),
            'update_item'       => __('Mettre à jour le marché', 'mtaf-core'),
            'add_new_item'      => __('Ajouter un marché', 'mtaf-core'),
            'new_item_name'     => __('Nouveau marché', 'mtaf-core'),
            'menu_name'         => __('Marchés cibles', 'mtaf-core'),
        ),
        'hierarchical'      => true,
        'public'            => true,
        'show_in_rest'      => true,
        'show_admin_column' => true,
        'rewrite'           => array('slug' => 'marche-cible'),
    ));

    // 2. City.
    register_taxonomy('city', $common_post_types, array(
        'labels'            => array(
            'name'              => __('Villes', 'mtaf-core'),
            'singular_name'     => __('Ville', 'mtaf-core'),
            'search_items'      => __('Rechercher des villes', 'mtaf-core'),
            'all_items'         => __('Toutes les villes', 'mtaf-core'),
            'edit_item'         => __('Modifier la ville', 'mtaf-core'),
            'update_item'       => __('Mettre à jour la ville', 'mtaf-core'),
            'add_new_item'      => __('Ajouter une ville', 'mtaf-core'),
            'new_item_name'     => __('Nouvelle ville', 'mtaf-core'),
            'menu_name'         => __('Villes', 'mtaf-core'),
        ),
        'hierarchical'      => true,
        'public'            => true,
        'show_in_rest'      => true,
        'show_admin_column' => true,
        'rewrite'           => array('slug' => 'ville'),
    ));

    // 3. Travel Style.
    register_taxonomy('travel_style', array('destination', 'activity', 'tour', 'travel_guide', 'comparison', 'affiliate_offer'), array(
        'labels'            => array(
            'name'              => __('Styles de voyage', 'mtaf-core'),
            'singular_name'     => __('Style de voyage', 'mtaf-core'),
            'search_items'      => __('Rechercher des styles', 'mtaf-core'),
            'all_items'         => __('Tous les styles', 'mtaf-core'),
            'edit_item'         => __('Modifier le style', 'mtaf-core'),
            'update_item'       => __('Mettre à jour le style', 'mtaf-core'),
            'add_new_item'      => __('Ajouter un style', 'mtaf-core'),
            'new_item_name'     => __('Nouveau style', 'mtaf-core'),
            'menu_name'         => __('Styles de voyage', 'mtaf-core'),
        ),
        'hierarchical'      => true,
        'public'            => true,
        'show_in_rest'      => true,
        'show_admin_column' => true,
        'rewrite'           => array('slug' => 'style-voyage'),
    ));

    // 4. Budget Level.
    register_taxonomy('budget_level', array('activity', 'tour', 'hotel_partner', 'travel_guide', 'comparison', 'affiliate_offer'), array(
        'labels'            => array(
            'name'              => __('Niveaux de budget', 'mtaf-core'),
            'singular_name'     => __('Niveau de budget', 'mtaf-core'),
            'search_items'      => __('Rechercher des budgets', 'mtaf-core'),
            'all_items'         => __('Tous les budgets', 'mtaf-core'),
            'edit_item'         => __('Modifier le budget', 'mtaf-core'),
            'update_item'       => __('Mettre à jour le budget', 'mtaf-core'),
            'add_new_item'      => __('Ajouter un budget', 'mtaf-core'),
            'new_item_name'     => __('Nouveau budget', 'mtaf-core'),
            'menu_name'         => __('Budgets', 'mtaf-core'),
        ),
        'hierarchical'      => true,
        'public'            => true,
        'show_in_rest'      => true,
        'show_admin_column' => true,
        'rewrite'           => array('slug' => 'budget'),
    ));

    // 5. Duration.
    register_taxonomy('duration', array('activity', 'tour', 'travel_guide', 'comparison', 'affiliate_offer'), array(
        'labels'            => array(
            'name'              => __('Durées', 'mtaf-core'),
            'singular_name'     => __('Durée', 'mtaf-core'),
            'search_items'      => __('Rechercher des durées', 'mtaf-core'),
            'all_items'         => __('Toutes les durées', 'mtaf-core'),
            'edit_item'         => __('Modifier la durée', 'mtaf-core'),
            'update_item'       => __('Mettre à jour la durée', 'mtaf-core'),
            'add_new_item'      => __('Ajouter une durée', 'mtaf-core'),
            'new_item_name'     => __('Nouvelle durée', 'mtaf-core'),
            'menu_name'         => __('Durées', 'mtaf-core'),
        ),
        'hierarchical'      => true,
        'public'            => true,
        'show_in_rest'      => true,
        'show_admin_column' => true,
        'rewrite'           => array('slug' => 'duree'),
    ));

    // 6. Season.
    register_taxonomy('season', array('destination', 'activity', 'tour', 'travel_guide', 'comparison'), array(
        'labels'            => array(
            'name'              => __('Saisons', 'mtaf-core'),
            'singular_name'     => __('Saison', 'mtaf-core'),
            'search_items'      => __('Rechercher des saisons', 'mtaf-core'),
            'all_items'         => __('Toutes les saisons', 'mtaf-core'),
            'edit_item'         => __('Modifier la saison', 'mtaf-core'),
            'update_item'       => __('Mettre à jour la saison', 'mtaf-core'),
            'add_new_item'      => __('Ajouter une saison', 'mtaf-core'),
            'new_item_name'     => __('Nouvelle saison', 'mtaf-core'),
            'menu_name'         => __('Saisons', 'mtaf-core'),
        ),
        'hierarchical'      => true,
        'public'            => true,
        'show_in_rest'      => true,
        'show_admin_column' => true,
        'rewrite'           => array('slug' => 'saison'),
    ));

    // 7. Language Market.
    register_taxonomy('language_market', $common_post_types, array(
        'labels'            => array(
            'name'              => __('Langues / marchés', 'mtaf-core'),
            'singular_name'     => __('Langue / marché', 'mtaf-core'),
            'search_items'      => __('Rechercher des langues', 'mtaf-core'),
            'all_items'         => __('Toutes les langues', 'mtaf-core'),
            'edit_item'         => __('Modifier la langue', 'mtaf-core'),
            'update_item'       => __('Mettre à jour la langue', 'mtaf-core'),
            'add_new_item'      => __('Ajouter une langue', 'mtaf-core'),
            'new_item_name'     => __('Nouvelle langue', 'mtaf-core'),
            'menu_name'         => __('Langues', 'mtaf-core'),
        ),
        'hierarchical'      => true,
        'public'            => true,
        'show_in_rest'      => true,
        'show_admin_column' => true,
        'rewrite'           => array('slug' => 'langue-marche'),
    ));
}

add_action('init', 'mtaf_register_taxonomies');
