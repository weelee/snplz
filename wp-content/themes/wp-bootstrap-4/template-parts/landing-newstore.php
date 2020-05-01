<?php

$ID_PAGE_STORE_DIRECTORY = 92;
$newstore_content = get_field ('content_new_store', $ID_PAGE_STORE_DIRECTORY);

$qarr = Array (
  'post_type' => 'store', 
  'post_status' => 'publish', 
  'posts_per_page' => -1,
  'order' => 'DESC',
  'orderby' => 'date',
  'meta_query' => array (
    array (
       'key' => 'store_isnew',
       'value' => 'yes',
       'compare' => 'LIKE',
    ),
  ),
);

$query = new WP_Query ($qarr);
$posts = $query->posts;

wp_reset_query();

$newstores = [];

foreach ($posts as $post) {

  $newstores[] = Array (
    'name' => $post->post_title,
    'address' => get_field ('store_address', $post->ID),
    'image' => get_the_post_thumbnail_url ($post->ID),
    'link' => get_permalink ($post->ID),
  );
}

if (count ($newstores) > 0):
?>
<div class="my-block">
  <div class="row">
    <div class="col-12 col-md-5 pt-md-5">
      <h2 class="mt-3 mb-4 text-body">New Stores</h2>
      <?php if ($newstore_content): ?><div><?php echo $newstore_content; ?></div><?php endif; ?>
    </div>

    <div class="col-12 col-md-7 col-lg-6 offset-lg-1">
      <div class="row flex-md-row-reverse my-4 mx-n2">
<?php
  for ($i = 0; $i < count ($newstores); $i++):
    $store = $newstores[$i];
?>
        <div class="px-2 col-12 col-sm-6 mb-3 my-md-even-offset -js-wow fadeInUp" data-wow-delay="<?php echo ($i / 15); ?>s">
          <div class="w-100 ratio-square rounded-lg overflow-hidden shadow">
            <div class="position-absolute z-0 bg-img w-100 h-100" style="top:0; left:0; background-image:url('<?php echo $store['image']; ?>');"></div>
            <div class="position-absolute z-0 bg-contain bg-top-left text-white p-3 font-size-inc text-uppercase" style="width:auto; height:5rem; background-image:url('<?php echo get_template_directory_uri(); ?>/assets/images/emblem_new.svg');">
              <b>New</b>
            </div>
            <a class="text-white text-glow-black" href="<?php echo $store['link']; ?>">
              <div class="z-1 position-absolute w-100 h-100 bg-grad-y-black d-flex align-items-end">
                <div class="p-3 line-height-dec">              
                  <div><b><?php echo $store['name']; ?></b></div>
                  <div><small><?php echo $store['address']; ?></small></div>
                </div>
              </div>
            </a>
          </div>
        </div>
<?php
  endfor;
?>
      </div>
    </div>
  </div>
</div>
<?php
endif;
?>