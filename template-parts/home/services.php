
<?php
$services_items = get_field('services_items', 'option');

if (empty($services_items) || !is_array($services_items)) {
  return;
}

?>

<section class="services">
  <div class="container">
    <div class="services__body">
    <?php foreach($services_items as $items):
        $services_title = $items['services_title'];
        $services_icon = $items['services_icon'];
        $services_icon_url = $services_icon['url'] ?? null;
        $services_icon_alt = $services_icon['alt'] ?? 'cover image';
        $services_text = $items['services_text'];
        ?>
      <article class="services__item">
        <div class="services__row">
          <div class="services__icon">
            <img src="<?php echo esc_url($services_icon_url); ?>" alt="<?php echo esc_attr($services_icon_alt); ?>">
          </div>
        
          <div class="services__info">
          <div class="services__title title title-h5"><?php echo esc_html($services_title); ?></div>
          <p class="services__text title title-h6"><?php echo esc_html($services_text); ?></p>
        </div>
        </div>
      </article>
    <?php endforeach; ?>
  </div>
</section>