<?php
$title = get_field('title')   ?? '';
$description = get_field('description')   ?? '';
?>

<section class="addons">
  <div class="container">
    <div class="addons__inner">
      <div class="addons__intro">
        <?php if ($title) : ?>
          <h2><?php echo esc_html($title); ?></h2>
        <?php endif; ?>

        <?php if ($description) : ?>
            <?php echo $description; ?>
        <?php endif; ?>
      </div>

      <?php if (have_rows('items')) : ?>
        <ul class="addons__list">
          <?php while (have_rows('items')) : the_row(); ?>
            <?php
            $image = get_sub_field('image');
            $item_title = get_sub_field('item_title');
            $item_text = get_sub_field('item_text');
            $item_link = get_sub_field('item_link');
            ?>
            <li class="addons__item">
              <article class="addons-card">
                <?php if ($image) : ?>
                  <div class="addons-card__image">
                    <?php echo wp_get_attachment_image($image['ID'], 'full'); ?>
                  </div>
                <?php endif; ?>

                <div class="addons-card__content">
                  <?php if ($item_title) : ?>
                    <h3 class="addons-card__title">
                      <?php echo esc_html($item_title); ?>
                    </h3>
                  <?php endif; ?>

                  <?php if ($item_text) : ?>
                      <?php echo $item_text; ?>
                  <?php endif; ?>

                  <?php if ($item_link) : ?>
                    <a
                      class="addons-card__link"
                      href="<?php echo esc_url($item_link['url']); ?>"
                      <?php if (!empty($item_link['target'])) : ?>target="<?php echo esc_attr($item_link['target']); ?>"<?php endif; ?>
                    >
                      <?php echo esc_html($item_link['title']); ?>
                    </a>
                  <?php endif; ?>
                </div>
              </article>
            </li>
          <?php endwhile; ?>
        </ul>
      <?php endif; ?>
    </div>
  </div>
</section>
