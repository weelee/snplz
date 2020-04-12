<?php
/*
Plugin Name: Sun Plaza: Post Type: Event
Description: Custom Post Type for Sun Plaza
Version: 0.0.1
Author: wLee
*/

add_action( 'init', 'snplz_cpt_carouselslide' );

function snplz_cpt_carouselslide () {

  add_image_size ('banner-preview', 267, 150);

  register_post_type ('slide', 
    array (
      'labels' => array (
        'name' => 'Carousel Slide',
        'singular_name' => 'Slide',
      ),
      'description' => 'Carousel Slide item for Sun Plaza website landing page.',
      'public' => true,
      'publicly_queryable' => true,
      'show_ui' => true,
      'show_in_menu' => true,
      'query_var' => true,
      'capability_type' => 'post',
      'menu_position' => null,
      'show_in_rest' => true,
      'exclude_from_search' => true,
      'supports' => array( 'title', 'editor', 'custom-fields', )
    )
  );
}
