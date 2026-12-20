<section class="shop">
  <div class="container">
    <div class="shop__body">
      <div class="shop__left">
        <?php if (woocommerce_product_loop()) : ?>
        <div class="shop__top">
          <div class="shop__count title title-h6"><?php woocommerce_result_count(); ?></div>
          <div class="shop__sorting title title-h6"><?php woocommerce_catalog_ordering(); ?></div>
        </div>
        <ul class="shop__col">
          <?php while (have_posts()) {
            the_post();
            wc_get_template_part('content', 'product');
          }?>
     
        </ul>
        <?php endif; ?>
      </div>
      <?php get_template_part('template-parts/shop/sidebar'); ?>
    </div>
  </div>
</section>