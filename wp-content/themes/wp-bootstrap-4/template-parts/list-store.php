<?php

wp_enqueue_script ('jquery-ui-autocomplete');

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
    'id' => $store->ID,
    'name' => $store->post_title,
    'category' => get_field ('store_category', $store->ID),
    'image' => get_field ('store_logo', $store->ID),
    'address' => get_field ('store_address', $store->ID),
    'phone' => get_field ('store_phone', $store->ID),
    'website' => get_field ('store_website', $store->ID),
    'voucher' => get_field ('store_accept_sunvoucher', $store->ID),
    'link' => get_permalink ($store->ID),
  );

  $sort = substr (strtoupper ($store->post_title), 0, 1);
  if (is_numeric ($sort)) {
    $sort = "#";
  }
  $item['sort'] = $sort;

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
        <div class="position-relative z-1 my-4">
          <h4 class="my-4">Find a store:</h4>

          <form class="-js-search-filter">
            <div class="form-group position-relative rounded-pill bg-white shadow d-flex">

              <div class="wrapper-icon flex-shrink-0 py-3 pl-4 pr-2 d-flex align-items-center justify-content-center">
                <img class="form-icon wh-icon-search" src="<?php echo get_template_directory_uri(); ?>/assets/images/icon_search.svg">
              </div>

              <div class="wrapper-input flex-grow-1 pl-2 pr-3 d-flex align-items-center">
                <input 
                  autocomplete="off"
                  type="text"
                  class="search-field -js-store-autocomplete py-3 w-100 focus-none border-0 bg-transparent" 
                  placeholder="Store name, unit number, keyword"
                >
              </div>

              <div class="wrapper-submit flex-shrink-0 p-0 d-flex">
                <button 
                  type="submit" 
                  class="form-submit focus-none btn rounded-pill btn-theme" 
                >
                  <span class="px-3 px-md-4">Search</span>
                </button>
              </div>

            </div>
          </form>
        </div>

        <div class="position-relative z-1 my-4 d-flex mx-n2 align-items-center justify-content-center">
          <div class="px-2 flex-shrink-0">
            <h4>Filter by:</h4>
          </div>
          <div class="px-2 flex-grow-1"></div>
          <div class="px-2 flex-shrink-0">
            <div class="font-size-dec">
              <span class="text-body">Reset</span>
              &nbsp;
              <button 
                class="-js-btn-filter-multi btn btn-sm p-0 btn-filter-reset focus-none rounded-circle wh-btn-reset d-inline-flex align-items-center justify-content-center"
                data-filter=""
                data-voucher=""
                data-sort=""
                data-keyword=""
              >
                <img class="img-fluid" style="width:1rem;" src="<?php echo get_template_directory_uri(); ?>/assets/images/icon_clear.svg">
              </button>
            </div>
          </div>
        </div>

        <div class="position-relative z-1 my-4 mx-n3 d-flex flex-wrap justify-content-center font-size-xs">
<?php foreach ($cats as $key => $cat): ?>
          <div 
            class="cursor-pointer mb-3 mx-1 d-flex flex-column text-center focus-none text-secondary -js-btn-filter -js-wow fadeInUp" 
            data-wow-delay="<?php echo ($key / 15); ?>s"
            data-filter="<?php echo $cat['value']; ?>"
          >
            <div class="wh-cat flex-shrink-0 mx-auto active-fill">
              <?php include get_template_directory () . '/assets/images/cat-' . $cat['value'] . '.svg'; ?>
            </div>
            <div class="flex-grow-1">
              <span style="max-width:100px;" class="label-cat d-none d-md-block"><?php echo $cat['label']; ?></span>
            </div>
          </div>
<?php endforeach; ?>
          <div 
            class="cursor-pointer mb-3 mx-1 d-flex flex-column text-center focus-none text-secondary -js-btn-filter -js-wow fadeInUp" 
            data-wow-delay="<?php echo (count ($cats) / 15); ?>s"
            data-voucher="accept"
          >
            <div class="wh-cat flex-shrink-0 mx-auto active-fill">
              <?php include get_template_directory () . '/assets/images/cat-voucher.svg'; ?>
            </div>
            <div class="flex-grow-1">
              <span style="max-width:100px;" class="label-cat d-none d-md-block">Voucher Acceptance</span>
            </div>
          </div>
        </div>

        <div class="position-relative z-1">
          <h4>Sort by:</h4>
          <div class="my-4 mx-n1 d-flex flex-wrap align-items-center justify-content-center">
            <div class="px-1">
              <button 
                class="-js-btn-filter btn-active-theme wh-btn-reset line-height-1 focus-none rounded-circle bg-transparent border-0 text-secondary text-nowrap" 
                data-sort=""
              >
                <span>All</span>
              </button>
            </div>
<?php foreach ($sorts as $sort): ?>
            <div class="px-1">
              <button 
                class="-js-btn-filter btn-active-theme wh-btn-reset line-height-1 focus-none rounded-circle bg-transparent border-0 text-secondary" 
                data-sort="<?php echo $sort; ?>"
              >
                <span><?php echo $sort; ?></span>
              </button>
            </div>
<?php endforeach; ?>
          </div>
        </div>

        <div class="position-relative z-0">
          <div class="position-absolute overflow-hidden" style="bottom:0; width:calc(100vw - 20px); left:50%; transform:translateX(-50%); height:20vw;">
            <div 
              class="position-absolute w-100 h-100" 
              style="left:50%; transform:translateX(-50%); min-width:1400px; max-width:1700px; background-repeat:no-repeat; background-position:50%; background-size:100% auto; background-image:url('<?php echo get_template_directory_uri () . '/assets/images/petals-teallow.svg'; ?>');"
            ></div>
          </div>
        </div>

        <div class="position-relative z-1 my-4 -js-store-not-found d-none">
          <h5 class="font-weight-light">No stores match your search criteria.</h5>
        </div>
        
        <div class="position-relative z-1 row my-4">
          <!-- the loop -->
<?php
foreach ($stores as $key => $store):
?>
          <div 
            id="store_<?php echo $store['id']; ?>"
            class="-js-item-store col-12 col-sm-6 col-md-4 col-lg-3 mb-4 d-none -js-wow fadeInUp"
            data-filter="<?php echo $store['category']['value']; ?>"
            data-sort="<?php echo $store['sort']; ?>"
            data-voucher="<?php echo ($store['voucher'] ? "accept" : "0"); ?>"
            data-keywords="<?php echo $store['keywords']; ?>"
          >
            <div class="p-3 p-lg-4 bg-white rounded-lg shadow h-100 d-flex flex-column">
              <div class="flex-grow-1 ratio-sm-square position-relative">
                <div class="position-sm-absolute w-100 h-100 d-flex align-items-center justify-content-center">
                  <?php if ($store['image']): ?>
                  <a 
                    href="<?php echo $store['link']; ?>"
                    class="store-link -js-img-onscroll" 
                    data-onscroll-src="<?php echo $store['image']['url']; ?>"
                  ></a>
                  <?php endif; ?>
                </div>
              </div>
              <div class="flex-grow-0">
                <h5 class="mt-3 mb-0 store-name"><a class="store-link text-secondary" href="<?php echo $store['link']; ?>"><?php echo $store['name']; ?></a></h5>
                <div class=" font-size-dec"><?php echo $store['address']; ?></div>
                <?php if ($store['phone']): ?>
                  <div class="my-2  font-size-dec">
                    <div class="d-inline-block align-middle" style="width:1rem;"><?php include get_template_directory () . '/assets/images/icon_phone_grey.svg'; ?></div>
                    &nbsp;
                    <div class="d-inline-block align-middle"><?php echo $store['phone']; ?></div>
                  </div>
                <?php endif; ?>
                <?php if ($store['website']): ?>
                <div class="my-2  font-size-dec">
                  <a target="_blank" class=" text-decoration-none text-inherit text-hover-theme" href="<?php echo $store['website']; ?>">
                    <div class="d-inline-block align-middle" style="width:1rem;"><?php include get_template_directory () . '/assets/images/icon_mouse.svg'; ?></div>
                    &nbsp;
                    <span class="d-inline-block align-middle">Visit website</span>
                  </a>
                </div>
                <?php else: ?>&nbsp;<?php endif; ?>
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
<script>
  (function ($) {

    var src = [];

    function get_store_keywords () {
      $('.-js-item-store').each (
        function (index, item) {
          src.push (
            {
              name: $(item).find ('.store-name').text (),
              link: $(item).find ('.store-link').attr ('href'),
              keywords: $(item).data ('keywords').toLowerCase (),
            }
          );
        }
      );
    } 

    function search_keywords (term) {
      var patt_word = /(\w+)/g;
      var words = [];
      var m;
      do {
        m = patt_word.exec (term);
        if (m && m[1]) {
          words.push (m[1].toLowerCase ());
        }
      } while (m);

      var matches = src.filter (
        function (store) {
          var result = true;
          words.some (
            function (word) {
              if (!store.keywords.includes (word)) {
                result = false;
              }
              return !result;
            }
          );
          return result;
        }
      );

      return matches;
    }

    function init_autocomplete () {
      $(".-js-store-autocomplete").not (".-store-autocomplete-done-").each (
        function (index, item) {
          $(item).autocomplete (
            {
              minLength: 1,
              source: function (request, response) {
                response (search_keywords (request.term));
              },
              select: function (event, ui) {
                return false;
              },
            }
          ).autocomplete ("instance")._renderItem = function (ul, item) {
            return $('<li>')
              .append ('<a href="' + item.link + '">' + item.name + '</a>')
              .appendTo (ul);
          };

          $(item).addClass ("-store-autocomplete-done-");
        }
      );
    }

    $(document).on (
      "ready",
      function () {
        get_store_keywords ();
        init_autocomplete ();
      }
    );

  })(jQuery);
  </script>