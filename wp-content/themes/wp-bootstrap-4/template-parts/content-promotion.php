<?php
/**
 * Template part for displaying Promotion post type
 *
 * @link https://developer.wordpress.org/themes/basics/template-hierarchy/
 *
 * @package WP_Bootstrap_4
 */

?>

<?php 
$subtitle = get_field ('promo_subtitle');
$image = get_field ('promo_image');
$date_end = get_field ('promo_date_end');
$store = get_field ('promo_store');
$voucher = get_field ('promo_accepts_sunvoucher');
?>

<article id="post-<?php the_ID(); ?>" <?php post_class(); ?>>

  <?php if ( is_sticky() ) : ?>
    <span class="oi oi-bookmark wp-bp-sticky " title="<?php echo esc_attr__( 'Sticky Post', 'wp-bootstrap-4' ); ?>"></span>
  <?php endif; ?>

  <div class="row">
    <?php if ($image): ?>
    <div class="col-12 col-md-6 col-lg-5">
      <div class="p-2 p-lg-3 mb-3 bg-white rounded-lg shadow">
        <img class="img-fluid rounded-lg" src="<?php echo $image['url']; ?>">
      </div>
    </div>
    <div class="col-12 col-md-6 col-lg-7">
    <?php else: ?>
    <div class="col-12">
    <?php endif; ?>

      <div class="d-lg-flex align-items-center mx-n3 mb-4">
        <div class="px-3 flex-grow-1 mb-3 mb-md-0">
          <?php the_title( '<h4 class="entry-title card-title">', '</h4>'); ?>
          <?php if ($subtitle): ?><h6 class="my-0"><?php echo $subtitle; ?></h6><?php endif; ?>
        </div>
        <?php if (count($voucher) > 0 && $voucher[0]['value'] === "yes"): ?>
        <div class="px-3 flex-shrink-0 mb-3 mb-md-0">
          <div class="position-relative w-store-voucher my-3 my-lg-0">
            <img class="img-fluid" src="<?php echo get_template_directory_uri (); ?>/assets/images/leaf_voucher.svg">
          </div>
        </div>
        <?php endif; ?>
      </div>

      <?php if( is_singular() || get_theme_mod( 'default_blog_display', 'excerpt' ) === 'full' ) : ?>
        <div class="entry-content  mb-4">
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
        <div class="entry-summary ">
          <?php the_excerpt(); ?>
          <div class="">
            <a href="<?php echo esc_url( get_permalink() ); ?>" class="btn btn-primary btn-sm"><?php esc_html_e( 'Continue Reading', 'wp-bootstrap-4' ); ?> <small class="oi oi-chevron-right ml-1"></small></a>
          </div>
        </div><!-- .entry-summary -->
      <?php endif; ?>

      <?php if ($date_end): $endate = DateTime::createFromFormat ('Y-m-d', $date_end); ?><div class="my-3">Promotion ends on <b><?php echo ($endate->format ('d F Y')); ?></b></div><?php endif; ?>

      <hr class="border-lightgrey" />

<?php 
$store_fields = get_fields ($store->ID);
?>
      <div class="row mx-n2 align-items-start align-items-md-center">
        <div class="px-2 col-12 col-sm-7 col-md-7 col-lg-8 mb-3 mb-sm-0 mb-md-3 mb-lg-0">
          <div class="d-flex mx-n1 align-items-start">
            <?php if ($store_fields['store_logo']): ?>
            <div class="px-1 flex-shrink-0">
              <div class="wh-logo-store-small border rounded-circle overflow-hidden p-1 bg-white d-flex align-items-center justify-content-center">
                <img class="img-fluid" src="<?php echo $store_fields['store_logo']['url']; ?>">
              </div>
            </div>
            <?php endif; ?>
            <div class="px-1 flex-grow-1">
              <div class=""><?php echo $store_fields['store_category']['label']; ?></div>
              <div><a class="text-frontpage text-hover-theme" href="<?php echo get_permalink ($store->ID); ?>"><b><?php echo $store->post_title; ?></b></a></div>
              <div class=""><?php echo $store->store_address; ?></div>
            </div>
          </div>
        
        </div>
        <div class="px-2 col-12 col-sm-5 col-md-5 col-lg-4 mb-3 mb-sm-0 mb-md-3 mb-lg-0 text-sm-right">
          <div class="d-inline-block text-left">
            <?php if ($store_fields['store_phone']): ?>
            <div class="d-inline-block align-middle" style="width:1rem;"><?php include get_template_directory () . '/assets/images/icon_phone_grey.svg'; ?></div>
            &nbsp;
            <div class="d-inline-block align-middle "><?php echo $store_fields['store_phone']; ?></div>
            <?php endif; ?>
            <?php if ($store_fields['store_website']): ?>
            <div class="">
              <a class="text-inherit text-hover-theme text-decoration-none" target="_blank" href="<?php echo $store_fields['store_website']; ?>">
                <div class="d-inline-block align-middle" style="width:1rem;"><?php include get_template_directory () . '/assets/images/icon_mouse.svg'; ?></div>
                &nbsp;
                <span class="d-inline-block align-middle">Visit website</span>
              </a>
            </div>
            <?php endif; ?>
          </div>
        </div>
      </div>

    </div>
  </div>
	<!-- /.card-body -->

	<?php if ( 'post' === get_post_type() ) : ?>
		<footer class="entry-footer card-footer ">
			<?php wp_bootstrap_4_entry_footer(); ?>
		</footer><!-- .entry-footer -->
	<?php endif; ?>

</article><!-- #post-<?php the_ID(); ?> -->
