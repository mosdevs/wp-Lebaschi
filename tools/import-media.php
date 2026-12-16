<?php
if ( ! defined( 'WP_CLI' ) || ! WP_CLI ) { exit( 1 ); }
require_once ABSPATH . 'wp-admin/includes/media.php';
require_once ABSPATH . 'wp-admin/includes/image.php';
require_once ABSPATH . 'wp-admin/includes/file.php';
// Use uncropped responsive derivatives in the storefront and keep the source for zoom.
add_filter( 'intermediate_image_sizes_advanced', function ( $sizes ) {
    return array_intersect_key( $sizes, array_flip( [ 'thumbnail', 'medium', 'medium_large', 'large', '1536x1536' ] ) );
} );
add_filter( 'image_editor_output_format', static fn() => [ 'image/jpeg' => 'image/webp' ] );
add_filter( 'wp_editor_set_quality', static fn() => 84 );
$map = get_option( 'lc_photos', [] );
foreach ( array_merge( glob( '/photos/*.jpg' ), glob( '/photos/*.mp4' ) ) as $file ) {
    $key = pathinfo( $file, PATHINFO_FILENAME );
    if ( isset( $map[ $key ] ) && get_post_type( $map[ $key ] ) === 'attachment' ) { continue; }
    $tmp = wp_tempnam( basename( $file ) );
    if ( ! copy( $file, $tmp ) ) { WP_CLI::error( 'Cannot read ' . $key ); }
    $attachment = media_handle_sideload( [ 'name' => 'lebaschi-' . basename( $file ), 'tmp_name' => $tmp ], 0 );
    if ( is_wp_error( $attachment ) ) { WP_CLI::error( $attachment->get_error_message() ); }
    $map[ $key ] = $attachment;
    update_option( 'lc_photos', $map );
    WP_CLI::log( $key . ' ' . $attachment . ' ' . basename( get_attached_file( $attachment ) ) );
}
WP_CLI::success( count( $map ) . ' media items.' );
