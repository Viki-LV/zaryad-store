<?php get_header(); ?>

<section class="intro">
    <div class="intro__body">
      <div class="container">
        <h1 class="intro__title title title-h1">Blog</h1>
      </div>
    </div>
  </section>

<main class="main">
  <?php get_template_part('template-parts/blog/hero'); ?>  
  <?php get_template_part('template-parts/blog/blog-content'); ?>
</main>

<?php get_footer(); ?>