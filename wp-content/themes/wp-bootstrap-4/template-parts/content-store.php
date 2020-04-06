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
$category = get_field ('store_category');
$banner = get_field ('store_banner_image');
$logo = get_field ('store_logo');
$address = get_field ('store_address');
$phone = get_field ('store_phone');
$website = get_field ('store_website');
$voucher = get_field ('store_accept_sunvoucher');
$gallery = Array (get_field ('store_gallery_01'), get_field ('store_gallery_02'), get_field ('store_gallery_03'), get_field ('store_gallery_04'));
?>

<article id="post-<?php the_ID(); ?>" <?php post_class(); ?>>

	<?php if ( is_sticky() ) : ?>
		<span class="oi oi-bookmark wp-bp-sticky text-muted" title="<?php echo esc_attr__( 'Sticky Post', 'wp-bootstrap-4' ); ?>"></span>
	<?php endif; ?>
	<header class="entry-header">
		<div class="snplz-store-banner bg-img" style="background-image:url('<?php echo ($banner) ? $banner['url'] : ''; ?>');"></div>
		<?php if ($logo): ?><img class="img-fluid mb-3 wh-logo-store" src="<?php echo $logo['url']; ?>"><?php endif; ?>
		<?php if (count($voucher) > 0 && $voucher[0]['value'] === "Yes"): ?>(Sun Plaza voucher accepted)<?php endif; ?>
		<div class="text-muted"><?php echo $category['label']; ?></div>
		<?php
		if ( is_singular() ) :
			the_title( '<h1 class="entry-title card-title h2 my-0">', '</h1>' );
		else :
			the_title( '<h2 class="entry-title card-title h3 my-0"><a href="' . esc_url( get_permalink() ) . '" rel="bookmark" class="text-dark">', '</a></h2>' );
		endif;
		?>
		<div class="text-muted"><?php echo $address; ?></div>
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

	<?php if ($phone): ?><div class="text-muted"><?php echo $phone; ?></div><?php endif; ?>
	<?php if ($website): ?><div class="text-muted"><a target="_blank" href="<?php echo $website; ?>">Visit website</a></div><?php endif; ?>

	<?php 
		if ($gallery && count ($gallery) > 0):
	?>
		<div class="row mx-n2">
	<?php
			foreach ($gallery as $item): 
				if ($item):
	?>
			<div class="col-6 col-md-4 col-lg-3 px-2 my-2">
				<div class="bg-img ratio-square rounded shadow" style="background-image:url('<?php echo $item['sizes']['medium_large']; ?>');"></div>
			</div>
	<?php 
				endif;
			endforeach; 
	?>
		</div>
	<?php
		endif;
	?>
	<!-- /.card-body -->

	<?php if ( 'post' === get_post_type() ) : ?>
		<footer class="entry-footer card-footer text-muted">
			<?php wp_bootstrap_4_entry_footer(); ?>
		</footer><!-- .entry-footer -->
	<?php endif; ?>

</article><!-- #post-<?php the_ID(); ?> -->
