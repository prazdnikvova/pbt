<?php
$section_id = 'pbt-selection-quiz-';

$title = get_field('title')   ?? '';
$description = get_field('description')   ?? '';

$left_title = get_field('left_title')   ?? '';
$left_items = get_field('left_items') ?: [];

$contact_title = get_field('contact_title')   ?? '';
$contact_subtitle = get_field('contact_subtitle')   ?? '';
$contact_phone = get_field('contact_phone')   ?? '';
$contact_email = get_field('contact_email')   ?? '';

$steps = get_field('items') ?: [];
$steps = array_slice($steps, 0, 5);

$form_title = get_field('form_title'   ?? '');
$form_description = get_field('form_description')   ?? '';
$form_shortcode = get_field('form_shortcode')   ?? '';

?>

<section class="pbt-selection-quiz js-pbt-selection-quiz" aria-labelledby="<?php echo esc_attr($section_id); ?>-title">
  <div class="container">
    <?php if ($title || $description) : ?>
      <header class="pbt-selection-quiz__header">
        <?php if ($title) : ?>
          <div class="pbt-selection-quiz__title h2" id="<?php echo esc_attr($section_id); ?>-title">
            <?php echo esc_html($title); ?>
          </div>
        <?php endif; ?>

        <?php if ($description) : ?>
          <div class="pbt-selection-quiz__description">
            <?php echo wp_kses_post($description); ?>
          </div>
        <?php endif; ?>
      </header>
    <?php endif; ?>

    <div class="pbt-selection-quiz__shell">
      <aside class="pbt-selection-quiz__aside" aria-label="<?php esc_attr_e( 'Результат після проходження опитування', 'pbt' ); ?>">
        <?php if ($left_title) : ?>
          <p class="pbt-selection-quiz__aside-title">
            <?php echo esc_html($left_title); ?>
          </p>
        <?php endif; ?>

        <?php if (!empty($left_items)) : ?>
          <ul class="pbt-selection-quiz__benefits">
            <?php foreach ($left_items as $left_item) :
              $benefit_icon = $left_item['image'] ?? null;
              $benefit_title = $left_item['title'] ?? '';
            ?>
              <li class="pbt-selection-quiz__benefit">
                <?php if ($benefit_icon) : ?>
                  <span class="pbt-selection-quiz__benefit-icon" aria-hidden="true">
                    <?php
                    echo wp_get_attachment_image(
                      $benefit_icon,
                      'thumbnail',
                      false,
                      [
                        'loading' => 'lazy',
                        'decoding' => 'async',
                      ]
                    );
                    ?>
                  </span>
                <?php endif; ?>

                <?php if ($benefit_title) : ?>
                  <span class="pbt-selection-quiz__benefit-title">
                    <?php echo esc_html($benefit_title); ?>
                  </span>
                <?php endif; ?>
              </li>
            <?php endforeach; ?>
          </ul>
        <?php endif; ?>

        <?php if ($contact_title || $contact_subtitle || $contact_phone || $contact_email) : ?>
          <div class="pbt-selection-quiz__contact">
            <?php if ($contact_title) : ?>
              <span class="pbt-selection-quiz__contact-title">
                <?php echo esc_html($contact_title); ?>
              </span>
            <?php endif; ?>

            <?php if ($contact_subtitle) : ?>
              <span class="pbt-selection-quiz__contact-subtitle">
                <?php echo esc_html($contact_subtitle); ?>
              </span>
            <?php endif; ?>

            <address class="pbt-selection-quiz__contact-list">
              <?php if ($contact_phone) :
                $phone_href = preg_replace('/[^0-9+]/', '', $contact_phone);
              ?>
                <a class="pbt-selection-quiz__contact-row" href="tel:<?php echo esc_attr($phone_href); ?>">
                  <svg class="pbt-selection-quiz__contact-icon" viewBox="0 0 24 24" aria-hidden="true">
                    <path fill="currentColor" d="M6.62 10.79a15.1 15.1 0 0 0 6.59 6.59l2.2-2.2a1 1 0 0 1 1.01-.24c1.12.37 2.33.57 3.58.57a1 1 0 0 1 1 1V20a1 1 0 0 1-1 1C10.61 21 3 13.39 3 4a1 1 0 0 1 1-1h3.5a1 1 0 0 1 1 1c0 1.25.2 2.46.57 3.58a1 1 0 0 1-.24 1.01l-2.21 2.2Z"/>
                  </svg>
                  <?php echo esc_html($contact_phone); ?>
                </a>
              <?php endif; ?>

              <?php if ($contact_email) : ?>
                <a class="pbt-selection-quiz__contact-row" href="mailto:<?php echo esc_attr($contact_email); ?>">
                  <svg class="pbt-selection-quiz__contact-icon" viewBox="0 0 24 24" aria-hidden="true">
                    <path fill="currentColor" d="M20 4H4a2 2 0 0 0-2 2v12a2 2 0 0 0 2 2h16a2 2 0 0 0 2-2V6a2 2 0 0 0-2-2Zm0 4-8 5-8-5V6l8 5 8-5v2Z"/>
                  </svg>
                  <?php echo esc_html($contact_email); ?>
                </a>
              <?php endif; ?>
            </address>
          </div>
        <?php endif; ?>
      </aside>

      <div class="pbt-selection-quiz__main">
        <div class="pbt-selection-quiz__progress" aria-live="polite">
          <span class="pbt-selection-quiz__progress-fill js-pbt-quiz-progress-fill" aria-hidden="true"></span>
          <span class="pbt-selection-quiz__progress-text js-pbt-quiz-progress-text">
            <?php echo esc_html( sprintf( /* translators: %d — кількість питань */ __( 'Лишилось %d питань', 'pbt' ), count( $steps ) ) ); ?>
          </span>
        </div>

        <div class="pbt-selection-quiz__steps">
          <?php foreach ($steps as $step_index => $step) :
            $step_number = $step_index + 1;
            $step_title = $step['title'] ?? '';
            $step_options = $step['items'] ?? [];

            if (!$step_title || empty($step_options)) {
              continue;
            }
          ?>
            <fieldset
              class="pbt-selection-quiz__step js-pbt-quiz-step"
              data-question="<?php echo esc_attr($step_title); ?>"
              <?php echo $step_index === 0 ? '' : 'hidden'; ?>
            >
              <legend class="pbt-selection-quiz__question">
                <?php echo esc_html($step_title); ?>
              </legend>

              <ul class="pbt-selection-quiz__options">
                <?php foreach ($step_options as $option_index => $option) :
                  $option_image = $option['image'] ?? null;
                  $option_text = $option['text'] ?? '';
                  $option_id = $option['id'] ?? sanitize_title($option_text);

                  if (!$option_text) {
                    continue;
                  }

                  $input_id = $section_id . '-step-' . $step_number . '-option-' . ($option_index + 1);
                  $input_name = $section_id . '_step_' . $step_number;
                ?>
                  <li class="pbt-selection-quiz__option">
                    <label class="pbt-quiz-option" for="<?php echo esc_attr($input_id); ?>">
                      <input
                        class="pbt-quiz-option__input"
                        id="<?php echo esc_attr($input_id); ?>"
                        type="radio"
                        name="<?php echo esc_attr($input_name); ?>"
                        value="<?php echo esc_attr($option_id); ?>"
                        data-option-id="<?php echo esc_attr($option_id); ?>"
                        data-option-text="<?php echo esc_attr($option_text); ?>"
                      >

                      <span class="pbt-quiz-option__body">
                        <span class="pbt-quiz-option__media">
                          <?php if ($option_image) : ?>
                            <?php
                            echo wp_get_attachment_image(
                              $option_image,
                              'medium_large',
                              false,
                              [
                                'class' => 'pbt-quiz-option__image',
                                'loading' => 'lazy',
                                'decoding' => 'async',
                                'alt' => esc_attr($option_text),
                              ]
                            );
                            ?>
                          <?php endif; ?>

                          <span class="pbt-quiz-option__marker" aria-hidden="true"></span>
                        </span>

                        <span class="pbt-quiz-option__title">
                          <?php echo esc_html($option_text); ?>
                        </span>
                      </span>
                    </label>
                  </li>
                <?php endforeach; ?>
              </ul>
            </fieldset>
          <?php endforeach; ?>
        </div>

        <div class="pbt-selection-quiz__form js-pbt-quiz-form pbt-form" hidden>
          <?php if ($form_title) : ?>
            <h3 class="pbt-selection-quiz__form-title h3">
              <?php echo esc_html($form_title); ?>
            </h3>
          <?php endif; ?>

          <?php if ($form_description) : ?>
            <div class="pbt-selection-quiz__form-text text-block">
              <?php echo wp_kses_post($form_description); ?>
            </div>
          <?php endif; ?>

          <?php if ($form_shortcode) : ?>
            <?php echo do_shortcode($form_shortcode); ?>
          <?php endif; ?>
        </div>

        <footer class="pbt-selection-quiz__footer js-pbt-quiz-footer">
          <p class="pbt-selection-quiz__hint">
            <?php esc_html_e( 'Оберіть один варіант відповіді', 'pbt' ); ?><br>            і <strong>натисніть кнопку “Далі”</strong>
          </p>

          <button class="pbt-selection-quiz__button js-pbt-quiz-next" type="button" disabled>
            <span class="js-pbt-quiz-next-text"><?php esc_html_e( 'Далі', 'pbt' ); ?></span>
            <svg class="pbt-selection-quiz__button-icon" viewBox="0 0 24 24" aria-hidden="true">
              <path fill="currentColor" d="M13.3 5.3a1 1 0 0 1 1.4 0l6 6a1 1 0 0 1 0 1.4l-6 6a1 1 0 1 1-1.4-1.4l4.29-4.3H4a1 1 0 1 1 0-2h13.59L13.3 6.7a1 1 0 0 1 0-1.4Z"/>
            </svg>
          </button>
        </footer>
      </div>
    </div>
  </div>
</section>
