<!DOCTYPE html>
<html lang="en">

<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <?php wp_head(); ?>
  <title>Document</title>
</head>

<body>
  <header class="header">
    <div class="container">
      <div class="header__body">
        <a href="<?php echo home_url(); ?>" class="header__logo">
          <img src="<?php echo get_template_directory_uri(); ?>/assets/img/logo.svg" alt="">
        </a>
        <div class="header__content">
          <nav class="header__links">
          <button class="header__close" type="button" aria-label="Close menu">X</button>
            <?php
            wp_nav_menu(
              [
                'theme_location' => 'primary',
                'container' => false,
                'menu_class' => 'header__list',
                'depth' => 1,
                'fallback_cd' => false,
              ]
            );
            ?>
          </nav>
          <div class="header__icons">
            <a href="<?php echo esc_url(wc_get_cart_url()) ?>" class="header__btn">
              <img src="<?php echo get_template_directory_uri(); ?>/assets/img/cart.svg" alt="">
              <span class="header__cart-count"><?php echo esc_html(WC()->cart->get_cart_contents_count()); ?></span>
            </a>
            <button class="header__toggle">
              <span></span>
              <span></span>
              <span></span>
            </button>
          </div>
        </div>
      </div>
    </div>
  </header>