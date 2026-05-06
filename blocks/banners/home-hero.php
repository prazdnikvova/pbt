<?php
$title = get_field('title')   ?? '';
$description = get_field('description')   ?? '';

$primary_button_type = get_field('primary_button_type')   ?? '';
$primary_button_text = get_field('primary_button_text')   ?? '';
$primary_button_link = get_field('primary_button_link')   ?? '';

$secondary_button = get_field('secondary_button')   ?? '';

$image = get_field('image')   ?? '';

$metric_label = get_field('metric_label')   ?? '';
$metric_value = get_field('metric_value')   ?? '';

$promo_image = get_field('promo_image')   ?? '';
$promo_link = get_field('promo_link')   ?? '';

$image_alt = '';
if ($image) {
    $image_alt = get_post_meta($image, '_wp_attachment_image_alt', true);
}
if (!$image_alt && $title) {
    $image_alt = $title;
}

$promo_image_alt = '';
if ($promo_image) {
    $promo_image_alt = get_post_meta($promo_image, '_wp_attachment_image_alt', true);
}

$primary_button_is_link = (
    $primary_button_type === 'link' &&
    !empty($primary_button_link['url']) &&
    !empty($primary_button_text)
);

$primary_button_is_popup = (
    $primary_button_type === 'popup' &&
    !empty($primary_button_text)
);

$secondary_button_exists = (
    !empty($secondary_button['url']) &&
    !empty($secondary_button['title'])
);

$promo_link_url = !empty($promo_link['url']) ? $promo_link['url'] : '';
$promo_link_target = !empty($promo_link['target']) ? $promo_link['target'] : '_self';
$promo_link_title = !empty($promo_link['title']) ? $promo_link['title'] : __('Промо відео', 'pbt');
?>
<section class="laundry-systems-hero" aria-labelledby="laundry-systems-hero-title">
  <div class="container">
    <div class="laundry-systems-hero__inner">
      <div class="laundry-systems-hero__content">
        <?php if ($title) : ?>
          <h1 id="laundry-systems-hero-title" class="laundry-systems-hero__title">
            <?php echo esc_html($title); ?>
          </h1>
        <?php endif; ?>

        <?php if ($description) : ?>
          <div class="laundry-systems-hero__description">
            <?php echo wp_kses_post($description); ?>
          </div>
        <?php endif; ?>

        <?php if ($primary_button_is_link || $primary_button_is_popup || $secondary_button_exists) : ?>
          <div class="laundry-systems-hero__actions">
            <?php if ($primary_button_is_link) : ?>
              <a
                class="laundry-systems-hero__button laundry-systems-hero__button--primary"
                href="<?php echo esc_url($primary_button_link['url']); ?>"
                target="<?php echo esc_attr(!empty($primary_button_link['target']) ? $primary_button_link['target'] : '_self'); ?>"
                <?php echo (!empty($primary_button_link['target']) && $primary_button_link['target'] === '_blank') ? 'rel="noopener noreferrer"' : ''; ?>
              >
                <?php echo esc_html($primary_button_text); ?>
              </a>
            <?php elseif ($primary_button_is_popup) : ?>
              <button
                class="laundry-systems-hero__button laundry-systems-hero__button--primary popup-form-open"
                type="button"
                aria-haspopup="dialog"
                aria-controls="popup-form"
              >
                <?php echo esc_html($primary_button_text); ?>
              </button>
            <?php endif; ?>

            <?php if ($secondary_button_exists) : ?>
              <a
                class="laundry-systems-hero__button laundry-systems-hero__button--secondary"
                href="<?php echo esc_url($secondary_button['url']); ?>"
                target="<?php echo esc_attr(!empty($secondary_button['target']) ? $secondary_button['target'] : '_self'); ?>"
                <?php echo (!empty($secondary_button['target']) && $secondary_button['target'] === '_blank') ? 'rel="noopener noreferrer"' : ''; ?>
              >
                <?php echo esc_html($secondary_button['title']); ?>
              </a>
            <?php endif; ?>
          </div>
        <?php endif; ?>
      </div>

      <div class="laundry-systems-hero__visual">
        <?php if ($image) : ?>
          <?php
            // LCP-елемент головної: вантажимо одразу і з пріоритетом,
            // lazy тут відкладав старт завантаження і давав LCP ~5.5s.
            echo wp_get_attachment_image(
                $image,
                'full',
                false,
                [
                    'class'         => 'laundry-systems-hero__image',
                    'loading'       => 'eager',
                    'fetchpriority' => 'high',
                    'alt'           => esc_attr($image_alt),
                ]
            );
          ?>
        <?php endif; ?>

        <?php if ($metric_label || $metric_value) : ?>
          <div class="laundry-systems-hero__metric">
            <?php if ($metric_label) : ?>
              <span class="laundry-systems-hero__metric-label">
                <?php echo esc_html($metric_label); ?>
              </span>
            <?php endif; ?>

            <?php if ($metric_value) : ?>
              <strong class="laundry-systems-hero__metric-value">
                <?php echo esc_html($metric_value); ?>
              </strong>
            <?php endif; ?>
          </div>
        <?php endif; ?>

        <?php if ($promo_image && $promo_link_url) : ?>
          <a
            class="laundry-systems-hero__promo"
            href="<?php echo esc_url($promo_link_url); ?>"
            target="<?php echo esc_attr($promo_link_target); ?>"
            <?php echo ($promo_link_target === '_blank') ? 'rel="noopener noreferrer"' : ''; ?>
            aria-label="<?php echo esc_attr($promo_link_title); ?>"
          >
            <?php
              echo wp_get_attachment_image(
                  $promo_image,
                  'large',
                  false,
                  [
                      'class'   => 'laundry-systems-hero__promo-image',
                      'loading' => 'lazy',
                      'alt'     => esc_attr($promo_image_alt),
                  ]
              );
            ?>
          </a>
        <?php elseif ($promo_image) : ?>
          <div class="laundry-systems-hero__promo" aria-hidden="true">
            <?php
              echo wp_get_attachment_image(
                  $promo_image,
                  'large',
                  false,
                  [
                      'class'   => 'laundry-systems-hero__promo-image',
                      'loading' => 'lazy',
                      'alt'     => esc_attr($promo_image_alt),
                  ]
              );
            ?>
          </div>
        <?php endif; ?>
      </div>
    </div>
  </div>
</section>
