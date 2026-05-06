<?php
$title = trim((string) (get_field('title') ?? ''));
$description = get_field('description') ?? '';
$items = get_field('items');
$step_label = trim((string) (get_field('step_label') ?? __('Крок', 'pbt')));
$section_id = !empty($block['anchor']) ? $block['anchor'] : 'how-we-work-' . $block['id'];

if (!$items || !is_array($items)) {
    return;
}
?>

<section class="how-we-work" aria-labelledby="<?php echo esc_attr($section_id); ?>-title">
  <div class="container">
    <div class="how-we-work__grid">
      <header class="how-we-work__intro">
        <?php if ($title) : ?>
          <h2 id="<?php echo esc_attr($section_id); ?>-title" class="how-we-work__title">
            <?php echo esc_html($title); ?>
          </h2>
        <?php endif; ?>

        <?php if ($description) : ?>
          <div class="how-we-work__description">
            <?php echo wp_kses_post( $description ); ?>
          </div>
        <?php endif; ?>
      </header>

      <?php foreach ($items as $index => $item) : ?>
        <?php
        $card_index = $index + 1;
        $item_title = trim((string) ($item['title'] ?? $item['item_title'] ?? ''));
        $item_text = $item['text'] ?? $item['item_text'] ?? '';
        $image = $item['image'] ?? 0;
        $image_id = is_array($image) ? (int) ($image['ID'] ?? 0) : (int) $image;
        $badge = trim((string) ($item['step'] ?? ''));
        $image_alt = '';

        if (!$item_title && !$item_text && !$image_id) {
            continue;
        }

        if (!$badge) {
            $badge = sprintf('%s %d', $step_label, $card_index);
        }

        if ($image_id) {
            $image_alt = get_post_meta($image_id, '_wp_attachment_image_alt', true);
        }

        if (!$image_alt && $item_title) {
            $image_alt = $item_title;
        }
        ?>
        <article class="how-we-work-card how-we-work-card--<?php echo esc_attr($card_index); ?>">
          <div class="how-we-work-card__content">
            <?php if ($item_title) : ?>
              <h3 class="how-we-work-card__title"><?php echo esc_html($item_title); ?></h3>
            <?php endif; ?>

            <?php if ($item_text) : ?>
              <div class="how-we-work-card__text">
                <?php echo wp_kses_post($item_text); ?>
              </div>
            <?php endif; ?>

            <?php if ($badge) : ?>
              <p class="how-we-work-card__badge"><?php echo esc_html($badge); ?></p>
            <?php endif; ?>
          </div>

          <?php if ($image_id) : ?>
            <div class="how-we-work-card__media">
              <div class="how-we-work-card__shape" aria-hidden="true"></div>
              <?php
              echo wp_get_attachment_image(
                  $image_id,
                  'large',
                  false,
                  [
                      'class'   => 'how-we-work-card__image',
                      'loading' => 'lazy',
                      'alt'     => esc_attr($image_alt),
                  ]
              );
              ?>
            </div>
          <?php endif; ?>
        </article>
      <?php endforeach; ?>
    </div>
  </div>
</section>