<?php
/**
 * Security hardening for the theme.
 *
 * @package Morocco_Trip_Finder
 * @since 0.1.0
 */

defined('ABSPATH') || exit;

/**
 * Remove WordPress version from the front-end.
 */
function mtf_remove_wp_version(): void {
    return;
}

add_filter('the_generator', 'mtf_remove_wp_version');

/**
 * Disable XML-RPC.
 */
add_filter('xmlrpc_enabled', '__return_false');

/**
 * Remove script and style type attributes (HTML5).
 */
function mtf_remove_type_attr(string $tag): string {
    return preg_replace('/ type=["\'](text\/javascript|text\/css)["\']/', '', $tag);
}

add_filter('style_loader_tag', 'mtf_remove_type_attr');
add_filter('script_loader_tag', 'mtf_remove_type_attr');

/**
 * Disable file editing in admin via constant (wp-config.php).
 * Use define('DISALLOW_FILE_EDIT', true); in wp-config.php for production.
 */

/**
 * Remove WP version from scripts and styles URLs.
 */
function mtf_remove_script_version(string $src): string {
    if (strpos($src, 'ver=')) {
        $src = remove_query_arg('ver', $src);
    }
    return $src;
}

add_filter('script_loader_src', 'mtf_remove_script_version');
add_filter('style_loader_src', 'mtf_remove_script_version');
