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

/**
 * Check if ACF Pro is active.
 *
 * @return bool
 */
function mtaf_is_acf_active(): bool {
    return function_exists('acf_add_local_field_group');
}

/**
 * Safely get an ACF field value with a fallback default.
 *
 * @param string $field_name The field name.
 * @param int|null $post_id  Post ID (null = current post).
 * @param mixed  $default    Default value if field is empty or ACF is missing.
 * @return mixed
 */
function mtaf_get_field(string $field_name, $post_id = null, $default = '') {
    if (!function_exists('get_field')) {
        return $default;
    }
    $value = get_field($field_name, $post_id);
    return (null !== $value && '' !== $value) ? $value : $default;
}

/**
 * Get the affiliate URL from an ACF field for the given post.
 *
 * @param int|null  $post_id    Post ID (null = current post).
 * @param string    $field_name ACF field name storing the URL.
 * @return string
 */
function mtaf_get_affiliate_url($post_id = null, string $field_name = ''): string {
    if (empty($field_name)) {
        return '';
    }
    return mtaf_get_field($field_name, $post_id, '');
}

/**
 * Get a CTA button label from an ACF field with default fallback.
 *
 * @param int|null  $post_id    Post ID (null = current post).
 * @param string    $field_name ACF field name storing the label.
 * @param string    $default    Default label text.
 * @return string
 */
function mtaf_get_cta_label($post_id = null, string $field_name = '', string $default = 'Voir l\'offre'): string {
    if (empty($field_name)) {
        return $default;
    }
    return mtaf_get_field($field_name, $post_id, $default);
}
