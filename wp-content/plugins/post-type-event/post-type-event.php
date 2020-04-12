<?php
/*
Plugin Name: Sun Plaza: Post Type: Event
Description: Custom Post Type for Sun Plaza
Version: 0.0.1
Author: wLee
*/

add_action( 'init', 'snplz_cpt_event' );

function snplz_cpt_event () {

  register_post_type ('event', 
    array (
      'labels' => array (
        'name' => 'Events',
        'singular_name' => 'Event',
      ),
      'description' => 'Individual event data type in Sun Plaza.',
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
