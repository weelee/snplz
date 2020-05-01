<?php /* Template Name: Promotions */ ?>

<?php get_header (); ?>

<?php
	$default_sidebar_position = get_theme_mod( 'default_sidebar_position', 'right' );
?>

<?php get_template_part ('template-parts/page-banner-hero'); ?>

<?php get_template_part( 'template-parts/breadcrumb-promotions', 'page' ); ?>

<div class="container position-relative z-1 mb-5 mb-md-0">

  <div class="row">

<?php if ( $default_sidebar_position === 'no' ) : ?>
    <div class="col-md-12 wp-bp-content-width">
<?php else : ?>
    <div class="col-md-8 wp-bp-content-width">
<?php endif; ?>

      <div id="primary" class="content-area">
        <main id="main" class="site-main">

<?php
  while (have_posts()): 
    
  the_post();
  get_template_part( 'template-parts/content-page', 'page' );
  
  $promoquery = new WP_Query (
    array (
      'post_type' => 'promotion', 
      'post_status' => 'publish', 
      'posts_per_page' => -1,
    )
  );
  $posts = $promoquery->posts;
  wp_reset_query ();
  if (count ($posts) > 0):
?>

          <div class="row my-4 mx-n2">

            <!-- the loop -->
<?php 
foreach ($posts as $key => $promo):
$image = get_field ('promo_image', $promo->ID);
$subtitle = get_field ('promo_subtitle', $promo->ID);
$store = get_field ('promo_store', $promo->ID);
$address = get_field ('store_address', $store->ID);
?>
            <div class="px-2 col-6 col-md-4 col-lg-3 my-2 -js-wow fadeInUp" data-wow-delay="<?php echo ($key / 10); ?>s">
              <div class="p-3 bg-white rounded-xl shadow h-100 d-flex flex-column">
                <div class="flex-shrink-0">
                  <a href="<?php echo get_permalink($promo->ID); ?>">
                    <div 
                      class="ratio-square rounded-xl bg-img mb-3 -js-img-onscroll" 
                      data-onscroll-bg="<?php echo $image['url']; ?>"
                    ></div>
                  </a>
                </div>
                <div class="flex-shrink-0">
                  <h5 class="my-0"><a class="text-frontpage" href="<?php echo get_permalink($promo->ID); ?>"><?php echo $promo->post_title; ?></a></h5>
                  <p class=""><small><?php echo $address; ?></small></p>
                </div>
                <div class="flex-grow-1">
                  <div class=" mb-3"><?php echo nl2br ($subtitle); ?></div>
                </div>
                <div class="flex-shrink-0">
                  <a href="<?php echo get_permalink($promo->ID); ?>"><small>View Details</small> <img style="width:.5rem;" src="<?php echo get_template_directory_uri(); ?>/assets/images/icon_link.svg"></a>
                </div>
              </div>
            </div>
<?php endforeach; ?>
            <!-- end of the loop -->

          </div>

<?php 

else: 
?>
          <p><?php _e ('There are no promotions at this time.'); ?></p>
<?php endif; ?>

<?php
  // If comments are open or we have at least one comment, load up the comment template.
  if ( comments_open() || get_comments_number() ) :
    comments_template();
  endif;

  endwhile; // End of the loop.
?>

        </main><!-- #main -->
      </div><!-- #primary -->
    </div>
    <!-- /.col-md-8 -->

<?php if ( $default_sidebar_position != 'no' ) : ?>
<?php if ( $default_sidebar_position === 'right' ) : ?>
    <div class="col-md-4 wp-bp-sidebar-width">
<?php elseif ( $default_sidebar_position === 'left' ) : ?>
    <div class="col-md-4 order-md-first wp-bp-sidebar-width">
<?php endif; ?>
<?php get_sidebar(); ?>
    </div>
					<!-- /.col-md-4 -->
<?php endif; ?>
  </div>
  <!-- /.row -->
</div>
<!-- /.container -->

<?php
get_footer();

$default_sidebar_position = get_theme_mod( 'default_sidebar_position', 'right' );
?>
