<?php
/** Run with tools/wp eval-file /project/seed.php. Existing authored records are kept. */
if ( ! defined( 'WP_CLI' ) || ! WP_CLI ) { exit( 1 ); }
if ( ! class_exists( 'WooCommerce' ) || ! function_exists( 'lc_product_data' ) ) { WP_CLI::error( 'Activate WooCommerce and lebaschi-store first.' ); }
$photos = get_option( 'lc_photos', [] );
if ( count( $photos ) < 30 ) { WP_CLI::error( 'Import original brand media first.' ); }
foreach ( [
    'blogname' => 'لباسچی', 'blogdescription' => 'حواسمون به لباست هست. تولید تهران.',
    'timezone_string' => 'Asia/Tehran', 'date_format' => 'j F Y', 'time_format' => 'H:i',
    'WPLANG' => 'fa_IR', 'blog_public' => 0, 'users_can_register' => 0,
    'default_comment_status' => 'closed', 'default_ping_status' => 'closed',
    'woocommerce_currency' => 'IRT', 'woocommerce_price_num_decimals' => 0,
    'woocommerce_currency_pos' => 'right_space', 'woocommerce_default_country' => 'IR',
    'woocommerce_store_address' => '', 'woocommerce_store_city' => 'تهران',
    'woocommerce_enable_reviews' => 'no', 'woocommerce_calc_taxes' => 'no',
    'woocommerce_coming_soon' => 'no', 'woocommerce_store_pages_only' => 'no',
    'woocommerce_task_list_hidden' => 'yes', 'woocommerce_allow_tracking' => 'no',
    'woocommerce_enable_guest_checkout' => 'yes', 'woocommerce_enable_checkout_login_reminder' => 'yes',
    'woocommerce_enable_myaccount_registration' => 'no',
    'woocommerce_enable_signup_and_login_from_checkout' => 'no',
] as $key => $value ) { update_option( $key, $value ); }
add_option( 'lc_inquiry_mode', 'yes' );
add_option( 'lc_instagram_url', 'https://www.instagram.com/lebaschi__/' );
update_option( 'permalink_structure', '/%postname%/' );
$admin = get_user_by( 'login', 'lebaschi_manager' );
if ( $admin ) { wp_update_user( [ 'ID' => $admin->ID, 'display_name' => 'لباسچی', 'nickname' => 'لباسچی', 'user_nicename' => 'lebaschi' ] ); }
$attributes = [];
foreach ( [ 'color' => 'رنگ', 'size' => 'سایز' ] as $slug => $name ) {
    $taxonomy = 'pa_' . $slug;
    $id = wc_attribute_taxonomy_id_by_name( $taxonomy );
    if ( ! $id ) {
        $id = wc_create_attribute( [ 'name' => $name, 'slug' => $slug, 'type' => 'select', 'order_by' => 'menu_order', 'has_archives' => false ] );
        if ( is_wp_error( $id ) ) { WP_CLI::error( $id->get_error_message() ); }
    }
    if ( ! taxonomy_exists( $taxonomy ) ) { register_taxonomy( $taxonomy, [ 'product' ], [ 'label' => $name, 'hierarchical' => false, 'show_ui' => false ] ); }
    $attributes[ $slug ] = $id;
}
$terms = [];
foreach ( [
    'color' => [ 'navy' => 'سرمه‌ای', 'coffee' => 'نسکافه‌ای', 'black' => 'مشکی', 'khaki' => 'خاکی' ],
    'size' => [ 'free' => 'فری‌سایز ۳۶ تا ۴۴', 's' => 'S', 'm' => 'M' ],
] as $attribute => $items ) {
    foreach ( $items as $slug => $name ) {
        $term = get_term_by( 'slug', $slug, 'pa_' . $attribute );
        if ( ! $term ) {
            $new = wp_insert_term( $name, 'pa_' . $attribute, [ 'slug' => $slug ] );
            if ( is_wp_error( $new ) ) { WP_CLI::error( $new->get_error_message() ); }
            $terms[ $attribute ][ $slug ] = (int) $new['term_id'];
        } else { $terms[ $attribute ][ $slug ] = $term->term_id; }
    }
}
foreach ( [ 'navy' => '#202942', 'coffee' => '#776C6A', 'black' => '#111111', 'khaki' => '#B4AD89' ] as $slug => $hex ) { add_term_meta( $terms['color'][ $slug ], 'lc_hex', $hex, true ); }
$models = [
    'aten' => [
        'slug' => 'aten-a', 'name' => 'بامبر آتن-آ', 'code' => 'ATEN_A', 'season' => 'Autumn Collection /// 2026',
        'summary' => 'بامبر آستردار با پارچهٔ TC، ترکیب پنبه و پلی‌استر. سه رنگ، یک فری‌سایز ۳۶ تا ۴۴.',
        'description' => '<p>بامبر آتن-آ با پارچهٔ TC از ترکیب پنبه و پلی‌استر و آستر معرفی شده است. یقهٔ ایستاده، زیپ جلو و فرم جمع‌شدهٔ پایین لباس در عکس‌های مجموعه دیده می‌شوند.</p><p>این مدل در سه رنگ مشکی، سرمه‌ای و نسکافه‌ای و یک فری‌سایز با بازهٔ اعلام‌شدهٔ ۳۶ تا ۴۴ معرفی شده است. اندازهٔ واقعی لباس و موجودی روز هر رنگ را پیش از سفارش از دایرکت بپرسید.</p><p>برای نگهداری، دستور شست‌وشوی برچسب داخل لباس را دنبال کنید. جزئیات شست‌وشو پس از دریافت برچسب تأییدشده به سایت اضافه می‌شود.</p>',
        'colors' => [ 'navy', 'coffee', 'black' ], 'sizes' => [ 'free' ],
        'image' => 'aten-3', 'gallery' => [ 'aten-5', 'aten-7', 'aten-8', 'aten-2', 'aten-6', 'aten-4' ],
        'color_galleries' => [
            'navy' => [ 'aten-3', 'aten-5', 'aten-7', 'aten-8', 'aten-1' ],
            'coffee' => [ 'aten-2', 'aten-6', 'aten-4' ], 'black' => [ 'aten-3', 'aten-7' ],
        ],
        'notes' => [ 'black' => 'عکس رنگ مشکی هنوز در دسترس نیست. این تصاویر تن‌خور آتن-آ را در رنگ سرمه‌ای نشان می‌دهند.' ],
    ],
    'manjil' => [
        'slug' => 'manjil', 'name' => 'بادگیر منجیل', 'code' => 'MANJIL', 'season' => 'Winter Collection /// 2026',
        'summary' => 'بادگیر کلاه‌دار دولایه با آستر تنفسی، در رنگ‌های خاکی و مشکی و سایزهای S و M.',
        'description' => '<p>منجیل یک بادگیر کلاه‌دار دولایه با آستر تنفسی است. بند تنظیم کلاه، جیب‌های جلو و نشان کوچک کره روی سینه، جزئیات قابل مشاهدهٔ این مدل هستند.</p><p>خاکی و مشکی در دو سایز S و M معرفی شده‌اند. از عکس‌های ایستاده و نشستهٔ تراس تا نماهای راه‌پله، فرم لباس را در حرکت ببینید. برای انتخاب سایز، اندازهٔ لباس مشابه خود را روی سطح صاف بگیرید و اندازهٔ همان رنگ را از دایرکت بپرسید.</p><p>موجودی، قیمت و زمان ارسال پس از استعلام مشخص می‌شوند. برای نگهداری، برچسب داخل لباس را مبنا قرار دهید.</p>',
        'colors' => [ 'khaki', 'black' ], 'sizes' => [ 's', 'm' ],
        'image' => 'manjil-4', 'gallery' => [ 'manjil-1', 'manjil-2', 'manjil-5', 'duo-1', 'duo-2', 'stairs-3', 'stairs-5' ],
        'color_galleries' => [
            'khaki' => [ 'manjil-4', 'manjil-1', 'manjil-2', 'manjil-3', 'manjil-5', 'stairs-2' ],
            'black' => [ 'duo-1', 'duo-2', 'stairs-3', 'stairs-1', 'stairs-5' ],
        ], 'notes' => [],
    ],
];
$products = get_option( 'lc_products', [] );
foreach ( $models as $key => $model ) {
    if ( ! empty( $products[ $key ] ) && wc_get_product( $products[ $key ] ) ) { WP_CLI::log( 'Keep product ' . $key . ' #' . $products[ $key ] ); continue; }
    $existing = get_page_by_path( $model['slug'], OBJECT, 'product' );
    if ( $existing ) { $products[ $key ] = $existing->ID; continue; }
    $product = new WC_Product_Variable();
    $product->set_name( $model['name'] );
    $product->set_slug( $model['slug'] );
    $product->set_status( 'publish' );
    $product->set_catalog_visibility( 'visible' );
    $product->set_description( $model['description'] );
    $product->set_short_description( $model['summary'] );
    $product->set_sku( $model['code'] );
    $product->set_image_id( $photos[ $model['image'] ] );
    $product->set_gallery_image_ids( array_map( static fn( $k ) => $photos[ $k ], $model['gallery'] ) );
    $product->set_reviews_allowed( false );
    $product->set_manage_stock( false );
    $product->set_stock_status( 'instock' );
    $attrs = [];
    foreach ( [ 'color' => 'colors', 'size' => 'sizes' ] as $attr => $plural ) {
        $obj = new WC_Product_Attribute();
        $obj->set_id( $attributes[ $attr ] );
        $obj->set_name( 'pa_' . $attr );
        $obj->set_options( array_map( static fn( $slug ) => $terms[ $attr ][ $slug ], $model[ $plural ] ) );
        $obj->set_visible( true );
        $obj->set_variation( true );
        $attrs[] = $obj;
    }
    $product->set_attributes( $attrs );
    $product->update_meta_data( '_lc_code', $model['code'] );
    $product->update_meta_data( '_lc_season', $model['season'] );
    $product->update_meta_data( '_lc_stock_confirmed', 'no' );
    $id = $product->save();
    foreach ( $model['colors'] as $color ) {
        foreach ( $model['sizes'] as $size ) {
            $variation = new WC_Product_Variation();
            $variation->set_parent_id( $id );
            $variation->set_status( 'publish' );
            $variation->set_attributes( [ 'pa_color' => $color, 'pa_size' => $size ] );
            $variation->set_regular_price( '' );
            $variation->set_manage_stock( false );
            // Enables inquiry selection only. No confirmed stock is claimed by the storefront.
            $variation->set_stock_status( 'instock' );
            $variation->set_image_id( $photos[ $model['color_galleries'][ $color ][0] ] );
            $variation->update_meta_data( '_lc_gallery_ids', implode( ',', array_map( static fn( $k ) => $photos[ $k ], $model['color_galleries'][ $color ] ) ) );
            $variation->update_meta_data( '_lc_photo_note', $model['notes'][ $color ] ?? '' );
            $variation->save();
        }
    }
    WC_Product_Variable::sync( $id );
    $products[ $key ] = $id;
    update_option( 'lc_products', $products );
    WP_CLI::log( 'Created product ' . $key . ' #' . $id );
}
update_option( 'lc_products', $products );
$alts = [
    'aten-1' => 'بامبر سرمه‌ای آتن-آ روی تن مدل در مقابل پردهٔ قرمز', 'aten-2' => 'نمای روبه‌روی بامبر نسکافه‌ای آتن-آ',
    'aten-3' => 'نمای تمام‌قد بامبر سرمه‌ای آتن-آ و شلوار خاکستری', 'aten-4' => 'یقه و زیپ بامبر نسکافه‌ای در نور روز',
    'aten-5' => 'تن‌خور روبه‌روی بامبر سرمه‌ای با پس‌زمینهٔ قرمز', 'aten-6' => 'دست روی زیپ بامبر نسکافه‌ای آتن-آ',
    'aten-7' => 'نمای نزدیک یقهٔ ایستاده و زیپ بامبر سرمه‌ای', 'aten-8' => 'تن‌خور بامبر سرمه‌ای با نگاه به کنار',
    'bomber-1' => 'کاور ویدئوی معرفی بامبر آتن-آ', 'bts-1' => 'پشت‌صحنهٔ عکاسی و نتیجه در یک قاب دوتکه',
    'duo-1' => 'بادگیر مشکی منجیل در میان نرده‌های چوبی', 'duo-2' => 'بالاکشیدن کلاه بادگیر مشکی منجیل',
    'duo-3' => 'دو مدل با بادگیرهای خاکی و مشکی در راه‌پلهٔ پیچ‌دار', 'duo-4' => 'بادگیر خاکی منجیل در نور گرم راه‌پله',
    'duo-5' => 'نمای بالا از بادگیر خاکی در پیچ راه‌پله', 'manjil-1' => 'بادگیر خاکی منجیل هنگام نشستن روی تراس',
    'manjil-2' => 'فرم بادگیر خاکی هنگام تکیه‌دادن روی تراس', 'manjil-3' => 'تن‌خور بادگیر خاکی در حالت نشسته روی نیمکت',
    'manjil-4' => 'نمای ایستادهٔ بادگیر خاکی منجیل روی تراس آجری', 'manjil-5' => 'نمای نیم‌رخ بادگیر خاکی منجیل در حالت نشسته',
    'print-1' => 'چاپ لیبل لباسچی با نوشتهٔ صورتی روی تصویر', 'stairs-1' => 'پرترهٔ مدل با بادگیر مشکی منجیل روی پله',
    'stairs-2' => 'نگاه مدل با بادگیر خاکی به بالا در راه‌پله', 'stairs-3' => 'بادگیر مشکی منجیل از بالای راه‌پله',
    'stairs-4' => 'حرکت دو مدل در راه‌پله با بادگیر منجیل', 'stairs-5' => 'مقایسهٔ بادگیر مشکی و خاکی از بالای راه‌پله',
    'start-1' => 'نمای بالا از دو نفر و اسکیت روی آسفالت', 'street1-1' => 'کاور پرسش خیابانی لباسچی زیر آسمان آبی',
    'street2-1' => 'گفت‌وگوی خیابانی کنار تابلوی پر از برچسب', 'wind-1' => 'تنظیم کلاه بادگیر خاکی با پردهٔ قرمز در پس‌زمینه',
];
foreach ( $alts as $key => $alt ) {
    $id = $photos[ $key ];
    if ( ! get_post_meta( $id, '_wp_attachment_image_alt', true ) ) { update_post_meta( $id, '_wp_attachment_image_alt', $alt ); wp_update_post( [ 'ID' => $id, 'post_title' => $alt ] ); }
}
function lcs_seed_page( $slug, $title, $content = '' ) {
    $page = get_page_by_path( $slug );
    if ( $page ) {
        if ( in_array( $slug, [ 'shop', 'cart', 'checkout', 'my-account', 'privacy-policy' ], true ) && ! get_post_meta( $page->ID, '_lc_seeded', true ) ) {
            wp_update_post( [ 'ID' => $page->ID, 'post_title' => $title, 'post_content' => $content, 'post_status' => 'publish', 'comment_status' => 'closed' ] );
            update_post_meta( $page->ID, '_lc_seeded', 1 );
        }
        return $page->ID;
    }
    $id = wp_insert_post( [ 'post_type' => 'page', 'post_title' => $title, 'post_name' => $slug, 'post_content' => $content, 'post_status' => 'publish', 'comment_status' => 'closed', 'post_author' => 1 ], true );
    if ( is_wp_error( $id ) ) { WP_CLI::error( $id->get_error_message() ); }
    update_post_meta( $id, '_lc_seeded', 1 );
    return $id;
}
$privacy = '<h2>حریم خصوصی در لباسچی</h2><p>در این نسخهٔ محلی، سفارش با آماده‌کردن یک پیام و ارسال آن توسط خود شما در اینستاگرام انجام می‌شود. کلیک روی پیوند اینستاگرام، شما را به سرویس متعلق به Meta منتقل می‌کند و سیاست حریم خصوصی آن سرویس اعمال می‌شود.</p><h2>علاقه‌مندی و فهرست سفارش</h2><p>رنگ، سایز و علاقه‌مندی‌های انتخابی در حافظهٔ محلی همین مرورگر نگه‌داری می‌شوند. این فهرست از طریق سایت برای فروشنده ارسال نمی‌شود. با حذف اطلاعات مرورگر، این داده‌ها پاک می‌شوند. در رایانهٔ مشترک، پس از استفاده فهرست را پاک کنید.</p><h2>حساب کاربری و کوکی‌ها</h2><p>وردپرس هنگام ورود به حساب، کوکی‌های لازم برای ورود و تنظیمات کاربر را استفاده می‌کند. نام و اطلاعاتی که خودتان در حساب می‌نویسید در پایگاه دادهٔ همین سایت ذخیره می‌شود. حساب مدیریت برای ادارهٔ فروشگاه ساخته شده است و ثبت‌نام عمومی در این نسخه فعال نیست.</p><h2>رسانه و ارتباط</h2><p>برای نمایش عکس‌ها و قلم، اتصال به شبکهٔ اجتماعی لازم نیست. فیلم‌ها پس از اقدام شما پخش می‌شوند. ابزار تحلیل بازدید یا تبلیغات شخص ثالث در سایت نصب نشده است. برای پرسش دربارهٔ داده‌ها از دایرکت صفحهٔ رسمی لباسچی استفاده کنید.</p>';
$pages = [];
foreach ( [
    'home' => [ 'خانه', '' ], 'shop' => [ 'همهٔ لباس‌ها', '' ], 'collection' => [ 'مجموعه‌ها', '' ],
    'size-guide' => [ 'راهنمای سایز', '' ], 'about' => [ 'داستان لباسچی', '' ], 'contact' => [ 'تماس و روش سفارش', '' ],
    'favorites' => [ 'علاقه‌مندی‌ها', '' ], 'order' => [ 'فهرست سفارش', '' ], 'journal' => [ 'مجلهٔ لباسچی', '' ],
    'my-account' => [ 'حساب کاربری', '[woocommerce_my_account]' ], 'cart' => [ 'سبد خرید', '[woocommerce_cart]' ],
    'checkout' => [ 'تسویه حساب', '[woocommerce_checkout]' ], 'privacy-policy' => [ 'حریم خصوصی', $privacy ],
] as $slug => $page ) { $pages[ $slug ] = lcs_seed_page( $slug, $page[0], $page[1] ); }
update_option( 'lc_pages', $pages );
update_option( 'show_on_front', 'page' );
update_option( 'page_on_front', $pages['home'] );
update_option( 'page_for_posts', $pages['journal'] );
update_option( 'wp_page_for_privacy_policy', $pages['privacy-policy'] );
foreach ( [ 'shop', 'cart', 'checkout', 'my-account' ] as $slug ) { update_option( 'woocommerce_' . str_replace( '-', '', $slug ) . '_page_id', $pages[ $slug ] ); }
$posts = [
    'aten-red-curtain' => [ 'آتن-آ، جلوی پردهٔ قرمز', 'aten-5', '<p>پردهٔ قرمز در فضای باز، یک زمینهٔ مشترک برای دو رنگ بامبر آتن-آ شده است. در مجموعهٔ عکس‌ها، سرمه‌ای و نسکافه‌ای را با تی‌شرت روشن و جین می‌بینید. قاب‌های تمام‌قد فرم کلی لباس را نشان می‌دهند و نماهای نزدیک، نوبت یقه و زیپ‌اند.</p><h2>از فرم کلی تا جزئیات</h2><p>برای بررسی تن‌خور، ابتدا قاب روبه‌رو را ببینید. بعد به جمع‌شدن پایین لباس، فرم آستین و ارتفاع یقه توجه کنید. پارچهٔ این مدل TC با ترکیب پنبه و پلی‌استر و داخل لباس آستردار است.</p><p>آتن-آ در سه رنگ مشکی، سرمه‌ای و نسکافه‌ای و یک فری‌سایز ۳۶ تا ۴۴ معرفی شده است. عکس مشکی هنوز در گالری نیست. پیش از سفارش، ابعاد دقیق و موجودی روز را از دایرکت بپرسید.</p><p><a href="' . get_permalink( $products['aten'] ) . '">رنگ‌ها و تن‌خور بامبر آتن-آ را ببینید</a></p>' ],
    'manjil-on-the-stairs' => [ 'منجیل، از تراس تا راه‌پله', 'stairs-5', '<p>منجیل را روی تراس آجری و میان نرده‌های چوبی می‌بینیم. تغییر حالت بدن در عکس‌ها کمک می‌کند فرم بادگیر کلاه‌دار را هنگام ایستادن و نشستن مقایسه کنید. نور جانبی، بافت پارچه و نشان کوچک کره روی سینه را آشکار می‌کند.</p><h2>کلاه، جیب، آستر</h2><p>این بادگیر دولایه با آستر تنفسی معرفی شده است. در نمای نزدیک، دست روی کلاه و دهانهٔ جیب قرار می‌گیرد تا کارکرد جزئیات دیده شود. نماهای راه‌پله، خاکی و مشکی را در یک فضا کنار هم نشان می‌دهند.</p><p>دو سایز S و M برای منجیل معرفی شده‌اند. از یک لباس مشابه خود عرض سینه، قد و آستین را روی سطح صاف اندازه بگیرید و با اندازهٔ واقعی مدل تطبیق دهید.</p><p><a href="' . get_permalink( $products['manjil'] ) . '">بادگیر منجیل را از نزدیک ببینید</a></p>' ],
    'behind-the-label' => [ 'حواسمون به لباست هست', 'print-1', '<p>نشان لباسچی روی لیبل و روی سینهٔ لباس تکرار می‌شود. کرهٔ نارنجی در میکروفون گفت‌وگوی خیابانی هم پیداست. همین جزئیات کوچک، قاب‌های ساخت، عکاسی و زندگی روزمره را به هم وصل می‌کنند.</p><h2>تولید تهران</h2><p>در ویدئوی چاپ لیبل، نوشته‌های آزاد صورتی روی تصویر فرایند می‌آیند. در پشت‌صحنهٔ عکاسی، بازکردن پرده و نتیجهٔ همان برداشت را کنار هم می‌بینیم. این‌ها بخشی از روایت لباسچی‌اند که از کارگاه تا خیابان دنبال می‌شود.</p><p>عکس‌های این سایت از محتوای اصلی همین برند آمده‌اند. برای اطلاعات روز دربارهٔ کالاها و شیوهٔ تحویل، صفحهٔ رسمی لباسچی مسیر ارتباط است.</p><p><a href="' . home_url( '/about/' ) . '">داستان لباسچی و پشت‌صحنه را ببینید</a></p>' ],
];
foreach ( $posts as $slug => $post ) {
    if ( get_page_by_path( $slug, OBJECT, 'post' ) ) { continue; }
    $id = wp_insert_post( [ 'post_type' => 'post', 'post_title' => $post[0], 'post_name' => $slug, 'post_content' => $post[2], 'post_excerpt' => wp_trim_words( wp_strip_all_tags( $post[2] ), 35, '…' ), 'post_status' => 'publish', 'comment_status' => 'closed', 'post_author' => 1 ] );
    set_post_thumbnail( $id, $photos[ $post[1] ] );
}
foreach ( [ [ 'sample-page', 'page' ], [ 'hello-world', 'post' ] ] as $sample ) { $post = get_page_by_path( $sample[0], OBJECT, $sample[1] ); if ( $post ) { wp_trash_post( $post->ID ); } }
$menu = wp_get_nav_menu_object( 'منوی اصلی لباسچی' );
if ( ! $menu ) {
    $menu_id = wp_create_nav_menu( 'منوی اصلی لباسچی' );
    foreach ( [ 'home', 'collection', 'size-guide', 'about', 'journal', 'contact' ] as $slug ) { wp_update_nav_menu_item( $menu_id, 0, [ 'menu-item-title' => get_the_title( $pages[ $slug ] ), 'menu-item-object' => 'page', 'menu-item-object-id' => $pages[ $slug ], 'menu-item-type' => 'post_type', 'menu-item-status' => 'publish' ] ); }
} else { $menu_id = $menu->term_id; }
$locations = get_theme_mod( 'nav_menu_locations', [] );
$locations['primary'] = $menu_id;
set_theme_mod( 'nav_menu_locations', $locations );
flush_rewrite_rules();
wc_delete_product_transients();
WP_CLI::success( 'لباسچی آماده شد. Products ' . wp_json_encode( $products ) . ', pages ' . count( $pages ) . '.' );
