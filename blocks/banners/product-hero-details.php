<?php
$gallery_items = get_field('gallery_items')   ?? '';
$title = get_field('title')   ?? '';
$description = get_field('description')   ?? '';
$specs = get_field('specs')   ?? '';
$price_box = get_field('price_box')   ?? '';
$files_box = get_field('files_box')   ?? '';
?>

<section class="product-hero">
  <div class="container">
    <div class="product-hero__inner">
      <div class="product-hero__media">

        <?php if ($gallery_items) : ?>
          <section class="product-gallery js-product-gallery" aria-label="<?php esc_attr_e( 'Галерея товару', 'pbt' ); ?>">
            <div class="product-gallery__layout">

              <div class="product-gallery__main swiper" aria-label="<?php esc_attr_e( 'Основні зображення товару', 'pbt' ); ?>">
                <div class="swiper-wrapper">
                  <?php foreach ($gallery_items as $item) : ?>
                    <?php if (!empty($item['image']) || !empty($item['video'])) : ?>
                      <div class="swiper-slide">
                        <?php if (!empty($item['media_type']) && $item['media_type'] === 'video' && !empty($item['video'])) : ?>
                          <div class="product-gallery__frame product-gallery__frame--video">
                            <?php echo wp_oembed_get($item['video']); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- oEmbed-розмітка від ядра WP ?>
                          </div>
                        <?php elseif (!empty($item['image'])) : ?>

                          <?php
                          $image_id = $item['image']['ID'];
                          $image_full = wp_get_attachment_image_url($image_id, 'full');
                          $image_alt = get_post_meta($image_id, '_wp_attachment_image_alt', true);

                          if (!$image_alt && !empty($item['image']['title'])) {
                              $image_alt = $item['image']['title'];
                          }
                          ?>

                          <a
                            class="product-gallery__frame product-gallery__lightbox js-product-gallery-lightbox"
                            href="<?php echo esc_url($image_full); ?>"
                            data-gallery="product-gallery-<?php echo esc_attr(get_the_ID()); ?>"
                            data-type="image"
                            data-title="<?php echo esc_attr($image_alt); ?>"
                            aria-label="<?php esc_attr_e( 'Відкрити зображення на весь екран', 'pbt' ); ?>"
                          >
                            <?php
                            echo wp_get_attachment_image(
                                $image_id,
                                'medium_large',
                                false,
                                [
                                    'alt' => esc_attr($image_alt),
                                    'loading' => 'eager',
                                ]
                            );
                            ?>
                          </a>

                        <?php endif; ?>
                      </div>
                    <?php endif; ?>
                  <?php endforeach; ?>
                </div>
              </div>

              <div class="product-gallery__thumbs swiper" aria-label="<?php esc_attr_e( 'Мініатюри слайдів', 'pbt' ); ?>">
                <div class="swiper-wrapper">
                  <?php foreach ($gallery_items as $index => $item) : ?>
                    <?php if (!empty($item['image']) || !empty($item['video'])) : ?>
                      <div class="swiper-slide">
                        <button
                          class="product-gallery__thumb <?php echo (!empty($item['media_type']) && $item['media_type'] === 'video') ? ' product-gallery__thumb--video' : ''; ?>"
                          type="button"
                          data-slide-index="<?php echo esc_attr($index); ?>"
                        >
                          <?php if (!empty($item['image'])) : ?>
                            <img
                              src="<?php echo esc_url($item['image']['sizes']['thumbnail']); ?>"
                              alt="<?php echo esc_attr($item['image']['title']); ?>"
                              loading="lazy"
                            >
                          <?php endif; ?>

                          <?php if (!empty($item['media_type']) && $item['media_type'] === 'video') : ?>
                            <?php if (!empty($item['image'])) : ?>
                              <img
                                src="<?php echo esc_url($item['image']['sizes']['thumbnail']); ?>"
                                alt="<?php echo esc_attr($item['image']['title']); ?>"
                                loading="lazy"
                              >
                            <?php endif; ?>
                            <span class="product-gallery__play-badge" aria-hidden="true"></span>
                          <?php endif; ?>
                        </button>
                      </div>
                    <?php endif; ?>
                  <?php endforeach; ?>
                </div>
              </div>

            </div>
          </section>
        <?php endif; ?>

      </div>

      <div class="product-hero__content">
        <header class="product-hero__header">
          <?php if ($title) : ?>
            <h1><?php echo esc_html($title); ?></h1>
          <?php endif; ?>

          <?php if ($description) : ?>
            <div class="product-hero__description">
              <?php echo wp_kses_post( $description ); ?>
            </div>
          <?php endif; ?>
        </header>

        <?php if ($specs) : ?>
          <dl class="product-hero__specs">
            <?php foreach ($specs as $item) : ?>
              <?php if (!empty($item['spec_label']) || !empty($item['spec_value'])) : ?>
                <div class="product-hero__spec">
                  <?php if (!empty($item['spec_label'])) : ?>
                    <dt class="product-hero__spec-label"><?php echo esc_html($item['spec_label']); ?></dt>
                  <?php endif; ?>

                  <?php if (!empty($item['spec_value'])) : ?>
                    <dd class="product-hero__spec-value"><?php echo esc_html($item['spec_value']); ?></dd>
                  <?php endif; ?>
                </div>
              <?php endif; ?>
            <?php endforeach; ?>
          </dl>
        <?php endif; ?>

        <?php if ($price_box) : ?>
          <div class="product-hero__purchase">
            <div class="product-hero__price-box">
              <?php if (!empty($price_box['title'])) : ?>
                <p class="product-hero__price-label"><?php echo esc_html($price_box['title']); ?></p>
              <?php endif; ?>

              <?php if (!empty($price_box['price'])) : ?>
                <p class="product-hero__price"><?php echo esc_html($price_box['price']); ?></p>
              <?php endif; ?>
            </div>

            <?php if (!empty($price_box['button'])) : ?>
              <a
                class="product-hero__button popup-form-open"
                href="<?php echo esc_url($price_box['button']['url']); ?>"
                <?php if (!empty($price_box['button']['target'])) : ?>target="<?php echo esc_attr($price_box['button']['target']); ?>"<?php endif; ?>
              >
                <?php echo esc_html($price_box['button']['title']); ?>
              </a>
            <?php endif; ?>

            <?php if (!empty($price_box['text'])) : ?>
              <div class="product-hero__text">
                <?php echo wp_kses_post( $price_box['text'] ); ?>
              </div>
            <?php endif; ?>
          </div>
        <?php endif; ?>

        <?php if (!empty($files_box['items'])) : ?>
          <section class="product-files">
            <?php if (!empty($files_box['title'])) : ?>
              <div class="product-files__title"><?php echo esc_html($files_box['title']); ?></div>
            <?php endif; ?>

            <ul class="product-files__list">
              <?php foreach ($files_box['items'] as $item) : ?>
                <?php
                $url = '';

                if (!empty($item['source_type']) && $item['source_type'] === 'file' && !empty($item['file']['url'])) {
                    $url = $item['file']['url'];
                }

                if (!empty($item['source_type']) && $item['source_type'] === 'link' && !empty($item['link'])) {
                    $url = $item['link'];
                }
                ?>

                <?php if ($url) : ?>
                  <li class="product-files__item">
                    <a
                      class="product-files__link"
                      href="<?php echo esc_url($url); ?>"
                      <?php if (!empty($item['source_type']) && $item['source_type'] === 'file') : ?>download<?php else : ?>target="_blank" rel="noopener noreferrer"<?php endif; ?>
                    >
                      <span class="product-files__meta">
                        <span class="product-files__icon" aria-hidden="true">
                          <?php if (!empty($item['icon'])) : ?>
                            <img
                              src="<?php echo esc_url($item['icon']['url']); ?>"
                              alt="<?php echo esc_attr($item['item_title']); ?>"
                              loading="lazy"
                            >
                          <?php else : ?>
                            <img src="<?php echo esc_url(get_template_directory_uri() . '/assets/icons/proicons_document.svg'); ?>" alt="" loading="lazy">
                          <?php endif; ?>
                        </span>
                        <span class="product-files__name"><?php echo esc_html($item['item_title']); ?></span>
                      </span>
                      <span class="product-files__action"><?php esc_html_e( 'Завантажити', 'pbt' ); ?></span>
                    </a>
                  </li>
                <?php endif; ?>
              <?php endforeach; ?>
            </ul>
          </section>
        <?php endif; ?>

      </div>
    </div>
  </div>
</section>
  <?php
$product_images = [];

if (!empty($gallery_items) && is_array($gallery_items)) {
    foreach ($gallery_items as $item) {
        if (!empty($item['image']['ID'])) {
            $image_url = wp_get_attachment_image_url($item['image']['ID'], 'full');

            if ($image_url) {
                $product_images[] = $image_url;
            }
        }
    }
}

$price_text = $price_box['price'] ?? '';
preg_match_all('/\d[\d\s\x{00A0}]*/u', $price_text, $matches);

$prices = array_map(static function ($value) {
    return (int) preg_replace('/\D/u', '', $value);
}, $matches[0] ?? []);

$prices = array_filter($prices);

$product_schema = [
    '@context' => 'https://schema.org/',
    '@type' => 'Product',
    'name' => wp_strip_all_tags($title),
    'image' => array_values(array_unique($product_images)),
    'description' => wp_strip_all_tags($description),
    'brand' => [
        '@type' => 'Brand',
        'name' => 'PBT',
    ],
    'offers' => [
        '@type' => count($prices) > 1 ? 'AggregateOffer' : 'Offer',
        'url' => get_permalink(),
        'priceCurrency' => 'UAH',
        'availability' => 'https://schema.org/InStock',
        'seller' => [
            '@type' => 'Organization',
            'name' => 'PBT',
        ],
    ],
];

if (count($prices) > 1) {
    $product_schema['offers']['lowPrice'] = min($prices);
    $product_schema['offers']['highPrice'] = max($prices);
} elseif (count($prices) === 1) {
    $product_schema['offers']['price'] = reset($prices);
}
?>

<?php if (!empty($title) && !empty($product_images) && !empty($prices)) : ?>
  <script type="application/ld+json">
    <?php echo wp_json_encode($product_schema, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES); ?>
  </script>
<?php endif; ?>
