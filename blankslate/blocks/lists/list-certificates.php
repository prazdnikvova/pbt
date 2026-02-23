<?php
$title = get_field('title');
$description = get_field('description');
$items = get_field('items');

if (!$title) {
    $title = __('Гарантія нашої якості', 'pbt');
}

if ($items) :
?>
<section class="quality-guarantee" aria-labelledby="quality-guarantee-title">
  <div class="container">
    <header class="quality-guarantee__header">
      <h2 id="quality-guarantee-title" class="quality-guarantee__title">
        <?php echo esc_html($title); ?>
      </h2>

      <?php if ($description) : ?>
          <?php echo $description; ?>
      <?php endif; ?>
    </header>

    <div class="quality-guarantee__list">
      <?php foreach ($items as $item) : ?>
        <?php
          $image = $item['image'] ?? 0;
          $item_title = $item['title'] ?? '';
          $year = $item['year'] ?? '';
          $link = $item['link'] ?? [];

          if (!$image && !$item_title && !$year) {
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
          $link_title = !empty($link['title']) ? $link['title'] : '';
        ?>
        <article class="quality-item">
          <?php if ($link_url) : ?>
            <a
              class="quality-item__link"
              href="<?php echo esc_url($link_url); ?>"
              target="<?php echo esc_attr($link_target); ?>"
              <?php echo $link_target === '_blank' ? 'rel="noopener noreferrer"' : ''; ?>
              aria-label="<?php echo esc_attr($link_title ? $link_title : $item_title); ?>"
            >
              <?php if ($image) : ?>
                <div class="quality-item__image-wrap">
                  <?php
                    echo wp_get_attachment_image(
                        $image,
                        'medium',
                        false,
                        [
                            'class'   => 'quality-item__image',
                            'loading' => 'lazy',
                            'alt'     => esc_attr($image_alt),
                        ]
                    );
                  ?>
                </div>
              <?php endif; ?>

              <?php if ($item_title) : ?>
                <h3 class="quality-item__title">
                  <?php echo esc_html($item_title); ?>
                </h3>
              <?php endif; ?>

              <?php if ($year) : ?>
                <div class="quality-item__year">
                  <?php echo esc_html($year); ?>
                </div>
              <?php endif; ?>
            </a>
          <?php else : ?>
            <div class="quality-item__inner">
              <?php if ($image) : ?>
                <div class="quality-item__image-wrap">
                  <?php
                    echo wp_get_attachment_image(
                        $image,
                        'medium',
                        false,
                        [
                            'class'   => 'quality-item__image',
                            'loading' => 'lazy',
                            'alt'     => esc_attr($image_alt),
                        ]
                    );
                  ?>
                </div>
              <?php endif; ?>

              <?php if ($item_title) : ?>
                <h3 class="quality-item__title">
                  <?php echo esc_html($item_title); ?>
                </h3>
              <?php endif; ?>

              <?php if ($year) : ?>
                <div class="quality-item__year">
                  <?php echo esc_html($year); ?>
                </div>
              <?php endif; ?>
            </div>
          <?php endif; ?>
        </article>
      <?php endforeach; ?>
    </div>
  </div>
</section>
<?php endif; ?>
