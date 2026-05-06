<?php
$title = get_field('title');
$subtitle = get_field('subtitle');
$description = get_field('description');
$image = get_field('image');
$badge_text = get_field('badge_text');
$badge_icon = get_field('badge_icon');
$button = get_field('button');

if (!$title && !$subtitle && !$description && !$image) {
    return;
}

$image_alt = '';
$badge_icon_alt = '';

if ($image) {
    $image_alt = get_post_meta($image, '_wp_attachment_image_alt', true);
}

if ($badge_icon) {
    $badge_icon_alt = get_post_meta($badge_icon, '_wp_attachment_image_alt', true);
}

if (!$image_alt && $title) {
    $image_alt = $title;
}

if (!$badge_icon_alt) {
    $badge_icon_alt = '';
}
?>
<section class="featured-solution-hero" aria-labelledby="featured-solution-hero-title">
  <div class="featured-solution-hero__inner">
    <?php if ($image) : ?>
      <div class="featured-solution-hero__background">
        <?php
          echo wp_get_attachment_image(
              $image,
              'full',
              false,
              [
                  'class'   => 'featured-solution-hero__background-image',
                  'loading' => 'lazy',
                  'alt'     => esc_attr($image_alt),
              ]
          );
        ?>
      </div>
    <?php endif; ?>
    <div class="container">
      <div class="featured-solution-hero__card">
        <?php if ($badge_text || $badge_icon) : ?>
          <div class="featured-solution-hero__badge">
            <?php if ($badge_icon) : ?>
              <?php
                echo wp_get_attachment_image(
                    $badge_icon,
                    'medium',
                    false,
                    [
                        'class'   => 'featured-solution-hero__badge-icon',
                        'loading' => 'lazy',
                        'alt'     => esc_attr($badge_icon_alt),
                    ]
                );
              ?>
            <?php endif; ?>

            <?php if ($badge_text) : ?>
              <span class="featured-solution-hero__badge-text">
                <?php echo esc_html($badge_text); ?>
              </span>
            <?php endif; ?>
          </div>
        <?php endif; ?>

        <?php if ($title) : ?>
          <div id="featured-solution-hero-title" class="h2 featured-solution-hero__title">
            <?php echo esc_html($title); ?>
          </div>
        <?php endif; ?>

        <?php if ($subtitle) : ?>
          <p class="featured-solution-hero__subtitle">
            <?php echo esc_html($subtitle); ?>
          </p>
        <?php endif; ?>

        <?php if ($description) : ?>
          <div class="featured-solution-hero__description">
            <?php echo wp_kses_post( $description ); ?>
          </div>
        <?php endif; ?>

        <?php if (!empty($button['url']) && !empty($button['title'])) : ?>
          <a
            class="featured-solution-hero__button"
            href="<?php echo esc_url($button['url']); ?>"
            target="<?php echo esc_attr(!empty($button['target']) ? $button['target'] : '_self'); ?>"
            <?php echo (!empty($button['target']) && $button['target'] === '_blank') ? 'rel="noopener noreferrer"' : ''; ?>
          >
            <?php echo esc_html($button['title']); ?>
          </a>
        <?php endif; ?>
      </div>
    </div>
  </div>
</section>
