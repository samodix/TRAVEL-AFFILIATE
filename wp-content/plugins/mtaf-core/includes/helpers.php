<?php
/**
 * Utility helpers for the plugin.
 *
 * @package MTAF_Core
 * @since 0.1.0
 */

defined('ABSPATH') || exit;

/**
 * Get the plugin version.
 *
 * @return string
 */
function mtaf_get_version(): string {
    return defined('MTAF_CORE_VERSION') ? MTAF_CORE_VERSION : '0.1.0';
}

/**
 * Get an asset URL from the plugin directory.
 *
 * @param string $path Relative path inside the plugin.
 * @return string
 */
function mtaf_asset_url(string $path): string {
    return plugin_dir_url(__DIR__) . ltrim($path, '/');
}
