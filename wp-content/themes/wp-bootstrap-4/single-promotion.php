<?php
/**
 * The template for displaying promotion post types
 *
 * @link https://developer.wordpress.org/themes/basics/template-hierarchy/#single-post
 *
 * @package WP_Bootstrap_4
 */

get_header();
$default_sidebar_position = get_theme_mod( 'default_sidebar_position', 'right' );
?>

<?php get_template_part ('template-parts/page-banner-hero-promo'); ?>

<?php get_template_part ('template-parts/flower-grey'); ?>

<?php get_template_part( 'template-parts/breadcrumb-promo', get_post_type () ); ?>

<?php 
$deal = get_field ('promo_dealmonth');
if ($deal && $deal[0] && $deal[0]['value'] === 'yes'): 
?>
<div class="container">
  <div class="position-relative mt-md-n5">
    <div 
			class="position-relative position-lg-absolute w-100 fill-theme"
			style="bottom:0; left:0; max-width:280px;"
		>
  <?php include get_template_directory () . '/assets/images/title_dotm.svg'; ?>
    </div>
  </div>
</div>
<?php endif; ?>

	<div class="container position-relative z-1 mt-4 mb-5 mb-md-4 mb-lg-0">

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

						get_template_part( 'template-parts/content-promotion', get_post_type() );

            the_post_navigation(array(
				            'prev_text' => esc_html__( '&laquo; Previous Promotion', 'wp-bootstrap-4' ),
				            'next_text' => esc_html__( 'Next Promotion &raquo;', 'wp-bootstrap-4' ),
				        ) );

						// If comments are open or we have at least one comment, load up the comment template.
						/*if ( comments_open() || get_comments_number() ) :
							comments_template();
            endif;*/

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
