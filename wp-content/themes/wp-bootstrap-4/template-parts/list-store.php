<script>
(function ($) {

  var filter;
  var sort;
  var voucher;
  var survive;
  var keyword;
  var timer_onDoFilter;

  function getUrlParam (parameter) {
    var url = new URL (document.URL);
    var search_params = url.searchParams;
    if (search_params.has (parameter)) {
      return search_params.get (parameter);
    }
    else {
      return null;
    }
  }

  function setUrlParam (key, value) {
    var url = window.location.href;
    var key = encodeURIComponent (key);
    var value = encodeURIComponent (value);

    var baseUrl = url.split('?')[0];
    var newParam = key + '=' + value;
    var params = '?' + newParam;

    if (url.split('?')[1] === undefined){ // if there are no query strings, make urlQueryString empty
        urlQueryString = '';
    } else {
        urlQueryString = '?' + url.split('?')[1];
    }

    // If the "search" string exists, then build params from it
    if (urlQueryString) {
      var updateRegex = new RegExp('([\?&])' + key + '=[^&]*');
      var removeRegex = new RegExp('([\?&])' + key + '=[^&;]+[&;]?');

      if (value === undefined || value === null || value === '') { // Remove param if value is empty
        params = urlQueryString.replace(removeRegex, "$1");
        params = params.replace(/[&;]$/, "");
  
      } else if (urlQueryString.match(updateRegex) !== null) { // If param exists already, update it
        params = urlQueryString.replace(updateRegex, "$1" + newParam);
  
      } else if (urlQueryString == '') { // If there are no query strings
        params = '?' + newParam;
      } else { // Otherwise, add it to end of query string
        params = urlQueryString + '&' + newParam;
    }
  }

    // no parameter was set so we don't need the question mark
    params = params === '?' ? '' : params;

    // update browser address
    history.replaceState ({ 'param': key, 'value': value}, document.title, baseUrl + params);

    return baseUrl + params;
}

  function readUrlParams () {
    filter = getUrlParam ('filter');
    sort = getUrlParam ('sort');
    voucher = getUrlParam ('voucher');
  }

  function set_filter_active () {
    $('.-js-btn-filter[data-sort]').each (
      function (index, item) {
        if ($(item).data ('sort') === sort || !$(item).data ('sort') && !sort) {
          $(item).addClass ("active");
        }
        else {
          $(item).removeClass ("active");
        }
      }
    );

    $('.-js-btn-filter[data-filter]').each (
      function (index, item) {
        if ($(item).data ('filter') === filter) {
          $(item).addClass ("active");
        }
        else {
          $(item).removeClass ("active");
        }
      }
    );

    if (voucher) {
      $('.-js-btn-filter[data-voucher]').addClass ("active");
    }
    else {
      $('.-js-btn-filter[data-voucher]').removeClass ("active");
    }
  }

  function init_btn_sort () {
    $('.-js-btn-filter[data-sort]').not (".-item-sort-done-").each (
      function (index, item) {
        $(item).on (
          "click.__filter",
          function (e) {
            e.preventDefault ();
            setUrlParam ('sort', $(item).data ('sort'));
            on_do_filter ();
          }
        );
        $(item).addClass ("-item-sort-done-");
      }
    );
  }

  function init_btn_filter () {
    $('.-js-btn-filter[data-filter]').not (".-item-filter-done-").each (
      function (index, item) {
        $(item).on (
          "click.__filter",
          function (e) {
            e.preventDefault ();
            setUrlParam ('filter', $(item).data ('filter'));
            on_do_filter ();
          }
        );
        $(item).addClass ("-item-filter-done-");
      }
    );
  }

  function init_btn_voucher () {
    $('.-js-btn-filter[data-voucher]').not (".-item-voucher-done-").each (
      function (index, item) {
        $(item).on (
          "click.__voucher",
          function (e) {
            e.preventDefault ();
            setUrlParam ('voucher', (getUrlParam ('voucher') ? "" : $(item).data ('voucher')));
            on_do_filter ();
          }
        );
        $(item).addClass ("-item-voucher-done-");
      }
    )
  }

  function _debounce_on_do_filter () {
    if (timer_onDoFilter) { clearTimeout (timer_onDoFilter); }
    timer_onDoFilter = setTimeout (
      function () {
        on_do_filter ();
      },
      999
    );
  }

  function init_input_search () {
    $('.-js-search-filter').not (".-search-filter-done-").each (
      function (index, item) {
        $(item).on (
          "submit.__search",
          function (e) {
            e.preventDefault ();
            keyword = $(item).find ("input.search-field").val ();
            on_do_filter ();
          }
        );
        $(item).addClass ("-search-filter-done-");
      }
    );
  }

  function store_has_keyword (data_keywords) {
    var retval = false;

    data_keywords = data_keywords.split (",");
    var keywords = keyword.split (" ");
    for (var i = 0; i < keywords.length; i++) {
      for (var j = 0; j < data_keywords.length; j++) {
        if (data_keywords[j].includes (keywords[i])) {
          retval = true;
        }
      }
      if (retval === true) {
        break;
      }
    }

    return retval;
  }

  function do_filter () {
    survive = 0;

    $('.-js-item-store').each (
      function (index, item) {
        if (!filter && !sort && !voucher && !keyword) {
          survive++;
          $(item).removeClass ("d-none");
          return;
        }
        else {
          $(item).addClass ("d-none");
        }

        var match = true;

        if (sort && $(item).data ('sort') !== sort) {
          match = false;
        }

        if (filter && $(item).data ('filter') !== filter) {
          match = false;
        }

        if (voucher && $(item).data ('voucher') !== voucher) {
          match = false;
        }

        if (keyword && !store_has_keyword ($(item).data ('keywords'))) {
          match = false;
        }

        if (!match) {
          $(item).addClass ("d-none");
        }
        else {
          survive++;
          $(item).removeClass ("d-none");
        }
      }
    );
  }

  function showhide_notfound () {
    if (survive) {
      $('.-js-store-not-found').addClass ("d-none");
    }
    else {
      $('.-js-store-not-found').removeClass ("d-none");
    }
  }

  function on_do_filter () {
    readUrlParams ();
    set_filter_active ();
    do_filter ();
    showhide_notfound ();
  }

  function init () {
    init_btn_sort ();
    init_btn_filter ();
    init_btn_voucher ();
    init_input_search ();
    on_do_filter ();
  }

  $(document).on (
    "ready",
    function () {
      init ();
    }
  );
})(jQuery);

</script>

<?php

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