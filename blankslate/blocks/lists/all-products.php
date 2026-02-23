<?php
$title = get_field('title')   ?? '';
$description = get_field('description')   ?? '';
$de_znahodytsya_blok = get_field('de_znahodytsya_blok')   ?? '';

$current_product_id = 0;

if (is_singular('products')) {
    $current_product_id = get_queried_object_id();
}

$query_args = [
    'post_type'           => 'products',
    'post_status'         => 'publish',
    'posts_per_page'      => -1,
    'orderby'             => 'menu_order title',
    'order'               => 'ASC',
    'ignore_sticky_posts' => true,
];

if ($current_product_id) {
    $query_args['post__not_in'] = [$current_product_id];
}

$products_query = new WP_Query($query_args);

if ($products_query->have_posts()) :
?>
<section class="systems-overview" aria-labelledby="systems-overview-title">
  <div class="container">
    <?php if ($de_znahodytsya_blok == 'hero'): ?>
      <h1>
        <?php echo esc_html($title); ?>
      </h1>
    <?php else: ?>
      <?php if ($title) : ?>
        <h2 class="systems-overview__title">
          <?php echo esc_html($title); ?>
        </h2>
      <?php endif; ?>
    <?php endif; ?>
    <?php if ($description) : ?>
        <?php echo $description; ?>
    <?php endif; ?>
    <div class="systems-overview__grid">
      <?php while ($products_query->have_posts()) : $products_query->the_post(); ?>
        <?php
          $product_id = get_the_ID();

          $description = get_the_excerpt();

          if (!$description) {
              $description = wp_trim_words(
                  wp_strip_all_tags(get_the_content()),
                  24,
                  '...'
              );
          }

          $image_id = get_post_thumbnail_id($product_id);
          $image_alt = $image_id ? get_post_meta($image_id, '_wp_attachment_image_alt', true) : '';
          $image_alt = $image_alt ? $image_alt : get_the_title();
        ?>
        <article <?php post_class('system-card'); ?>>
          <a class="system-card__link" href="<?php the_permalink(); ?>" aria-label="<?php echo esc_attr(get_the_title()); ?>">
            <div class="system-card__media">
              <?php if (has_post_thumbnail()) : ?>
                <?php
                  echo wp_get_attachment_image(
                      $image_id,
                      'large',
                      false,
                      [
                          'class'   => 'system-card__image',
                          'loading' => 'lazy',
                          'alt'     => esc_attr($image_alt),
                      ]
                  );
                ?>
              <?php else : ?>
                <img
                  class="system-card__image"
                  src="<?php echo esc_url(get_template_directory_uri() . '/assets/img/placeholder-product.webp'); ?>"
                  alt="<?php echo esc_attr(get_the_title()); ?>"
                  loading="lazy"
                  width="392"
                  height="280"
                >
              <?php endif; ?>
            </div>

            <div class="system-card__content">
              <h4 class="system-card__title"><?php the_title(); ?></h4>
              <?php if ($description) : ?>
                <p>
                  <?php echo esc_html($description); ?>
                </p>
              <?php endif; ?>
              <span class="system-card__button">
                <?php esc_html_e('Дивитись деталі', 'pbt'); ?>
              </span>
            </div>
          </a>
        </article>
      <?php endwhile; ?>
    </div>
  </div>
</section>
<?php
endif;

wp_reset_postdata();
?>
