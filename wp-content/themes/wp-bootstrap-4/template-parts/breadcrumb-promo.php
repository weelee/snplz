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

      <a class="text-inherit d-inline-block align-bottom" href="/">Home</a> &gt;
      <a class="text-inherit d-inline-block align-bottom" href="/promotions">Promotions</a> &gt;
<?php 
if ($deal && $deal[0] && $deal[0]['value'] === 'yes'):
?>
<h1 class="entry-title text-uppercase">Deal of the Month</h1>
<?php
else:
the_title( '<h1 class="entry-title">', '</h1>' ); 
endif;
?>

    </div>
	</div>
</div>