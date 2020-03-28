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
          <main id="main" class="site-main">

            <?php 
              $wpb_all_query = new WP_Query (
                array (
                  'post_type'=>'post', 
                  'post_status'=>'publish', 
                  'category_name'=>'store', 
                  'order'=>'ASC',
                  'orderby'=>'title',
                  'posts_per_page'=>-1,
                )
              ); 
            ?>

            <?php if ($wpb_all_query->have_posts()): ?>

            <div class="row my-4">

              <!-- the loop -->
              <?php while ($wpb_all_query->have_posts()): 
                $wpb_all_query->the_post(); 
                $post_category = get_the_category();
              ?>
              <div class="col-12 col-sm-6 col-md-4 col-xl-3 mb-4">
                <a href="<?php the_permalink(); ?>">
                  <div class="p-3 rounded-lg shadow h-100 d-flex flex-column" data-category="<?php echo $post_category[0]->slug; ?>">
                    <h5><b><?php the_title(); ?></b></h5>
                  </div>
                </a>
              </div>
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