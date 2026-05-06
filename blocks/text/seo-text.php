<?php
$title = get_field('nazva')   ?? '';
$description = get_field('tekst')   ?? '';
// Унікальні id на випадок кількох блоків seo-text на одній сторінці
$uid = isset($block['id']) ? $block['id'] : uniqid('seo');
$text_id = 'seo-text-' . $uid;
$title_id = 'seo-title-' . $uid;
?>

<section class="seo-block"<?php if ($title) : ?> aria-labelledby="<?php echo esc_attr($title_id); ?>"<?php endif; ?>>
  <div class="container">
    <article class="seo-block__inner">
      <?php if ($title) : ?>
        <header class="seo-block__header">
          <h2 id="<?php echo esc_attr($title_id); ?>" class="seo-block__title">
            <?php echo esc_html($title); ?>
          </h2>
        </header>
      <?php endif; ?>
      <?php if ($description) : ?>
        <div class="seo-block__content text-block">
          <div class="seo-block__text seo-text-container" id="<?php echo esc_attr($text_id); ?>">
            <?php echo wp_kses_post( $description ); ?>
          </div>
          <button
            class="seo-block__button read-more-btn"
            type="button"
            aria-expanded="false"
            aria-controls="<?php echo esc_attr($text_id); ?>"
          >
            <?php esc_html_e( 'Читати більше', 'pbt' ); ?>          </button>
        </div>
      <?php endif; ?>

    </article>
  </div>
</section>
