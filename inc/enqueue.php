<?php
function my_theme_enqueue_styles() {
  wp_enqueue_style( // style library swiper
    'swiper-style',
    'https://cdn.jsdelivr.net/npm/swiper@12/swiper-bundle.min.css',
  );

  wp_enqueue_script( // script library swiper
    'swiper-script',
    'https://cdn.jsdelivr.net/npm/swiper@12/swiper-bundle.min.js',
    [],
    null, 
    true
  );

  wp_enqueue_style(
    'my-theme-style',
    get_template_directory_uri() . '/assets/css/style.css',
    ['swiper-style'], // залежності
  );

  wp_enqueue_script(
    'my-theme-script',
    get_template_directory_uri() . '/assets/js/main.js',
    ['swiper-script'], // залежності
    null, 
    true
  );

  if (function_exists('is_product') && is_product()) {
    wp_enqueue_script(
      'variations-script',
      get_template_directory_uri() . '/assets/js/variations.js',
      ['jquery','wc-add-to-cart-variation'],
      null,
      true
    );
  }
}
add_action('wp_enqueue_scripts', 'my_theme_enqueue_styles');
?>