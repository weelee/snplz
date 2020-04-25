<?php
/**
 * Template part for displaying Campaign post type
 *
 * @link https://developer.wordpress.org/themes/basics/template-hierarchy/
 *
 * @package WP_Bootstrap_4
 */

?>

<?php 
$subtitle = get_field ('campaign_subtitle');
$image = get_field ('campaign_image');
$date_end = get_field ('campaign_date_end');
?>

<article id="post-<?php the_ID(); ?>" <?php post_class(); ?>>

  <?php if ( is_sticky() ) : ?>
    <span class="oi oi-bookmark wp-bp-sticky text-muted" title="<?php echo esc_attr__( 'Sticky Post', 'wp-bootstrap-4' ); ?>"></span>
  <?php endif; ?>

  <div class="row align-items-center">
    <?php if ($image): ?>
    <div class="col-12 col-md-7 col-lg-6">
      <div class="p-2 mb-3 shadow">
        <img class="img-fluid" src="<?php echo $image['url']; ?>">
      </div>
    </div>
    <?php endif; ?>

    <div class="col-12 <?php if ($image): ?>col-md-5 col-lg-6<?php endif; ?>">
      <?php if ($subtitle): ?><h4><?php echo $subtitle; ?></h3><?php endif; ?>
    </div>

    <div class="col-12">
    
      <header class="entry-header">

        <?php
        /*
        if ( is_singular() ) :
          the_title( '<h1 class="entry-title card-title h2">', '</h1>' );
        else :
          the_title( '<h2 class="entry-title card-title h3"><a href="' . esc_url( get_permalink() ) . '" rel="bookmark" class="text-dark">', '</a></h2>' );
        endif;
        */
        ?>

        <?php
        if ( 'post' === get_post_type() ) : ?>
        <div class="entry-meta text-muted">
          <?php wp_bootstrap_4_posted_on(); ?>
        </div><!-- .entry-meta -->
        <?php
        endif; ?>
      </header><!-- .entry-header -->

      <?php if( is_singular() || get_theme_mod( 'default_blog_display', 'excerpt' ) === 'full' ) : ?>
        <div class="entry-content my-4 text-muted">
          <?php
            the_content( sprintf(
              wp_kses(
                /* translators: %s: Name of current post. Only visible to screen readers */
                __( 'Continue reading<span class="screen-reader-text"> "%s"</span>', 'wp-bootstrap-4' ),
                array(
                  'span' => array(
                    'class' => array(),
                  ),
                )
              ),
              get_the_title()
            ) );

            wp_link_pages( array(
              'before' => '<div class="page-links">' . esc_html__( 'Pages:', 'wp-bootstrap-4' ),
              'after'  => '</div>',
            ) );
          ?>
        </div><!-- .entry-content -->
      <?php else : ?>
        <div class="entry-summary my-5 text-muted">
          <?php the_excerpt(); ?>
          <div class="">
            <a href="<?php echo esc_url( get_permalink() ); ?>" class="btn btn-primary btn-sm"><?php esc_html_e( 'Continue Reading', 'wp-bootstrap-4' ); ?> <small class="oi oi-chevron-right ml-1"></small></a>
          </div>
        </div><!-- .entry-summary -->
      <?php endif; ?>

      <?php if ($date_end): $endate = DateTime::createFromFormat ('Y-m-d', $date_end); ?><div>Campaign ends on <b><?php echo ($endate->format ('d F Y')); ?></b></div><?php endif; ?>
    </div>
  </div>
	<!-- /.card-body -->

	<?php if ( 'post' === get_post_type() ) : ?>
		<footer class="entry-footer card-footer text-muted">
			<?php wp_bootstrap_4_entry_footer(); ?>
		</footer><!-- .entry-footer -->
	<?php endif; ?>

</article><!-- #post-<?php the_ID(); ?> -->
