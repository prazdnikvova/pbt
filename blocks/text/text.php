<?php
$title = get_field('title')   ?? '';
$description = get_field('description')   ?? '';
?>

<section class="block-text" aria-labelledby="text">
  <div class="container">
    <article>
      <?php if ($title) : ?>
          <?php echo wp_kses_post( $title ); ?>
      <?php endif; ?>
      <?php if ($description) : ?>
        <div class="text-block">
            <?php echo wp_kses_post( $description ); ?>
        </div>
      <?php endif; ?>
    </article>
  </div>
</section>
