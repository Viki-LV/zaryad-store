<?php
/**
 * Заголовок сторінки. Спільний для cart, checkout та інших внутрішніх сторінок.
 *
 * @var array $args {
 *   @type string $title Заголовок, за замовчуванням — назва поточної сторінки.
 * }
 */

defined('ABSPATH') || exit;

$title = $args['title'] ?? get_the_title();
?>

<section class="intro">
  <div class="intro__body">
    <div class="container">
      <h1 class="intro__title title title-h1"><?php echo esc_html($title); ?></h1>
    </div>
  </div>
</section>
