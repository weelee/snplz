<?php
/**
 * The template for displaying store post types
 *
 * @link https://developer.wordpress.org/themes/basics/template-hierarchy/#single-post
 *
 * @package WP_Bootstrap_4
 */

get_header();

$default_sidebar_position = get_theme_mod( 'default_sidebar_position', 'right' ); ?>

<div class="position-relative">

<?php get_template_part ('template-parts/page-banner-hero-store'); ?>

<?php 
$logo = get_field ('store_logo');
if ($logo): 
?>
<div class="position-absolute rounded-circle p-3 p-md-4 p-xl-2rem bg-white overflow-hidden shadow wh-store-logo d-flex align-items-center justify-content-center xy-store-logo">
	<img class="img-fluid" src="<?php echo $logo['url']; ?>">
</div>
<?php 
endif;
?>

<?php get_template_part ('template-parts/sunvoucher_accepted', get_post_type ()); ?>

<?php get_template_part ('template-parts/breadcrumb-store', get_post_type ()); ?>

</div>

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
					while ( have_posts() ) : the_post();

						get_template_part( 'template-parts/content-store', get_post_type() );

            /*
            the_post_navigation(array(
				            'prev_text' => esc_html__( '&laquo; Previous Post', 'wp-bootstrap-4' ),
				            'next_text' => esc_html__( 'Next Post &raquo;', 'wp-bootstrap-4' ),
				        ) );

						// If comments are open or we have at least one comment, load up the comment template.
						if ( comments_open() || get_comments_number() ) :
							comments_template();
            endif;
            */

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
