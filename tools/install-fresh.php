<?php
/** Bootstrap only for a brand-new local database. Does not run against an installed site. */
if ( ! defined( 'WP_CLI' ) || ! WP_CLI ) { exit( 1 ); }
define( 'WP_INSTALLING', true );
require '/var/www/html/wp-load.php';
require __DIR__ . '/install.php';
