<section class="faq_section" dir="rtl" lang="he">
  <div class="faq_inner">
    <?php $name   = get_field('name') ?: ''; ?>
    <?php if ($name): ?>
      <h2 class="faq_title"><?php echo wp_kses_post($name); ?></h2>
    <?php endif; ?>
    <div class="faq_list" data-faq>
      <?php
      $tabs = get_field('tabs');
      if (is_array($tabs) && !empty($tabs)) :
        $i=0;
        foreach ($tabs as $tab) :
            $text = $tab['text'] ?? '';
            $name = $tab['name'] ?? '';
            $i++;
          ?>
          <div class="faq_item <?php if ($i == 1) { echo "is-open"; } ?>">
            <button class="faq_q" type="button" aria-expanded="false">
              <span class="faq_qtext"><?php echo wp_kses_post($name); ?></span>
              <span class="faq_icon" aria-hidden="true"></span>
            </button>
            <div class="faq_a" role="region">
              <?php echo wp_kses_post($text); ?>
            </div>
          </div>
        <?php endforeach; ?>
      <?php endif; ?>
    </div>
  </div>
</section>
