<?php

function register_my_menus() {
  register_nav_menu('primary', 'Header Menu');
  register_nav_menu('footer_menu', 'Footer Menu');
}
add_action('init', 'register_my_menus');