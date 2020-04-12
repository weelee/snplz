<?php
/*
Plugin Name: Sun Plaza: Slick Carousel library
Description: Add Slick Carousel library
Version: 0.0.1
Author: wLee
*/

function slicklib_enqueue_assets () {
  wp_enqueue_script ( 
    'slick-script',
    plugins_url ('/slick/slick.js', __FILE__ ),
    array ('jquery')
  );

  wp_enqueue_style (
    'slick-css',
    plugins_url ('/slick-library/slick/slick.css')
  );

  wp_enqueue_style (
    'slick-theme',
    plugins_url ('/slick-library/slick/slick-theme.css')
  );
}

add_action ('wp_enqueue_scripts', 'slicklib_enqueue_assets');
