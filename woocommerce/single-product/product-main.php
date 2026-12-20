<?php
global $product;

if(!$product) {
  return;
}

$product_id = $product->get_id(); //получаємо id продукта
$product_title = $product->get_name(); // получаємо назву продукта
$product_price = $product->get_price_html(); // получаємо ціну продукта
$product_short_description = $product->get_short_description(); // получаємо короткий опис
$product_image = get_the_post_thumbnail_url($product_id, 'full'); // получаємо фото продукта
$product_sku = $product->get_sku(); // получаємо sku продукта
$product_categories = wc_get_product_category_list($product_id, ', '); // получаємо котегорії продукта
$product_tags = wc_get_product_tag_list($product_id, ', '); // получаємо теги продукта 
$product_rating = $product->get_average_rating(); // получаємо продукта


?>

<main class="main">
  <section class="product">
    <div class="container">
    <?php woocommerce_output_all_notices(); ?>
      <div class="product__body">
        <div class="product__photo">
          <img src="<?php echo esc_url($product_image); ?>" alt="<?php echo esc_attr($product_title); ?>">
        </div>
        <div class="product__right">
          <h1 class="product__title"><?php echo esc_html($product_title); ?></h1>
          <div class="product__star"><?php echo esc_html($product_rating); ?></div>
          <div class="product__price"><?php echo wp_kses_post($product_price); ?></div>
          <div class="product__subtitle"><?php echo esc_html($product_short_description); ?></div>

          <div class="product__add-to-cart">
            <?php woocommerce_template_single_add_to_cart(); ?>
          </div>

          <div class="product__info">
            <p class="product__info-text">SKU: <?php echo esc_html($product_sku); ?></p>
            <p class="product__info-text">Category: <?php echo wp_kses_post($product_categories); ?></p>
            <p class="product__info-text">Tags: <?php echo wp_kses_post($product_tags); ?></p>
          </div>
        </div>
      </div>
    </div>
  </section>

  <section class="product-tabs">
    <div class="container">
      <?php woocommerce_output_product_data_tabs(); ?>
    </div>
  </section>

  <?php woocommerce_output_related_products(); ?>

  <?php get_template_part('template-parts/home/subscribe'); ?>
  <?php get_template_part('template-parts/home/social'); ?>

</main>