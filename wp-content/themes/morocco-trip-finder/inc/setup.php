<?php
/**
 * Theme setup — features, menus, textdomain.
 *
 * @package Morocco_Trip_Finder
 * @since 0.1.0
 */

defined('ABSPATH') || exit;

/**
 * Register theme support and navigation menus.
 */
function mtf_setup(): void {
    // Document title.
    add_theme_support('title-tag');

    // Post thumbnails.
    add_theme_support('post-thumbnails');

    // Navigation menus.
    register_nav_menus(
        array(
            'primary' => esc_html__('Menu principal', 'morocco-trip-finder'),
            'footer'  => esc_html__('Menu footer', 'morocco-trip-finder'),
        )
    );

    // HTML5 support.
    add_theme_support(
        'html5',
        array(
            'search-form',
            'comment-form',
            'comment-list',
            'gallery',
            'caption',
            'style',
            'script',
        )
    );

    // Custom logo.
    add_theme_support(
        'custom-logo',
        array(
            'height'      => 80,
            'width'       => 280,
            'flex-height' => true,
            'flex-width'  => true,
        )
    );

    // Feed links.
    add_theme_support('automatic-feed-links');

    // Block styles.
    add_theme_support('wp-block-styles');
    add_theme_support('align-wide');
}

add_action('after_setup_theme', 'mtf_setup');

/**
 * Set the content width in pixels.
 *
 * @global int $content_width
 */
function mtf_content_width(): void {
    $GLOBALS['content_width'] = apply_filters('mtf_content_width', 1200);
}

add_action('after_setup_theme', 'mtf_content_width', 0);

/**
 * Load theme textdomain.
 */
function mtf_load_textdomain(): void {
    load_theme_textdomain('morocco-trip-finder', get_template_directory() . '/languages');
}

add_action('after_setup_theme', 'mtf_load_textdomain');
