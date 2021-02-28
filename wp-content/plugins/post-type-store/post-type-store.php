<?php
/*
Plugin Name: Sun Plaza: Post Type: Store
Description: Custom Post Type for Sun Plaza
Version: 0.0.1
Author: wLee
*/

add_action ('init', 'snplz_cpt_store');
function snplz_cpt_store () {

  register_post_type ('store', 
    array (
      'labels' => array (
        'name' => 'Stores',
        'singular_name' => 'Store',
      ),
      'description' => 'Individual store data type in Sun Plaza.',
      'public' => true,
      'publicly_queryable' => true,
      'show_ui' => true,
      'show_in_menu' => true,
      'query_var' => true,
      'capability_type' => 'post',
      'menu_position' => null,
      'show_in_rest' => true,
      'supports' => array ('title', 'editor', 'custom-fields', 'thumbnail')
    )
  );
}

add_filter ('manage_store_posts_columns', 'set_custom_edit_store_columns' );
function set_custom_edit_store_columns ($columns) {
  $columns['store_address'] = __('Address', 'store_address');
  $columns['store_category'] = __('Category', 'store_category');
  $columns['store_accept_sunvoucher'] = __('Sun Voucher', 'store_accept_sunvoucher');
  $columns['store_isnew'] = __('New Store', 'store_isnew');
  $columns['store_keywords'] = __('Search keywords', 'store_keywords');
  return $columns;
}

add_action ('manage_store_posts_custom_column' , 'custom_store_column', 10, 2);
function custom_store_column( $column, $post_id ) {
  switch ($column) {

    case 'store_address':
      $field = get_field ('store_address', $post_id);
      echo $field;
    break;

    case 'store_keywords':
      $field = get_field ('store_keywords', $post_id);
      echo $field;
    break;

    case 'store_category':
      $field = get_field ('store_category', $post_id);
      echo $field['label'];
    break;

    case 'store_accept_sunvoucher':
      $field = get_field ('store_accept_sunvoucher', $post_id);
      if (count ($field) > 0) { echo "√"; }
      else { echo ""; }
    break;

    case 'store_isnew':
      $field = get_field ('store_isnew', $post_id);
      if (count ($field) > 0) { echo "√"; }
      else { echo ""; }
    break;

  }
}

/*
add_filter( 'manage_edit-store_sortable_columns', 'store_sortable_columns');
function store_sortable_columns( $columns ) {
  $columns['store_category'] = 'store_category';
  $columns['store_accept_sunvoucher'] = 'store_accept_sunvoucher';
  $columns['store_isnew'] = 'store_isnew';
  $columns['store_address'] = 'store_address';
  return $columns;
}
*/
