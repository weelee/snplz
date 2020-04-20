<?php

define ("PROMO_LIMIT", 4);

$promarr = Array (
  'post_type' => 'promotion', 
  'post_status' => 'publish', 
  'posts_per_page' => -1,
  'order' => 'DESC',
  'orderby' => 'date',
);

$promoquery = new WP_Query ($promarr);
$posts = $promoquery->posts;
wp_reset_query();

$promos = [];
$dotm = NULL;

foreach ($posts as $post) {
  $subtitle = get_field ('promo_subtitle', $post->ID);
  $image = get_field ('promo_image', $post->ID);
  $datend = get_field ('promo_date_end', $post->ID);
  $store = get_field ('promo_store', $post->ID);
  $is_dotm = get_field ('promo_dealmonth', $post->ID);

  $promo = Array (
    'name' => $post->post_title,
    'subtitle' => $subtitle,
    'content' => $post->post_content,
    'image' => $image['url'],
    'date_end' => $datend,
    'store_name' => $store->post_title,
    'store_address' => get_field ('store_address', $store->ID),
    'link' => get_permalink ($post->ID),
  );

  if (count ($is_dotm) > 0) {
    $dotm = $promo;
  }
  else {
    $promos[] = $promo;
  }
}

if ($dotm) {
?>
<div class="my-5 row">
  <div class="col-12 order-1 col-md-7 order-md-2 d-flex">
    <div class="bg-img w-100 rounded-xl shadow min-height-55vw min-height-md-0 mb-4 mb-md-0" style="background-image:url('<?php echo $dotm['image']; ?>');"></div>
  </div>
  <div class="col-12 order-2 col-md-5 order-md-1 d-flex flex-column">
    <div class="row mb-3">
      <div class="col-7 col-md-12">
        <img class="img-fluid" src="<?php echo get_template_directory_uri(); ?>/assets/images/title_dotm.svg">
      </div>
    </div>
    <h4><?php echo $dotm['name']; ?></h4>
    <div class="mb-4"><?php echo $dotm['subtitle']; ?></div>
    <a href="<?php echo $dotm['link']; ?>" class="d-flex align-items-center text-body">
      <span>Discover more</span>
      <img class="ml-2" style="width:1.5rem;" src="<?php echo get_template_directory_uri(); ?>/assets/images/caret_right.svg">
    </a>
  </div>
</div>
<?php
}

if (count ($promos) > 0):
?>
<div class="my-5">
  <h2 class="mb-4">Promotions</h2>
  <div class="row my-4 mx-n2">
<?php
  $count = 0;
  foreach ($promos as $promo) {
    $count++;
?>
    <div class="px-2 col-6 col-md-4 col-lg-3 my-2">
      <div class="p-3 rounded-lg shadow h-100 d-flex flex-column">
        <div class="flex-shrink-0">
          <a href="<?php echo $promo['link']; ?>"><div class="ratio-square rounded-lg bg-img mb-3" style="background-image:url('<?php echo $promo['image']; ?>');"></div></a>
        </div>
        <div class="flex-shrink-0">
          <h5 class="my-0"><a class="text-body" href="<?php echo $promo['link']; ?>"><?php echo $promo['name']; ?></a></h5>
          <p class="text-muted"><small><?php echo $promo['store_address']; ?></small></p>
        </div>
        <div class="flex-grow-1">
          <div class="text-muted mb-3"><?php echo nl2br ($promo['subtitle']); ?></div>
        </div>
        <div class="flex-shrink-0">
          <a class="text-body" href="<?php echo $promo['link']; ?>"><small>View deal</small> <img style="width:.5rem;" src="<?php echo get_template_directory_uri(); ?>/assets/images/icon_link.svg"></a>
        </div>
      </div>
    </div>
<?php
    if ($count == PROMO_LIMIT) {
      break;
    }
  }
?>
  </div>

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