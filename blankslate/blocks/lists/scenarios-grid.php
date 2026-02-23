<?php
$title = get_field('title')   ?? '';
$description = get_field('description')   ?? '';
?>

<section class="scenarios">
  <div class="container">
    <?php if ($title) : ?>
      <h2><?php echo esc_html($title); ?></h2>
    <?php endif; ?>
    <?php if ($description) : ?>
        <?php echo $description; ?>
    <?php endif; ?>

    <?php if (have_rows('items')) : ?>
      <ul class="scenarios__list">
        <?php while (have_rows('items')) : the_row(); ?>
          <?php
          $image = get_sub_field('image');
          $item_title = get_sub_field('item_title');
          $item_text = get_sub_field('item_text');
          ?>
          <li class="scenarios__item">
            <article class="scenario-card">
              <?php if ($image) : ?>
                <div class="scenario-card__image">
                  <?php echo wp_get_attachment_image($image['ID'], 'full'); ?>
                </div>
              <?php endif; ?>

              <div class="scenario-card__content">
                <?php if ($item_title) : ?>
                  <h5><?php echo esc_html($item_title); ?></h5>
                <?php endif; ?>

                <?php if ($item_text) : ?>
                  <div class="scenario-card__text">
                    <?php echo $item_text; ?>
                  </div>
                <?php endif; ?>
              </div>
            </article>
          </li>
        <?php endwhile; ?>
      </ul>
    <?php endif; ?>
  </div>
</section>
