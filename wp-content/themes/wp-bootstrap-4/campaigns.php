<?php /* Template Name: Campaigns */  ?>

<?php get_header (); ?>

<?php $default_sidebar_position = get_theme_mod( 'default_sidebar_position', 'right' ); ?>

<?php get_template_part ('template-parts/page-banner-hero'); ?>

<?php get_template_part( 'template-parts/breadcrumb-with-title', 'page' ); ?>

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
  
  // If comments are open or we have at least one comment, load up the comment template.
  if ( comments_open() || get_comments_number() ) :
    comments_template();
  endif;

endwhile; // End of the loop.

$qarr = Array (
  'post_type' => 'campaign', 
  'post_status' => 'publish',
  'order' => 'DESC',
  'orderby' => 'date',
  'posts_per_page' => -1,
);
$query = new WP_Query ($qarr);
$posts = $query->posts;
wp_reset_query ();

if (count ($posts) > 0):
?>
<div class="row my-4">
<?php 
foreach ($posts as $key => $campaign): 
$image = get_field ('campaign_image', $campaign->ID);
$subtitle = get_field ('campaign_subtitle', $campaign->ID);
?>
  <div class="col-12 col-sm-6 col-lg-4 mb-4 -js-wow fadeInUp" data-wow-delay="<?php echo ($key / 10); ?>s">
    <div class="bg-white rounded-lg overflow-hidden shadow h-100 d-flex flex-column position-relative">
      <a href="<?php echo get_permalink($campaign->ID); ?>">
        <div 
          class="flex-shrink-0 bg-img h-img-event -js-img-onscroll" 
          data-onscroll-bg="<?php echo $image['url']; ?>"
        ></div>
      </a>
      <div class="p-3 flex-grow-1 d-flex flex-column">
        <div class="flex-grow-1">
          <h5 class="mb-3"><a class="text-body" href="<?php echo get_permalink($campaign->ID); ?>"><?php echo $campaign->post_title; ?></a></h5>
          <?php if ($subtitle): ?><div class="mb-4"><?php echo nl2br ($subtitle); ?></div><?php endif; ?>
        </div>
        <div>
          <a class="text-body" href="<?php echo get_permalink($campaign->ID); ?>">
            <span>Find out more</span>
            <img class="ml-2 d-inline" style="width:.7rem;" src="<?php echo get_template_directory_uri(); ?>/assets/images/icon_link.svg">
          </a>
        </div>
      </div>
    </div>
  </div>
<?php endforeach; ?>
</div>
<?php
else: 
?>
<p><?php _e ('There are no campaigns at this time.'); ?></p>
<?php
endif;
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
