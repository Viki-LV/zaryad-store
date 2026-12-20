<?php

do_action('woocommerce_cart_is_empty');

?>
<div class="cart-empty">
  <h3 class="cart-empty__message">
    Cart is empty
  </h3>
<div class="cart__bottom-buttons">
  <a href="<?php echo esc_url(wc_get_page_permalink('shop')) ?>" class="cart__button-button">
    Return to shop</a>
</div>
</div>