<?php
/**
 * Template part for displaying top bar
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
  endwhile; 
} 
wp_reset_query ();
?>
<div class="snplz-top-bar bg-theme text-white py-2">
  <div class="container">
    <div class="d-sm-flex font-size-dec">
      <div class="flex-grow-0 d-flex align-items-center mx-n1">
        <div class="px-1">
          <img src="<?php echo get_template_directory_uri(); ?>/assets/images/icon_clock.svg" class="mr-1 height-4 w-auto">
        </div>
        <div class="px-1">
          <?php echo $ophours; ?>
        </div>
      </div>
      <div class="flex-grow-1"></div>
      <div class="flex-grow-0">
        <div class="d-flex align-items-center mx-n2">
          <div class="px-2"><span>Connect with us</span></div>
          <div class="px-2">
<?php 
$social_menu = array (
  'menu' => 'Social Links Menu',
  'container_class' => 'menu-social',
  'menu_class' => 'menu menu-icon',
  'link_before' => '<span>',
  'link_after' => '</span>',
);

wp_nav_menu ($social_menu); 

?>
          </div>
        </div>
      </div>
    </div>
  </div>
</div>