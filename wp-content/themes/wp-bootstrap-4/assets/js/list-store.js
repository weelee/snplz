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

  function init_btn_keyword () {
    $('.-js-btn-filter[data-keyword]').not (".-item-keyword-done-").each (
      function (index, item) {
        $(item).on (
          "click.__filter",
          function (e) {
            e.preventDefault ();
            keyword = $(item).data ('keyword');
            $('form.-search-filter-done-').find ("input.search-field").val (keyword);
            on_do_filter ();
          }
        );
        $(item).addClass ("-item-sort-done-");
      }
    );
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

  function init_btn_reset () {
    $('.-js-btn-filter-multi').not (".-filter-multi-done-").each (
      function (index, item) {
        $(item).on (
          "click.__reset",
          function (e) {
            e.preventDefault ();
            if ($(item).data ("filter") !== undefined) {
              setUrlParam ('filter', $(item).data ("filter"))
            }
            if ($(item).data ("voucher") !== undefined) {
              setUrlParam ('voucher', $(item).data ("voucher"));
            }
            if ($(item).data ("sort") !== undefined) {
              setUrlParam ('sort', $(item).data ("sort"));
            }
            if ($(item).data ("keyword") !== undefined) {
              keyword = $(item).data ('keyword');
              $('form.-search-filter-done-').find ("input.search-field").val (keyword);
            }
            on_do_filter ();
          }
        );
        $(item).addClass ("-filter-reset-done-");
      }
    );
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
        if ($(item).is ('form')) {
          $(item).on (
            "submit.__search",
            function (e) {
              e.preventDefault ();
              keyword = $(item).find ("input.search-field").val ();
              on_do_filter ();
            }
          );
        }

        if ($(item).is ('input')) {
          $(item).on (
            "keyup.__search",
            function (e) {
              keyword = $(item).val ();
              _debounce_on_do_filter ();
            }
          );
        }
        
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
        if (data_keywords[j].toLowerCase ().includes (keywords[i].toLowerCase ())) {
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

  function is_item_visible (item) {
    var scrollNow = $(window).scrollTop () + $(window).innerHeight ();
    var top = $(item).offset ().top;
    if (top > 0) {
      var offset = scrollNow - top;
      if (offset > 0) {
        return true;
      }
      else {
        return false;
      }
    }

    return false;
  }

  function show_visible_wowjs_element () {
    setTimeout (function () {
      $('.-js-item-store').not (".d-none").each (
        function (index, item) {
          if (is_item_visible (item)) {
            if (!$(item).hasClass ("animated"))
            {
              $(item).css (
                {
                  'animationName':"",
                  'visibility':"",
                }
              );
              $(item).addClass ("animated");
            }
          }
        }
      );
    }, 1);
  }

  function on_filter_done () {
    $(window).trigger ("filter.done");
  }

  function on_do_filter () {
    readUrlParams ();
    set_filter_active ();
    do_filter ();
    showhide_notfound ();
    show_visible_wowjs_element ();
    on_filter_done ();
  }

  function init_list () {
    init_btn_sort ();
    init_btn_filter ();
    init_btn_voucher ();
    init_btn_keyword ();
    init_input_search ();
    init_btn_reset ();
    on_do_filter ();
  }

  $(document).on (
    "ready",
    function () {
      init_list ();
    }
  );
})(jQuery);
