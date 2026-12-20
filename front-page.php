<?php get_header(); ?>

<main class="main">
<?php get_template_part('template-parts/home/hero'); ?>
<?php get_template_part('template-parts/home/services'); ?>
<?php get_template_part('template-parts/home/products-slider', null, [
  'title' => 'Mobile Products',
  'category' => 'phones',
]); ?>
<?php get_template_part('template-parts/home/products-slider', null,[
'title' => 'Watches Products',
  'category' => 'watches',]); ?>
<?php get_template_part('template-parts/home/sale'); ?>
<?php get_template_part('template-parts/home/posts'); ?>
<?php get_template_part('template-parts/home/opinion'); ?>
<?php get_template_part('template-parts/home/subscribe'); ?>
<?php get_template_part('template-parts/home/social'); ?>
<?php get_template_part('template-parts/blog/blog'); ?>

</main>
<?php  get_footer(); ?>