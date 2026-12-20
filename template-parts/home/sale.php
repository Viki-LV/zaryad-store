?<?php
$sale_subtitle = get_field('sale_subtitle') ?: '10% off';
$sale_title = get_field('sale_title') ?: 'New year sale';
$sale_button = get_field('sale_button') ?: 'Shop sale';
$sale_image = get_field('sale_image');
  $sale_image_url = $sale_image['url'] ?? get_template_directory_uri() . '/assets/img/sale-logo.png';
  $sale_image_alt = $sale_image['alt'] ?? 'Iphone 11';
?>


<section class="sale">
  <div class="container">
    <div class="sale__left">
      <div class="sale__subtitle title title-h7"><?php echo esc_html($sale_subtitle); ?></div>
      <div class="sale__title title title-h1"><?php echo esc_html($sale_title); ?></div>
      <button class="sale__button button button-m button-dark"><?php echo esc_html($sale_button); ?>
      </button>
    </div>
  <div class="sale__right">
      <img src="<?php echo esc_url($sale_image_url); ?>" alt="<?php echo esc_attr($sale_image_alt); ?>">
    </div>
</div>
</section>