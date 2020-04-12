<?php

/*
Plugin Name: Sun Plaza:  Admin CSS
Description: Custom CSS for Sun Plaza website administration
Author: wLee
Version: 0.1
*/

function snplz_admin_theme_style () {
  wp_enqueue_style ('snplz-admin-theme', plugins_url ('snplz-admin.css', __FILE__));
  wp_enqueue_style ( 'snplz-font-gill', get_template_directory_uri() . '/assets/css/font-gill.css');
}

add_action ('admin_enqueue_scripts', 'snplz_admin_theme_style');
add_action ('login_enqueue_scripts', 'snplz_admin_theme_style');
