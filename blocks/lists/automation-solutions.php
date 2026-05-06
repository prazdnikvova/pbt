<?php
$title = get_field('title');
$items = get_field('items');
$section_id = !empty($block['anchor']) ? $block['anchor'] : 'automation-solutions-' . $block['id'];

if (!$title) {
    $title = __('Рішення для автоматизації промислового прання', 'pbt');
}

if (!$items || !is_array($items)) {
    return;
}
?>
<section class="automation-solutions" aria-labelledby="<?php echo esc_attr($section_id); ?>-title">
  <div class="container">
    <header class="automation-solutions__header">
      <h2 id="<?php echo esc_attr($section_id); ?>-title" class="automation-solutions__title h4">
        <?php echo esc_html($title); ?>
      </h2>
    </header>

    <div class="automation-solutions__grid">
      <?php foreach ($items as $item) : ?>
        <?php
        $image = $item['image'] ?? 0;
        $item_title = trim((string) ($item['title'] ?? ''));
        $link = $item['link'] ?? [];
        $link_url = !empty($link['url']) ? $link['url'] : '';
        $link_target = !empty($link['target']) ? $link['target'] : '_self';
        $image_alt = '';

        if (!$image && !$item_title) {
            continue;
        }

        if ($image) {
            $image_alt = get_post_meta($image, '_wp_attachment_image_alt', true);
        }

        if (!$image_alt && $item_title) {
            $image_alt = $item_title;
        }

        $card_tag = $link_url ? 'a' : 'div';
        ?>
        <<?php echo tag_escape( $card_tag ); ?>
          class="automation-solution-card<?php echo $link_url ? ' automation-solution-card--link' : ''; ?>"
          <?php if ($link_url) : ?>
            href="<?php echo esc_url($link_url); ?>"
            target="<?php echo esc_attr($link_target); ?>"
            <?php echo ($link_target === '_blank') ? 'rel="noopener noreferrer"' : ''; ?>
          <?php endif; ?>
        >
          <div class="automation-solution-card__icon"<?php echo !$image ? ' aria-hidden="true"' : ''; ?>>
            <?php if ($image) : ?>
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
            <?php endif; ?>
          </div>

          <div class="automation-solution-card__content">
            <?php if ($item_title) : ?>
              <h6 class="automation-solution-card__title">
                <?php echo esc_html($item_title); ?>
              </h6>
            <?php endif; ?>
          </div>
        </<?php echo tag_escape( $card_tag ); ?>>
      <?php endforeach; ?>
    </div>
  </div>
</section>
