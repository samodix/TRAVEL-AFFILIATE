<?php
/**
 * Configuration WordPress pour l'environnement staging (Google Cloud).
 *
 * Utilisation :
 *   cp wp-config-sample-staging.php wp-config.php
 *   nano wp-config.php  # modifier DB_USER, DB_PASSWORD, et les salts
 *
 * IMPORTANT :
 * - wp-config.php est dans .gitignore — ne jamais le committer
 * - Générer les salts depuis https://api.wordpress.org/secret-key/1.1/salt/
 * - Ne pas utiliser ces valeurs en production
 *
 * @package TRAVEL_AFFILIATE
 * @since 0.2.6
 */

// ---- Base de données (staging) ----
define('DB_NAME',     'travel_affiliate');
define('DB_USER',     'travel_affiliate_user');
define('DB_PASSWORD', 'change_me');
define('DB_HOST',     'localhost');
define('DB_CHARSET',  'utf8mb4');
define('DB_COLLATE',  '');

// ---- Clés secrètes et salts ----
// À générer depuis https://api.wordpress.org/secret-key/1.1/salt/
// et à remplacer dans wp-config.php
define('AUTH_KEY',         'générer-depuis-wordpress-secret-key-service');
define('SECURE_AUTH_KEY',  'générer-depuis-wordpress-secret-key-service');
define('LOGGED_IN_KEY',    'générer-depuis-wordpress-secret-key-service');
define('NONCE_KEY',        'générer-depuis-wordpress-secret-key-service');
define('AUTH_SALT',        'générer-depuis-wordpress-secret-key-service');
define('SECURE_AUTH_SALT', 'générer-depuis-wordpress-secret-key-service');
define('LOGGED_IN_SALT',   'générer-depuis-wordpress-secret-key-service');
define('NONCE_SALT',       'générer-depuis-wordpress-secret-key-service');

// ---- Préfixe table ----
$table_prefix = 'wp_';

// ---- Debug (staging uniquement) ----
define('WP_DEBUG',         true);
define('WP_DEBUG_LOG',     true);
define('WP_DEBUG_DISPLAY', false);
define('DISALLOW_FILE_EDIT', true);

// ---- Réglages supplémentaires ----
define('WP_AUTO_UPDATE_CORE', false);
define('WP_POST_REVISIONS', 5);
define('FORCE_SSL_ADMIN', false); // Mettre true si HTTPS configuré

// ---- Arrêter ici ----
if (!defined('ABSPATH')) {
    define('ABSPATH', __DIR__ . '/');
}
require_once ABSPATH . 'wp-settings.php';
