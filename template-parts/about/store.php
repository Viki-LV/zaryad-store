<?php
$store_image = get_field('store_image');
$store_image_url = $store_image['url'] ?? get_template_directory_uri() . '/assets/img/store-photo.jpg';
$store_image_alt = $store_image['alt'] ?? 'Store Video';
$store_title = get_field('store_title') ?: 'How was Ministore Found?';
$store_text = get_field('store_text') ?: 'Risus augue curabitur diam senectus congue velit et. Sed vitae metus nibh sit era. Nulla adipiscing pharetra pellentesque maecenas odio eros at. Et libero vulputate amet duis erat volutpat vitae eget. Sed vitae metus nibh sit era. Nulla adipiscing pharetra pellentesque maecenas odio eros at. Quam libero etiam et in ac at quis.';
$store_text_2 = get_field('store_text_2') ?: 'Sed vitae metus nibh sit era. Nulla adipiscing pharetra pellentesque maecenas odio eros at. Et libero vulputate amet duis erat volutpat vitae eget. Quam libero etiam et in ac at quis. Risus augue curabitur diam senectus congue velit et.'; 
$store_button = get_field('store_button') ?: 'Shop Our store';
?>

<section class="store">
  <div class="container">
    <div class="store__body">
      <div class="store__left">
        <div class="store__image">
        <img src="<?php echo esc_url($store_image_url); ?>" alt="<?php echo esc_attr($store_image_alt); ?>">
      </div>
      </div>
      <div class="store__right">
        <div class="store__title title title-h4"><?php echo esc_html($store_title); ?></div>
        <div class="store__info">
        <p class="store__text title title-h6"><?php echo esc_html($store_text); ?></p>
        <p class="store__text title title-h6"><?php echo esc_html($store_text_2); ?></p>
      </div>
        <button class="store__button button button-l button-dark"><?php echo esc_html($store_button); ?></button>
      </div>
    </div>
  </div>
</section>