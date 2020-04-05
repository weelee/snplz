<?php
/**
 * Template part for displaying breadcrumb and title
 *
 * @package WP_Bootstrap_4
 */

?>

<div class="snplz-breadcrumb my-4">
<?php 
/* breadcrumb */
if (!is_front_page ()): {
?>
	<a href="/">Home</a> &gt;
<?php

	if (is_page ()) { 
		global $post;
		$parents = get_post_ancestors ($post->ID );
		for ($i = 0; $i < count ($parents); $i++) {
			$id = $parents[$i];
			$parent = get_post ($id);
			$slug = '/' . $parent->post_name;
	?>
	<a href="<?php echo $slug;?>"><?php echo $parent->post_title; ?></a> &gt;
	<?php
		}
	}
	the_title( '<h1 class="entry-title h2">', '</h1>' );
}
endif; 
?>
</div>
