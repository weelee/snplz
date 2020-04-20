<?php

if ( 'posts' == get_option( 'show_on_front' ) ) {
  include( get_home_template() );
}
else {
  if ( ! is_page_template() ) {
    get_header();

    // get_template_part( 'template-parts/front-page/cover' );
    // get_template_part( 'template-parts/front-page/services' );

?>

  <?php 
    if (get_theme_mod ('show_carousel', 1)) { 
      get_template_part ('template-parts/landing-slick-carousel', 'front-page'); 
    } 
  ?>

  <?php if (get_theme_mod ('show_main_content', 1)) : ?>
    <section class="wp-bp-main-content">
      <div class="container">

        <div class="search-front-page mb-5 d-none d-md-block">
          <?php echo do_shortcode('[wpdreams_ajaxsearchlite]'); ?>
        </div>

      <?php while ( have_posts() ) : the_post(); ?>
        <?php if ( get_theme_mod( 'show_main_content_title', 1 ) ) : ?>
        <h2 class="text-center mb-4"><?php the_title(); ?></h2>
        <?php endif; ?>
        <?php wp_bootstrap_4_post_thumbnail(); ?>
        <?php the_content(); ?>
      <?php endwhile; ?>

        <div class="promo-front-page mb-5">
          <?php get_template_part ('template-parts/landing-dotm', 'page'); ?>
        </div>

        <div class="event-front-page mb-5">
          <?php get_template_part ('template-parts/landing-events', 'page'); ?>
        </div>

        <div class="event-front-page mb-5">
          <?php get_template_part ('template-parts/landing-newstore', 'page'); ?>
        </div>

      </div>
    </section>
  <?php endif; ?>

  <?php
    get_footer();
  }
  else {
    include( get_page_template() );
  }
}
?>
