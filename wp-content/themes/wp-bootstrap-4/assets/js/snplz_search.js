(function ($) {

  var classClosed = "h-0 overflow-hidden";

  function target_toggle (target) {
    var sel = '#' + target;
    $(sel).toggleClass (classClosed);
  }

  function target_show (target) {
    var sel = '#' + target;
    $(sel).removeClass (classClosed);
  }

  function target_hide (target) {
    var sel = '#' + target;
    $(sel).addClass (classClosed);
  }

  function check_target (target) {
    var sel = '#' + target;
    if ($(sel).hasClass (classClosed)) {
      $('[aria-controls="' + target + '"]').removeClass ("active");
    }
    else {
      $('[aria-controls="' + target + '"]').addClass ("active");
    }
  }

  function setup_btn_search (item) {
    var target = $(item).attr ('aria-controls');
    var body_active = $(item).data ('body-active');

    $(item).on (
      "click.snplz_search",
      function (e) {
        target_toggle (target);
        check_target (target);   
      }
    );

    if (body_active) {
      if ($('body').is (body_active)) {
        target_show (target);
        check_target (target);
      }
    }

    $(item).addClass ("-btn-search-done-");
  }

  function init_btn_search () {

    $(".-js-btn-search").not (".-btn-search-done-").each (
      function (index, item) {
        setup_btn_search (item);
      }
    );

  }

  $(document).on (
    "ready.snplz_search",
    function () {
      init_btn_search ();
    }
  );

})(jQuery);