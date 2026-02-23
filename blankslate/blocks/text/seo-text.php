<?php
$title = get_field('nazva')   ?? '';
$description = get_field('tekst')   ?? '';
?>

<section class="seo-block" aria-labelledby="seo-title">
  <div class="container">
    <article class="seo-block__inner">
      <?php if ($title) : ?>
        <header class="seo-block__header">
          <h2 id="seo-title" class="seo-block__title">
            <?php echo esc_html($title); ?>
          </h2>
        </header>
      <?php endif; ?>
      <?php if ($description) : ?>
        <div class="seo-block__content text-block">
          <div class="seo-block__text seo-text-container" id="seo-text">
            <?php echo $description; ?>
          </div>
          <button
            class="seo-block__button read-more-btn"
            type="button"
            aria-expanded="false"
            aria-controls="seo-text"
          >
            Читати більше
          </button>
        </div>
      <?php endif; ?>

    </article>
  </div>
</section>
