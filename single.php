<?php get_header(); ?>
<main class="main">
  <?php while (have_posts()) : ?>
    <?php the_post(); ?>
    <section class="blog">
      <div class="container">
        <div class="blog__top">
          <div class="blog__date"><?php echo esc_html(get_the_date()); ?> - <?php the_category(', '); ?></div>
          <div class="blog__title"><?php the_title(); ?></div>
        </div>
        <?php the_post_thumbnail('full', ['class' => 'blog__photo']); ?>

        <div class="blog__body">
          <?php the_content(); ?>
        </div>

        <div class="blog__bottom">
          <?php the_tags('<div class="blog__tags">', '', '</div>'); ?> 
          <?php get_template_part('template-parts/blog/share'); ?> 
        </div>

        <div class="blog__nav">
          <?php previous_post_link('%link', '< %title'); ?>
          <?php next_post_link('%link', '%title >'); ?>
        </div>

        <?php comments_template(); ?>


        <!-- <div class="blog__opinion">
          <div class="blog__opinion-title">3 Comments</div>
          <div class="blog__opinion-row">
            <div class="blog__opinion-comments">
              <img src="<?php echo get_template_directory_uri(); ?>/assets/img/blog-post/img.svg" alt="">
              <div class="blog__opinion-info">
                <div class="blog__opinion-date">Sam smith Jul 10</div>
                <div class="blog__opinion-text">
                  Mattis pulvinar non viverra donec pellentesque. Odio mi consequat libero dolor. Porta ut diam lobortis eget leo, lectus. Tortor diam dignissim amet, in interdum aliquet. Nascetur libero elementum adipiscing mauris maecenas et magna. Etiam nec, rutrum a diam lacus, nunc integer etiam.
                </div>
                <button class="blog__opinion-button">Reply now</button>
              </div>
            </div>

            <div class="blog__opinion-comments">
              <img src="<?php echo get_template_directory_uri(); ?>/assets/img/blog-post/img-2.svg" alt="">
              <div class="blog__opinion-info">
                <div class="blog__opinion-date">Santie mary Jul 10</div>
                <div class="blog__opinion-text">
                  Mattis pulvinar non viverra donec pellentesque. Odio mi consequat libero dolor. Porta ut diam lobortis eget leo, lectus. Tortor diam dignissim amet, in interdum aliquet. Nascetur libero elementum adipiscing mauris maecenas et magna. Etiam nec, rutrum a diam lacus, nunc integer etiam.
                </div>
                <button class="blog__opinion-button">Reply now</button>
              </div>
            </div>

            <div class="blog__opinion-comments">
              <img src="<?php echo get_template_directory_uri(); ?>/assets/img/blog-post/img-3.svg" alt="">
              <div class="blog__opinion-info">
                <div class="blog__opinion-date">Analisa nora Jul 10</div>
                <div class="blog__opinion-text">
                  Mattis pulvinar non viverra donec pellentesque. Odio mi consequat libero dolor. Porta ut diam lobortis eget leo, lectus. Tortor diam dignissim amet, in interdum aliquet. Nascetur libero elementum adipiscing mauris maecenas et magna. Etiam nec, rutrum a diam lacus, nunc integer etiam.
                </div>
                <button class="blog__opinion-button">Reply now</button>
              </div>
            </div>
          </div>
        </div> -->

        <!-- <div class="blog__comments">
          <div class="blog__comments-title">Leave a comment</div>
          <form class="blog__comments-form">
            <p>Your email address will not be published. Required fields are marked *</p>
            <textarea placeholder="Write your comment here *"></textarea>

            <div class="blog__comments-field">
              <input type="text" placeholder="Write your name here *">
              <input type="email" placeholder="Write your email here *">
            </div>


<label>
              <input type="checkbox">
              Save my name, email, and website in this browser for the next time.
            </label>
            <button class="blog__comments-button" type="submit">Post comment</button>
          </form>
        </div> -->

        <?php 
          $related_posts = get_posts([
            'numberposts' => 3, 
            'post__not_in' => [get_the_ID()],
          ]);

          get_template_part('template-parts/home/posts', null, [
            'title' => 'Related posts', 
            'posts' => $related_posts
            ]);
        ?>
      </div>
    </section>
  <?php endwhile; ?>

  <?php get_template_part('template-parts/home/subscribe') ?>
  <?php get_template_part('template-parts/home/social') ?>
</main>

<?php get_footer(); ?>