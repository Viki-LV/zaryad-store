<?php 
$shop_page_url = get_permalink(wc_get_page_id('shop')); // получаем URL страницы магазина

$current_url = home_url(add_query_arg(null, null));

$price_filter_base_url = remove_query_arg([
  'min_price',
  'max_price',
], $current_url);


$product_categories = get_terms([
  'taxonomy' => 'product_cat',
  'hide_empty' => true,
]);

$product_tags = get_terms([
  'taxonomy' => 'product_tag',
  'hide_empty' => true,
]);

$product_brands = get_terms([
  'taxonomy' => 'product_brand',
  'hide_empty' => true,
]);
?>



<div class="shop__right">
  <form class="shop__search">
    <input class="shop__look" type="search" name="search" placeholder="Search">
    <button class="shop__button">
      <img src="<?php echo get_template_directory_uri();?>/assets/img/products/search.svg" alt="">
    </button>
  </form>

  <div class="shop__info">
    <div class="shop__categories">
      <div class="shop__categories-title">categories</div>
      <ul class="shop__row">
        <li class="shop__item">
        <a href="<?php echo esc_html($shop_page_url); ?>">All</a>
        </li>
        
        <?php if(!empty($product_categories) && !is_wp_error($product_categories)) : ?>
          <?php foreach ($product_categories as $category) : ?>
            <?php if ($category->slug === 'uncategorized') continue; ?>
            <li class="shop_item">
              <a href="<?php echo esc_url(get_term_link($category)); ?>"><?php echo esc_html($category->name); ?></a>
            </li>
            <?php endforeach; ?>
            <?php endif; ?>
      </ul>
    </div>

    <div class="shop__categories">
      <div class="shop__categories-title">Tags</div>
      <ul class="shop__row">
        <?php if(!empty($product_tags) && !is_wp_error($product_tags)) : ?>
          <?php foreach ($product_tags as $tag) : ?>
            <li class="shop_item">
              <a href="<?php echo esc_url(get_term_link($tag)); ?>"><?php echo esc_html($tag->name); ?></a>
            </li>
            <?php endforeach; ?>
            <?php endif; ?>
          </ul>
    </div>

    <div class="shop__categories">
      <div class="shop__categories-title">Brands</div>
      <ul class="shop__row">
      <?php if(!empty($product_brands) && !is_wp_error($product_brands)) : ?>
          <?php foreach ($product_brands as $brand) : ?>
            <li class="shop_item">
              <a href="<?php echo esc_url(get_term_link($brand)); ?>"><?php echo esc_html($brand->name); ?></a>
            </li>
            <?php endforeach; ?>
            <?php endif; ?>
          </ul>
    </div>

    <div class="shop__categories">
      <div class="shop__categories-title">Filter by price</div>
      <ul class="shop__row">
        <li class="shop_item">
        <a href="<?php echo esc_url(add_query_arg([
          'min_price' => 100,
          'max_price' => 300,
        ], $price_filter_base_url)); ?>">Less than $300</a>
          </li>
        <li class="shop_item">
        <a href="<?php echo esc_url(add_query_arg([
          'min_price' => 300,
          'max_price' => 500,
        ], $price_filter_base_url)); ?>">$300- $500</a>
        </li>
        <li class="shop_item">
        <a href="<?php echo esc_url(add_query_arg([
          'min_price' => 500,
          'max_price' => 700,
        ], $price_filter_base_url)); ?>">$500- $700</a>
        </li>
        <li class="shop_item">
        <a href="<?php echo esc_url(add_query_arg([
          'min_price' => 700,
          'max_price' => 900,
        ], $price_filter_base_url)); ?>">$700- $900</a>
        </li>
        <li class="shop_item">
        <a href="<?php echo esc_url(add_query_arg([
          'min_price' => 900,
          'max_price' => 1100,
        ], $price_filter_base_url)); ?>">$900- $1100</a>
        </li>
          </ul>
    </div>
  </div>
</div>