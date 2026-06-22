<?php
/**
 * Enqueue scripts and styles.
 *
 * @package Morocco_Trip_Finder
 * @since 0.1.0
 */

defined('ABSPATH') || exit;

/**
 * Enqueue front-end styles and scripts.
 */
function mtf_enqueue_assets(): void {
    $theme_version = wp_get_theme()->get('Version');

    // Styles.
    wp_enqueue_style(
        'morocco-trip-finder-style',
        get_template_directory_uri() . '/assets/css/main.css',
        array(),
        filemtime(get_template_directory() . '/assets/css/main.css') ?: $theme_version
    );

    // Scripts.
    wp_enqueue_script(
        'morocco-trip-finder-script',
        get_template_directory_uri() . '/assets/js/main.js',
        array(),
        filemtime(get_template_directory() . '/assets/js/main.js') ?: $theme_version,
        true
    );
}

add_action('wp_enqueue_scripts', 'mtf_enqueue_assets');
