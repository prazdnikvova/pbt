<?php
$title = get_field('title')   ?? '';
$description = get_field('description')   ?? '';
$step_label = get_field('step_label')   ?? '';
?>

<section class="integration">
  <div class="container">
    <div class="integration__header">
      <?php if ($title) : ?>
        <h2><?php echo esc_html($title); ?></h2>
      <?php endif; ?>

      <?php if ($description) : ?>
          <?php echo $description; ?>
      <?php endif; ?>
    </div>

    <?php if (have_rows('items')) : ?>
      <ol class="integration__list">
        <?php while (have_rows('items')) : the_row(); ?>
          <?php
          $item_title = get_sub_field('item_title');
          $step_number = str_pad(get_row_index(), 2, '0', STR_PAD_LEFT);
          ?>
          <li class="integration__item">
            <article class="integration-card">
              <p class="integration-card__step" aria-label="<?php echo esc_attr($step_label . ' ' . $step_number); ?>">
                <span class="integration-card__step-label"><?php echo esc_html($step_label); ?></span>
                <span class="integration-card__step-number"><?php echo esc_html($step_number); ?></span>
              </p>

              <?php if ($item_title) : ?>
                <h4><?php echo esc_html($item_title); ?></h4>
              <?php endif; ?>
            </article>
          </li>
        <?php endwhile; ?>
      </ol>
    <?php endif; ?>
  </div>
</section>
