<?php $spacer   = get_field('spacer') ?: ''; ?>
<?php if ($spacer): ?>
  <div class="margin-<?php echo wp_kses_post($spacer); ?>"></div>
<?php endif; ?>
