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

$PAGE_ABOUT = (get_page_by_path ('about'));
$ID_PAGE_ABOUT = $PAGE_ABOUT->ID;

$ophours = get_field ('mall_hours', $ID_PAGE_ABOUT);
$address = get_field ('mall_address_contact', $ID_PAGE_ABOUT);
$phone = get_field ('mall_phone', $ID_PAGE_ABOUT);
$email = get_field ('mall_email', $ID_PAGE_ABOUT);
$gmap = get_field ('mall_embed_google_map', $ID_PAGE_ABOUT);
$logo_footer = get_field ('mall_logo_footer', $ID_PAGE_ABOUT);
$copyright = str_replace ("{{year}}", date("Y"), get_field ('mall_copyright', $ID_PAGE_ABOUT));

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
							<span class="mb-p-last-0"><?php echo $address; ?></span>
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
<?php
$args = Array (
  'post_type' => 'promotion',
  'post_status' => 'publish', 
);
$tb_query = null; 
$tb_query = new WP_Query ($args);
if ($tb_query->have_posts ()) { 
	$posts = $tb_query->posts;
	if (count ($posts) > 0):
?>
						<ul class="list-unstyled pl-2 mb-4">
							<li class="my-1">
								<a href="<?php echo get_permalink (get_page_by_title ('Promotions')); ?>">Promotions</a>
							</li>
<?php 
	foreach ($posts as $promo) {
		$dotm = get_field ('promo_dealmonth', $promo->ID);
		if ($dotm) {
?>
							<li class="my-1">
								<a href="<?php echo get_permalink ($promo->ID); ?>">Deal of the Month</a>
							</li>
<?php
			break;
		}
	}
?>
						</ul>
<?php
	endif;
} 
wp_reset_query ();
?>
					</div>

					<div class="mb-4">
					<div><span class="text-uppercase text-muted">Events</span></div>
<?php
$args = Array (
  'post_type' => 'event',
  'post_status' => 'publish', 
);
$tb_query = null; 
$tb_query = new WP_Query ($args);
if ($tb_query->have_posts ()) { 
	$posts = $tb_query->posts;
	if (count ($posts) > 0):
?>
						<ul class="list-unstyled pl-2 mb-4">
<?php 
	foreach ($posts as $event) {
?>
							<li class="my-1">
								<a href="<?php echo get_permalink ($event->ID); ?>"><?php echo $event->post_title; ?></a>
							</li>
<?php
	}
?>
						</ul>
<?php
	endif;
} 
wp_reset_query ();
?>

					</div>

					<div class="mb-4">
<?php 
$starray = array (
	'post_type' => 'store', 
	'post_status' => 'publish', 
);
$query_store = new WP_Query ($starray); 
$stores = $query_store->posts;
$new_stores = [];
foreach ($stores as $store) {
	$new_store = get_field ('store_isnew', $store->ID);
	if ($new_store) {
		$new_stores[] = $store;
	}
}

if (count ($new_stores) > 0):
?>
						<div><span class="text-uppercase text-muted">New Stores</span></div>
						<ul class="list-unstyled pl-2 mb-4">
<?php 
	foreach ($new_stores as $store) {
?>
							<li class="my-1">
								<a href="<?php echo get_permalink ($store->ID); ?>"><?php echo $store->post_title; ?></a>
							</li>
<?php
	}
?>
						</ul>
<?php endif; ?>
					</div>
				</div>

				<div class="col-6 col-md-4 col-lg-3 mb-4">
					<div><span class="text-uppercase text-muted">Store Directory</span></div>
<?php 
if (count ($stores) > 0) {
?>
	<ul class="list-unstyled pl-2 mb-4">
<?php
	$cats = get_field_object ('store_category', $stores[0]->ID);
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
									<ul class="list-unstyled pl-2 mb-4">
										<li class="my-1">
											<a href="<?php echo get_permalink ($ID_PAGE_ABOUT); ?>">Our Story</a>
										</li>
<?php
$abarg = Array (
	'post_parent' => $ID_PAGE_ABOUT,
	'post_type' => 'page'
);
$abquery = new WP_Query ($abarg);
$children = $abquery->posts;
foreach ($children as $child) {
?>									<li class="my-1">
											<a href="<?php echo get_permalink ($child->ID); ?>"><?php echo get_the_title ($child->ID); ?></a>
										</li>
<?php
}
?>
									</ul>
								</div>
						</div>

						<div class="col-6 col-md-12">
							<div class="mb-4">
								<div><span class="text-uppercase text-muted">Contact Us</span></div>
								<ul class="list-unstyled pl-2 mb-4">
									<li class="my-1">
<?php 
$PAGE_CONTACT = get_page_by_path ('contact');
$ID_PAGE_CONTACT = $PAGE_CONTACT->ID;
?>
										<a href="<?php echo get_permalink ($ID_PAGE_CONTACT); ?>"><?php echo get_the_title ($ID_PAGE_CONTACT); ?></a>
									</li>
								</ul>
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

			<div class="site-info d-md-flex align-items-center text-center text-md-left text-muted font-size-dec">
				<div class="flex-shrink-0"><?php echo $copyright; ?></div>
				<div class="flex-grow-1">&nbsp;</div>
				<div class="flex-shrink-0">
					<div class="link-muted">
						<div class="d-inline-block align-middle px-2 has-separator">
							<a class="link-muted" href="<?php echo get_permalink (get_page_by_path ('terms-of-use')); ?>">Terms of Use</a>
						</div>
						<div class="d-inline-block align-middle px-2 has-separator">
							<a class="link-muted" href="<?php echo get_permalink (get_page_by_path ('faq')); ?>">FAQs</a>
						</div>
						<div class="d-inline-block align-middle px-2 has-separator">
							<a class="link-muted" href="<?php echo get_permalink (get_page_by_path ('privacy-policy')); ?>">Privacy Policy</a>
						</div>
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
