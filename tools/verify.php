<?php
/** Functional database and storefront contract verification without changing authored data. */
if ( ! defined( 'WP_CLI' ) || ! WP_CLI ) { exit( 1 ); }
$GLOBALS['lcs_check_count'] = 0;
function lcs_assert( $condition, $message ) {
    if ( ! $condition ) { WP_CLI::error( $message ); }
    ++$GLOBALS['lcs_check_count'];
    WP_CLI::log( '✓ ' . $message );
}
lcs_assert( class_exists( 'WooCommerce' ), 'WooCommerce active' );
lcs_assert( function_exists( 'lc_product_data' ), 'Store plugin active' );
lcs_assert( 'لباسچی' === get_option( 'blogname' ), 'Persian site title' );
lcs_assert( 'fa_IR' === get_option( 'WPLANG' ), 'Persian WordPress locale' );
lcs_assert( 'Asia/Tehran' === get_option( 'timezone_string' ), 'Tehran timezone' );
lcs_assert( 'IRT' === get_woocommerce_currency(), 'Toman currency' );
lcs_assert( 'no' === get_option( 'woocommerce_coming_soon' ), 'Store visible to local visitors' );
lcs_assert( lc_inquiry_mode(), 'Inquiry mode enabled' );
lcs_assert( '0' === (string) get_option( 'blog_public' ), 'Local site not indexed' );
$ids = get_option( 'lc_products' );
foreach ( [ 'aten' => 3, 'manjil' => 4 ] as $key => $expected_count ) {
    $product = wc_get_product( $ids[ $key ] );
    lcs_assert( $product && $product->is_type( 'variable' ), $key . ' real variable WooCommerce product' );
    lcs_assert( $expected_count === count( $product->get_children() ), $key . ' correct variation count' );
    lcs_assert( '' === $product->get_price(), $key . ' no invented price' );
    lcs_assert( ! $product->is_purchasable(), $key . ' no financial checkout in inquiry mode' );
    $data = lc_product_data( $product );
    lcs_assert( $data['id'] === $product->get_id() && $data['price'] === null && $data['inquiry'], $key . ' storefront contract valid' );
    lcs_assert( count( $data['gallery'] ) > 2, $key . ' real photo gallery' );
    foreach ( $data['colors'] as $color ) {
        lcs_assert( count( $color['gallery'] ) > 1 && ! empty( $color['gallery'][0]['alt'] ), $key . ' ' . $color['slug'] . ' responsive gallery with alt text' );
        foreach ( $color['gallery'] as $image ) { lcs_assert( is_file( get_attached_file( $image['id'] ) ), 'Attachment #' . $image['id'] . ' original present' ); }
        foreach ( $color['sizes'] as $size ) {
            $variation = wc_get_product( $size['variationId'] );
            lcs_assert( $variation && ! $variation->is_purchasable(), $key . '/' . $color['slug'] . '/' . $size['slug'] . ' inquiry only' );
            lcs_assert( '' === $size['measurements']['chest'] && '' === $size['measurements']['length'] && '' === $size['measurements']['sleeve'], 'Unconfirmed measurements left empty' );
        }
        if ( 'aten' === $key && 'black' === $color['slug'] ) { lcs_assert( str_contains( $color['note'], 'سرمه‌ای' ), 'Missing black Aten photo disclosed' ); }
    }
}
foreach ( get_option( 'lc_pages' ) as $slug => $id ) { lcs_assert( 'publish' === get_post_status( $id ), $slug . ' page published' ); }
lcs_assert( 3 === count( get_posts( [ 'post_type' => 'post', 'post_status' => 'publish', 'numberposts' => -1 ] ) ), 'Three original journal articles' );
$admin = get_user_by( 'login', 'lebaschi_manager' );
lcs_assert( $admin && user_can( $admin, 'manage_options' ), 'Administrator account exists' );
lcs_assert( get_option( 'page_for_posts' ) === (string) get_option( 'lc_pages' )['journal'] || (int) get_option( 'page_for_posts' ) === (int) get_option( 'lc_pages' )['journal'], 'Journal uses posts index' );
WP_CLI::success( $GLOBALS['lcs_check_count'] . ' checks passed.' );
