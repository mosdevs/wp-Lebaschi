<?php
defined( 'ABSPATH' ) || exit;
get_header();
the_post();
?>
<div class="wrap"><nav class="breadcrumb" aria-label="مسیر صفحه"><a href="<?php echo esc_url( home_url( '/' ) ); ?>">خانه</a><span aria-hidden="true">/</span><a href="<?php echo esc_url( lc_url( 'journal' ) ); ?>">مجله</a><span aria-hidden="true">/</span><span aria-current="page"><?php the_title(); ?></span></nav></div>
<article <?php post_class( 'wrap section journal-article' ); ?> aria-labelledby="page-title">
  <header class="page-heading"><?php lc_eyebrow( 'STORIES FROM LEBASCHI' ); ?><h1 id="page-title"><?php the_title(); ?></h1><p class="article-meta"><time datetime="<?php echo esc_attr( get_the_date( 'c' ) ); ?>"><?php echo esc_html( get_the_date() ); ?></time><span aria-hidden="true"> · </span><a href="<?php echo esc_url( lc_url( 'about' ) ); ?>">لباسچی، تولید تهران</a></p></header>
  <?php if ( has_post_thumbnail() ) : ?><figure class="article-cover"><?php the_post_thumbnail( 'large', [ 'loading' => 'eager', 'fetchpriority' => 'high' ] ); ?><?php $caption = get_the_post_thumbnail_caption(); if ( $caption ) : ?><figcaption><?php echo wp_kses_post( $caption ); ?></figcaption><?php endif; ?></figure><?php endif; ?>
  <div class="prose article-content"><?php the_content(); wp_link_pages(); ?></div>
  <div class="article-footer"><p>لباس‌های این داستان را از نزدیک ببین.</p><a class="button" href="<?php echo esc_url( lc_url( 'collection' ) ); ?>">دیدن مجموعه‌ها <?php lc_icon( 'left' ); ?></a></div>
  <?php the_post_navigation( [ 'prev_text' => '<span>داستان قبل</span><strong>%title</strong>', 'next_text' => '<span>داستان بعد</span><strong>%title</strong>' ] ); ?>
</article>
<?php get_footer(); ?>
