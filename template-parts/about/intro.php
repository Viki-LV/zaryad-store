<?php
$intro_title = get_field('intro_title') ?: 'About us';
$intro_button_home = get_field('intro_button_home') ?: 'Home';
$intro_button_about = get_field('intro_button_about') ?: 'About us';
?>


<section class="intro">
    <div class="intro__body">
      <div class="intro__title title title-h1"><?php echo esc_html($intro_title); ?></div>
      <div class="intro__button">
        <button class="intro__button-home"><?php echo esc_html($intro_button_home); ?></button>
        <button class="intro__button-about"><?php echo esc_html($intro_button_about); ?></button>
      </div>
  </div>
</section>