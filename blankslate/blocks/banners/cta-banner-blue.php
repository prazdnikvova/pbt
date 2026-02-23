<?php
$title = get_field('title')   ?? '';
$description = get_field('description')   ?? '';
$primary_button = get_field('primary_button')   ?? '';

$secondary_button_type = get_field('secondary_button_type')   ?? '';
$secondary_button_text = get_field('secondary_button_text')   ?? '';
$secondary_button_link = get_field('secondary_button_link')   ?? '';

if (
    !$title &&
    !$description &&
    empty($primary_button) &&
    !$secondary_button_text
) {
    return;
}
?>
<section class="cta-banner cta-banner--dealers" aria-labelledby="cta-banner-dealers-title">
  <div class="container">
    <div class="cta-banner__inner">
      <div class="cta-banner__content">
        <?php if ($title) : ?>
          <h2 id="cta-banner-dealers-title" class="cta-banner__title">
            <?php echo esc_html($title); ?>
          </h2>
        <?php endif; ?>

        <?php if ($description) : ?>
          <div class="cta-banner__text">
            <?php echo wp_kses_post($description); ?>
          </div>
        <?php endif; ?>

        <?php if (!empty($primary_button) || $secondary_button_text) : ?>
          <div class="cta-banner__actions">
            <?php if (!empty($primary_button['url']) && !empty($primary_button['title'])) : ?>
              <a
                class="cta-banner__button cta-banner__button--primary"
                href="<?php echo esc_url($primary_button['url']); ?>"
                target="<?php echo esc_attr(!empty($primary_button['target']) ? $primary_button['target'] : '_self'); ?>"
                <?php echo (!empty($primary_button['target']) && $primary_button['target'] === '_blank') ? 'rel="noopener noreferrer"' : ''; ?>
              >
                <?php echo esc_html($primary_button['title']); ?>
              </a>
            <?php endif; ?>

            <?php if ($secondary_button_text) : ?>
              <?php if ($secondary_button_type === 'link' && !empty($secondary_button_link['url'])) : ?>
                <a
                  class="cta-banner__button cta-banner__button--secondary"
                  href="<?php echo esc_url($secondary_button_link['url']); ?>"
                  target="<?php echo esc_attr(!empty($secondary_button_link['target']) ? $secondary_button_link['target'] : '_self'); ?>"
                  <?php echo (!empty($secondary_button_link['target']) && $secondary_button_link['target'] === '_blank') ? 'rel="noopener noreferrer"' : ''; ?>
                >
                  <?php echo esc_html($secondary_button_text); ?>
                </a>
              <?php else : ?>
                <button
                  class="cta-banner__button cta-banner__button--secondary popup-form-open"
                  type="button"
                  aria-haspopup="dialog"
                  aria-controls="popup-form"
                >
                  <?php echo esc_html($secondary_button_text); ?>
                </button>
              <?php endif; ?>
            <?php endif; ?>
          </div>
        <?php endif; ?>
      </div>
    </div>
  </div>
</section>
