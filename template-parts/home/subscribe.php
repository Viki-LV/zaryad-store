<?php
$subscribe_title = get_field('subscribe_title', 'option') ?: 'Subscribe Us now';
$subscribe_subtitle = get_field('subscribe_subtitle', 'option') ?: 'Get latest news, updates and deals directly mailed to your inbox.';


?>

<section class="subscribe">
  <div class="container">
    <div class="subscribe__row">
      <div class="subscribe__left">
        <div class="subscribe__title title title-h8"><?php echo esc_html($subscribe_title); ?></div>
        <div class="subscribe__subtitle text text-h3"><?php echo esc_html($subscribe_subtitle); ?></div>
      </div>
        <form class="subscribe__email">
          <input class="subscribe__email-contact title title-h6" type="email" name="email" placeholder="Your email address here">
          <button class="subscrube__button button button-m button-light">Subscribe</button>
        </form>
        </div>
  </div>
</section>