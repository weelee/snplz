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
$address = get_field ('store_address');
$phone = get_field ('store_phone');
$website = get_field ('store_website');
$email = get_field ('store_email');
$gallery = Array (get_field ('store_gallery_01'), get_field ('store_gallery_02'), get_field ('store_gallery_03'), get_field ('store_gallery_04'));
?>

<article id="post-<?php the_ID(); ?>" <?php post_class(); ?>>

	<?php if ( is_sticky() ) : ?>
	<span class="oi oi-bookmark wp-bp-sticky " title="<?php echo esc_attr__( 'Sticky Post', 'wp-bootstrap-4' ); ?>"></span>
	<?php endif; ?>

	<div class=" my-2"><span><?php echo $category['label']; ?></span></div>

	<div class="row align-items-start">
		<div class="col-6 col-md-3 col-xl-2">
			<?php
			if ( is_singular() ) :
				the_title( '<h1 class="entry-title card-title h2 my-0">', '</h1>' );
			else :
				the_title( '<h2 class="entry-title card-title h3 my-0"><a href="' . esc_url( get_permalink() ) . '" rel="bookmark" class="text-dark">', '</a></h2>' );
			endif;
			?>
			<div class=" font-size-inc text-nowrap"><?php echo $address; ?></div>
		</div>
		
		<div class="d-none d-md-flex col flex-grow-0 px-0 px-md-3 align-self-stretch">
			<div class="border-left border-lightgrey"></div>
		</div>
		
		<div class="col w-100 flex-shrink-0 order-1 order-md-0 mt-3 mt-md-0">
			<?php if( is_singular() || get_theme_mod( 'default_blog_display', 'excerpt' ) === 'full' ) : ?>
			<div class="entry-content ">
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
		</div>
		
		<div class="col flex-grow-0 align-self-stretch px-0 px-md-3 mx-n1 mx-md-0 d-flex">
			<div class="border-left border-lightgrey"></div>
		</div>
		
		<div class="col-6 col-md flex-grow-1 flex-md-grow-0 text-nowrap text-right">
			<div class="d-inline-block text-left">
			<?php if ($phone): ?>
				<div class="d-inline-block align-middle" style="width:1rem;"><?php include get_template_directory () . '/assets/images/icon_phone_grey.svg'; ?></div>
				&nbsp;
				<div class="d-inline-block align-middle "><?php echo $phone; ?></div>
			<?php endif; ?>
			<?php if ($website): ?>
				<div class="">
					<a class=" text-decoration-none" target="_blank" href="<?php echo $website; ?>">
						<div class="d-inline-block align-middle" style="width:1rem;"><?php include get_template_directory () . '/assets/images/icon_mouse.svg'; ?></div>
						&nbsp;
						<span class="d-inline-block align-middle">Visit website</span>
					</a>
				</div>
			<?php endif; ?>
			<?php if ($email): ?>
				<a class=" text-decoration-none" target="_blank" href="mailto:<?php echo $email; ?>">
					<div class="d-inline-block align-middle" style="width:1rem;"><?php include get_template_directory () . '/assets/images/icon_email_grey.svg'; ?></div>
					&nbsp;
					<div class="d-inline-block align-middle "><?php echo $email; ?></div>
				</a>
			<?php endif; ?>
			</div>
		</div>
	</div>

	<div class="my-5">
	<?php 
		if ($gallery && count ($gallery) > 0 && isset ($gallery[0]) && $gallery[0] != false):
	?>
		<h5>Gallery</h5>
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
	</div>
	<!-- /.card-body -->

	<?php if ( 'post' === get_post_type() ) : ?>
		<footer class="entry-footer card-footer ">
			<?php wp_bootstrap_4_entry_footer(); ?>
		</footer><!-- .entry-footer -->
	<?php endif; ?>

</article><!-- #post-<?php the_ID(); ?> -->
