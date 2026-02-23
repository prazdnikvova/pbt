<?php
$title = get_field('title');
$items = get_field('items');

if (!$title) {
    $title = __('Сфера використання', 'pbt');
}

if ($items) :
?>
<section class="usage-spheres" aria-labelledby="usage-spheres-title">
  <div class="container">
    <header class="usage-spheres__header">
      <h2 id="usage-spheres-title" class="usage-spheres__title">
        <?php echo esc_html($title); ?>
      </h2>
    </header>

    <div class="usage-spheres__grid">
      <?php foreach ($items as $item) : ?>
        <?php
          $image = $item['image'] ?? 0;
          $item_title = $item['title'] ?? '';
          $link = $item['link'] ?? [];

          if (!$image && !$item_title && empty($link['url'])) {
              continue;
          }

          $image_alt = '';

          if ($image) {
              $image_alt = get_post_meta($image, '_wp_attachment_image_alt', true);
          }

          if (!$image_alt && $item_title) {
              $image_alt = $item_title;
          }

          $link_url = !empty($link['url']) ? $link['url'] : '';
          $link_target = !empty($link['target']) ? $link['target'] : '_self';
          $link_title = !empty($link['title']) ? $link['title'] : __('Деталі', 'pbt');
        ?>
        <article class="usage-sphere-card">
          <?php if ($image) : ?>
            <div class="usage-sphere-card__icon">
              <?php
                echo wp_get_attachment_image(
                    $image,
                    'medium',
                    false,
                    [
                        'loading' => 'lazy',
                        'alt'     => esc_attr($image_alt),
                    ]
                );
              ?>
            </div>
          <?php endif; ?>

          <div class="usage-sphere-card__content">
            <?php if ($item_title) : ?>
              <h3 class="usage-sphere-card__title">
                <?php echo esc_html($item_title); ?>
              </h3>
            <?php endif; ?>

            <?php if ($link_url) : ?>
              <a
                class="usage-sphere-card__button"
                href="<?php echo esc_url($link_url); ?>"
                target="<?php echo esc_attr($link_target); ?>"
                <?php echo ($link_target === '_blank') ? 'rel="noopener noreferrer"' : ''; ?>
              >
                <?php echo esc_html($link_title); ?>
              </a>
            <?php endif; ?>
          </div>
        </article>
      <?php endforeach; ?>
    </div>
  </div>
</section>
<?php endif; ?>
