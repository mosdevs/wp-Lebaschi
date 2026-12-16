<?php
/** Read the local credential from STDIN without exposing it in output or arguments. */
if ( ! defined( 'WP_CLI' ) || ! WP_CLI || wp_get_environment_type() !== 'local' ) { exit( 1 ); }
$password = trim( stream_get_contents( STDIN ) );
if ( strlen( $password ) < 24 ) { WP_CLI::error( 'Local credential missing.' ); }
$user = wp_authenticate( 'lebaschi_manager', $password );
unset( $password );
if ( is_wp_error( $user ) || ! user_can( $user, 'manage_options' ) ) { WP_CLI::error( 'Administrator authentication failed.' ); }
WP_CLI::success( 'Local administrator authenticated without exposing credentials.' );
