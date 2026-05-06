<?php
$title = get_field('title')   ?? '';
$description = get_field('description')   ?? '';
?>

<section class="problems">
  <div class="container">
    <div class="problems__header">
      <?php if ($title) : ?>
        <div class="h2">
          <?php echo wp_kses_post( $title ); ?>
        </div>
      <?php endif; ?>
      <?php if ($description) : ?>
          <?php echo wp_kses_post( $description ); ?>
      <?php endif; ?>
    </div>

    <?php if (have_rows('features')) : ?>
      <ul class="problems__features">
        <?php while (have_rows('features')) : the_row(); ?>
          <?php $feature_text = get_sub_field('feature_text'); ?>
          <?php $text_more = get_sub_field('tekst'); ?>

          <?php if ($feature_text) : ?>
            <li class="problems__feature">
              <span class="problems__feature-icon" aria-hidden="true"></span>

              <div class="problems__feature-text">
                <?php echo wp_kses_post( $feature_text ); ?>
              </div>
              <?php if ($text_more): ?>
                <div class="problems__text">
                  <?php echo wp_kses_post( $text_more ); ?>
                </div>
              <?php endif; ?>

            </li>
          <?php endif; ?>
        <?php endwhile; ?>
      </ul>
    <?php endif; ?>

    <?php if (have_rows('stats')) : ?>
      <ul class="problems__stats">
        <?php while (have_rows('stats')) : the_row(); ?>
          <?php
          $stat_value = get_sub_field('stat_value');
          $stat_text = get_sub_field('stat_text');

          if (!$stat_value && !$stat_text) {
              continue;
          }
          ?>
          <li class="problems__stat">
            <?php if ($stat_value) : ?>
              <p class="problems__stat-value"><?php echo esc_html($stat_value); ?></p>
            <?php endif; ?>

            <?php if ($stat_text) : ?>
                <?php echo wp_kses_post( $stat_text ); ?>
            <?php endif; ?>
          </li>
        <?php endwhile; ?>
      </ul>
    <?php endif; ?>
  </div>
</section>
