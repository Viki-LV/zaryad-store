<?php get_header(); ?>

<?php get_template_part('template-parts/cart/intro'); ?>

<section class="checkout">
  <div class="container">
    <?php while (have_posts()) : ?>
      <?php the_post(); ?>
      <?php the_content(); ?>
      <?php endwhile; ?>
  </div>
</section>

<?php get_template_part('template-parts/home/subscribe'); ?>
<?php get_template_part('template-parts/home/social'); ?>

<?php get_footer(); ?>