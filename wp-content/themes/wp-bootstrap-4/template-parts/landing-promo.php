<?php

define ("PROMO_LIMIT", 4);

$ID_PAGE_PROMO = 74;
$promo_content = get_field ('promotion_description', $ID_PAGE_PROMO);

$promarr = Array (
  'post_type' => 'promotion', 
  'post_status' => 'publish', 
  'posts_per_page' => PROMO_LIMIT,
  'order' => 'DESC',
  'orderby' => 'date',
  'meta_query' => array (
    array (
       'key' => 'promo_dealmonth',
       'value' => 'yes',
       'compare' => 'NOT LIKE',
    ),
  ),
);

$promoquery = new WP_Query ($promarr);
$posts = $promoquery->posts;
wp_reset_query();

$promos = [];

foreach ($posts as $post) {
  $store = get_field ('promo_store', $post->ID);

  $promo = Array (
    'name' => $post->post_title,
    'subtitle' => get_field ('promo_subtitle', $post->ID),
    'content' => $post->post_content,
    'image' => get_field ('promo_image', $post->ID),
    'date_end' => get_field ('promo_date_end', $post->ID),
    'store_name' => $store->post_title,
    'store_address' => get_field ('store_address', $store->ID),
    'link' => get_permalink ($post->ID),
  );
  $promos[] = $promo;
}

if (count ($promos) > 0):
?>
<div class="my-block">
  <h2 class="mb-4 text-body">Promotions</h2>
  
  <div class="row my-4 mx-n2">
<?php
  foreach ($promos as $key => $promo):
?>
    <div class="px-2 col-6 col-md-4 col-lg-3 my-2 -js-wow slideInUp" data-wow-delay="<?php echo (($key / 5) + 0.5); ?>s">
      <div class="p-3 rounded-xl bg-white shadow h-100 d-flex flex-column">
        <div class="flex-shrink-0">
          <a href="<?php echo $promo['link']; ?>"><div class="ratio-square rounded-lg bg-img mb-3" style="background-image:url('<?php echo $promo['image']['url']; ?>');"></div></a>
        </div>
        <div class="flex-shrink-0">
          <h5 class="my-0"><a class="text-body" href="<?php echo $promo['link']; ?>"><?php echo $promo['name']; ?></a></h5>
          <p class=""><small><?php echo $promo['store_address']; ?></small></p>
        </div>
        <div class="flex-grow-1">
          <div class=" mb-3"><?php echo nl2br ($promo['subtitle']); ?></div>
        </div>
        <div class="flex-shrink-0">
          <a class="text-body" href="<?php echo $promo['link']; ?>"><small>View deal</small> <img style="width:.5rem;" src="<?php echo get_template_directory_uri(); ?>/assets/images/icon_link.svg"></a>
        </div>
      </div>
    </div>
<?php
  endforeach;
?>
  </div>

  <?php if ($promo_content): ?><div class="my-4"><?php echo $promo_content; ?></div><?php endif; ?>

  <div class="my-4 text-center">
    <a href="/promotions" class="d-inline-flex align-items-center text-body">
      <span>View All Promotions</span>
      <img class="ml-2" style="width:1.5rem;" src="<?php echo get_template_directory_uri(); ?>/assets/images/caret_right.svg">
    </a>
  </div>
</div>
<?php
endif;
?>
