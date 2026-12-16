<?php
defined( 'ABSPATH' ) || exit;
get_header();
?>
<section class="wrap section missing-page" aria-labelledby="page-title"><div class="two-col"><div class="copy"><?php lc_eyebrow( '404 / PAGE NOT FOUND' ); ?><h1 id="page-title">این صفحه پیدا نشد.</h1><p class="intro">صفحه‌ای که دنبالش بودی پیدا نشد. از مجموعه‌ها شروع کن یا نام مدل را جست‌وجو کن.</p><div class="button-row"><a class="button" href="<?php echo esc_url( lc_url( 'collection' ) ); ?>">دیدن مجموعه‌ها <?php lc_icon( 'left' ); ?></a><a class="text-link" href="<?php echo esc_url( home_url( '/' ) ); ?>">برگشت به خانه</a></div><form role="search" method="get" class="page-search-form" action="<?php echo esc_url( home_url( '/' ) ); ?>"><label class="screen-reader-text" for="missing-search">جست‌وجو در لباسچی</label><input id="missing-search" type="search" name="s" placeholder="نام لباس را بنویس" required><button class="button button-outline" type="submit"><?php lc_icon( 'search' ); ?><span class="screen-reader-text">جست‌وجو</span></button></form></div><figure><?php lc_photo( 'stairs-5', 'large', [ 'loading' => 'eager' ] ); ?><figcaption>منجیل، در پیچ راه‌پله.</figcaption></figure></div></section>
<?php get_footer(); ?>
