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

      <a class="text-inherit d-inline-block align-bottom" href="/">Home</a> &gt;
      <a class="text-inherit d-inline-block align-bottom" href="/campaigns">Campaigns</a> &gt;
      <?php the_title( '<h1 class="entry-title">', '</h1>' ); ?>

    </div>
	</div>
</div>
