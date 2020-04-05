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
    <div class="d-sm-flex">
      <div class="flex-grow-0">
        <?php echo $ophours; ?>
      </div>
      <div class="flex-grow-1"></div>
      <div class="flex-grow-0">
        <div class="d-flex mx-n3">
          <div class="px-3"><span>Connect with us</span></div>
          <div class="px-3">
<?php wp_nav_menu (
  array (
    'menu' => 'Social Links Menu',
    'container_class' => 'menu-social'
  ) 
); ?>
          </div>
        </div>
      </div>
    </div>
  </div>
</div>