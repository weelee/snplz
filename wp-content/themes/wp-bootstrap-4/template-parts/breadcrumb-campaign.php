<?php
/**
 * Template part for displaying breadcrumb and title for campaign items
 *
 * @package WP_Bootstrap_4
 */

?>

<?php
/**
 * Template part for displaying breadcrumb and title for event items
 *
 * @package WP_Bootstrap_4
 */

?>

<div class="position-absolute w-100 z-1" style="top:0; left:0;">
	<div class="container">
		<div class="snplz-breadcrumb my-4 text-white text-glow-black">

      <a class="text-inherit d-inline-block align-middle" href="/">Home</a>
      &nbsp;
      <span class="d-inline-block align-top" style="width:.4rem;"><?php include get_template_directory () . '/assets/images/icon_breadcrumb.svg'; ?></span>
      <a class="text-inherit d-inline-block align-middle" href="/campaigns">Campaigns</a>
      &nbsp;
      <span class="d-inline-block align-top" style="width:.4rem;"><?php include get_template_directory () . '/assets/images/icon_breadcrumb.svg'; ?></span>
      <h1 class="entry-title text-white mt-3 text-uppercase">Campaign</h1>
      <?php 
        /* the_title( '<h1 class="entry-title text-white mt-3 text-uppercase">', '</h1>' ); */
      ?>

    </div>
	</div>
</div>
