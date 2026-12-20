<?php
$opinion_slides = get_field('opinion_slides', 'options');

if(empty($opinion_slides) || !is_array($opinion_slides)) {
  return;
}

$star_blue = get_template_directory_uri() . '/assets/img/star-blue.svg';
$star_gray = get_template_directory_uri() . '/assets/img/star-gray.svg';

?>

<section class="opinion">
  <div class="container">
    <div class="opinion__slider swiper">
      <div class="opinion__wrapper swiper-wrapper">
        <?php foreach ($opinion_slides as $slide) : ?>
          <?php
          $text = $slide['text'] ?? '';
          $name = $slide['name'] ?? '';
          $raiting = (int) ($slide['raiting'] ?? 0);
          $raiting = max(0, min(5, $raiting));
        ?>
        <div class="opinion__slider swiper-slide">
        <div class="opinion__body">
      <div class="opinion__image">
        <img src="@img/svg/ping.svg" alt="">
      </div>
      <div class="opinion__text title title-h2"><?php echo esc_html($text); ?></div>
      <div class="opinion__info">
      <div class="opinion__stars">
        <?php for ($i = 1; $i <= 5; $i++) : ?>
        <img class="opinion__star" src="<?php echo esc_url($i <= $raiting ? $star_blue : $star_gray); ?>" alt="star">
        <?php endfor ?>
      </div>
      <div class="opinion__subtitle text text-h2"><?php echo esc_html($name); ?></div>
    </div>
  </div>
        </div>
        <?php endforeach ?>
        </div>
      </div>
    </div>
        </section>