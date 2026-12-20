<?php

do_action('woocommerce_before_cart');
?>

<form action="<?php echo esc_url(wc_get_cart_url()); ?>" method="post" class="cart__form">
  <div class="container">
    <table class="cart__table"> <!-- таблиця-->
      <thead class="cart__top"> <!--шапка таблиці-->
        <tr>
          <th>Product</th> <!--заголовок таблиці-->
          <th>Quantity</th>
          <th>Subtotal</th>
        </tr>
      </thead>
      <tbody> <!--тіло таблиці-->
        <?php foreach (WC()->cart->get_cart() as $cart_item_key => $cart_item) : ?>
          <?php
          $product = $cart_item['data']; // отримуємо об'єкт продукту
          $quantity = $cart_item['quantity']; // отримуємо кількість продукту 

          if (!$product || !$product->exists() || $quantity <= 0) { // якщо продукт не існує, не існує або кількість менше або рівна 0, то пропускаємо ітерацію
            continue;
          }

          $link = $product->get_permalink(); // отримуємо посилання на сторінку продукту 
          $image = $product->get_image('woocommerce_thumbnail'); // отримуємо фото продукту 
          $title = $product->get_title(); // отримуємо назву продукту 
          $price = $product->get_price(); // отримуємо ціну продукту 
          $subtotal = WC()->cart->get_product_subtotal($product, $quantity); // отримуємо підсумкову ціну продукту 
          $remove_url = wc_get_cart_remove_url($cart_item_key); // отримуємо посилання на видалення продукту з кошика 
          ?>
          <tr> <!-- строка таблиці -->
            <td> <!--ячейка таблиці-->
              <div class="cart__body">
                <a href="<?php echo esc_url($link); ?>" class="cart__image">
                  <?php echo wp_kses_post($image); ?>
                </a>
                <div class="cart__content">
                  <a href="<?php echo esc_url($link); ?>" class="cart__name"><?php echo esc_html($title); ?></a>
                  <div class="cart__price"><?php echo esc_html($price); ?></div>
                </div>
              </div>
            </td>
            <td>
              <div class="product__quantity product-quantity">
                <button type="button" class="product-quantity__button" data-qty="-1">-</button>
                <?php woocommerce_quantity_input(
                  array(
                    'input_name'  => "cart[{$cart_item_key}][qty]",
                    'min_value'   => 1,
                    'max_value'   => $product->get_max_purchase_quantity(),
                    'input_value' => $quantity,
                  ),
                  $product
                ); ?>
                <button type="button" class="product-quantity__button" data-qty="1">+</button>
              </div>
            </td>
            <td>
              <div class="cart__subtotal"><?php echo wp_kses_post($subtotal); ?></div>
            </td>
            <td>
              <a href="<?php echo esc_url($remove_url); ?>" class="cart__remove">
                <img src="<?php echo get_template_directory_uri(); ?>/assets/img/cart/cancel.svg" alt="">
              </a>
            </td>
          </tr>
        <?php endforeach; ?>
      </tbody>
    </table>

    <?php woocommerce_cart_totals() ?>

    <div class="cart__action">
      <button type="submit" name="update_cart" value="Update cart" class="cart__action-button">Update Cart</button>
      <a href="<?php echo esc_url(wc_get_page_permalink('shop')) ?>" class="cart__action-button">Continue shopping</a>
      <a href="<?php echo esc_url(wc_get_checkout_url()) ?>" class="cart__action-button">Procees to checkout</a>

    </div>

    <?php wp_nonce_field('woocommerce-cart', 'woocommerce-cart-nonce'); // без нього WooCommerce відхилить оновлення ?>
  </div>
</form>

<?php do_action('woocommerce_after_cart'); ?>