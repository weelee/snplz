<?php
/**
 * The template for displaying the footer
 *
 * Contains the closing of the #content div and all content after.
 *
 * @link https://developer.wordpress.org/themes/basics/template-files/#template-partials
 *
 * @package WP_Bootstrap_4
 */

?>

<?php 

$ID_PAGE_ABOUT = 13;

$args = array ( 
  'page_id' => $ID_PAGE_ABOUT,
  'post_type' => 'page',
  'post_status' => 'publish', 
);

$tb_query = null; 
$tb_query = new WP_Query ($args);
if ($tb_query->have_posts ()) { 
  while ($tb_query->have_posts ()) : 
    $tb_query->the_post ();
		$ophours = get_field ('mall_hours');
		$address = nl2br (esc_html (get_field ('mall_address_contact')));
		$phone = get_field ('mall_phone');
		$email = get_field ('mall_email');
		$gmap = get_field ('mall_embed_google_map');
		$logo_footer = get_field ('mall_logo_footer');
  endwhile; 
} 
wp_reset_query ();
?>

	</div><!-- #content -->

	<footer id="colophon" class="py-4 flex-shrink-0 bg-dark text-white link-white font-size-dec">

		<div class="container">
			<div class="row mb-5">
				<div class="col-12 col-sm-5 col-md-4">

					<div class="d-flex align-items-start mx-n1 mb-4">
						<div class="px-1 flex-shrink-0">
							<img src="<?php echo get_template_directory_uri(); ?>/assets/images/icon_location.svg" class="mr-1 width-3 h-auto">
						</div>
						<div class="px-1 flex-grow-1">
							<span><?php echo $address; ?></span>
						</div>
					</div>

					<div class="d-flex align-items-start mx-n1 mb-4">
						<div class="px-1 flex-shrink-0">
							<img src="<?php echo get_template_directory_uri(); ?>/assets/images/icon_phone.svg" class="mr-1 width-3 h-auto">
						</div>
						<div class="px-1 flex-grow-1">
							<span><?php echo $phone; ?></span>
						</div>
					</div>

					<div class="d-flex align-items-start mx-n1 mb-4">
						<div class="px-1 flex-shrink-0">
							<img src="<?php echo get_template_directory_uri(); ?>/assets/images/icon_email.svg" class="mr-1 width-3 h-auto">
						</div>
						<div class="px-1 flex-grow-1">
							<span><?php echo $email; ?></span>
						</div>
					</div>

					<div class="d-flex align-items-start mx-n1 mb-4">
						<div class="px-1 flex-shrink-0">
							<img src="<?php echo get_template_directory_uri(); ?>/assets/images/icon_clock_solid.svg" class="mr-1 width-3 h-auto">
						</div>
						<div class="px-1 flex-grow-1">
							<b>Opening Hours</b>
							<br />
							<span><?php echo $ophours; ?></span>
						</div>
					</div>

				</div>
				<div class="col-12 col-sm-7 col-md-8 d-flex">
					<div class="position-relative w-100 min-height-55vw min-height-md-0">
						<embed class="rounded-xl position-absolute w-100 h-100 shadow" src="<?php echo $gmap; ?>">

						</embed>
					</div>
				</div>
			</div>

			<!-- "sitemap": -->
			<div class="row align-items-start mb-5">

				<div class="d-none d-lg-block col-lg-2 mb-4">
					<img 
						class="img-fluid" 
						src="<?php echo ($logo_footer['url']); ?>"
						style="max-width:110px;"
					>
				</div>

				<div class="col-6 col-md-4 col-lg-20pct mb-4">
					<div class="mb-4">
						<div><span class="text-uppercase text-muted">What's Happening</span></div>
					</div>

					<div class="mb-4">
						<div><span class="text-uppercase text-muted">Events</span></div>
					</div>

					<div class="mb-4">
						<div><span class="text-uppercase text-muted">New Stores</span></div>
					</div>
				</div>

				<div class="col-6 col-md-4 col-lg-3 mb-4">
					<div><span class="text-uppercase text-muted">Store Directory</span></div>
<?php 
$query_store = new WP_Query (
	array (
		'post_type' => 'store', 
	)
); 

if ($query_store->have_posts()) {
?>
	<ul class="list-unstyled font-size-sm pl-2 mb-4">
<?php
	$cats = get_field_object ('store_category', $query_store->posts[0]->ID);
	foreach ($cats['choices'] as $key => $value) {
?>
	<li class="my-1"><a href="/store-directory/?category=<?php echo $key; ?>"><?php echo $value; ?></a></li>
<?php
	}
?>
	</ul>
<?php
}
?>
				</div>

				<div class="col-12 col-md-4 col-lg-20pct mb-4">
					<div class="row">
						<div class="col-6 col-md-12">
							<div class="mb-4">
								<div><span class="text-uppercase text-muted">About Us</span></div>
							</div>
						</div>

						<div class="col-6 col-md-12">
							<div class="mb-4">
								<div><span class="text-uppercase text-muted">Contact Us</span></div>
							</div>
						</div>
					</div>
				</div>

				<div class="d-none d-lg-block col-lg-2 mb-4">
					<div class="mb-4">
						<span class="text-uppercase text-muted">Connect With</span>
<?php 
$social_menu = array (
	'menu' => 'Social Links Menu',
	'container_class' => 'menu-social',
	'menu_class' => 'menu menu-with-icon list-unstyled',
	'link_before' => '<span>',
	'link_after' => '</span>',
);
wp_nav_menu ($social_menu); 
?>
					</div>
				</div>
			</div>
			<!-- /"sitemap" -->

			<hr class="bg-muted" />

			<div class="site-info d-md-flex align-items-center text-muted font-size-dec">
				<div class="flex-shrink-0">&copy; <?php echo date("Y"); ?> Sun Plaza. All Rights Reserved</div>
				<div class="flex-grow-1">&nbsp;</div>
				<div class="flex-shrink-0">
					<div>
						<div class="d-inline-block align-middle px-1 has-separator">Terms of Use</div>
						<div class="d-inline-block align-middle px-1 has-separator">FAQs</div>
						<div class="d-inline-block align-middle px-1 has-separator">Privacy Policy</div>
					</div>
				</div>
			</div><!-- .site-info -->
		</div>
		<!-- /.container -->
	</footer><!-- #colophon -->
</div><!-- #page -->

<?php wp_footer(); ?>

</body>
</html>
