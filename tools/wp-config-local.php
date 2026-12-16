<?php
// Local Docker installation. Secrets stay outside the web root.
foreach ( [ 'HOST', 'NAME', 'USER', 'PASSWORD' ] as $key ) {
    define( 'DB_' . $key, getenv( 'WORDPRESS_DB_' . $key ) );
}
define( 'DB_CHARSET', 'utf8mb4' );
define( 'DB_COLLATE', '' );
$table_prefix = 'lc_';
$seed = getenv( 'WORDPRESS_AUTH_SEED' );
if ( ! $seed || ! DB_PASSWORD ) {
    http_response_code( 503 );
    exit( 'Run this local site through Docker Compose.' );
}
foreach ( [ 'AUTH_KEY','SECURE_AUTH_KEY','LOGGED_IN_KEY','NONCE_KEY','AUTH_SALT','SECURE_AUTH_SALT','LOGGED_IN_SALT','NONCE_SALT' ] as $key ) {
    define( $key, hash_hmac( 'sha512', $key, $seed ) );
}
unset( $key, $seed );
define( 'WP_HOME', getenv( 'WORDPRESS_SITE_URL' ) );
define( 'WP_SITEURL', WP_HOME );
define( 'WP_ENVIRONMENT_TYPE', 'local' );
define( 'WP_DEBUG', false );
define( 'WP_DEBUG_DISPLAY', false );
define( 'DISALLOW_FILE_EDIT', true );
define( 'FS_METHOD', 'direct' );
define( 'WP_MEMORY_LIMIT', '256M' );
define( 'WP_MAX_MEMORY_LIMIT', '512M' );
if ( ! defined( 'ABSPATH' ) ) {
    define( 'ABSPATH', __DIR__ . '/' );
}
require_once ABSPATH . 'wp-settings.php';
