<?php
// Питання/відповіді — єдине джерело і для розмітки акордеона, і для FAQPage-schema
// нижче (раніше текст дублювався вручну і встигав розійтись).
$faq_items = array(
	array(
		'q' => __( 'Чи можна підключити вже встановлену систему дозування до платформи?', 'pbt' ),
		'a' => __( 'Так. Платформа підтримує інтеграцію з більшістю існуючих систем через IoT-модуль або API. У більшості випадків заміна обладнання не потрібна.', 'pbt' ),
	),
	array(
		'q' => __( 'Скільки часу займає підключення?', 'pbt' ),
		'a' => __( 'Залежно від конфігурації об’єкта, базове підключення може займати від кількох годин до кількох днів.', 'pbt' ),
	),
	array(
		'q' => __( 'Чи можна керувати системою дозування віддалено?', 'pbt' ),
		'a' => __( 'Так, наші розумні дозатори оснащені WiFi/GSM-модулями та інтегровані з IoT-платформою. Ви можете в режимі реального часу відстежувати облік витрат засобів для прання в пральні, змінювати програми прання віддалено та отримувати сповіщення про порожні каністри прямо на смартфон.', 'pbt' ),
	),
	array(
		'q' => __( 'Що таке система дозування і для чого вона використовується?', 'pbt' ),
		'a' => __( 'Це система, яка автоматично подає потрібну кількість мийного або хімічного засобу для стабільної якості процесу та економії ресурсу.', 'pbt' ),
	),
	array(
		'q' => __( 'Які типи систем дозування існують?', 'pbt' ),
		'a' => __( 'Є локальні, централізовані, багатоканальні та промислові системи — вибір залежить від масштабу об’єкта та задачі.', 'pbt' ),
	),
	array(
		'q' => __( 'Яке обслуговування потрібне для системи дозування?', 'pbt' ),
		'a' => __( 'Рекомендовані регулярна перевірка магістралей, калібрування, очищення вузлів та контроль залишку засобів.', 'pbt' ),
	),
	array(
		'q' => __( 'Який термін служби системи дозування?', 'pbt' ),
		'a' => __( 'За коректної експлуатації та сервісного обслуговування система може працювати багато років без втрати точності.', 'pbt' ),
	),
	array(
		'q' => __( 'Як система дозування допомагає економити на професійному пранні?', 'pbt' ),
		'a' => __( 'Автоматизація зменшує «людський фактор» та перевитрати засобів для прання. Системи дозують рідкі засоби з високою точністю. Це дозволяє зменшити витрати та знизити навантаження на персонал.', 'pbt' ),
	),
	array(
		'q' => __( 'У чому перевага перистальтичних насосів у ваших системах?', 'pbt' ),
		'a' => __( 'Ми використовуємо високопродуктивні перистальтичні дозуючі насоси (до 600 мл/хв), оскільки вони ідеально підходять для в’язких та агресивних рідин. Засоби для прання контактують лише з трубкою, що робить насос надійним, легким у заміні та стійким до лугів, кислот і гіпохлориту натрію.', 'pbt' ),
	),
	array(
		'q' => __( 'Для яких типів пральних машин підходить наше обладнання?', 'pbt' ),
		'a' => __( 'Наше обладнання універсальне та інтегрується з професійними пральними машинами будь-яких типів і торговельних марок. Вибір систем залежить від кількості пральних машин на об’єкті. Mini Multi System (MMS) розроблена для невеликих пралень (1–2 машини), Multi System (MS) — для комерційних об’єктів середнього розміру, а пневматична система CTDS — для індустріальних тунельних машин та завантажень від 50 кг.', 'pbt' ),
	),
	array(
		'q' => __( 'Як захистити систему від кристалізації хімії в трубках?', 'pbt' ),
		'a' => __( 'У системах, які постачає компанія PBT, реалізовано технології Air Flush (продувка повітрям) та Water Flush (промивання водою). Після кожного циклу магістралі очищуються, що запобігає змішуванню реагентів та кристалізації агресивних пральних засобів, значно подовжуючи термін служби всієї станції.', 'pbt' ),
	),
);
?>
<section class="faq-section">
  <div class="container">
    <div class="faq-section__inner">
      <div class="faq-section__info">
        <div class="faq-section__title">
          <?php echo wp_kses( __( 'Часті питання про<br>системи дозування', 'pbt' ), array( 'br' => array() ) ); ?>
        </div>

        <p class="faq-section__text">
         <?php esc_html_e( 'Тут зібрані відповіді на найпоширеніші запитання про роботу платформи CM2W, її можливості, доступи та технічну підтримку.', 'pbt' ); ?>
        </p>

        <div class="faq-contact">
          <div class="faq-contact__title">
            <?php esc_html_e( 'Залишились питання або маєте пропозиції?', 'pbt' ); ?>
          </div>

          <div class="faq-contact__card">
            <p class="faq-contact__label"><?php esc_html_e( 'Зв’яжіться з нашою підтримкою:', 'pbt' ); ?></p>

            <div class="faq-contact__phones">
              <div class="faq-phone">
                <div class="faq-phone__icon">
                  <img src="<?php echo esc_url( home_url( '/wp-content/uploads/2026/03/icon-v.png' ) ); ?>" alt="" aria-hidden="true" loading="lazy">
                </div>
                <a href="tel:+380504110404" class="faq-phone__link">+38 (050) 411-0404</a>
              </div>
            </div>

            <div class="faq-contact__bottom">
              <a href="mailto:info@pbt.com.ua" class="faq-contact__mail">
                <img src="<?php echo esc_url( home_url( '/wp-content/uploads/2026/03/ic_round-mail.png' ) ); ?>" alt="" aria-hidden="true" loading="lazy">
                <span>info@pbt.com.ua</span>
              </a>

              <div class="faq-contact__socials">
                <a href="#" aria-label="Telegram">
                  <img src="<?php echo esc_url( home_url( '/wp-content/uploads/2026/03/ic_baseline-telegram.png' ) ); ?>" alt="" aria-hidden="true" loading="lazy">
                </a>
              </div>
            </div>
          </div>

          <div class="faq-contact__footer">
            <p class="faq-contact__note">
              <?php esc_html_e( 'Або заповніть форму, надішліть запит і наші менеджери зв’яжуться з Bами', 'pbt' ); ?>
            </p>

            <a href="#" class="faq-contact__btn popup-form-open"><?php esc_html_e( 'Надіслати запит', 'pbt' ); ?></a>
          </div>
        </div>
      </div>

      <div class="faq-accordion">
        <?php foreach ( $faq_items as $i => $item ) :
          $n    = $i + 1;
          $num  = sprintf( '%02d', $n );
          $open = ( 0 === $i );
        ?>
        <div class="faq-item<?php echo $open ? ' is-open' : ''; ?>">
          <button
            class="faq-item__head"
            type="button"
            aria-expanded="<?php echo $open ? 'true' : 'false'; ?>"
            aria-controls="faq-body-<?php echo esc_attr( $num ); ?>"
            id="faq-head-<?php echo esc_attr( $num ); ?>"
          >
            <span class="faq-item__number"><?php echo esc_html( $num ); ?></span>
            <span class="faq-item__question"><?php echo esc_html( $item['q'] ); ?></span>
            <span class="faq-item__icon"><?php echo $open ? '×' : '+'; ?></span>
          </button>

          <div
            class="faq-item__body"
            id="faq-body-<?php echo esc_attr( $num ); ?>"
            role="region"
            aria-labelledby="faq-head-<?php echo esc_attr( $num ); ?>"
            style="display: <?php echo $open ? 'block' : 'none'; ?>;"
          >
            <p><?php echo esc_html( $item['a'] ); ?></p>
          </div>
        </div>
        <?php endforeach; ?>
      </div>

    </div>
  </div>
</section>

<?php
$faq_schema = array(
	'@context'   => 'https://schema.org',
	'@type'      => 'FAQPage',
	'mainEntity' => array_map(
		static function ( $item ) {
			return array(
				'@type'          => 'Question',
				'name'           => $item['q'],
				'acceptedAnswer' => array(
					'@type' => 'Answer',
					'text'  => $item['a'],
				),
			);
		},
		$faq_items
	),
);
?>
<script type="application/ld+json">
<?php echo wp_json_encode( $faq_schema, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES ); ?>
</script>
