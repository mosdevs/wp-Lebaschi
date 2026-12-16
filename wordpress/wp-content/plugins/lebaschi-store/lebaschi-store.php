<?php
/**
 * Plugin Name: فروشگاه لباسچی
 * Description: سفارش از دایرکت، گالری رنگ‌ها و اندازه‌های قابل ویرایش برای فروشگاه لباسچی.
 * Version: 1.0.0
 * Requires PHP: 8.1
 * Requires Plugins: woocommerce
 * Author: لباسچی
 * License: GPL-2.0-or-later
 * Text Domain: lebaschi-store
 */
defined( 'ABSPATH' ) || exit;

function lc_inquiry_mode() {
    return 'yes' === get_option( 'lc_inquiry_mode', 'yes' );
}

function lc_instagram_url() {
    return esc_url( get_option( 'lc_instagram_url', 'https://www.instagram.com/lebaschi__/' ) );
}

function lcs_media_data( $id ) {
    $id = absint( $id );
    if ( ! $id || ! wp_attachment_is_image( $id ) ) { return null; }
    return [
        'id' => $id,
        'src' => wp_get_attachment_image_url( $id, 'large' ),
        'full' => wp_get_attachment_image_url( $id, 'full' ),
        'alt' => (string) get_post_meta( $id, '_wp_attachment_image_alt', true ),
        'srcset' => wp_get_attachment_image_srcset( $id, 'large' ) ?: '',
        'sizes' => '(max-width: 767px) 100vw, (max-width: 1023px) 60vw, 720px',
        'width' => (int) ( wp_get_attachment_image_src( $id, 'large' )[1] ?? 0 ),
        'height' => (int) ( wp_get_attachment_image_src( $id, 'large' )[2] ?? 0 ),
    ];
}

function lcs_gallery_data( $ids ) {
    return array_values( array_filter( array_map( 'lcs_media_data', array_unique( array_map( 'absint', $ids ) ) ) ) );
}

function lcs_price_text( $price ) {
    return '' === $price ? 'استعلام قیمت' : html_entity_decode( wp_strip_all_tags( wc_price( $price ) ), ENT_QUOTES, get_bloginfo( 'charset' ) );
}

/** Stable storefront data contract. Every value is read from WooCommerce or editable metadata. */
function lc_product_data( $product ) {
    if ( ! function_exists( 'wc_get_product' ) ) { return null; }
    $product = is_numeric( $product ) ? wc_get_product( $product ) : $product;
    if ( ! $product instanceof WC_Product || 'publish' !== $product->get_status() ) { return null; }
    $palette = [ 'navy' => '#202942', 'coffee' => '#776C6A', 'black' => '#111111', 'khaki' => '#B4AD89' ];
    $base_gallery = lcs_gallery_data( array_merge( [ $product->get_image_id() ], $product->get_gallery_image_ids() ) );
    $colors = [];
    foreach ( $product->is_type( 'variable' ) ? $product->get_children() : [] as $child_id ) {
        $variation = wc_get_product( $child_id );
        if ( ! $variation || 'publish' !== $variation->get_status() ) { continue; }
        $slug = $variation->get_attribute( 'pa_color' );
        $raw = $variation->get_attributes();
        $slug = $raw['pa_color'] ?? sanitize_title( $slug );
        $size_slug = $raw['pa_size'] ?? '';
        $color_term = get_term_by( 'slug', $slug, 'pa_color' );
        $size_term = get_term_by( 'slug', $size_slug, 'pa_size' );
        if ( ! isset( $colors[ $slug ] ) ) {
            $ids = wp_parse_id_list( $variation->get_meta( '_lc_gallery_ids' ) );
            $gallery = lcs_gallery_data( $ids ?: [ $variation->get_image_id() ] );
            $colors[ $slug ] = [
                'slug' => $slug,
                'name' => $color_term ? $color_term->name : $slug,
                'hex' => sanitize_hex_color( get_term_meta( $color_term->term_id ?? 0, 'lc_hex', true ) ) ?: ( $palette[ $slug ] ?? '#756F61' ),
                'note' => (string) $variation->get_meta( '_lc_photo_note' ),
                'gallery' => $gallery ?: $base_gallery,
                'sizes' => [],
            ];
        }
        $price = $variation->get_price();
        $colors[ $slug ]['sizes'][] = [
            'slug' => $size_slug,
            'name' => $size_term ? $size_term->name : $size_slug,
            'variationId' => $variation->get_id(),
            'available' => $variation->is_in_stock(),
            'price' => '' === $price ? null : (float) $price,
            'priceText' => lcs_price_text( $price ),
            'measurements' => [
                'chest' => $variation->get_meta( '_lc_chest' ),
                'length' => $variation->get_meta( '_lc_length' ),
                'sleeve' => $variation->get_meta( '_lc_sleeve' ),
            ],
        ];
    }
    $price = $product->get_price();
    return [
        'id' => $product->get_id(),
        'name' => $product->get_name(),
        'url' => get_permalink( $product->get_id() ),
        'code' => (string) $product->get_meta( '_lc_code' ),
        'season' => (string) $product->get_meta( '_lc_season' ),
        'price' => '' === $price ? null : (float) $price,
        'priceText' => lcs_price_text( $price ),
        'summary' => wp_strip_all_tags( $product->get_short_description() ),
        'description' => wp_kses_post( $product->get_description() ),
        'image' => lcs_media_data( $product->get_image_id() ),
        'gallery' => $base_gallery,
        'colors' => array_values( $colors ),
        'inquiry' => lc_inquiry_mode(),
    ];
}

add_filter( 'woocommerce_currencies', static function ( $currencies ) {
    $currencies['IRT'] = 'تومان ایران';
    return $currencies;
} );
add_filter( 'woocommerce_currency_symbol', static function ( $symbol, $currency ) {
    return 'IRT' === $currency ? 'تومان' : $symbol;
}, 10, 2 );
add_filter( 'woocommerce_is_purchasable', static fn( $value ) => lc_inquiry_mode() ? false : $value );
add_filter( 'woocommerce_variation_is_purchasable', static fn( $value ) => lc_inquiry_mode() ? false : $value );
add_filter( 'woocommerce_get_price_html', static function ( $html, $product ) {
    return '' === $product->get_price() ? '<span class="lc-inquiry-price">استعلام قیمت</span>' : $html;
}, 10, 2 );
add_action( 'template_redirect', static function () {
    if ( lc_inquiry_mode() && function_exists( 'is_cart' ) && ( is_cart() || is_checkout() ) && ! is_wc_endpoint_url( 'order-received' ) ) {
        wp_safe_redirect( home_url( '/order/' ), 302 );
        exit;
    }
} );

add_action( 'woocommerce_product_options_general_product_data', static function () {
    echo '<div class="options_group">';
    woocommerce_wp_text_input( [ 'id' => '_lc_code', 'label' => 'کد مدل لباسچی', 'placeholder' => 'ATEN_A' ] );
    woocommerce_wp_text_input( [ 'id' => '_lc_season', 'label' => 'عنوان فصل', 'placeholder' => 'Autumn Collection /// 2026' ] );
    echo '</div>';
} );
add_action( 'woocommerce_admin_process_product_object', static function ( $product ) {
    foreach ( [ '_lc_code', '_lc_season' ] as $key ) {
        if ( isset( $_POST[ $key ] ) ) { $product->update_meta_data( $key, sanitize_text_field( wp_unslash( $_POST[ $key ] ) ) ); }
    }
} );
add_action( 'woocommerce_product_after_variable_attributes', static function ( $loop, $data, $variation ) {
    echo '<div class="form-row form-row-full" style="padding:12px 0;border-top:1px solid #ddd"><strong>اطلاعات رنگ و اندازهٔ لباسچی</strong><p>ابعاد لباس روی سطح صاف، به سانتی‌متر. فیلد خالی به‌معنی نیاز به استعلام است.</p></div>';
    foreach ( [ '_lc_chest' => 'عرض سینه (سانتی‌متر)', '_lc_length' => 'قد لباس (سانتی‌متر)', '_lc_sleeve' => 'طول آستین (سانتی‌متر)', '_lc_gallery_ids' => 'شناسهٔ عکس‌های همین رنگ، با کاما جدا شود', '_lc_photo_note' => 'توضیح عکس رنگ (در صورت استفاده از رنگ دیگر)' ] as $key => $label ) {
        woocommerce_wp_text_input( [
            'id' => $key . '_' . $loop, 'name' => $key . '[' . $loop . ']',
            'label' => $label, 'value' => get_post_meta( $variation->ID, $key, true ),
            'wrapper_class' => 'form-row form-row-full',
            'type' => in_array( $key, [ '_lc_chest', '_lc_length', '_lc_sleeve' ], true ) ? 'number' : 'text',
            'custom_attributes' => in_array( $key, [ '_lc_chest', '_lc_length', '_lc_sleeve' ], true ) ? [ 'min' => 1, 'max' => 300, 'step' => '.1' ] : [],
        ] );
        if ( '_lc_gallery_ids' === $key ) {
            echo '<div class="form-row form-row-full lc-gallery-editor" data-field="_lc_gallery_ids_' . esc_attr( $loop ) . '"><button type="button" class="button lc-gallery-pick">انتخاب تصاویر از رسانه</button> <button type="button" class="button lc-gallery-clear">پاک‌کردن گالری</button><div class="lc-gallery-preview" style="display:flex;gap:8px;flex-wrap:wrap;margin-top:10px"></div></div>';
        }
    }
}, 10, 3 );
add_action( 'woocommerce_save_product_variation', static function ( $variation_id, $loop ) {
    foreach ( [ '_lc_chest', '_lc_length', '_lc_sleeve', '_lc_gallery_ids', '_lc_photo_note' ] as $key ) {
        if ( ! isset( $_POST[ $key ][ $loop ] ) ) { continue; }
        $value = sanitize_text_field( wp_unslash( $_POST[ $key ][ $loop ] ) );
        if ( '_lc_gallery_ids' === $key ) { $value = implode( ',', array_filter( wp_parse_id_list( $value ), 'wp_attachment_is_image' ) ); }
        if ( in_array( $key, [ '_lc_chest', '_lc_length', '_lc_sleeve' ], true ) ) { $value = is_numeric( $value ) && $value > 0 && $value <= 300 ? (string) (float) $value : ''; }
        update_post_meta( $variation_id, $key, $value );
    }
}, 10, 2 );

add_action( 'admin_enqueue_scripts', static function () {
    $screen = get_current_screen();
    if ( ! $screen || 'product' !== $screen->id ) { return; }
    wp_enqueue_media();
    wp_enqueue_script( 'lebaschi-product-admin', plugins_url( 'assets/admin.js', __FILE__ ), [ 'jquery', 'media-views' ], '1.0.0', true );
} );

add_action( 'admin_menu', static function () {
    add_submenu_page( 'woocommerce', 'تنظیمات لباسچی', 'تنظیمات لباسچی', 'manage_woocommerce', 'lebaschi-store', 'lcs_settings_page' );
} );
add_action( 'admin_init', static function () {
    register_setting( 'lebaschi-store', 'lc_inquiry_mode', [ 'sanitize_callback' => static fn( $v ) => 'no' === $v ? 'no' : 'yes', 'default' => 'yes' ] );
    register_setting( 'lebaschi-store', 'lc_instagram_url', [ 'sanitize_callback' => 'esc_url_raw', 'default' => 'https://www.instagram.com/lebaschi__/' ] );
} );
add_filter( 'option_page_capability_lebaschi-store', static fn() => 'manage_woocommerce' );
function lcs_settings_page() {
    if ( ! current_user_can( 'manage_woocommerce' ) ) { return; }
    ?>
    <div class="wrap"><h1>تنظیمات لباسچی</h1><form action="options.php" method="post">
    <?php settings_fields( 'lebaschi-store' ); ?>
    <table class="form-table"><tr><th scope="row">روش سفارش</th><td><label><input type="radio" name="lc_inquiry_mode" value="yes" <?php checked( lc_inquiry_mode() ); ?>> آماده‌کردن پیام سفارش و ارسال توسط مشتری در اینستاگرام</label><br><label><input type="radio" name="lc_inquiry_mode" value="no" <?php checked( ! lc_inquiry_mode() ); ?>> خرید مستقیم ووکامرس</label><p class="description">برای خرید مستقیم ابتدا قیمت و موجودی هر متغیر، حمل‌ونقل و درگاه پرداخت را در ووکامرس تنظیم کنید. فهرست دایرکت، سفارش مالی در ووکامرس ایجاد نمی‌کند.</p></td></tr>
    <tr><th scope="row"><label for="lc_instagram_url">صفحهٔ اینستاگرام</label></th><td><input type="url" class="regular-text code" id="lc_instagram_url" name="lc_instagram_url" value="<?php echo esc_attr( lc_instagram_url() ); ?>" required></td></tr></table>
    <?php submit_button( 'ذخیرهٔ تنظیمات' ); ?></form>
    <h2>به‌روزرسانی کالاها</h2><p>در محصولات ← همهٔ محصولات، رنگ و سایز را در بخش «متغیرها» ویرایش کنید. قیمت خالی با عبارت «استعلام قیمت» نشان داده می‌شود. وضعیت «ناموجود» انتخاب همان رنگ و سایز را غیرفعال می‌کند. برای هر متغیر می‌توانید عکس، گالری و سه اندازهٔ واقعی را ثبت کنید. شناسهٔ عکس در نشانی صفحهٔ ویرایش آن در کتابخانهٔ رسانه دیده می‌شود.</p></div>
    <?php
}

/** Page previews without a dependency on a paid SEO service. */
add_action( 'wp_head', static function () {
    if ( is_admin() || is_404() || is_search() || defined( 'WPSEO_VERSION' ) || defined( 'RANK_MATH_VERSION' ) || defined( 'AIOSEO_VERSION' ) ) { return; }
    $post_id = get_queried_object_id();
    $product = function_exists( 'is_product' ) && is_product() ? wc_get_product( $post_id ) : false;
    $description = get_bloginfo( 'description' );
    $url = is_singular() ? get_permalink( $post_id ) : home_url( '/' );
    $image_id = 0;
    if ( $product ) {
        $description = $product->get_short_description() ?: $product->get_description();
        $image_id = $product->get_image_id();
    } elseif ( is_singular( 'post' ) ) {
        $description = get_the_excerpt( $post_id );
        $image_id = get_post_thumbnail_id( $post_id );
    } elseif ( is_front_page() ) {
        $description = 'لباسچی، تولید تهران. تن‌خور و جزئیات بامبر آتن-آ و بادگیر منجیل را ببین. رنگ و سایزت را انتخاب کن و برای قیمت و موجودی از دایرکت بپرس.';
        $image_id = get_option( 'lc_photos', [] )['aten-3'] ?? 0;
    } elseif ( is_home() ) {
        $url = get_permalink( get_option( 'page_for_posts' ) );
        $description = 'مجلهٔ لباسچی، روایت لباس از تراس و راه‌پله تا پردهٔ قرمز. تن‌خور مدل‌ها، جزئیات و پشت‌صحنهٔ لباسچی را ببین.';
        $image_id = get_option( 'lc_photos', [] )['stairs-5'] ?? 0;
    } elseif ( function_exists( 'is_shop' ) && is_shop() ) {
        $url = get_permalink( wc_get_page_id( 'shop' ) );
        $description = 'مدل‌ها، رنگ‌ها و تن‌خور لباسچی. بامبر آتن-آ و بادگیر منجیل را ببین و رنگ و سایز مناسب خودت را انتخاب کن. قیمت و موجودی با استعلام از دایرکت.';
        $image_id = get_option( 'lc_photos', [] )['manjil-4'] ?? 0;
    } elseif ( is_page() ) {
        $slug = get_post_field( 'post_name', $post_id );
        $descriptions = [
            'collection' => 'مجموعه‌های لباسچی. آتن-آ در قاب پردهٔ قرمز و منجیل روی تراس و راه‌پله. تن‌خور، رنگ‌ها و جزئیات هر مدل را از نزدیک ببین.',
            'about' => 'حواسمون به لباست هست. داستان لباسچی، تولید تهران. چاپ لیبل، پشت‌صحنهٔ عکاسی و گفت‌وگوهای خیابانی را ببین.',
            'size-guide' => 'راهنمای اندازه‌گیری لباس برای انتخاب سایز آتن-آ و منجیل. عرض سینه، قد و آستین را اندازه بگیر و اندازهٔ تأییدشده را از لباسچی بپرس.',
            'contact' => 'راه تماس و روش سفارش از لباسچی. مدل، رنگ و سایز را انتخاب کن، مشخصات را کپی کن و قیمت، موجودی و زمان ارسال را در دایرکت هماهنگ کن.',
        ];
        $description = $descriptions[ $slug ] ?? get_bloginfo( 'description' );
        $image_id = get_option( 'lc_photos', [] )['aten-3'] ?? 0;
    }
    $description = preg_replace( '/\s+/u', ' ', wp_strip_all_tags( strip_shortcodes( $description ) ) );
    $description = wp_html_excerpt( trim( $description ), 180, '…' );
    $title = wp_get_document_title();
    echo '<meta name="description" content="' . esc_attr( $description ) . '">' . "\n";
    foreach ( [ 'og:locale' => 'fa_IR', 'og:site_name' => get_bloginfo( 'name' ), 'og:type' => is_singular( 'post' ) ? 'article' : 'website', 'og:title' => $title, 'og:description' => $description, 'og:url' => $url ] as $name => $value ) {
        echo '<meta property="' . esc_attr( $name ) . '" content="' . esc_attr( $value ) . '">' . "\n";
    }
    if ( $image_id ) {
        $image = wp_get_attachment_image_src( $image_id, 'large' );
        if ( $image ) {
            echo '<meta property="og:image" content="' . esc_url( $image[0] ) . '">' . "\n";
            echo '<meta property="og:image:width" content="' . (int) $image[1] . '">' . "\n";
            echo '<meta property="og:image:height" content="' . (int) $image[2] . '">' . "\n";
            echo '<meta property="og:image:alt" content="' . esc_attr( get_post_meta( $image_id, '_wp_attachment_image_alt', true ) ) . '">' . "\n";
        }
    }
    if ( ! is_singular() && ( is_home() || ( function_exists( 'is_shop' ) && is_shop() ) ) ) {
        if ( get_query_var( 'paged' ) > 1 ) { $url = get_pagenum_link( get_query_var( 'paged' ) ); }
        echo '<link rel="canonical" href="' . esc_url( $url ) . '">' . "\n";
    }
}, 6 );

// Personal lists and account pages do not belong in public search results after launch.
add_filter( 'wp_robots', static function ( $robots ) {
    if ( is_page( [ 'favorites', 'order', 'my-account', 'cart', 'checkout' ] ) ) { $robots['noindex'] = true; }
    return $robots;
} );

// Custom product templates may omit the standard summary hook. Use WooCommerce's own schema builder once.
add_action( 'wp_footer', static function () {
    if ( ! function_exists( 'WC' ) || ! WC()->structured_data || ! function_exists( 'is_product' ) || ! is_product() || did_action( 'woocommerce_single_product_summary' ) ) { return; }
    $product = wc_get_product( get_queried_object_id() );
    if ( $product ) { WC()->structured_data->generate_product_data( $product ); }
}, 8 );
add_filter( 'woocommerce_structured_data_product', static function ( $data ) {
    if ( lc_inquiry_mode() ) { unset( $data['offers'] ); }
    return $data;
} );
