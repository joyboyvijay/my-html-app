<?php
//Begin Really Simple Security key
define('RSSSL_KEY', 'avGDktJVDwkom3DzDw5bjBJgDY8JRVOMz4hJYQJcJU8Op3o7O7eXR4ZD1I6POgWO');
//END Really Simple Security key
/**
 * WordPress behind AWS ALB with HTTPS at beyondclouds.io
 * - Detect HTTPS via X-Forwarded-Proto
 * - Force WordPress URLs to https://beyondclouds.io
 * - Avoid redirects to ALB DNS or HTTP
 */

/* ---------- Detect HTTPS correctly behind ALB ---------- */
if (isset($_SERVER['HTTP_X_FORWARDED_PROTO']) && $_SERVER['HTTP_X_FORWARDED_PROTO'] === 'https') {
    $_SERVER['HTTPS'] = 'on';
} else {
    $_SERVER['HTTPS'] = 'off';
}

/* (Optional) pass through real client IP for logs/security */
if (isset($_SERVER['HTTP_X_FORWARDED_FOR'])) {
    $xff = explode(',', $_SERVER['HTTP_X_FORWARDED_FOR']);
    $_SERVER['REMOTE_ADDR'] = trim($xff[0]);
}

/* ---------- Force WordPress URLs to your domain over HTTPS ---------- */
define('WP_HOME',    'https://beyondclouds.io');
define('WP_SITEURL', 'https://beyondclouds.io');

/* Force SSL for admin/login */
define('FORCE_SSL_ADMIN', true);

/* ---------- Cookies (secure over HTTPS) ---------- */
@ini_set('session.cookie_secure', true);
@ini_set('session.cookie_httponly', true);
@ini_set('session.use_only_cookies', true);

/* ---------- Database ---------- */
define('DB_NAME',     'wordpress');
define('DB_USER',     'admin');
define('DB_PASSWORD', '12345678');
define('DB_HOST',     'vijay-stack-mysql.c1i0a0242tb3.ap-south-1.rds.amazonaws.com');
define('DB_CHARSET',  'utf8mb4');
define('DB_COLLATE',  '');

/* ---------- Keys & Salts (replace with real values) ---------- */
define('AUTH_KEY',         'REPLACE_ME');
define('SECURE_AUTH_KEY',  'REPLACE_ME');
define('LOGGED_IN_KEY',    'REPLACE_ME');
define('NONCE_KEY',        'REPLACE_ME');
define('AUTH_SALT',        'REPLACE_ME');
define('SECURE_AUTH_SALT', 'REPLACE_ME');
define('LOGGED_IN_SALT',   'REPLACE_ME');
define('NONCE_SALT',       'REPLACE_ME');

/* ---------- Table prefix ---------- */
$table_prefix = 'wp_';

/* ---------- Debug (prod-safe) ---------- */
define('WP_DEBUG', false);
define('WP_DEBUG_LOG', true);
define('WP_DEBUG_DISPLAY', false);

/* ---------- Bootstrap ---------- */
if (!defined('ABSPATH')) define('ABSPATH', __DIR__ . '/');
require_once ABSPATH . 'wp-settings.php';
