<?php
// Accept a new local login only on standard input. Do not use command-line arguments.
if ( ! defined( 'WP_CLI' ) || ! WP_CLI || wp_get_environment_type() !== 'local' ) { exit( 1 ); }
$user = get_user_by( 'login', 'lebaschi_manager' );
$password = trim( stream_get_contents( STDIN ) );
if ( ! $user || strlen( $password ) < 24 ) { WP_CLI::error( 'Missing credentials.' ); }
wp_set_password( $password, $user->ID );
if ( ! wp_check_password( $password, get_userdata( $user->ID )->user_pass, $user->ID ) ) { WP_CLI::error( 'Password verification failed.' ); }
WP_CLI::success( 'Administrator password stored and verified.' );
