<?php
defined( 'ABSPATH' ) || exit;
get_header(); ?>
<section class="wrap section page-body"><?php while ( have_posts() ) : the_post(); ?>
<article <?php post_class(); ?>><h1><?php the_title(); ?></h1><?php the_content(); ?></article>
<?php endwhile; the_posts_navigation(); ?></section>
<?php get_footer();
