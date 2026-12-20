<?php
// виводить щаблон для всіх сторінок окрім товарів

get_header();
?>

<main class="main">
<?php
while (have_posts()) :
  the_post();
  ?>
  

  <section class="intro">
    <div class="intro__body">
      <div class="container">
        <h1 class="intro__title title title-h1"><?php the_title(); ?></h1>
      </div>
    </div>
  </section>

  <div class="page-content">
    <?php the_content(); ?>
  </div>

  <?php get_template_part('template-parts/' . get_post_field('post_name') . '/sections'); ?>
  <?php endwhile; ?>

  <?php get_template_part('template-parts/home/subscribe'); ?>
  <?php get_template_part('template-parts/home/social'); ?>
  
</main>

<?php get_footer();

?>