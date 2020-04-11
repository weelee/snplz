<?php 

$slides = [];

$carray = Array (
  'post_type' => 'slide', 
  'post_status' => 'publish', 
  'order' => 'ASC',
);
$cuery = new WP_Query ($carray);
$postslides = $cuery->posts;
wp_reset_query();

foreach ($postslides as $slide) {
  $show = get_field ('slide_show', $slide->ID);
  if (count ($show) > 0) {
    $lg = get_field ('slide_image_deskop', $slide->ID);
    $sm = get_field ('slide_image_phone', $slide->ID);
    $slides[] = Array (
      'id' => $slide->ID,
      'title' => $slide->post_title,
      'image_lg' => $lg['url'],
      'image_sm' => $sm['url'],
    );    
  }
}

?>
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
if (count ($slides) > 0):
?>
    <div class="snplz-slick position-relative">
<?php 
  foreach ($slides as $slide):
?>
      <div>
        <div 
          class="bg-img wh-slick-item d-none d-md-block"
          style="background-image:url('<?php echo $slide['image_lg']; ?>');"
        ></div>
        <div 
          class="bg-img wh-slick-item d-md-none"
          style="background-image:url('<?php echo $slide['image_sm']; ?>');"
        ></div>
      </div>
<?php 
  endforeach;
?>
    </div>
    <script>
      jQuery (document).ready (
        function ($) {
          $('.snplz-slick').slick (
            {
              dots: true,
              infinite: true,
              arrows: false,
            }
          );
        }
      );
    </script>
<?php 
endif;
?>
    <?php if ( get_theme_mod( 'show_main_content', 1 ) ) : ?>
    <section class="wp-bp-main-content">
      <div class="container">                
        <div class="wh-heading-welcome">
          <img class="img-fluid" src="<?php echo get_template_directory_uri(); ?>/assets/images/heading_welcome.svg">
        </div>
      <?php while ( have_posts() ) : the_post(); ?>
        <?php if ( get_theme_mod( 'show_main_content_title', 1 ) ) : ?>
        <h2 class="text-center mb-4"><?php the_title(); ?></h2>
        <?php endif; ?>
        <?php wp_bootstrap_4_post_thumbnail(); ?>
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
