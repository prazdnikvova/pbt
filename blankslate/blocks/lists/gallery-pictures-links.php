<?php
$partners_title = get_field('title');
$partners_items = get_field('items');

if (!$partners_title) {
    $partners_title = __('Наші партнери', 'pbt');
}

if ($partners_items) :
?>
<section class="partners-section" aria-labelledby="partners-title">
  <div class="container">
    <header class="partners-section__header">
      <h2 id="partners-title" class="partners-section__title">
        <?php echo esc_html($partners_title); ?>
      </h2>
    </header>

    <div class="partners-section__grid">
      <?php foreach ($partners_items as $partner_item) : ?>
        <?php
          $logo_id = $partner_item['image'] ?? 0;
          $partner_link = $partner_item['link'] ?? [];

          if (!$logo_id) {
              continue;
          }

          $logo_alt = get_post_meta($logo_id, '_wp_attachment_image_alt', true);
          $link_url = !empty($partner_link['url']) ? $partner_link['url'] : '';
          $link_target = !empty($partner_link['target']) ? $partner_link['target'] : '_self';
          $link_title = !empty($partner_link['title']) ? $partner_link['title'] : '';

          if (!$logo_alt) {
              $logo_alt = $link_title ? $link_title : $partners_title;
          }
        ?>
        <article class="partner-card">
          <?php if ($link_url) : ?>
            <a
              class="partner-card__link"
              href="<?php echo esc_url($link_url); ?>"
              target="<?php echo esc_attr($link_target); ?>"
              <?php echo $link_target === '_blank' ? 'rel="noopener noreferrer"' : ''; ?>
              aria-label="<?php echo esc_attr($link_title ? $link_title : $logo_alt); ?>"
            >
              <?php
                echo wp_get_attachment_image(
                    $logo_id,
                    'medium',
                    false,
                    [
                        'class'   => 'partner-card__image',
                        'loading' => 'lazy',
                        'alt'     => esc_attr($logo_alt),
                    ]
                );
              ?>
            </a>
          <?php else : ?>
            <div class="partner-card__inner">
              <?php
                echo wp_get_attachment_image(
                    $logo_id,
                    'medium',
                    false,
                    [
                        'class'   => 'partner-card__image',
                        'loading' => 'lazy',
                        'alt'     => esc_attr($logo_alt),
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
<?php endif; ?>
