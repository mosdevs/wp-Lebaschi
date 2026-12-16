<?php
/** Initial local WordPress install, password is provided only through standard input. */
if ( ! defined( 'WP_CLI' ) || ! WP_CLI || wp_get_environment_type() !== 'local' ) { exit( 1 ); }
if ( is_blog_installed() ) { WP_CLI::success( 'WordPress is already installed.' ); return; }
$password = trim( stream_get_contents( STDIN ) );
if ( strlen( $password ) < 24 ) { WP_CLI::error( 'Missing local administrator credential.' ); }
require_once ABSPATH . 'wp-admin/includes/upgrade.php';
$result = wp_install( 'لباسچی', 'lebaschi_manager', 'admin@lebaschi.test', false, '', $password, 'fa_IR' );
unset( $password );
if ( is_wp_error( $result ) ) { WP_CLI::error( $result->get_error_message() ); }
WP_CLI::success( 'Local WordPress installed. Credentials remain in the private local file.' );
