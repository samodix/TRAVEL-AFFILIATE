<?php
/**
 * Utility helpers for the theme.
 *
 * @package Morocco_Trip_Finder
 * @since 0.1.0
 */

defined('ABSPATH') || exit;

/**
 * Get a placeholder image URL by category.
 *
 * @param string $type Image type (hero, card, cta).
 * @return string
 */
function mtf_get_placeholder_image(string $type = 'card'): string {
    $images = array(
        'hero' => 'https://placehold.co/1920x800/0F172A/FAF7F0?text=Morocco+Trip+Finder',
        'card' => 'https://placehold.co/600x400/1E3A8A/FAF7F0?text=Morocco',
        'cta'  => 'https://placehold.co/1920x400/C96F45/FAF7F0?text=Planifiez+votre+voyage',
    );

    return $images[$type] ?? $images['card'];
}

/**
 * Sanitize a phone number for tel: links.
 *
 * @param string $phone Raw phone number.
 * @return string
 */
function mtf_sanitize_phone(string $phone): string {
    return preg_replace('/[^\d+]/', '', $phone);
}

/**
 * Get a localized country label.
 *
 * @param string $code Country code.
 * @return string
 */
function mtf_country_label(string $code): string {
    $labels = array(
        'fr' => 'France',
        'uk' => 'Royaume-Uni',
        'us' => 'États-Unis',
        'de' => 'Allemagne',
        'es' => 'Espagne',
    );

    return $labels[strtolower($code)] ?? $code;
}
