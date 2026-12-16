<?php
defined( 'ABSPATH' ) || exit;
get_header();
global $wp_query;
$products_found = [];
$other_results = [];
while ( have_posts() ) {
    the_post();
    if ( 'product' === get_post_type() && function_exists( 'wc_get_product' ) ) {
        $found = wc_get_product( get_the_ID() );
        if ( $found ) { $products_found[] = $found; }
    } else {
        $other_results[] = get_post();
    }
}
?>
<section class="wrap section search-page" aria-labelledby="page-title"><header class="page-heading"><?php lc_eyebrow( 'FIND SOMETHING YOU LIKE' ); ?><h1 id="page-title">دنبال چه لباسی می‌گردی؟</h1><form role="search" method="get" class="page-search-form" action="<?php echo esc_url( home_url( '/' ) ); ?>"><label class="screen-reader-text" for="page-search">نام مدل یا موضوع</label><input id="page-search" type="search" name="s" value="<?php echo esc_attr( get_search_query( false ) ); ?>" placeholder="مثلاً منجیل یا آتن-آ" required><button class="button" type="submit">جست‌وجو <?php lc_icon( 'search' ); ?></button></form><p class="intro"><?php printf( esc_html__( 'نتیجه‌های جست‌وجوی «%s»', 'lebaschi' ), esc_html( get_search_query( false ) ) ); ?></p></header>
<?php if ( $products_found || $other_results ) : ?>
  <?php if ( $products_found ) : ?><section aria-labelledby="product-results-title"><h2 id="product-results-title">لباس‌ها</h2><div class="product-grid"><?php foreach ( $products_found as $found ) { lc_card( $found ); } ?></div></section><?php endif; ?>
  <?php if ( $other_results ) : ?><section class="section" aria-labelledby="other-results-title"><h2 id="other-results-title">صفحه‌ها و داستان‌ها</h2><div class="article-grid"><?php foreach ( $other_results as $result ) : ?><article class="article-card"><a href="<?php echo esc_url( get_permalink( $result ) ); ?>" class="article-card-link"><?php if ( has_post_thumbnail( $result ) ) { echo get_the_post_thumbnail( $result, 'medium_large', [ 'class' => 'article-photo' ] ); } ?><div class="article-card-copy"><p class="eyebrow"><?php echo 'post' === $result->post_type ? 'از مجلهٔ لباسچی' : 'راهنمای لباسچی'; ?></p><h3><?php echo esc_html( get_the_title( $result ) ); ?></h3><p><?php echo esc_html( wp_trim_words( wp_strip_all_tags( strip_shortcodes( $result->post_excerpt ?: $result->post_content ) ), 24 ) ); ?></p><span class="text-link">دیدن صفحه <?php lc_icon( 'left' ); ?></span></div></a></article><?php endforeach; ?></div></section><?php endif; ?>
  <?php the_posts_pagination( [ 'prev_text' => 'صفحهٔ قبل', 'next_text' => 'صفحهٔ بعد' ] ); ?>
<?php else : ?><div class="empty-state"><h2>چیزی با این نام پیدا نکردیم.</h2><p>نام مدل را کوتاه‌تر بنویس یا از میان دو مجموعه انتخاب کن.</p><div class="button-row"><a class="button" href="<?php echo esc_url( add_query_arg( 'model', 'aten', lc_url( 'collection' ) ) ); ?>">بامبر آتن-آ</a><a class="button button-outline" href="<?php echo esc_url( add_query_arg( 'model', 'manjil', lc_url( 'collection' ) ) ); ?>">بادگیر منجیل</a></div></div><?php endif; ?></section>
<?php get_footer(); ?>
