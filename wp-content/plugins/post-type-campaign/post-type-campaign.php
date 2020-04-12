<?php
/*
Plugin Name: Sun Plaza: Post Type: Campaign
Description: Custom Post Type for Sun Plaza
Version: 0.0.1
Author: wLee
*/

add_action( 'init', 'snplz_cpt_campaign' );

function snplz_cpt_campaign () {

  register_post_type ('campaign', 
    array (
      'labels' => array (
        'name' => 'Campaigns',
        'singular_name' => 'Campaign',
      ),
      'description' => 'Individual campaign data type in Sun Plaza.',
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
