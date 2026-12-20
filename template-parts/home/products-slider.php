<?php
$title = $args['title'] ?? '';
$category = $args['category'] ?? '';

$products = wc_get_products([
  'status' => 'publish',
  'limit' => 8,
  'category' => [$category],
]);

if (empty($products)) {
  return;
};

$category_link = get_term_link($category, 'product_cat');

?>


<section class="products-slider products">
  <div class="container">
    <div class="products-slider__top products__top">
      <div class="products__title">
        <?php echo esc_html($title); ?>
      </div>
      <a href="<?php echo esc_url($category_link); ?>" class="products__button">
        Go to shop
</a>
    </div>
    <div class="products-slider__slider swiper">
      <div class="products-slider__wrapper swiper-wrapper">
        <?php foreach ($products as $product) : ?>
          <?php 
            $product_link = $product->get_permalink();
            $product_image = $product->get_image('woocommerce_thumbnail');
            $product_title = $product->get_name();
            $product_price = $product->get_price_html(); 
            $product_add_cart_text = $product->add_to_cart_text();
            $product_add_cart_url = $product->add_to_cart_url();
          ?>
          <div class="products-slider__slide products__item swiper-slide">
            <div class="products__body">
            <a href="<?php echo esc_url($product_link)?>" class="products__item-image">
              <?php echo wp_kses_post($product_image) ?> 
        </a>
        <a href="<?php echo esc_url($product_add_cart_url) ?>" class="products__button-add"><?php echo esc_html($product_add_cart_text); ?></a>
        </div>
            <div class="products__item-info">
              <a href="<?php echo esc_url($product_link)?>" class="products__item-title">
                <?php echo esc_html($product_title); ?>
        </a>
              <div class="products__item-price">
                <?php echo wp_kses_post($product_price); ?>
              </div>
            </div>
          </div>
        <?php endforeach; ?>
      </div>
    </div>
  </div>
        </section>
