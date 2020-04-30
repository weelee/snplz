<?php
/**
 * Template part for displaying breadcrumb and title
 *
 * @package WP_Bootstrap_4
 */

?>
<div class="position-absolute w-100 z-1" style="top:0; left:0;">
	<div class="container">
		<div class="snplz-breadcrumb my-4 text-white text-glow-black">
<?php 
/* breadcrumb */
if (!is_front_page ()):
?>
	<a class="text-inherit d-inline-block align-middle" href="/">Home</a>
	&nbsp;
  <span class="d-inline-block align-top" style="width:.4rem;"><?php include get_template_directory () . '/assets/images/icon_breadcrumb.svg'; ?></span>
  &nbsp;
	<span class="d-inline-block align-middle">Find a Store</span>
<?php
	the_title( '<h1 class="entry-title mt-3 text-white text-uppercase">', '</h1>' );
endif; 
?>
		</div>
	</div>
</div>
