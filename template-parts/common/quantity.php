<?php
/**
 * Лічильник кількості — спільний компонент для картки товару і кошика.
 *
 * @var array $args {
 *   @type WC_Product $product     Об'єкт товару (обов'язково).
 *   @type string     $input_name  Ім'я поля, за замовчуванням "quantity".
 *   @type int        $input_value Поточна кількість.
 *   @type int        $min_value   Мінімум.
 *   @type int        $max_value   Максимум, -1 або 0 означає "без обмежень".
 * }
 */

defined('ABSPATH') || exit;

$product = $args['product'] ?? null;

if (! $product instanceof WC_Product) {
  return;
}

$input_name = $args['input_name'] ?? 'quantity';

// товар, який можна купити лише в одному екземплярі — лічильник не потрібен
if ($product->is_sold_individually()) : ?>
  <div class="quantity-control quantity-control--single">
    <input type="hidden" name="<?php echo esc_attr($input_name); ?>" value="1" />
    <span class="quantity-control__fixed">1</span>
  </div>
  <?php
  return;
endif;
?>

<div class="quantity-control">
  <button type="button" class="quantity-control__button" data-qty="-1" aria-label="<?php esc_attr_e('Decrease quantity', 'woocommerce'); ?>">-</button>

  <?php
  woocommerce_quantity_input(
    array(
      'input_name'   => $input_name,
      'input_value'  => $args['input_value'] ?? (isset($_POST['quantity']) ? wc_stock_amount(wp_unslash($_POST['quantity'])) : $product->get_min_purchase_quantity()), // phpcs:ignore WordPress.Security.NonceVerification
      'min_value'    => $args['min_value'] ?? $product->get_min_purchase_quantity(),
      'max_value'    => $args['max_value'] ?? $product->get_max_purchase_quantity(),
      'product_name' => $product->get_name(),
    ),
    $product
  );
  ?>

  <button type="button" class="quantity-control__button" data-qty="1" aria-label="<?php esc_attr_e('Increase quantity', 'woocommerce'); ?>">+</button>
</div>
