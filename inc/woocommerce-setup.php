<?php 
function my_theme_woocommerce_setup() {
  add_theme_support('woocommerce'); 
}
add_action('after_setup_theme', 'my_theme_woocommerce_setup');

add_filter('woocommerce_output_related_products_args', 'custom_related_products_args');
function custom_related_products_args($args)
{
  $args['posts_per_page'] = 6;
  return $args;
}