<?php
/**
 * Template part for displaying results in search pages
 *
 * @link https://developer.wordpress.org/themes/basics/template-hierarchy/
 *
 * @package WP_Bootstrap_4
 */

?>

<article id="post-<?php the_ID(); ?>">

<div class="py-3 py-md-4 border-bottom">

	<a class="text-muted font-size-inc" href="<?php echo get_the_permalink (); ?>"><?php echo get_the_title(); ?></a>

</div>

</article><!-- #post-<?php the_ID(); ?> -->