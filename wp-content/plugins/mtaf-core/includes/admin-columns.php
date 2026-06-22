<?php
/**
 * Custom admin columns for CPTs.
 *
 * @package MTAF_Core
 * @since 0.2.0
 */

defined('ABSPATH') || exit;

/**
 * Register custom admin columns for registered post types.
 */
function mtaf_admin_columns_init(): void {

    // --- Affiliate Offer columns ---
    add_filter('manage_affiliate_offer_posts_columns', 'mtaf_offer_columns');
    add_action('manage_affiliate_offer_posts_custom_column', 'mtaf_offer_columns_content', 10, 2);

    // --- Activity columns ---
    add_filter('manage_activity_posts_columns', 'mtaf_activity_columns');
    add_action('manage_activity_posts_custom_column', 'mtaf_activity_columns_content', 10, 2);

    // --- Tour columns ---
    add_filter('manage_tour_posts_columns', 'mtaf_tour_columns');
    add_action('manage_tour_posts_custom_column', 'mtaf_tour_columns_content', 10, 2);

    // --- Hotel Partner columns ---
    add_filter('manage_hotel_partner_posts_columns', 'mtaf_hotel_columns');
    add_action('manage_hotel_partner_posts_custom_column', 'mtaf_hotel_columns_content', 10, 2);

    // --- Destination columns ---
    add_filter('manage_destination_posts_columns', 'mtaf_destination_columns');
    add_action('manage_destination_posts_custom_column', 'mtaf_destination_columns_content', 10, 2);
}

add_action('admin_init', 'mtaf_admin_columns_init');

/**
 * Helper: safely get field value for admin display.
 */
function mtaf_admin_field_value(string $field_name, int $post_id): string {
    if (!function_exists('get_field')) {
        return '—';
    }
    $value = get_field($field_name, $post_id);
    return (null !== $value && '' !== $value) ? esc_html((string) $value) : '—';
}

// --- Affiliate Offer ---
function mtaf_offer_columns(array $columns): array {
    $columns['offer_partner']  = __('Partenaire', 'mtaf-core');
    $columns['offer_category'] = __('Catégorie', 'mtaf-core');
    $columns['offer_price']    = __('Prix', 'mtaf-core');
    $columns['offer_rating']   = __('Note', 'mtaf-core');
    return $columns;
}

function mtaf_offer_columns_content(string $column, int $post_id): void {
    switch ($column) {
        case 'offer_partner':
            echo esc_html(mtaf_admin_field_value('offer_partner_name', $post_id));
            break;
        case 'offer_category':
            echo esc_html(mtaf_admin_field_value('offer_category', $post_id));
            break;
        case 'offer_price':
            echo esc_html(mtaf_admin_field_value('offer_price_from', $post_id));
            break;
        case 'offer_rating':
            $rating = mtaf_admin_field_value('offer_rating', $post_id);
            echo '—' !== $rating ? esc_html($rating) . ' / 10' : '—';
            break;
    }
}

// --- Activity ---
function mtaf_activity_columns(array $columns): array {
    $columns['activity_duration'] = __('Durée', 'mtaf-core');
    $columns['activity_price']    = __('Prix', 'mtaf-core');
    $columns['activity_location'] = __('Lieu', 'mtaf-core');
    return $columns;
}

function mtaf_activity_columns_content(string $column, int $post_id): void {
    switch ($column) {
        case 'activity_duration':
            echo esc_html(mtaf_admin_field_value('activity_duration', $post_id));
            break;
        case 'activity_price':
            echo esc_html(mtaf_admin_field_value('activity_price_from', $post_id));
            break;
        case 'activity_location':
            echo esc_html(mtaf_admin_field_value('activity_location', $post_id));
            break;
    }
}

// --- Tour ---
function mtaf_tour_columns(array $columns): array {
    $columns['tour_duration'] = __('Jours', 'mtaf-core');
    $columns['tour_depart']   = __('Départ', 'mtaf-core');
    $columns['tour_price']    = __('Prix', 'mtaf-core');
    return $columns;
}

function mtaf_tour_columns_content(string $column, int $post_id): void {
    switch ($column) {
        case 'tour_duration':
            echo esc_html(mtaf_admin_field_value('tour_duration_days', $post_id));
            break;
        case 'tour_depart':
            echo esc_html(mtaf_admin_field_value('tour_start_city', $post_id));
            break;
        case 'tour_price':
            echo esc_html(mtaf_admin_field_value('tour_price_from', $post_id));
            break;
    }
}

// --- Hotel Partner ---
function mtaf_hotel_columns(array $columns): array {
    $columns['hotel_city']   = __('Ville', 'mtaf-core');
    $columns['hotel_price']  = __('Prix', 'mtaf-core');
    $columns['hotel_stars']  = __('Étoiles', 'mtaf-core');
    return $columns;
}

function mtaf_hotel_columns_content(string $column, int $post_id): void {
    switch ($column) {
        case 'hotel_city':
            echo esc_html(mtaf_admin_field_value('hotel_city', $post_id));
            break;
        case 'hotel_price':
            echo esc_html(mtaf_admin_field_value('hotel_price_from', $post_id));
            break;
        case 'hotel_stars':
            $stars = mtaf_admin_field_value('hotel_stars', $post_id);
            echo '—' !== $stars ? esc_html(str_repeat('★', (int) $stars)) : '—';
            break;
    }
}

// --- Destination ---
function mtaf_destination_columns(array $columns): array {
    $columns['destination_best_time']   = __('Meilleure période', 'mtaf-core');
    $columns['destination_budget']      = __('Budget moyen', 'mtaf-core');
    return $columns;
}

function mtaf_destination_columns_content(string $column, int $post_id): void {
    switch ($column) {
        case 'destination_best_time':
            echo esc_html(mtaf_admin_field_value('destination_best_time', $post_id));
            break;
        case 'destination_budget':
            echo esc_html(mtaf_admin_field_value('destination_average_budget', $post_id));
            break;
    }
}
