<?php
$footer_text = get_field('Footer_text') ?: 'Nisi, purus vitae, ultrices nunc. Sit ac sit suscipit hendrerit. Gravida massa volutpat aenean odio erat nullam fringilla.';
?>

<footer class="footer">
	<div class="container">
    <div class="footer__body">
      <div class="footer__column footer__column--logo">
        <div class="footer__logo">
          <img src="<?php echo get_template_directory_uri() . '/assets/img/footer/logo.jpg' ?>" alt="">
        </div>
        <p class="footer__text title title-h6"><?php echo esc_html($footer_text); ?></p>
        <div class="footer__socials">
          <div class="footer__icon">
          <img src="<?php echo get_template_directory_uri() . '/assets/img/footer/fc.jpg' ?>" alt="">
          </div>
          <div class="footer__icon">
          <img src="<?php echo get_template_directory_uri() . '/assets/img/footer/inst.jpg' ?>" alt="">
          </div>
          <div class="footer__icon">
          <img src="<?php echo get_template_directory_uri() . '/assets/img/footer/tw.jpg' ?>" alt="">
          </div> 
          <div class="footer__icon">
          <img src="<?php echo get_template_directory_uri() . '/assets/img/footer/lnk.jpg' ?>" alt="">
          </div>
          <div class="footer__icon">
          <img src="<?php echo get_template_directory_uri() . '/assets/img/footer/ytube.jpg' ?>" alt="">
          </div>
        </div>
      </div>

      <div class="footer__column footer__column--links">
        <h5 class="footer__title title title-h5">Quick links</h5>
        <div class="footer__list">
        <?php
        wp_nav_menu ([
          'theme_location' => 'footer_menu',
          'container' => false,
          'menu_class' => 'footer__list',
          'depth' => 1,
          'fallback_cb' => false,
        ]);
        ?>
      </div>
    </div>

      <div class="footer__column footer__column--help">
        <h5 class="footer__title title title-h5">Help & info</h5>
        <div class="footer__list">
        <a class="footer__hepl text text-h2" href="">Track Your Order</a>
        <a class="footer__hepl text text-h2" href="">Returns policies</a>
        <a class="footer__hepl text text-h2" href="">Shipping + Delivery</a>
        <a class="footer__hepl text text-h2" href="">Contact Us</a>
        <a class="footer__hepl text text-h2" href="">Faqs</a>
      </div>
    </div>

    <div class="footer__column footer__column--contact">
      <h5 class="footer__title title title-h5">Contact us</h5>
    <div class="footer__contact-info">
        <div class="footer__contact-body">
          <p class="footer__contact-text title title-h6">Do you have any queries or suggestions?
          </p>
          <a class="footer__contact-email text text-contact"
            href="yourinfo@gmail.com"><span>yourinfo@gmail.com</span></a>
        </div>
        <div class="footer__contact-body">
          <p class="footer__contact-text title title-h6">If you need support? Just give us a call.
        </p>
        <a class="footer__contact-phone text text-contact" href="tel:+55 111 222 333 44"><span>+55 111 222 333
            44</span></a>
      </div>
    </div>
  </div>
    </div>

    <div class="footer__down">
      <div class="footer__col">
      <div class="footer__ship title title-h6">We ship with:
        <div class="footer__ship-dhl">
          <img src="<?php echo get_template_directory_uri() . '/assets/img/footer/dhl.jpg' ?>" alt="">
        </div>
        <div class="footer__ship-swipe">
          <img src="<?php echo get_template_directory_uri() . '/assets/img/footer/ship.jpg' ?>" alt="">
        </div>
      </div>
      <div class="footer__payment title title-h6">Payment options:
        <div class="footer__payment-icon">
          <img src="<?php echo get_template_directory_uri() . '/assets/img/footer/visa.jpg' ?>" alt="">
        </div>
        <div class="footer__payment-icon">
          <img src="<?php echo get_template_directory_uri() . '/assets/img/footer/mc.jpg' ?>" alt="">
        </div>
        <div class="footer__payment-icon">
          <img src="<?php echo get_template_directory_uri() . '/assets/img/footer/pp.png' ?>" alt="">
        </div>
      </div>
    </div>

    <div class="footer__info">
      <p class="footer__info-text title title-h6">© Copyright 2023 MiniStore. Design by <a class="footer__info-link text text-contact" href="">TemplatesJungle</a></p>
    </div>
    </div>
	</div>
</footer>
<?php wp_footer(); ?>
</body>
</html>
</div>