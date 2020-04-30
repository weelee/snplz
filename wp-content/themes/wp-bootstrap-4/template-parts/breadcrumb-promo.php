<?php
/**
 * Template part for displaying breadcrumb and title for promotion items
 *
 * @package WP_Bootstrap_4
 */

$deal = get_field ('promo_dealmonth');

?>

<div class="position-absolute w-100 z-1" style="top:0; left:0;">
	<div class="container">
		<div class="snplz-breadcrumb my-4 text-white text-glow-black">

      <a class="text-inherit d-inline-block align-middel" href="/">Home</a>
      &nbsp;
      <span class="d-inline-block align-top" style="width:.4rem;"><?php include get_template_directory () . '/assets/images/icon_breadcrumb.svg'; ?></span>
      &nbsp;
      <a class="text-inherit d-inline-block align-middle" href="/promotions">Promotions</a>
      &nbsp;
      <span class="d-inline-block align-top" style="width:.4rem;"><?php include get_template_directory () . '/assets/images/icon_breadcrumb.svg'; ?></span>
<?php 
if ($deal && $deal[0] && $deal[0]['value'] === 'yes'):
?>
<h1 class="entry-title text-white mt-3 text-uppercase">Deal of the Month</h1>
<?php
else:
/* the_title( '<h1 class="entry-title text-white mt-3 text-uppercase">', '</h1>' ); */
?>
<h1 class="entry-title text-white mt-3 text-uppercase">Promotion</h1>
<?php
endif;
?>

    </div>
	</div>
</div>