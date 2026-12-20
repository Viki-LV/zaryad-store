<section class="blog-content">
  <div class="container">
    <div class="blog-content__body">
      <?php get_template_part('template-parts/blog/sidebar'); ?>
      <div class="blog__content__right">
        <?php if (have_posts()) : ?>
        <div class="blog-content__top">
          <div class="blog-content__result">Showing 1-9 of 55 results</div>
          <div class="blog-content__lates">Latest</div>
        </div>

        <div class="blog-content__content">
          <?php while (have_posts()) : ?>
            <?php 
              the_post();
              get_template_part('template-parts/blog/card');
               ?>
               <?php endwhile; ?>
        </div>
        <?php endif; ?>
      </div>
    </div>
  </div>
  </div>
</section>