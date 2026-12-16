<?php
defined( 'ABSPATH' ) || exit;
get_header();
?>
<div class="wrap"><nav class="breadcrumb" aria-label="مسیر صفحه"><a href="<?php echo esc_url( home_url( '/' ) ); ?>">خانه</a><span aria-hidden="true">/</span><span aria-current="page">مجله</span></nav></div>
<section class="wrap section journal-page" aria-labelledby="page-title">
  <header class="page-heading"><?php lc_eyebrow( 'THE LEBASCHI JOURNAL' ); ?><h1 id="page-title">داستان‌های لباسچی.</h1><p class="intro">از یک لیبل کوچک تا قاب‌های خیابان. چند روایت از لباس‌ها، جزئیات و روزهای لباسچی.</p></header>
  <?php if ( have_posts() ) : ?><div class="article-grid"><?php while ( have_posts() ) : the_post(); ?>
    <article <?php post_class( 'article-card' ); ?>><a href="<?php the_permalink(); ?>" class="article-card-link"><?php if ( has_post_thumbnail() ) { the_post_thumbnail( 'large', [ 'class' => 'article-photo', 'loading' => 'lazy' ] ); } ?><div class="article-card-copy"><p class="eyebrow"><time datetime="<?php echo esc_attr( get_the_date( 'c' ) ); ?>"><?php echo esc_html( get_the_date() ); ?></time></p><h2><?php the_title(); ?></h2><p><?php echo esc_html( wp_trim_words( get_the_excerpt(), 28 ) ); ?></p><span class="text-link">خواندن داستان <?php lc_icon( 'left' ); ?></span></div></a></article>
  <?php endwhile; ?></div><?php the_posts_pagination( [ 'mid_size' => 1, 'prev_text' => 'صفحهٔ قبل', 'next_text' => 'صفحهٔ بعد', 'screen_reader_text' => 'صفحه‌های مجله' ] ); ?>
  <?php else : ?><div class="empty-state"><h2>روایت‌های تازه در راه‌اند.</h2><p>تا آن روز، داستان لباسچی را از نزدیک ببین.</p><a class="button" href="<?php echo esc_url( lc_url( 'about' ) ); ?>">داستان لباسچی <?php lc_icon( 'left' ); ?></a></div><?php endif; ?>
</section>
<?php get_footer(); ?>
