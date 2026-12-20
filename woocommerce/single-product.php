<?php 
get_header();

while (have_posts()) {
  the_post();
  wc_get_template_part('single-product/product-main');
}



get_footer(); 