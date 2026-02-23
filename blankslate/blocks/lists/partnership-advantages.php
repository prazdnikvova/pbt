<?php
$title = get_field('title');
$description = get_field('description');
$items = get_field('items');

if (!$title) {
    $title = __('Переваги співпраці з нами', 'pbt');
}

if ($items) :
?>
<section class="partnership-advantages" aria-labelledby="partnership-advantages-title">
  <div class="container">
    <header class="partnership-advantages__header">
      <h2 id="partnership-advantages-title" class="partnership-advantages__title">
        <?php echo esc_html($title); ?>
      </h2>

      <?php if ($description) : ?>
          <?php echo $description; ?>
      <?php endif; ?>
    </header>

    <div class="partnership-advantages__grid">
      <?php foreach ($items as $item) : ?>
        <?php
          $image = $item['image'] ?? 0;
          $item_title = $item['title'] ?? '';
          $item_description = $item['description'] ?? '';

          if (!$image && !$item_title && !$item_description) {
              continue;
          }

          $image_alt = '';

          if ($image) {
              $image_alt = get_post_meta($image, '_wp_attachment_image_alt', true);
          }

          if (!$image_alt && $item_title) {
              $image_alt = $item_title;
          }
        ?>
        <article class="partnership-advantages-card">
          <?php if ($image) : ?>
            <div class="partnership-advantages-card__icon">
              <?php
                echo wp_get_attachment_image(
                    $image,
                    'medium',
                    false,
                    [
                        'class'   => '',
                        'loading' => 'lazy',
                        'alt'     => esc_attr($image_alt),
                    ]
                );
              ?>
            </div>
          <?php endif; ?>

          <div class="partnership-advantages-card__content">
            <?php if ($item_title) : ?>
              <h3 class="partnership-advantages-card__title">
                <?php echo esc_html($item_title); ?>
              </h3>
            <?php endif; ?>

            <?php if ($item_description) : ?>
                <?php echo $item_description; ?>
            <?php endif; ?>
          </div>
        </article>
      <?php endforeach; ?>
    </div>
  </div>
</section>
<?php endif; ?>
