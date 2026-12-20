<?php

get_header();
?>

<main class="main">
  <div class="container">
    <?php
    if (have_posts()) :
      while (have_posts()) :
        the_post();
        ?>
        <article <?php post_class(); ?>>
          <h2 class="title title-h2"><a href="<?php the_permalink(); ?>"><?php the_title(); ?></a></h2>
          <?php the_excerpt(); ?>
        </article>
      <?php endwhile; ?>

      <?php the_posts_pagination(); ?>
    <?php else : ?>
      <img src="<?php echo get_template_directory_uri();?>/assets/img/products/nothing-found.webp" alt="">
    <?php endif; ?>
  </div> 
</main>

<?php get_footer();