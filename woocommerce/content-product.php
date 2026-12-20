<?php
global $product;

if(!$product || !$product->is_visible()) { // якщо продукт не існує або не вмдний, то виходимо із функції
  return;
}

$product_link = $product->get_permalink();
$product_image = $product->get_image('woocommerce_thumbnail');
$product_price = $product->get_price_html();
$product_title = $product->get_title();
$product_add_cart_text = $product->add_to_cart_text(); 
$product_add_cart_url = $product->add_to_cart_url();

$product_add_cart_class = 'products__button-add';
if ($product->supports('ajax_add_to_cart') && $product->is_purchasable() && $product->is_in_stock()) {
  $product_add_cart_class .= ' add_to_cart_button ajax_add_to_cart';
}
?>

<li class="shop__item">
  <div class="shop__photo products__body">
    <a href="<?php echo esc_url($product_link); ?>" class="shop__image">
      <?php echo wp_kses_post($product_image); ?>
    </a>
    <a href="<?php echo esc_url($product_add_cart_url); ?>"
      class="<?php echo esc_attr($product_add_cart_class); ?>"
      data-product_id="<?php echo esc_attr($product->get_id()); ?>"
      data-quantity="1"
      rel="nofollow"><?php echo esc_html($product_add_cart_text); ?></a>
  </div>
  <div class="shop__down">
    <a href="<?php echo esc_url($product_link); ?>" class="shop__title title title-h5"><?php echo esc_html($product_title); ?></a>
    <div class="shop__price title title-price"><?php echo wp_kses_post($product_price); ?></div>
  </div>
</li>
