/*

*/

(function ($) {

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

  function load_img_if_in_view () {
    
    $('.-img-onscroll-standby-').filter(":visible").each (
      function (index, item) {          
        if (is_item_visible (item)) {
          var src = $(item).data ('onscroll-src');
          if (src) {
            var img = $('<img>').attr ({ 'src': src }).addClass ("img-fluid");
            $(img).appendTo ($(item));
          }
          else {
            src = $(item).data ('onscroll-bg');
            $(item).css ({ 'backgroundImage':'url("' + src + '")' });
          }
          $(item).removeClass ("-img-onscroll-standby-");
        }
      }
    );
  }

  function listen_to_event () {
    $(window).on (
      "scroll.loadOnScroll",
      function () {
        load_img_if_in_view ();
      }
    );

    $(window).on (
      "filter.done",
      function () {
        setTimeout (
          function () {
            load_img_if_in_view ();
          },
          999
        );
      }
    );
  }

  function init_loadOnScroll () {
    $('.-js-img-onscroll').not ('.-img-onscroll-done-').each (
      function (index, item) {
        $(item).addClass ("-img-onscroll-done- -img-onscroll-standby-");
      }
    );
  }

  $(document).on (
    "ready.loadOnScroll",
    function () {
      init_loadOnScroll ();
      listen_to_event ();
      setTimeout (
        function () {
          load_img_if_in_view ();
        }, 1
      );
    }
  );

})(jQuery);
