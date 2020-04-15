<form 
  role="search" 
  method="get" 
  class="form-search" 
  action="<?php echo esc_url( home_url( '/' ) ); ?>"
>
  <div class="form-group position-relative rounded-pill bg-white shadow d-flex">

    <div class="wrapper-icon flex-shrink-0 py-3 pl-4 pr-2 d-flex align-items-center justify-content-center">
      <img class="form-icon wh-icon-search" src="<?php echo get_template_directory_uri(); ?>/assets/images/icon_search.svg">
    </div>

    <div class="wrapper-input flex-grow-1 py-3 pl-2 pr-3 d-flex align-items-center">
      <input 
        autocomplete="off"
        type="text"
        class="form-input s w-100 p-0 focus-none border-0 bg-transparent" 
        name="s"
        placeholder="Search for Sun Plaza Mall activities, events and more...<?php /* esc_attr_e( 'Search&hellip;', 'wp-bootstrap-4' ); */ ?>"
        value="<?php the_search_query(); ?>"
      >
    </div>

    <div class="wrapper-submit flex-shrink-0 p-0 d-flex">
      <button 
        type="submit" 
        class="form-submit focus-none btn rounded-pill btn-theme-3" 
        style="top:0; right:0; bottom:0; left:auto;"
      >
        <span class="px-4">Search</span>
      </button>
    </div>

  </div>
</form>
