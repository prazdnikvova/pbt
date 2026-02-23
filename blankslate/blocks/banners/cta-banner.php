<?php
$title = get_field('title')   ?? '';
$description = get_field('description')   ?? '';
$tekst_knopky = get_field('tekst_knopky')   ?? '';
?>

<section class="cta-banner" aria-labelledby="cta-banner-title">
  <div class="container">
    <div class="cta-banner__inner">
      <div class="cta-banner__content">
        <?php if ($title) : ?>
          <h2 class="cta-banner__title">
            <?php echo esc_html($title); ?>
          </h2>
        <?php endif; ?>
        <?php if ($description) : ?>
          <div class="cta-banner__text">
              <?php echo $description; ?>
          </div>
        <?php endif; ?>
        <?php if ($description) : ?>
          <button   class="cta-banner__button popup-form-open" type="button" aria-haspopup="dialog" aria-controls="popup-form">
            <?php echo  esc_html($tekst_knopky); ?>
          </button>
        <?php endif; ?>
      </div>
    </div>
  </div>
</section>
