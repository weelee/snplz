<?php
/**
 * Template part for displaying Store post type
 *
 * @link https://developer.wordpress.org/themes/basics/template-hierarchy/
 *
 * @package WP_Bootstrap_4
 */

?>

<?php 
$deal = get_field ('promo_dealmonth');
$subtitle = get_field ('promo_subtitle');
$image = get_field ('promo_image');
$date_end = get_field ('promo_date_end');
$stores = get_field ('promo_store');
$voucher = get_field ('promo_accepts_sunvoucher');
?>

<?php 
/* breadcrumb */
if (!is_front_page ()) {
?>
	<a href="/">Home</a> &gt;
<?php

	if (is_page ()) { 
		global $post;
		/* Get an array of Ancestors and Parents if they exist */
		$parents = get_post_ancestors ($post->ID );
		/* Get the top Level page->ID count base 1, array base 0 so -1 */
		$id = ($parents) ? $parents[count ($parents) - 1]: null;
		for ($i = 0; $i < count ($parents); $i++) {
			$id = $parents[$i];
			$parent = get_post ($id);
			$slug = '/' . $parent->post_name;
	?>
	<a href="<?php echo $slug;?>"><?php echo $parent->post_title; ?></a> &gt;
	<?php
		}
	}

	the_title( '<h1 class="entry-title h2">', '</h1>' );

}
?>

<article id="post-<?php the_ID(); ?>" <?php post_class( 'card mt-3r' ); ?>>
	<div class="card-body">

		<?php if ( is_sticky() ) : ?>
			<span class="oi oi-bookmark wp-bp-sticky text-muted" title="<?php echo esc_attr__( 'Sticky Post', 'wp-bootstrap-4' ); ?>"></span>
		<?php endif; ?>

    <div class="row">
      <?php if ($image): ?>
      <div class="col-12 col-md-5">
        <div class="p-2 mb-3 shadow">
          <img class="img-fluid" src="<?php echo $image['url']; ?>">
        </div>
      </div>
      <div class="col-12 col-md-7">
      <?php else: ?>
      <div class="col-12">
      <?php endif; ?>

        <header class="entry-header">

          <?php if ($deal && $deal[0] && $deal[0]['value'] === 'yes'): ?><div>Deal of the Month!</div><?php endif; ?>

          <?php
          if ( is_singular() ) :
            the_title( '<h1 class="entry-title card-title h2">', '</h1>' );
          else :
            the_title( '<h2 class="entry-title card-title h3"><a href="' . esc_url( get_permalink() ) . '" rel="bookmark" class="text-dark">', '</a></h2>' );
          endif;
          ?>

          <?php if ($subtitle): ?><h4 class="my-0"><?php echo $subtitle; ?></h3><?php endif; ?>

          <?php
          if ( 'post' === get_post_type() ) : ?>
          <div class="entry-meta text-muted">
            <?php wp_bootstrap_4_posted_on(); ?>
          </div><!-- .entry-meta -->
          <?php
          endif; ?>
        </header><!-- .entry-header -->

        <?php wp_bootstrap_4_post_thumbnail(); ?>

        <?php if( is_singular() || get_theme_mod( 'default_blog_display', 'excerpt' ) === 'full' ) : ?>
          <div class="entry-content text-muted">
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
          <div class="entry-summary text-muted">
            <?php the_excerpt(); ?>
            <div class="">
              <a href="<?php echo esc_url( get_permalink() ); ?>" class="btn btn-primary btn-sm"><?php esc_html_e( 'Continue Reading', 'wp-bootstrap-4' ); ?> <small class="oi oi-chevron-right ml-1"></small></a>
            </div>
          </div><!-- .entry-summary -->
        <?php endif; ?>

        <?php 
          if ($stores):
            foreach ($stores as $store): 
              $store_fields = get_fields ($store->ID);
        ?>
        <?php if ($store_fields['store_logo']): ?><img class="img-fluid wh-logo-store-small" src="<?php echo $store_fields['store_logo']['url']; ?>"><?php endif; ?>
        <div class="text-muted"><?php echo $store_fields['store_category']['label']; ?></div>
        <div><b><?php echo $store->post_title; ?></b></div>
        <div class="text-muted"><?php echo $store->store_address; ?></div>
        <?php 
            endforeach; 
          endif; 
        ?>

        <?php if (count($voucher) > 0 && $voucher[0]['value'] === "yes"): ?>(Sun Plaza voucher accepted)<?php endif; ?>

        <?php if ($date_end): $endate = DateTime::createFromFormat ('Y-m-d', $date_end); ?><div>Promotion ends: <b><?php echo ($endate->format ('d F Y')); ?></b></div><?php endif; ?>
      </div>
    </div>

	</div>
	<!-- /.card-body -->

	<?php if ( 'post' === get_post_type() ) : ?>
		<footer class="entry-footer card-footer text-muted">
			<?php wp_bootstrap_4_entry_footer(); ?>
		</footer><!-- .entry-footer -->
	<?php endif; ?>

</article><!-- #post-<?php the_ID(); ?> -->
