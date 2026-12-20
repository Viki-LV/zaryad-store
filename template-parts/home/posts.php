<?php
$title = $args['title'] ?? 'Latest Post';
$latest_posts = $args['posts'] ?? [];

if (!$latest_posts) {
  return;
}

?>

<section class="posts">
  <div class="container">
    <div class="posts__top">
      <div class="posts__title title title-h5"><?php echo esc_html($title); ?></div>
      <a href="<?php echo esc_url(get_post_type_archive_link('post')); ?>" class="posts__button button button-go">Read blogs</a>
    </div>

    <div class="posts__row">
      <?php foreach ($latest_posts as $item): ?>
        <?php $categories = get_the_category($item->ID); ?>

        <a href="<?php echo esc_url(get_permalink($item->ID)); ?>" class="posts__item">
          <div class="posts__image">
            <?php echo get_the_post_thumbnail($item->ID, [420, 298], ['class' => 'posts__image-img']); ?>
          </div>
          <div class="posts__date text text-h1">
            <?php echo esc_html(get_the_date('', $item->ID)); ?>
            <?php if (!empty($categories)): ?> - <?php echo esc_html($categories[0]->name); ?><?php endif; ?>
          </div>
          <div class="posts__subtitle title title-h5"><?php echo esc_html(get_the_title($item->ID)); ?></div>
        </a>
      <?php endforeach; ?>
    </div>
  </div>
            </section>