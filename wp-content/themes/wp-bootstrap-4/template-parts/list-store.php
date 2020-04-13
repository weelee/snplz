<script>
(function ($) {

  var cat;
  var alpha;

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
    var key = encodeURIComponent(key),
        value = encodeURIComponent(value);

    var baseUrl = url.split('?')[0],
        newParam = key + '=' + value,
        params = '?' + newParam;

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
    cat = getUrlParam ('category');
    alpha = getUrlParam ('sort');
  }

  function do_filter () {
    survive = 0;
    $('.item-store').each (
      function (index, item) {
        if (!cat && !alpha) {
          $(item).removeClass ("d-none");
        }
        else if (cat && alpha) {
          if ($(item).data ('cat') === cat && $(item).data ('sort') === alpha) {
            $(item).removeClass ("d-none");
          }
          else {
            $(item).addClass ("d-none");
          }
        }
        else if (cat && !alpha) {
          if ($(item).data ('cat') === cat) {
            $(item).removeClass ("d-none");
          }
          else {
            $(item).addClass ("d-none");
          }
        }
        else if (!cat && alpha) {
          if ($(item).data ('sort') === alpha) {
            $(item).removeClass ("d-none");
          }
          else {
            $(item).addClass ("d-none");
          }
        }
      }
    );
  }

  function set_filter_active () {
    $('.item-sort').each (
      function (index, item) {
        if ($(item).data ('sort') === alpha) {
          $(item).addClass ("active");
        }
        else {
          $(item).removeClass ("active");
        }
      }
    );

    $('.item-cat').each (
      function (index, item) {
        if ($(item).data ('cat') === cat) {
          $(item).addClass ("active");
        }
        else {
          $(item).removeClass ("active");
        }
      }
    );
  }

  function init_btn_alpha () {
    $('.item-sort').each (
      function (index, item) {
        $(item).on (
          "click.__filter",
          function (e) {
            e.preventDefault ();
            setUrlParam ('sort', $(item).attr ('data-sort'));
            on_do_filter ();
          }
        )
      }
    );
  }

  function init_btn_cat () {
    $('.item-cat').each (
      function (index, item) {
        $(item).on (
          "click.__cat",
          function (e) {
            e.preventDefault ();
            setUrlParam ('category', $(item).attr ('data-cat'));
            on_do_filter ();
          }
        )
      }
    );
  }

  function init_btn_reset () {
    $('.filter-reset').on (
      "click.__reset",
      function (e) {
        e.preventDefault ();
        setUrlParam ('category', "");
        // setUrlParam ('sort', "");
        on_do_filter ();
      }
    );
  }

  function disable_empty () {
    $('.item-sort').each (
      function (index, item) {
        if (!cat) {
          $(item).prop ('disabled', false);
        }
        else {
          var survive = 0 
          $('.item-store').each (
            function (index, store) {
              if ($(store).data ('sort') === $(item).data ('sort') && !$(store).hasClass ("d-none")) {
                survive++;
              }
            }
          );
          $(item).prop ('disabled', survive === 0);
        }
      }
    );

    $('.item-cat').each (
      function (index, item) {
        if (!alpha) {
          $(item).prop ('disabled', false);
        }
        else {
          var survive = 0;
          $('.item-store').each (
            function (index, store) {
              if ($(store).data ('cat') === $(item).data ('cat') && !$(store).hasClass ("d-none")) {
                survive++;
              }
            }
          );
          $(item).prop ('disabled', survive === 0);
        }
      }
    );

  }

  function on_do_filter () {
    readUrlParams ();
    set_filter_active ();
    do_filter ();
    disable_empty ();
  }

  function init () {
    init_btn_alpha ();
    init_btn_cat ();
    init_btn_reset ();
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

<div id="storecat" class="my-4"></div>
<div id="storefilter" class="my-4"></div>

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
$alphas = [];

foreach ($posts as $store) {

  $item = Array (
    'name' => $store->post_title,
    'category' => get_field ('store_category', $store->ID),
    'image' => get_field ('store_logo', $store->ID),
    'address' => get_field ('store_address', $store->ID),
    'phone' => get_field ('store_phone', $store->ID),
    'website' => get_field ('store_website', $store->ID),
    'link' => get_permalink ($store->ID),
    'alpha' => substr (strtoupper ($store->post_title), 0, 1),
  );

  if (!in_array ($item['category'], $cats)) {
    $cats[] = $item['category'];
  }

  if (!in_array ($item['alpha'], $alphas)) {
    $alphas[] = $item['alpha'];
  }

  $stores[] = $item;

}

foreach ($alphas as $alpha):
?>

<?php
endforeach;
if (count ($stores) > 0):
?>
        <div class="my-4 mx-n2 d-flex align-items-center justify-content-center flex-wrap">
<?php foreach ($alphas as $alpha): ?>
          <div class="px-2">
            <button class="item-sort bg-transparent border-0" data-sort="<?php echo $alpha; ?>"><?php echo $alpha; ?></button>
          </div>
<?php endforeach; ?>
        </div>
        
        <div class="my-4 mx-n2 d-flex align-items-center justify-content-center flex-wrap">
<?php foreach ($cats as $cat): ?>
          <div class="px-2">
            <button class="item-cat bg-transparent border-0" data-cat="<?php echo $cat['value']; ?>"><?php echo $cat['label']; ?></button>
          </div>
<?php endforeach; ?>
        </div>

        <div class="my-4 d-flex align-items-center justify-content-center flex-wrap">
          <button class="filter-reset bg-transparent border-0">Reset</button>
        </div>

        <div class="row my-4">
          <!-- the loop -->
<?php
foreach ($stores as $store):
?>
          <div 
            class="item-store col-12 col-sm-6 col-md-4 col-xl-3 mb-4 d-none" 
            data-cat="<?php echo $store['category']['value']; ?>"
            data-sort="<?php echo $store['alpha']; ?>"
          >
            <div class="p-3 bg-white rounded-lg shadow h-100 d-flex flex-column">
              <div class="flex-grow-1 d-flex align-items-center">
                <?php if ($store['image']): ?>
                <a href="<?php echo $link; ?>">
                  <img class="img-fluid mb-2" src="<?php echo $store['image']['url']; ?>">
                </a>
                <?php endif; ?>
              </div>
              <div class="flex-grow-0">
                <div><a href="<?php echo $link; ?>"><b><?php echo $store['name']; ?></b></a></div>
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