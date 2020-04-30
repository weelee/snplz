<?php 
if (isset ($attr) && isset ($attr['parent'])):

  $current_link = get_the_permalink ();

  $parent = $attr['parent'];
  if (is_numeric ($parent)) {
    $id = $parent;
  }
  else {
    $page = get_page_by_path ($parent);
    $id = $page->ID;
  }

  if ($id != false):
    $qarr = Array (
      'post_type'      => 'page',
      'posts_per_page' => -1,
      'post_parent'    => $id,
      'order'          => 'ASC',
      'orderby'        => 'menu_order'
    );
    $query = new WP_Query ($qarr);
    $pages = $query->posts;
    wp_reset_query ();

    $link = get_the_permalink ($id);
    $basename = basename (get_the_permalink ($id));
    $title = get_the_title ($id);
?>
<div class="d-flex flex-wrap align-items-start mx-n3 my-4">
  <div class="px-3 px-md-4 mb-3 flex-shrink-0">
    <a 
      class="<?php if ($current_link == $link): echo "active "; endif; ?>text-inherit text-active-theme active-fill d-flex flex-column flex-sm-row align-items-center justify-content-center justify-content-sm-start" 
      href="<?php echo $link; ?>"
    >
      <div class="d-inline mr-sm-3" style="width:3.75rem;"><?php if (file_exists (get_template_directory () . '/assets/images/icon_' . $basename . '.svg')) { include get_template_directory () . '/assets/images/icon_' . $basename . '.svg'; } ?></div>
      <div class="d-inline text-center text-uppercase font-size-xs font-size-md-base"><?php echo $title; ?></div>
    </a>
  </div>
<?php
    foreach ($pages as $page):
      $link = get_the_permalink ($page->ID);
      $basename = basename ($link);
      $title = get_the_title ($page->ID);
?>
  <div class="px-0 mb-3 align-self-stretch border-left border-lightgrey"></div>
  <div class="px-3 px-md-4 mb-3 flex-shrink-0">
    <a 
      class="<?php if ($current_link == $link): echo "active "; endif; ?>text-inherit text-active-theme active-fill d-flex flex-column flex-sm-row align-items-center justify-content-center justify-content-sm-start" 
      href="<?php echo $link; ?>"
    >
      <div class="d-inline mr-sm-3" style="width:3.75rem;"><?php if (file_exists (get_template_directory () . '/assets/images/icon_' . $basename . '.svg')) { include get_template_directory () . '/assets/images/icon_' . $basename . '.svg'; } ?></div>
      <div class="d-inline text-center text-uppercase font-size-xs font-size-md-base"><?php echo $title; ?></div>
    </a>
  </div>  
<?php
    endforeach;
?>
</div>
<?php
  endif;
endif;
?>
