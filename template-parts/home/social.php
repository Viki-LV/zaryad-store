<?php
$social_title = get_field('social_title', 'option') ?: 'Shop our insta';
$social_items = get_field('social_items', 'option');
if (empty($social_items) || !is_array($social_items)) {
  return;
}
?>

<section class="social">
  <div class="container">
      <div class="social__title title title-h4"><?php echo esc_html($social_title); ?></div>
      <div class="social__row">
      <?php foreach($social_items as $items):
        $social_image = $items['social_image'];
        $social_image_url = $social_image['url'] ?? null;
        $social_image_alt = $social_image['alt'] ?? 'cover image';
        ?>
        <div class="social__item">
        <img src="<?php echo esc_url($social_image_url); ?>" alt="<?php echo esc_attr($social_image_alt); ?>">
      </div>
      <?php endforeach; ?>
    </div>
  </div>
</section>