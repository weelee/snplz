<?php /* Template Name: Store Directory */ ?>

<?php  get_header(); ?>

<?php
	$default_sidebar_position = get_theme_mod( 'default_sidebar_position', 'right' );
?>

<div class="container">
  <div class="row">

    <?php if ( $default_sidebar_position === 'no' ) : ?>
    <div class="col-md-12 wp-bp-content-width">
      <?php else : ?>
      <div class="col-md-8 wp-bp-content-width">
        <?php endif; ?>

        <div id="primary" class="content-area">
          <main id="main" class="site-main my-3">

            <?php 
              $wpb_all_query = new WP_Query (
                array (
                  'post_type' => 'store', 
                  'post_status' => 'publish', 
                  'order' => 'ASC',
                  'orderby' => 'title',
                  'posts_per_page' => -1,
                )
              ); 
            ?>

            <?php if ($wpb_all_query->have_posts()): ?>

              <?php
              while ( have_posts() ) : the_post();

                get_template_part( 'template-parts/content', get_post_type() );

                /*
                the_post_navigation(array(
                        'prev_text' => esc_html__( '&laquo; Previous Post', 'wp-bootstrap-4' ),
                        'next_text' => esc_html__( 'Next Post &raquo;', 'wp-bootstrap-4' ),
                    ) );
                */

                // If comments are open or we have at least one comment, load up the comment template.
                if ( comments_open() || get_comments_number() ) :
                  comments_template();
                endif;

              endwhile; // End of the loop.
              ?>

            <div class="row my-4">

              <!-- the loop -->
              <?php while ($wpb_all_query->have_posts()): 
                $wpb_all_query->the_post(); 
                $category = get_field ('store_category');
                $image = get_field ('store_logo');
                $address = get_field ('store_address');
                $phone = get_field ('store_phone');
                $website = get_field ('store_website');
              ?>
              <div class="col-12 col-sm-6 col-md-4 col-xl-3 mb-4">
                <div class="p-3 bg-white rounded-lg shadow h-100 d-flex flex-column" data-category="<?php echo $category['value']; ?>">
                  <div class="flex-grow-1 d-flex align-items-center"><?php if ($image): ?><a href="<?php the_permalink(); ?>"><img class="img-fluid mb-2" src="<?php echo $image['url']; ?>"></a><?php endif; ?></div>
                  <div class="flex-grow-0">
                    <div><a href="<?php the_permalink(); ?>"><b><?php the_title(); ?></b></a></div>
                    <div class="text-muted"><small><?php echo $address; ?></small></div>
                    <div class="text-muted"><small><?php if ($phone) { echo $phone; } ?></small></div>
                    <div class="text-muted"><?php if ($website): ?><a target="_blank" href="<?php echo $website; ?>"><small>Visit website</small></a><?php else: ?>&nbsp;<?php endif; ?></div>
                  </div>
                </div>                
              </div>
              <?php wp_reset_query(); ?>
              <?php endwhile; ?>
              <!-- end of the loop -->

            </row>

            <?php wp_reset_postdata (); ?>

            <?php else : ?>
            <p><?php _e ('No items found.'); ?></p>
            <?php endif; ?>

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