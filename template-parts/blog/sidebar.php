<?php 
$blog_url = get_post_type_archive_link('post');
$categories = get_categories();
$tags = get_tags();
$latest_posts = get_posts([
  'posts_per_page' => 3,
]);
?>



<div class="blog-content__left">
        <form action="" class="blog-content__form">
          <input class="blog-content__search" type="text" type="search" name="search" placeholder="Search">
          <button class="blog-content__button">
            <img src="<?php echo get_template_directory_uri(); ?>/assets/img/products/search.svg" alt="">
          </button>
        </form>

        <div class="blog-content__categories">
          <h2 class="blog-content__categories--title">Categories</h2>
          <ul class="blog-content__categories--row">
            <li class="blog-content__categories--item">
              <a href="<?php echo esc_url($blog_url); ?>">All</a>
            </li>
            <?php foreach ($categories as $category)  : ?>
              <li class="blog-content__categories--item">
                <a href="<?php echo esc_url($category->slug); ?>">
              <?php echo esc_html($category->name); ?>
            </a></li>
            <?php endforeach; ?>
          </ul>
        </div>


        <div class="blog-content__tags">
          <h2 class="blog-content__tags--title">Tags</h2>
          <ul class="blog-content__tags--row">
            <?php foreach ($tags as $tag) : ?>
              <li class="blog-content__tags--item"><a href="<?php echo esc_url($tag->slug); ?>"><?php echo esc_html($tag->name); ?></a></li>
              <?php endforeach; ?>
          </ul>
        </div>

        <div class="blog-content__post">
          <h2 class="blog-content__post--title">Latest Posts</h2>
          <ul class="blog-content__post--row">
          <?php foreach ($latest_posts as $latest_post) : ?>
              <li class="blog-content__post--item">
                <a href="<?php echo esc_url(get_permalink($latest_post)); ?>" class="blog-content__post--photo">
                  <?php echo get_the_post_thumbnail($latest_post, 'medium', ['class' => 'blog-content__post--photo-img']); ?>
                </a>
                <a href="<?php echo esc_url(get_permalink($latest_post)); ?>" class="blog-content__post--title">
                  <?php echo esc_html($latest_post->post_title); ?>
                </a>
              </li>
              <?php endforeach; ?>
          </ul>
        </div>

        <div class="blog-content__links">
          <h2 class="blog-content__links--title">Social links</h2>
          <ul class="blog-content__links--row">
            <li class="blog-content__links--item"><a href="#">Facebook</a></li>
            <li class="blog-content__links--item"><a href="#">Instagram</a></li>
            <li class="blog-content__links--item"><a href="#">Twitter</a></li>
            <li class="blog-content__links--item"><a href="#">Youtube</a></li>
            <li class="blog-content__links--item"><a href="#">Pinterest</a></li>
            </ul>
        </div>
      </div>