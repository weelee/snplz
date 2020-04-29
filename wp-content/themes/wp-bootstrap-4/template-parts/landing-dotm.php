<?php

$promarr = Array (
  'post_type' => 'promotion', 
  'post_status' => 'publish', 
  'posts_per_page' => 1,
  'order' => 'DESC',
  'orderby' => 'date',
  'meta_query' => array (
    array (
       'key' => 'promo_dealmonth',
       'value' => 'yes',
       'compare' => 'LIKE',
    ),
  ),
);

$promoquery = new WP_Query ($promarr);
$posts = $promoquery->posts;
wp_reset_query();

$dotm = NULL;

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

  $dotm = $promo;
}

if ($dotm):
?>
<div class="my-block row">
  <div class="col-12 order-1 col-md-7 order-md-2 d-flex -js-wow slideInRight" data-wow-delay="0.5s">
    <a class="d-flex w-100" href="<?php echo $dotm['link']; ?>">
      <div class="bg-img w-100 rounded-xl shadow min-height-55vw min-height-md-dotm mb-4 mb-md-0" style="background-image:url('<?php echo $dotm['image']['url']; ?>');"></div>
    </a>
  </div>
  <div class="col-12 order-2 col-md-5 order-md-1 d-flex flex-column text-body -js-wow slideInLeft" data-wow-delay="0.5s">
    <div class="row mb-3">
      <div class="col-7 col-md-12">
        <img class="img-fluid" src="<?php echo get_template_directory_uri(); ?>/assets/images/title_dotm.svg">
      </div>
    </div>
    <h4><?php echo $dotm['name']; ?></h4>
    <div class="mb-4"><?php echo nl2br ($dotm['subtitle']); ?></div>
    <a href="<?php echo $dotm['link']; ?>" class="d-flex align-items-center text-body">
      <span>Discover more</span>
      <img class="ml-2" style="width:1.5rem;" src="<?php echo get_template_directory_uri(); ?>/assets/images/caret_right.svg">
    </a>
  </div>
</div>
<?php
endif;
?>