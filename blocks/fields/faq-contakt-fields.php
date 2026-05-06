<?php
/**
 * Поля блока «FAQ and Contakt» (acf/faq-contakt) — реєстрація через PHP,
 * щоб визначення полів жило в git (acf-json у темі не використовується).
 * Значення редагуються в адмінці в самому блоці; порожні поля мають
 * фолбеки в шаблоні blocks/tabs/faq-contakt.php — блок без даних рендериться
 * так само, як до появи полів.
 */

add_action( 'acf/init', 'pbt_register_faq_contakt_fields' );
function pbt_register_faq_contakt_fields() {
	if ( ! function_exists( 'acf_add_local_field_group' ) ) {
		return;
	}

	acf_add_local_field_group(
		array(
			'key'      => 'group_pbt_faq_contakt',
			'title'    => 'Блок: FAQ and Contakt',
			'location' => array(
				array(
					array(
						'param'    => 'block',
						'operator' => '==',
						'value'    => 'acf/faq-contakt',
					),
				),
			),
			'fields'   => array(
				array(
					'key'          => 'field_pbt_faqc_title',
					'label'        => 'Заголовок',
					'name'         => 'faq_title',
					'type'         => 'text',
					'instructions' => 'Можна використати <br> для переносу рядка.',
				),
				array(
					'key'   => 'field_pbt_faqc_text',
					'label' => 'Підзаголовок',
					'name'  => 'faq_text',
					'type'  => 'textarea',
					'rows'  => 3,
				),
				array(
					'key'   => 'field_pbt_faqc_contact_title',
					'label' => 'Заголовок контакт-картки',
					'name'  => 'contact_title',
					'type'  => 'text',
				),
				array(
					'key'   => 'field_pbt_faqc_contact_label',
					'label' => 'Підпис контакт-картки',
					'name'  => 'contact_label',
					'type'  => 'text',
				),
				array(
					'key'         => 'field_pbt_faqc_phone',
					'label'       => 'Телефон',
					'name'        => 'contact_phone',
					'type'        => 'text',
					'placeholder' => '+38 (050) 411-0404',
				),
				array(
					'key'         => 'field_pbt_faqc_email',
					'label'       => 'E-mail',
					'name'        => 'contact_email',
					'type'        => 'text',
					'placeholder' => 'info@pbt.com.ua',
				),
				array(
					'key'   => 'field_pbt_faqc_note',
					'label' => 'Примітка під карткою',
					'name'  => 'contact_note',
					'type'  => 'textarea',
					'rows'  => 2,
				),
				array(
					'key'   => 'field_pbt_faqc_button',
					'label' => 'Текст кнопки',
					'name'  => 'button_label',
					'type'  => 'text',
				),
				array(
					'key'          => 'field_pbt_faqc_items',
					'label'        => 'Питання/відповіді',
					'name'         => 'faq_items',
					'type'         => 'repeater',
					'layout'       => 'row',
					'button_label' => 'Додати питання',
					'sub_fields'   => array(
						array(
							'key'   => 'field_pbt_faqc_item_q',
							'label' => 'Питання',
							'name'  => 'question',
							'type'  => 'text',
						),
						array(
							'key'   => 'field_pbt_faqc_item_a',
							'label' => 'Відповідь',
							'name'  => 'answer',
							'type'  => 'textarea',
							'rows'  => 4,
						),
					),
				),
			),
		)
	);
}
