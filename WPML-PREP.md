# Підготовка теми pbt до WPML і другої мови

Стан: **код теми підготовлено** (06.05.2026). Далі — кроки, які виконуються вручну
в адмінці після покупки/встановлення WPML. Орієнтир процесу — WPML-PREP.md
у clinexTheme (clinex-5), тут — адаптація під pbt.

## Що вже зроблено в коді (готово)

- `style.css` має `Text Domain: pbt`; `load_theme_textdomain('pbt', .../languages)`
  у `blankslate_setup()` (functions.php) — було з самого початку.
- **~390 gettext-викликів**: усі захардкоджені українські рядки шаблонів обгорнуто
  в `__()` / `esc_html_e()` / `esc_attr_e()` з доменом `'pbt'` — хедер/футер/попап,
  page-contacts, 404, breadcrumbs (був готовий), усі blocks/* (банери, списки, таби),
  включно з alt/aria-label/title-атрибутами.
- `blocks/tabs/faq-contakt.php` **відрефакторено**: 11 питань/відповідей тепер
  один PHP-масив із `__()` — з нього рендеряться і акордеон, і FAQPage-schema
  (раніше текст дублювався вручну і розходився; schema тепер через `wp_json_encode`).
- `blocks/acf-blocks.php`: `$textdomain` уніфіковано `additional-fields` → `pbt`
  (редакторські назви блоків).
- Створено **`wpml-config.xml`**: CPT `products` і `additional-product` —
  «display as translated» (неперекладене показується українською, з каталогу
  нічого не зникає); `_yoast_wpseo_metadesc/_title` — copy-once.
- Багаторядкові речення склеєно в цілісні рядки (не фрагменти): абзац на
  page-contacts, PNF-абзац (wp_kses зі `<strong>`), accent про-нас і заголовки
  з `<br>` (wp_kses з `br`).

## Що лишилося свідомо без перекладу

- HTML-коменти в шаблонах і PHP-коменти.
- `inc/security.php` — службові повідомлення (тільки адмінка/система).
- CF7-шорткоди в шаблонах (`footer.php`, `page-contacts.php`) — атрибут `title`
  шорткода не виводиться на фронт; самі форми перекладаються через WPML
  (див. кроки нижче).
- Назви продуктів/брендів (GOGO Laundry, Multi System, CM2W, Test/Basic/Pro/
  Enterprise) — латиниця, не перекладаються.

## ⚠️ Нюанси коду, які треба знати

1. **Навігація захардкоджена** в header.php/footer.php (`home_url('/about-us/')` +
   gettext-мітки), а НЕ через wp_nav_menu. WPML фільтрує `home_url()` → лінки
   отримають префікс `/en/`. Це означає: **слаги перекладених сторінок мають
   збігатися з українськими** (about-us, products, contacts...), інакше лінки
   поведуть на 404. Або згодом перевести навігацію на wp_nav_menu + WPML Menu Sync.
2. `blocks/tabs/quiz.php`: «Лишилось %d питань» — простий `sprintf(__())`,
   без `_n()` (для en правлюється формулюванням «Questions left: %d»).
3. Контент FAQ (06.07) редагується з адмінки — поля блока acf/faq-contakt
   (репітер faq_items + інфоколонка, реєстрація в blocks/fields/
   faq-contakt-fields.php). На другу мову перекладається як дані блока
   (ACFML, разом зі сторінкою). Дефолти-фолбеки в шаблоні лишаються в gettext.
   Таблиця порівняння тарифів досі захардкоджена — через String Translation
   (домен `pbt`).
4. Yoast metadesc: на локалці (env `local`) Yoast НЕ перебудовує indexables —
   якщо metadesc пишеться в БД напряму (WP-CLI), треба або правити
   `wp_yoast_indexable.description` напряму, або редагувати через адмінку.
   На проді після масових правок — `wp yoast index --reindex`.

## Кроки встановлення (вручну, по порядку)

1. **Бекап БД** (скіл db-backup) — WPML додає ~10 таблиць.
2. Купити **WPML Multilingual CMS** (тариф CMS — потрібна String Translation),
   встановити в порядку: WPML Multilingual CMS → String Translation → ACFML
   (Advanced Custom Fields Multilingual). WooCommerce нема → WCML не потрібен.
3. **Майстер WPML**: мова за замовчуванням українська; друга — en (або яка
   вирішить замовник); формат URL — каталоги (`/en/`).
4. **String Translation**: просканувати тему pbt; ❗ для домену `pbt` встановити
   **мову джерела = українська** (WPML → String Translation → «Set language
   of domains», інакше рядки вважатимуться англійськими).
5. **ACFML**: групи полів — режим «Same fields across languages».
   CPT products/additional-product підхопляться з wpml-config.xml.
6. **CF7**: переклад форм через String Translation (окремий плагін не потрібен).
7. **Yoast**: glue-плагін **WPML SEO** — sitemap і мета по мовах.
8. **Кеш**: WPFC на час налаштування вимкнути; після — перевірити, що кеш
   розділяється по мовах, і очистити.
9. **Cyr2Lat**: для en конфліктів не очікується (чіпає тільки кирилицю),
   але перевірити слаги перекладів (мають збігатись — див. нюанс №1).
10. Перезберегти постійні посилання.

## Обсяг перекладу

- Сторінки: 10 (home, about-us, products, pro-platformu, paketni-rishennya,
  partneram, contacts + правові).
- CPT: 6 products + 2 additional-product.
- Рядки теми (домен `pbt`, ~250 унікальних) — через String Translation.
- Meta description (Yoast) — по кожній сторінці/товару в перекладі.
