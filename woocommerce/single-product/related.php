<?php

if(empty($related_products)) {
  return;
}

$shop_url = get_permalink(wc_get_page_id('shop')); // посилання на сторінку shop
?>


<section class="product-related">
  <div class="container">
    <div class="product-related__top related__top">
      <div class="related__title">
      Related Products
      </div>
      <a href="<?php echo esc_url($shop_url); ?>" class="related__button button button-go">
      Go to Shop
</a>
    </div>

    <div class="product-related__slider swiper">
      <div class="product-related__wrapper swiper-wrapper">
        <?php foreach ($related_products as $product) : ?>

          <?php
          $product_link = get_permalink($product->get_id()); // посилання на сторінку товару
          $product_image = $product->get_image('woocommerce_thumbnail'); // зображення товару
          $product_title = $product->get_name(); // назву товару
          $product_price = $product->get_price(); // цена товару
          ?>
        <div class="product-related__slide product__item swiper-slide">
          <a href="<?php echo esc_url($product_link) ?>" class="related__item-image">
          <?php echo wp_kses_post($product_image); ?>
        </a>
          <div class="related__item-info">
            <a href=" <?php echo esc_url($product_link) ?>">
              <h4 class="related__item-title"> <?php echo esc_html($product_title); ?></h4>
        </a>
            <div class="related__item-price">
            <?php echo esc_html($product_price); ?>
            </div>
          </div>
        </div>
        <?php endforeach; ?>
      </div>
    </div>
  </div>
</section>