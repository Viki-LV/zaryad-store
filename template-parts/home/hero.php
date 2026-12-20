<?php
  $hero_title = get_field('hero_title') ?: 'Your Products are great.';
  $hero_button = get_field('hero_button') ?: 'Shop Product';
  $hero_image = get_field('hero_image');
  $hero_image_url = $hero_image['url'] ?? get_template_directory_uri() . '/assets/img/hero-logo.png';
  $hero_image_alt = $hero_image['alt'] ?? 'Modern Furniture Store';
  ?>

<section class="hero">
  <div class="hero__slider swiper">
    <button class="hero__arrow hero__arrow--left 
    slider-arrow slider-arrow--left _icon-arrow-slider"></button>
    <button class="hero__arrow hero__arrow--right 
    slider-arrow slider-arrow--right _icon-arrow-slider"></button>
    <div class="hero__wrapper swiper-wrapper">
      <div class="hero__slide swiper-slide">
        <div class="container">
          
          <div class="hero__left">
            <h1 class="hero__title title title-h1"><?php echo esc_html($hero_title); ?></h1>
            <button class="hero__button button button-m button-dark"><?php echo esc_html($hero_button); ?></button>
          </div>
          <div class="hero__right">
            <img src="<?php echo esc_url($hero_image_url); ?>" alt="<?php echo esc_attr($hero_image_alt); ?>">
          </div> 
          </div>
        </div>

      <div class="hero__slide swiper-slide">
        <div class="container">
          <div class="hero__left">
            <h1 class="hero__title title title-h1"><?php echo esc_html($hero_title); ?></h1>
            <button class="hero__button button button-m button-dark"><?php echo esc_html($hero_button); ?></button>
          </div>
          <div class="hero__right">
            <img src="<?php echo esc_url($hero_image_url); ?>" alt="<?php echo esc_attr($hero_image_alt); ?>">
          </div> 
        </div>
      </div>

      <div class="hero__slide swiper-slide">
        <div class="container">
          <div class="hero__left">
            <h1 class="hero__title title title-h1"><?php echo esc_html($hero_title); ?></h1>
            <button class="hero__button button button-m button-dark"><?php echo esc_html($hero_button); ?></button>
          </div>
          <div class="hero__right">
            <img src="<?php echo esc_url($hero_image_url); ?>" alt="<?php echo esc_attr($hero_image_alt); ?>">
          </div> 
        </div>
      </div>
      
    </div>
  </div>
</section>