<?php
$title = get_field('title');
$description = get_field('description');
$items = get_field('items');

if (!$title) {
    $title = __('Наша команда', 'pbt');
}

if ($items) :
?>
<section class="team-section" aria-labelledby="team-section-title">
  <div class="container">
    <header class="team-section__header">
      <h2 id="team-section-title" class="team-section__title">
        <?php echo esc_html($title); ?>
      </h2>

      <?php if ($description) : ?>
        <p class="team-section__description">
          <?php echo esc_html($description); ?>
        </p>
      <?php endif; ?>
    </header>

    <div class="team-section__grid">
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
        <article class="team-card">
          <?php if ($image) : ?>
            <figure class="team-card__media">
              <?php
                echo wp_get_attachment_image(
                    $image,
                    'large',
                    false,
                    [
                        'class'   => 'team-card__image',
                        'loading' => 'lazy',
                        'alt'     => esc_attr($image_alt),
                    ]
                );
              ?>
            </figure>
          <?php endif; ?>

          <div class="team-card__content">
            <?php if ($item_title) : ?>
              <h3 class="team-card__name">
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
