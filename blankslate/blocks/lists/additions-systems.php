<?php
$title = get_field('title');
$items = get_field('items');

if (!$title) {
    $title = __('Доукомплектуйте свої системи', 'pbt');
}

if ($items) :
?>
<section class="system-addons" aria-labelledby="system-addons-title">
  <div class="container">
    <header class="system-addons__header">
      <h2 id="system-addons-title" class="system-addons__title">
        <?php echo esc_html($title); ?>
      </h2>
    </header>

    <div class="system-addons__grid">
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
          $link_title = !empty($link['title']) ? $link['title'] : __('Дивитись деталі', 'pbt');
        ?>
        <article class="system-addon-card">
          <?php if ($image) : ?>
            <div class="system-addon-card__media">
              <?php
                echo wp_get_attachment_image(
                    $image,
                    'large',
                    false,
                    [
                        'class'   => 'system-addon-card__image',
                        'loading' => 'lazy',
                        'alt'     => esc_attr($image_alt),
                    ]
                );
              ?>
            </div>
          <?php endif; ?>

          <div class="system-addon-card__content">
            <?php if ($item_title) : ?>
              <h3 class="system-addon-card__title">
                <?php echo esc_html($item_title); ?>
              </h3>
            <?php endif; ?>

            <?php if ($link_url) : ?>
              <a
                class="system-addon-card__button"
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
