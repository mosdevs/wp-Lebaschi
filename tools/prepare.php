<?php
// Generate once per install. Never print a password to stdout.
if ( PHP_SAPI !== 'cli' ) { exit; }
chdir( dirname( __DIR__ ) );
umask( 0077 );
if ( ! is_dir( '.local' ) ) { mkdir( '.local', 0700 ); }
if ( ! file_exists( '.env' ) ) {
    $vars = [
        'DB_PASSWORD' => bin2hex( random_bytes( 28 ) ),
        'DB_ROOT_PASSWORD' => bin2hex( random_bytes( 32 ) ),
        'AUTH_SEED' => bin2hex( random_bytes( 48 ) ),
        'LOCAL_UID' => function_exists( 'posix_getuid' ) ? posix_getuid() : 1000,
        'LOCAL_GID' => function_exists( 'posix_getgid' ) ? posix_getgid() : 1000,
        'SITE_PORT' => 8090,
    ];
    $fp = fopen( '.env', 'x' );
    foreach ( $vars as $key => $value ) { fwrite( $fp, "$key=$value
" ); }
    fclose( $fp );
}
if ( ! is_file( 'wordpress/wp-config.php' ) ) { copy( 'tools/wp-config-local.php', 'wordpress/wp-config.php' ); }
if ( ! file_exists( '.local/admin.txt' ) ) {
    $port = parse_ini_file( '.env', false, INI_SCANNER_RAW )['SITE_PORT'];
    $password = strtr( base64_encode( random_bytes( 24 ) ), '+/', '-_' );
    $handle = fopen( '.local/admin.txt', 'x' );
    fwrite( $handle, "http://127.0.0.1:$port/wp-admin/
Username: lebaschi_manager
Password: $password
" );
    fclose( $handle );
}
