<?php
$post_title = get_the_title();
$post_date = get_the_date();
$post_category = get_the_category();
?>



<div class="blog-content__item">
            <a href="<?php the_permalink(); ?>" class="blog-content__photo">
              <?php the_post_thumbnail('medium', ['class' => 'blog-content__photo-img']); ?>
            </a>
            <div class="blog-content__info"><?php echo esc_html($post_date); ?> - <?php echo esc_html($post_category[0]->name) ?>
          </div>
            <a href="<?php the_permalink(); ?>" class="blog-content__title">
              <h5 class="blog-content__title"><?php echo esc_html($post_title); ?></h5>
</a>
          </div>