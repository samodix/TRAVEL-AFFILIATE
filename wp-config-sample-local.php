<?php
/**
 * Configuration locale pour l'installation WordPress TRAVEL-AFFILIATE.
 *
 * Ce fichier sert de modèle pour wp-config.php en environnement local.
 * À copier vers wp-config.php après installation WordPress :
 *   cp wp-config-sample-local.php wp-config.php
 *
 * IMPORTANT :
 * - Ne pas committer wp-config.php (il est dans .gitignore)
 * - Ce fichier (wp-config-sample-local.php) peut être versionné
 * - Générer les salts/keys depuis https://api.wordpress.org/secret-key/1.1/salt/
 * - Ne pas utiliser ces valeurs en production
 *
 * @package TRAVEL_AFFILIATE
 * @since 0.2.5
 */

// ---- Base de données (XAMPP par défaut) ----
define('DB_NAME',     'travel_affiliate');
define('DB_USER',     'root');
define('DB_PASSWORD', '');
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

// ---- Debug (local uniquement) ----
define('WP_DEBUG',         true);
define('WP_DEBUG_LOG',     true);
define('WP_DEBUG_DISPLAY', false);
define('DISALLOW_FILE_EDIT', true);

// ---- Réglages supplémentaires pour local ----
define('WP_AUTO_UPDATE_CORE', false);
define('WP_POST_REVISIONS', 5);

// ---- Arrêter ici ----
if (!defined('ABSPATH')) {
    define('ABSPATH', __DIR__ . '/');
}
require_once ABSPATH . 'wp-settings.php';
