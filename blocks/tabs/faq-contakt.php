<?php
/**
 * Блок «FAQ and Contakt». Увесь контент редагується з адмінки (поля блока —
 * blocks/fields/faq-contakt-fields.php); порожні поля відкочуються до
 * дефолтів нижче, тож блок без даних рендериться як раніше.
 * Питання/відповіді — єдине джерело і для акордеона, і для FAQPage-schema.
 */

$faq_defaults = array(
	array(
		'question' => __( 'Чи можна підключити вже встановлену систему дозування до платформи?', 'pbt' ),
		'answer'   => __( 'Так. Платформа підтримує інтеграцію з більшістю існуючих систем через IoT-модуль або API. У більшості випадків заміна обладнання не потрібна.', 'pbt' ),
	),
	array(
		'question' => __( 'Скільки часу займає підключення?', 'pbt' ),
		'answer'   => __( 'Залежно від конфігурації об’єкта, базове підключення може займати від кількох годин до кількох днів.', 'pbt' ),
	),
	array(
		'question' => __( 'Чи можна керувати системою дозування віддалено?', 'pbt' ),
		'answer'   => __( 'Так, наші розумні дозатори оснащені WiFi/GSM-модулями та інтегровані з IoT-платформою. Ви можете в режимі реального часу відстежувати облік витрат засобів для прання в пральні, змінювати програми прання віддалено та отримувати сповіщення про порожні каністри прямо на смартфон.', 'pbt' ),
	),
	array(
		'question' => __( 'Що таке система дозування і для чого вона використовується?', 'pbt' ),
		'answer'   => __( 'Це система, яка автоматично подає потрібну кількість мийного або хімічного засобу для стабільної якості процесу та економії ресурсу.', 'pbt' ),
	),
	array(
		'question' => __( 'Які типи систем дозування існують?', 'pbt' ),
		'answer'   => __( 'Є локальні, централізовані, багатоканальні та промислові системи — вибір залежить від масштабу об’єкта та задачі.', 'pbt' ),
	),
	array(
		'question' => __( 'Яке обслуговування потрібне для системи дозування?', 'pbt' ),
		'answer'   => __( 'Рекомендовані регулярна перевірка магістралей, калібрування, очищення вузлів та контроль залишку засобів.', 'pbt' ),
	),
	array(
		'question' => __( 'Який термін служби системи дозування?', 'pbt' ),
		'answer'   => __( 'За коректної експлуатації та сервісного обслуговування система може працювати багато років без втрати точності.', 'pbt' ),
	),
	array(
		'question' => __( 'Як система дозування допомагає економити на професійному пранні?', 'pbt' ),
		'answer'   => __( 'Автоматизація зменшує «людський фактор» та перевитрати засобів для прання. Системи дозують рідкі засоби з високою точністю. Це дозволяє зменшити витрати та знизити навантаження на персонал.', 'pbt' ),
	),
	array(
		'question' => __( 'У чому перевага перистальтичних насосів у ваших системах?', 'pbt' ),
		'answer'   => __( 'Ми використовуємо високопродуктивні перистальтичні дозуючі насоси (до 600 мл/хв), оскільки вони ідеально підходять для в’язких та агресивних рідин. Засоби для прання контактують лише з трубкою, що робить насос надійним, легким у заміні та стійким до лугів, кислот і гіпохлориту натрію.', 'pbt' ),
	),
	array(
		'question' => __( 'Для яких типів пральних машин підходить наше обладнання?', 'pbt' ),
		'answer'   => __( 'Наше обладнання універсальне та інтегрується з професійними пральними машинами будь-яких типів і торговельних марок. Вибір систем залежить від кількості пральних машин на об’єкті. Mini Multi System (MMS) розроблена для невеликих пралень (1–2 машини), Multi System (MS) — для комерційних об’єктів середнього розміру, а пневматична система CTDS — для індустріальних тунельних машин та завантажень від 50 кг.', 'pbt' ),
	),
	array(
		'question' => __( 'Як захистити систему від кристалізації хімії в трубках?', 'pbt' ),
		'answer'   => __( 'У системах, які постачає компанія PBT, реалізовано технології Air Flush (продувка повітрям) та Water Flush (промивання водою). Після кожного циклу магістралі очищуються, що запобігає змішуванню реагентів та кристалізації агресивних пральних засобів, значно подовжуючи термін служби всієї станції.', 'pbt' ),
	),
);

$faq_title     = get_field( 'faq_title' ) ?: __( 'Часті питання про<br>системи дозування', 'pbt' );
$faq_text      = get_field( 'faq_text' ) ?: __( 'Тут зібрані відповіді на найпоширеніші запитання про роботу платформи CM2W, її можливості, доступи та технічну підтримку.', 'pbt' );
$contact_title = get_field( 'contact_title' ) ?: __( 'Залишились питання або маєте пропозиції?', 'pbt' );
$contact_label = get_field( 'contact_label' ) ?: __( 'Зв’яжіться з нашою підтримкою:', 'pbt' );
$contact_phone = get_field( 'contact_phone' ) ?: '+38 (050) 411-0404';
$contact_email = get_field( 'contact_email' ) ?: 'info@pbt.com.ua';
$contact_note  = get_field( 'contact_note' ) ?: __( 'Або заповніть форму, надішліть запит і наші менеджери зв’яжуться з Bами', 'pbt' );
$button_label  = get_field( 'button_label' ) ?: __( 'Надіслати запит', 'pbt' );

$faq_rows  = get_field( 'faq_items' );
$faq_items = array();
if ( $faq_rows ) {
	foreach ( $faq_rows as $row ) {
		if ( ! empty( $row['question'] ) && ! empty( $row['answer'] ) ) {
			$faq_items[] = array(
				'question' => $row['question'],
				'answer'   => $row['answer'],
			);
		}
	}
}
if ( ! $faq_items ) {
	$faq_items = $faq_defaults;
}

$phone_href = 'tel:' . preg_replace( '/[^0-9+]/', '', $contact_phone );
?>
<section class="faq-section">
  <div class="container">
    <div class="faq-section__inner">
      <div class="faq-section__info">
        <div class="faq-section__title">
          <?php echo wp_kses( $faq_title, array( 'br' => array() ) ); ?>
        </div>

        <p class="faq-section__text">
         <?php echo esc_html( $faq_text ); ?>
        </p>

        <div class="faq-contact">
          <div class="faq-contact__title">
            <?php echo esc_html( $contact_title ); ?>
          </div>

          <div class="faq-contact__card">
            <p class="faq-contact__label"><?php echo esc_html( $contact_label ); ?></p>

            <div class="faq-contact__phones">
              <div class="faq-phone">
                <div class="faq-phone__icon">
                  <img src="<?php echo esc_url( home_url( '/wp-content/uploads/2026/03/icon-v.png' ) ); ?>" alt="" aria-hidden="true" loading="lazy">
                </div>
                <a href="<?php echo esc_attr( $phone_href ); ?>" class="faq-phone__link"><?php echo esc_html( $contact_phone ); ?></a>
              </div>
            </div>

            <div class="faq-contact__bottom">
              <a href="mailto:<?php echo esc_attr( $contact_email ); ?>" class="faq-contact__mail">
                <img src="<?php echo esc_url( home_url( '/wp-content/uploads/2026/03/ic_round-mail.png' ) ); ?>" alt="" aria-hidden="true" loading="lazy">
                <span><?php echo esc_html( $contact_email ); ?></span>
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
              <?php echo esc_html( $contact_note ); ?>
            </p>

            <a href="#" class="faq-contact__btn popup-form-open"><?php echo esc_html( $button_label ); ?></a>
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
            <span class="faq-item__question"><?php echo esc_html( $item['question'] ); ?></span>
            <span class="faq-item__icon"><?php echo $open ? '×' : '+'; ?></span>
          </button>

          <div
            class="faq-item__body"
            id="faq-body-<?php echo esc_attr( $num ); ?>"
            role="region"
            aria-labelledby="faq-head-<?php echo esc_attr( $num ); ?>"
            style="display: <?php echo $open ? 'block' : 'none'; ?>;"
          >
            <p><?php echo esc_html( $item['answer'] ); ?></p>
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
				'name'           => $item['question'],
				'acceptedAnswer' => array(
					'@type' => 'Answer',
					'text'  => $item['answer'],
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
