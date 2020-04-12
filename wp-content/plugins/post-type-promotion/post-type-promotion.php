<?php
/*
Plugin Name: Sun Plaza: Post Type: Promotion
Description: Custom Post Type for Sun Plaza
Version: 0.0.1
Author: wLee
*/

add_action( 'init', 'snplz_cpt_promotion' );

function snplz_cpt_promotion () {

  register_post_type ('promotion', 
    array (
      'labels' => array (
        'name' => 'Promotions',
        'singular_name' => 'Promotion',
      ),
      'description' => 'Individual promotion data type in Sun Plaza.',
      'public' => true,
      'publicly_queryable' => true,
      'show_ui' => true,
      'show_in_menu' => true,
      'query_var' => true,
      'capability_type' => 'post',
      'menu_position' => null,
      'show_in_rest' => true,
      'supports' => array( 'title', 'editor', 'custom-fields', 'thumbnail' )
    )
  );
}
