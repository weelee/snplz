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
$ID_PAGE_STOREDIRECTORY = 92;
$ID_PAGE_PROMO = 74;
$ID_PAGE_EVENTS = 107;
$ID_PAGE_CAMPAIGNS = 109;
$ID_PAGE_TERMS = 299;
$ID_PAGE_FAQ = 301;
$ID_PAGE_PRIVACY = 3;

$ophours = get_field ('mall_hours', $ID_PAGE_ABOUT);
$address = get_field ('mall_address_contact', $ID_PAGE_ABOUT);
$phone = get_field ('mall_phone', $ID_PAGE_ABOUT);
$email = get_field ('mall_email', $ID_PAGE_ABOUT);
$logo_footer = get_field ('mall_logo_footer', $ID_PAGE_ABOUT);
$copyright = str_replace ("{{year}}", date("Y"), get_field ('mall_copyright', $ID_PAGE_ABOUT));

$social_menu_leaf = array (
	'menu' => 'Social Links Menu',
	'container_class' => 'menu-social',
	'menu_class' => 'menu menu-icon icon-lg menu-inline list-unstyled my-2 d-flex justify-content-center',
	'link_before' => '<span>',
	'link_after' => '</span>',
);
?>

	</div><!-- #content -->

	<div>
		<?php include get_template_directory() . '/assets/images/wave-foot.svg'; ?>
	</div>

	<footer 
		id="colophon" 
		class="position-relative z-1 py-4 flex-shrink-0 bg-snplz-footer text-white font-size-dec bg-leaf-footer"
		style="background-image:url('<?php echo get_template_directory_uri (); ?>/assets/images/leaf_yellow.svg');"
	>

		<div class="container position-relative">

			<div 
				class="leaf-connect position-absolute bg-contain text-white py-4 px-5 pos-leaf-connect" 
				style="background-image:url('<?php echo get_template_directory_uri(); ?>/assets/images/leaf_connect.svg');"
			>
				<div class="text-center">
					<div>Connect with us</div>
					<?php wp_nav_menu ($social_menu_leaf); ?>
				</div>
			</div>

			<div class="row mb-5">
				<div class="col-12 col-sm-5 col-lg-4">

					<div class="d-flex align-items-start mx-n1 mb-4">
						<div class="px-1 flex-shrink-0">
							<img src="<?php echo get_template_directory_uri(); ?>/assets/images/icon_location.svg" class="mr-1 width-3 h-auto">
						</div>
						<div class="px-1 flex-grow-1">
							<div class="mb-2"><b>Locate Us</b></div>
							<div class="mb-p-last-0"><?php echo $address; ?></div>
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
							<span><a class="link-white" href="mailto:<?php echo $email; ?>"><?php echo $email; ?></a></span>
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
				<div class="col-12 col-sm-7 col-lg-8 d-flex">
					<div class="position-relative w-100 min-height-55vw min-height-md-0 rounded-xl overflow-hidden shadow">
						<?php echo do_shortcode ('[snplz_gmap id="' . $ID_PAGE_ABOUT . '"]'); ?>
					</div>
				</div>
			</div>

<?php

$args = Array (
  'post_type' => 'promotion',
	'post_status' => 'publish', 
	'posts_per_page' => -1,
);
$query = new WP_Query ($args);
$promos = $query->posts;

$args = Array (
  'post_type' => 'event',
	'post_status' => 'publish', 
	'posts_per_page' => -1,
);
$query = new WP_Query ($args);
$events = $query->posts;

$args = Array (
  'post_type' => 'campaign',
	'post_status' => 'publish', 
	'posts_per_page' => -1,
);
$query = new WP_Query ($args);
$campaigns = $query->posts;

$args = Array (
  'post_type' => 'store',
	'post_status' => 'publish', 
	'posts_per_page' => -1,
);
$query = new WP_Query ($args);
$stores = $query->posts;

wp_reset_query ();

$catstore = [];
$new_stores = [];
foreach ($stores as $store) {
	$cat = get_field ('store_category', $store->ID);
	if (!in_array ($cat, $catstore)) {
		$catstore[] = $cat;
	}
	$isnew = get_field ('store_isnew', $store->ID);
	if ($isnew) {
		$new_stores[] = $store;
	}
}

if (count ($promos) > 0 || count ($campaigns) > 0 || count($events) > 0 || count ($new_stores) > 0) {
	$has_col1 = true;
}
else {
	$has_col1 = false;
}

?>
			<!-- "sitemap": -->
			<div class="row align-items-start mb-5 link-white">

				<div class="d-none d-lg-block col-lg-2 mb-4">
					<img 
						class="img-fluid" 
						src="<?php echo ($logo_footer['url']); ?>"
						style="max-width:110px;"
					>
				</div>

				<!-- col 1: -->
<?php if ($has_col1): ?>
				<div class="col-6 col-sm-5 col-md-3 col-lg-20pct mb-4">
<?php if (count ($promos) > 0 || count ($campaigns) > 0 || count($events) > 0): ?>
<?php if (count ($promos) > 0 || count ($campaigns) > 0): ?>
					<div class="mb-4">
						<div><span class="text-uppercase text-muted">What's Happening</span></div>
						<ul class="list-unstyled pl-2 mb-4">
<?php if (count ($promos) > 0): ?>
							<li class="my-1">
								<a href="<?php echo get_permalink ($ID_PAGE_PROMO); ?>">Promotions</a>
							</li>
<?php endif; /* (count ($promos) > 0) */ ?>
<?php 
	foreach ($promos as $promo):
		$dotm = get_field ('promo_dealmonth', $promo->ID);
		if ($dotm != NULL):
?>
							<li class="my-1">
								<a href="<?php echo get_permalink ($promo->ID); ?>">Deal of the Month</a>
							</li>
<?php
			break;
		endif; /* ($dotm != NULL) */
	endforeach; /* ($promos as $promo) */
?>
<?php if (count ($campaigns) > 0): ?>
							<li class="my-1">
								<a href="<?php echo get_permalink ($ID_PAGE_CAMPAIGNS); ?>">Campaigns</a>
							</li>
<?php endif; /* (count ($campaigns) > 0) */ ?>
						</ul>
					</div>
<?php endif; /* (count ($promos) > 0 || count ($campaigns) > 0) */ ?>

					<div class="mb-4">
<?php if (count ($events) > 0): ?>
					<div><a class="link-muted link-hover-white" href="<?php echo get_permalink ($ID_PAGE_EVENTS); ?>"><span class="text-uppercase">Events</span></a></div>
						<!--ul class="list-unstyled pl-2 mb-4">
<?php foreach ($events as $event): ?>
							<li class="my-1">
								<a href="<?php echo get_permalink ($event->ID); ?>"><?php echo $event->post_title; ?></a>
							</li>
<?php endforeach; /* ($events as $event) */ ?>
						</ul-->
<?php endif; /* (count ($events) > 0) */ ?>

					</div>
<?php endif; /* (count ($promos) > 0 || count ($campaigns) > 0 || count($events) > 0) */ ?>

<?php if (count ($new_stores) > 0): ?>
					<div class="mb-4">
						<div><a class="link-muted link-hover-white" href="/store-directory"><span class="text-uppercase">New Stores</span></a></div>
						<!--ul class="list-unstyled pl-2 mb-4">
<?php foreach ($new_stores as $store): ?>
							<li class="my-1">
								<a href="<?php echo get_permalink ($store->ID); ?>"><?php echo $store->post_title; ?></a>
							</li>
<?php endforeach; /* ($new_stores as $store) */ ?>
						</ul-->
					</div>
<?php endif; /* (count ($new_stores) > 0) */ ?>

				</div>
<?php endif; /* (count ($promos) > 0 || count ($campaigns) > 0 || count($new_stores) > 0 || count ($new_stores) > 0) */ ?>
				<!-- /col 1 -->

				<!-- col 2: -->
				<div class="<?php if ($has_col1) echo "col-6 col-sm-7 col-md-5 col-lg-3"; else echo "col-12 col-sm-7 col-md-5 col-lg-5"; ?> mb-4">
					<div><a href="<?php echo get_permalink ($ID_PAGE_STOREDIRECTORY); ?>" class="text-uppercase link-muted link-hover-white">Store Directory</a></div>
					<ul class="list-unstyled pl-2 mb-4">
<?php
	foreach ($catstore as $cat):
?>
						<li class="my-1"><a href="/store-directory/?filter=<?php echo $cat['value']; ?>"><?php echo $cat['label']; ?></a></li>
<?php endforeach; ?>
					</ul>
				</div>
				<!-- /col 2 -->

				<!-- col: 3 -->
				<div class="<?php if ($has_col1) echo "col-12 col-sm-8 col-md-4 col-lg-20pct"; else echo "col-12 col-sm-5 col-md-4 col-lg-3"; ?> mb-4">
					<div class="row">

						<div class="<?php if ($has_col1) echo "col-6 col-md-12"; else echo "col-6 col-sm-12"; ?>">
							<div class="mb-4">
								<div><span class="text-uppercase text-muted">About Us</span></div>
									<ul class="list-unstyled pl-2 mb-4">
										<li class="my-1">
											<a href="<?php echo get_permalink ($ID_PAGE_ABOUT); ?>">Our Story</a>
										</li>
<?php
$abarg = Array (
	'post_parent' => $ID_PAGE_ABOUT,
	'post_type' => 'page',
	'posts_per_page' => -1,
);
$abquery = new WP_Query ($abarg);
$children = $abquery->posts;
foreach ($children as $child):
?>									<!--li class="my-1">
											<a href="<?php echo get_permalink ($child->ID); ?>"><?php echo get_the_title ($child->ID); ?></a>
										</li-->
<?php
endforeach;
?>
										<li class="my-1">
											<a href="/gift-vouchers">Gift Vouchers</a>
										</li>
										<li class="my-1">
											<a href="/about/amenities-services/">Car Park</a>
 										</li>
										<li class="my-1">
											<a href="/about/amenities-services/">Amenities &amp; Services</a>
										</li>
									</ul>
								</div>
						</div>

						<div class="<?php if ($has_col1) echo "col-6 col-md-12"; else echo "col-6 col-sm-12"; ?>">
							<div class="mb-4">
								<div><span class="text-uppercase text-muted">Contact Us</span></div>
								<ul class="list-unstyled pl-2 mb-4">
									<li class="my-1">
										<a href="/about/getting-here/">Getting There</a>
									</li>
									<li class="my-1">
										<a href="/about/amenities-services/">Customer Service Counter</a>
									</li>
									<li class="my-1">
<?php 
$PAGE_CONTACT = get_page_by_path ('contact');
$ID_PAGE_CONTACT = $PAGE_CONTACT->ID;
?>
										<a href="<?php echo get_permalink ($ID_PAGE_CONTACT); ?>">General Enquiry</a>
									</li>
									<?php
$carg = Array (
	'post_parent' => $ID_PAGE_CONTACT,
	'post_type' => 'page',
	'posts_per_page' => -1,
);
$cquery = new WP_Query ($carg);
$children = $cquery->posts;
foreach ($children as $child):
?>									<!--li class="my-1">
											<a href="<?php echo get_permalink ($child->ID); ?>"><?php echo get_the_title ($child->ID); ?></a>
										</li-->
<?php endforeach; ?>
									<li class="my-1">
										<a href="/contact/enquiry-for-business/">Enquiry for Business</a>
									</li>
								</ul>
							</div>
						</div>

						<div class="<?php if ($has_col1) echo "d-none d-md-block col-md-12 d-lg-none"; else echo "col-6 col-sm-12 d-md-none"; ?>">
							<div class="mb-4">
								<div><span class="text-uppercase text-muted">Connect With Us</span></div>
<?php 
$social_menu = array (
	'menu' => 'Social Links Menu',
	'container_class' => 'menu-social',
	'menu_class' => 'menu menu-with-icon list-unstyled',
	'link_before' => '<span>',
	'link_after' => '</span>',
);
?>
<?php wp_nav_menu ($social_menu); ?>
							</div>
						</div>

					</div>
				</div>
				<!-- /col 3 -->

				<!-- col 4: -->
				<div class="<?php if ($has_col1) echo "col-12 col-sm-4 d-md-none d-lg-block col-lg-2"; else echo "d-none d-md-block col-md-3 col-lg-2"; ?> mb-4">
					<div class="mb-4">
						<div><span class="text-uppercase text-muted">Connect With Us</span></div>
<?php wp_nav_menu ($social_menu); ?>
					</div>
				</div>
				<!-- /col 4 -->

			</div>
			<!-- /"sitemap" -->

			<hr class="bg-muted" />

			<div class="site-info d-md-flex align-items-center text-center text-md-left text-muted font-size-dec">
				<div class="flex-shrink-0"><?php echo $copyright; ?></div>
				<div class="flex-grow-1">&nbsp;</div>
				<div class="flex-shrink-0">
					<div class="text-muted">
						<div class="d-inline-block align-middle px-2 has-separator">
							<a class="text-muted" href="<?php echo get_permalink ($ID_PAGE_TERMS); ?>">Terms of Use</a>
						</div>
						<div class="d-inline-block align-middle px-2 has-separator">
							<a class="text-muted" href="<?php echo get_permalink ($ID_PAGE_FAQ); ?>">FAQs</a>
						</div>
						<div class="d-inline-block align-middle px-2 has-separator">
							<a class="text-muted" href="<?php echo get_permalink ($ID_PAGE_PRIVACY); ?>">Privacy Policy</a>
						</div>
					</div>
				</div>
			</div><!-- .site-info -->

		</div>
		<!-- /.container -->
	</footer><!-- #colophon -->
</div><!-- #page -->

<script>
document.addEventListener (
	"DOMContentLoaded", 
	function () {

		var wow = new WOW (
			{
				boxClass:     '-js-wow',      // animated element css class (default is wow)
				animateClass: 'animated', // animation css class (default is animated)
				offset:       50,          // distance to the element when triggering the animation (default is 0)
				mobile:       true,       // trigger animations on mobile devices (default is true)
				live:         true,       // act on asynchronously loaded content (default is true)
				callback:     function (box) {
					// the callback is fired every time an animation is started
					// the argument that is passed in is the DOM node being animated
				},
				scrollContainer: null,    // optional scroll container selector, otherwise use window,
				resetAnimation: false,     // reset animation on end (default is true)
			}
		);

		wow.init();
	}
);
</script>

<?php wp_footer(); ?>

</body>
</html>
