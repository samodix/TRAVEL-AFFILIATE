<?php
/**
 * Plugin Name:     Morocco Trip Affiliate Core
 * Plugin URI:      https://github.com/samodix/travel-affiliate
 * Description:     Core business features for Morocco Trip Finder — custom post types, taxonomies, ACF fields, and affiliate link management.
 * Author:          Samodix
 * Author URI:      https://github.com/samodix
 * Version:         0.2.0
 * Requires at least: 6.0
 * Requires PHP:    8.1
 * License:         GPL v2 or later
 * License URI:     https://www.gnu.org/licenses/gpl-2.0.html
 * Text Domain:     mtaf-core
 * Domain Path:     /languages
 *
 * @package MTAF_Core
 */

defined('ABSPATH') || exit;

define('MTAF_CORE_VERSION', '0.2.0');
define('MTAF_CORE_PATH', plugin_dir_path(__FILE__));

// Load modules.
require_once MTAF_CORE_PATH . 'includes/helpers.php';
require_once MTAF_CORE_PATH . 'includes/post-types.php';
require_once MTAF_CORE_PATH . 'includes/taxonomies.php';
require_once MTAF_CORE_PATH . 'includes/acf-fields.php';
require_once MTAF_CORE_PATH . 'includes/affiliate-links.php';
require_once MTAF_CORE_PATH . 'includes/admin-columns.php';

/**
 * Flush rewrite rules on plugin activation.
 */
function mtaf_activate(): void {
    // Load post types and taxonomies before flush.
    require_once MTAF_CORE_PATH . 'includes/post-types.php';
    require_once MTAF_CORE_PATH . 'includes/taxonomies.php';
    mtaf_register_post_types();
    mtaf_register_taxonomies();
    flush_rewrite_rules();
}
register_activation_hook(__FILE__, 'mtaf_activate');

/**
 * Flush rewrite rules on plugin deactivation.
 */
function mtaf_deactivate(): void {
    flush_rewrite_rules();
}
register_deactivation_hook(__FILE__, 'mtaf_deactivate');
