<?php
/**
 * The header for our theme
 *
 * This is the template that displays all of the <head> section and everything up until <div id="content">
 *
 * @link https://developer.wordpress.org/themes/basics/template-files/#template-partials
 *
 * @package WP_Bootstrap_4
 */

wp_enqueue_script (
  'snplz-search', 
  get_template_directory_uri () . '/assets/js/snplz_search.js', 
  array ( 'jquery' ), 
  0.1, 
  true
);

?>

<!DOCTYPE html>
<html <?php language_attributes(); ?>>
<head>
	<meta charset="<?php bloginfo( 'charset' ); ?>">
	<meta name="viewport" content="width=device-width, initial-scale=1">
	<link rel="profile" href="http://gmpg.org/xfn/11">

	<?php wp_head(); ?>
</head>

<body <?php body_class(); ?>>
<div id="page" class="site w-100 d-flex flex-column">
	<a class="skip-link screen-reader-text" href="#content"><?php esc_html_e( 'Skip to content', 'wp-bootstrap-4' ); ?></a>

	<header id="masthead" class="site-header flex-shrink-0 <?php if ( get_theme_mod( 'sticky_header', 0 ) ) : echo 'sticky-top'; endif; ?>">
		<?php get_template_part( 'template-parts/top-bar', 'page' ); ?>
		<nav id="site-navigation" class="main-navigation navbar navbar-expand-lg bg-white py-3">
			<div class="container">
<?php if( get_theme_mod( 'header_within_container', 0 ) ) : ?><div class="container"><?php endif; ?>
				<div class="w-logo-header">
					<?php the_custom_logo(); ?>
				</div>

				<div class="site-branding-text">
<?php
	if ( is_front_page() && is_home() ) : 
?>
					<h1 class="site-title h3 mb-0">
						<a href="<?php echo esc_url( home_url( '/' ) ); ?>" rel="home" class="navbar-brand mb-0"><?php bloginfo( 'name' ); ?></a>
					</h1>
<?php else : ?>
					<h2 class="site-title h3 mb-0"><a href="<?php echo esc_url( home_url( '/' ) ); ?>" rel="home" class="navbar-brand mb-0"><?php bloginfo( 'name' ); ?></a></h2>
<?php
	endif;

	if ( get_theme_mod( 'show_site_description', 1 ) ) {
		$description = get_bloginfo( 'description', 'display' );
		if ( $description || is_customize_preview() ) : 
?>
					<p class="site-description"><?php echo esc_html( $description ); ?></p>
<?php
	endif;
}
?>
					</div>

					<div class="d-flex align-items-center d-lg-none">
						<div class="px-3">
							<div 
								style="width:1.5rem;" 
								class="-js-btn-search cursor-pointer has-state-active" 
								aria-controls="form-search" 
								data-body-active=".search,.search-results,.error404"
							>
								<span class="icon-inactive"><?php include get_template_directory () . '/assets/images/icon_search.svg'; ?></span>
								<span class="icon-active"><?php include get_template_directory () . '/assets/images/icon_clear_grey.svg'; ?></span>
							</div>
						</div>

						<button class="navbar-toggler focus-none" type="button" data-toggle="collapse" data-target="#primary-menu-wrap" aria-controls="primary-menu-wrap" aria-expanded="false" aria-label="Toggle navigation">
							<span class="navbar-toggler-icon"></span>
						</button>
					</div>

<?php
	wp_nav_menu ( 
		array (
			'theme_location'  => 'menu-1',
			'menu_id'         => 'primary-menu',
			'container'       => 'div',
			'container_class' => 'collapse navbar-collapse',
			'container_id'    => 'primary-menu-wrap',
			'menu_class'      => 'snplz-menu navbar-nav ml-auto pt-3 pt-lg-0',
				'fallback_cb'     => '__return_false',
				'items_wrap'      => '<ul id="%1$s" class="%2$s">%3$s</ul>',
				'depth'           => 2,
				'walker'          => new WP_bootstrap_4_walker_nav_menu ()
		) 
	);

	if( get_theme_mod( 'header_within_container', 0 ) ) : 
	?>
				</div><!-- /.container -->
	<?php endif; ?>

				<div class="px-3 d-none d-lg-block">
					<div 
						style="width:1.5rem;" 
						class="-js-btn-search cursor-pointer has-state-active" 
						aria-controls="form-search" 
						data-body-active=".search,.search-results,.error404"
					>
						<span class="icon-inactive"><?php include get_template_directory () . '/assets/images/icon_search.svg'; ?></span>
						<span class="icon-active"><?php include get_template_directory () . '/assets/images/icon_clear_grey.svg'; ?></span>
					</div>
				</div>

			</div>
		</nav><!-- #site-navigation -->

		<div id="form-search" class="bg-snplz-footer text-muted h-0 overflow-hidden">
			<div class="py-3 bg-snplz-footer">
				<div class="container search-header">
					<?php echo do_shortcode('[wpdreams_ajaxsearchlite]'); ?>
				</div>
			</div>
		</div>
	</header><!-- #masthead -->

	<div id="content" class="site-content flex-grow-1 position-relative">
