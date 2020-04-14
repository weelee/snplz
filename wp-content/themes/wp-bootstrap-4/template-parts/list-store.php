<?php

wp_enqueue_script (
  'list-store', 
  get_template_directory_uri () . '/assets/js/list-store.js', 
  array ( 'jquery' ), 
  0.1, 
  true
);

$args = Array (
  'post_type' => 'store', 
  'post_status' => 'publish', 
  'order' => 'ASC',
  'orderby' => 'title',
  'posts_per_page' => -1,
);

$query = new WP_Query ($args); 
$posts = $query->posts;
wp_reset_query(); 

if (count ($posts) == 0):
?>
<p><?php _e ('No stores found.'); ?></p>  
<?php
endif;

$stores = [];
$cats = [];
$sorts = [];

foreach ($posts as $store) {

  $item = Array (
    'name' => $store->post_title,
    'category' => get_field ('store_category', $store->ID),
    'image' => get_field ('store_logo', $store->ID),
    'address' => get_field ('store_address', $store->ID),
    'phone' => get_field ('store_phone', $store->ID),
    'website' => get_field ('store_website', $store->ID),
    'voucher' => get_field ('store_accept_sunvoucher', $store->ID),
    'link' => get_permalink ($store->ID),
    'sort' => substr (strtoupper ($store->post_title), 0, 1),
  );

  $keywords = get_field ('store_keywords', $store->ID);
  $keywords = explode (",", $keywords);
  foreach ($keywords as $key => $word) {
    if (strlen ($word) > 0) {
      $keywords[$key] = trim ($word);
    }
    else {
      unset ($keywords[$key]);
    }
  }

  $name = explode (" ", $item['name']);
  foreach ($name as $key => $word) {
    if (strlen ($word) > 0) {
      $name[$key] = strtolower (trim ($word));
    }
    else {
      unset ($name[$key]);
    }
  }
  $keywords[] = join (",", $name);

  $category = explode (" ", str_replace ([",", "&", "and"], "", $item['category']['label']));
  foreach ($category as $key => $word) {
    if (strlen ($word) > 0) {
      $category[$key] = strtolower (trim ($word));
    }
    else {
      unset ($category[$key]);
    }
    
  }
  $keywords[] = join (",", $category);

  $keywords[] = $item['address'];
  $keywords = join (",", $keywords);
  $item['keywords'] = $keywords;

  if (!in_array ($item['category'], $cats)) {
    $cats[] = $item['category'];
  }

  if (!in_array ($item['sort'], $sorts)) {
    $sorts[] = $item['sort'];
  }

  $stores[] = $item;

}

if (count ($stores) > 0):
?>
        <div class="my-4">
          <h4 class="my-4">Find a store:</h4>
          <form class="-js-search-filter">
            <div class="form-group position-relative">
              <input class="search-field form-control p-4 rounded-pill focus-none border-0 shadow" placeholder="Store name, unit number, keyword">
              <button type="submit" class="position-absolute btn px-4 rounded-pill btn-theme" style="top:0; right:0; bottom:0; left:auto;">Search</button>
            </div>
          </form>
        </div>

        <div class="my-4 d-flex mx-n2 align-items-center justify-content-center">
          <div class="px-2 flex-shrink-0">
            <h4>Filter by:</h4>
          </div>
          <div class="px-2 flex-grow-1"></div>
          <div class="px-2 flex-shrink-0">
            <div class="font-size-dec">
              <span>Reset</span>
              <button 
                class="-js-btn-filter btn btn-sm btn-theme-2 focus-none rounded-circle wh-btn-reset"
                data-filter=""
                data-voucher=""
              >
                <img class="w-100" src="<?php echo get_template_directory_uri(); ?>/assets/images/icon_clear.svg">
              </button>
            </div>
          </div>
        </div>
        <div class="my-4 mx-n2 d-flex align-items-center justify-content-center flex-wrap">
<?php foreach ($cats as $cat): ?>
          <div class="px-2">
            <button 
              class="-js-btn-filter rounded-pill btn-active-theme focus-none bg-transparent border-0 text-secondary" 
              data-filter="<?php echo $cat['value']; ?>"
            >
              <span><?php echo $cat['label']; ?></span>
            </button>
          </div>
<?php endforeach; ?>
          <div class="px-2">
            <button 
              class="-js-btn-filter rounded-pill btn-active-theme focus-none bg-transparent border-0 text-secondary" 
              data-voucher="accept"
            >
              <span>Voucher Acceptance</span>
            </button>
          </div>
        </div>

        <h4>Sort by:</h4>
        <div class="my-4 mx-n1 d-flex align-items-center justify-content-center flex-wrap">
          <div class="px-1">
            <button 
              class="-js-btn-filter btn-active-theme wh-btn-reset focus-none rounded-circle bg-transparent border-0 text-secondary" 
              data-sort=""
            >
              <span>All</span>
            </button>
          </div>
<?php foreach ($sorts as $sort): ?>
          <div class="px-1">
            <button 
              class="-js-btn-filter btn-active-theme wh-btn-reset focus-none rounded-circle bg-transparent border-0 text-secondary" 
              data-sort="<?php echo $sort; ?>"
            >
              <span><?php echo $sort; ?></span>
            </button>
          </div>
<?php endforeach; ?>
        </div>

        <div class="my-4 -js-store-not-found d-none">
          <h5 class="font-weight-light">No stores match your search criteria.</h5>
        </div>
        
        <div class="row my-4">
          <!-- the loop -->
<?php
foreach ($stores as $store):
?>
          <div 
            class="-js-item-store col-12 col-sm-6 col-md-4 col-xl-3 mb-4 d-none" 
            data-filter="<?php echo $store['category']['value']; ?>"
            data-sort="<?php echo $store['sort']; ?>"
            data-voucher="<?php echo ($store['voucher'] ? "accept" : "0"); ?>"
            data-keywords="<?php echo $store['keywords']; ?>"
          >
            <div class="p-3 bg-white rounded-lg shadow h-100 d-flex flex-column">
              <div class="flex-grow-1 d-flex align-items-center">
                <?php if ($store['image']): ?>
                <a href="<?php echo $store['link']; ?>">
                  <img class="img-fluid mb-2" src="<?php echo $store['image']['url']; ?>">
                </a>
                <?php endif; ?>
              </div>
              <div class="flex-grow-0">
                <div><a href="<?php echo $store['link']; ?>"><b><?php echo $store['name']; ?></b></a></div>
                <div class="text-muted"><small><?php echo $store['address']; ?></small></div>
                <div class="text-muted"><small><?php if ($store['phone']) { echo $store['phone']; } ?></small></div>
                <div class="text-muted">
                <?php if ($store['website']): ?>
                  <a target="_blank" href="<?php echo $store['website']; ?>">
                    <small>Visit website</small>
                  </a>
                <?php else: ?>&nbsp;<?php endif; ?>
                </div>
              </div>
            </div>                
          </div>
<?php   
endforeach; 
?>
          <!-- end of the loop -->
        </div>
<?php 
endif; 
?>