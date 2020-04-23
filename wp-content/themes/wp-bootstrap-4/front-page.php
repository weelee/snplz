<?php

if ( 'posts' == get_option( 'show_on_front' ) ) {
  include( get_home_template() );
}
else {
  if ( ! is_page_template() ) {
    get_header();

    // get_template_part( 'template-parts/front-page/cover' );
    // get_template_part( 'template-parts/front-page/services' );

if (get_theme_mod ('show_carousel', 1)) { 
    get_template_part ('template-parts/landing-slick-carousel', 'front-page'); 
  } 
?>

<div class="position-relative z-1">
  <div class="position-absolute w-100 overflow-hidden min-w-wave" style="top:0; right:0;">
    <div class="mt-wave-top">
      <?php include get_template_directory () . '/assets/images/wave-top.svg'; ?>
    </div>
  </div>
  <?php get_template_part ('template-parts/flower-white'); ?>
</div>

<div class="container position-relative z-1">
  <div class="search-front-page">
    <?php echo do_shortcode('[wpdreams_ajaxsearchlite]'); ?>
  </div>
</div>

  <?php if (get_theme_mod ('show_main_content', 1)) : ?>
    <section class="mt-content-main position-relative z-1 text-frontpage">

      <?php get_template_part ('template-parts/flower-grey-topright'); ?>

      <?php get_template_part ('template-parts/wave-mid'); ?>

      <?php get_template_part ('template-parts/flower-grey-bottomleft'); ?>

      <div class="container position-relative z-0">

      <?php while ( have_posts() ) : the_post(); ?>
        <?php /*if ( get_theme_mod( 'show_main_content_title', 1 ) ) :*/ ?>
        <!--h2 class="text-center mb-4"><?php the_title(); ?></h2-->
        <?php /* endif; */ ?>
        <?php /* wp_bootstrap_4_post_thumbnail(); */ ?>
        <?php the_content(); ?>
      <?php endwhile; ?>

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
