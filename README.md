# PBT — WordPress theme for [pbt.com.ua](https://pbt.com.ua)

[![CI](https://github.com/prazdnikvova/pbt/actions/workflows/ci.yml/badge.svg)](https://github.com/prazdnikvova/pbt/actions/workflows/ci.yml)

Custom WordPress theme for a Ukrainian B2B company selling dosing systems and
IoT solutions for industrial laundries. Started from an inherited codebase and
turned into a fast, secure, i18n-ready theme — this README is a short case study
of that work.

*Українська версія — [нижче](#pbt--тема-wordpress-для-pbtcomua).*

## The problem

The site worked, but the May 2026 audit showed the typical debt of a
"just ship it" build:

- **Lighthouse mobile 58**, FCP 7.4 s, LCP 10.2 s — every theme script loaded
  render-blocking in `<head>`, jQuery everywhere, one 200 KB stylesheet on
  every page (~40 % of it dead rules from an older design iteration).
- **1254 KB / 70 requests** on the homepage; reCAPTCHA alone shipped 420 KB
  to *every* page because the contact popup lives in the footer.
- Security gaps: REST user enumeration open, no security headers, generator
  version leaks. No cookie consent at all (GDPR).
- 7 pages without meta description, meaningful images without `alt`,
  viewport without `initial-scale`.
- All UI strings hardcoded in Ukrainian — no path to a second language.

## The approach

Measure → change → measure, in small verified steps: every change went through
a functional Playwright smoke (17 checks: accordion, popup, gallery, burger,
zero JS errors) and Lighthouse runs before/after. Each commit states what
changed, why, and how it was verified.

## Results (before → after)

| Metric | Before (prod audit) | After (local, same content) |
|---|---|---|
| Lighthouse mobile | 58 | **90+** |
| FCP / LCP | 7.4 s / 10.2 s | **2.6 s / ~2.8 s** |
| Page weight (home) | 1254 KB / 70 req | **336 KB / 51 req** |
| JavaScript shipped | 697 KB, render-blocking, jQuery | **75 KB, deferred, zero jQuery** |
| CSS (home) | 196 KB global | **63 KB, per-block** |
| Security | user enum open, no headers | enum closed, headers, hardened |
| Consent | none | Complianz, 0 cookies before consent |
| i18n | hardcoded strings | ~390 gettext calls, WPML-ready |

*"After" numbers are measured on a local environment with identical content
and plugins; production deployment is the next step on the roadmap.*

## Key engineering decisions

**Block-scoped assets.** All scripts/styles are *registered* on `init`, but a
page only *enqueues* what it actually renders: block CSS is added in `<head>`
via `has_block()` (no FOUC), and ACF block definitions carry an
`enqueue_assets` fallback for blocks rendered outside post content. Versioning
is `filemtime()`-based — no manual cache busting. This is what took the
homepage CSS from 196 KB to 63 KB and JS to 75 KB.

**Delayed reCAPTCHA (−420 KB on first paint).** The CF7 consultation popup
exists on every page, so per-page dequeue was impossible. Instead, the Google
`api.js` tag is neutralized (`src` → `data-src`) and restored on the first
user interaction (`pointerdown`/`keydown`/`scroll`/`touchstart`) — a form
cannot be submitted without interacting first, and CF7 refreshes the v3 token
on change/submit anyway. Two non-obvious traps solved along the way: CF7's own
`recaptcha/index.js` must *not* be delayed (it is wrapped in `DOMContentLoaded`
and never starts if injected after the event), and Google's documented
`grecaptcha.ready` stub is buggy (it sees its own stub and fires callbacks
early) — the fix is to check `grecaptcha.execute` instead. Covered by a
dedicated test.

**Zero jQuery.** All inline footer scripts rewritten to vanilla JS, split into
per-feature files with a tiny `window.pbtSlide` animation helper, all loaded
with `defer` from the footer.

**Single-source FAQ.** 11 Q&A pairs used to exist twice — in markup and in a
hand-maintained FAQPage JSON-LD that had already drifted. Now one PHP array
renders both the accordion and the schema via `wp_json_encode()`.

**Security & privacy.** `inc/security.php`: REST user enumeration and
`?author=` archives closed, users removed from sitemap, security headers
(X-Frame-Options, nosniff, Referrer-Policy, Permissions-Policy, HSTS),
generator meta removed. Cookie consent via Complianz: zero cookies before
consent, YouTube facades, gtag gated by consent.

**WPML-ready i18n.** ~390 gettext calls with the `pbt` text domain across all
templates (including `alt`/`aria-label`/`title` attributes), multi-line
sentences kept as single translatable strings, `wpml-config.xml` for CPTs and
Yoast fields. Setup guide and gotchas: [WPML-PREP.md](WPML-PREP.md).

## Running the tests

Requires a local WordPress instance with this theme (default
`http://pbt.local`, override with `PBT_BASE_URL`).

```bash
cd tests
npm install
npx playwright install chromium   # first time only
npm test                          # 17-check functional smoke + reCAPTCHA delay check
```

## Stack

WordPress 6.x/7.0 · PHP 8.x · ACF Pro (custom blocks in `blocks/`) ·
CPTs `products`, `additional-product` · Swiper · GLightbox ·
based on the BlankSlate starter (GPL).

---

# PBT — тема WordPress для [pbt.com.ua](https://pbt.com.ua)

Кастомна тема для українського B2B-сайту: системи дозування та IoT-рішення
для промислових пралень. Успадкований код перетворено на швидку, безпечну і
готову до багатомовності тему — нижче короткий кейс.

## Проблема

Сайт працював, але аудит (травень 2026) показав типовий борг швидкої розробки:

- **Lighthouse mobile 58**, FCP 7.4 c, LCP 10.2 c — усі скрипти теми
  render-blocking у `<head>`, jQuery всюди, один стилевий файл ~200 КБ на
  кожній сторінці (~40 % — мертві правила старої ітерації дизайну).
- **1254 КБ / 70 запитів** на головній; сама лише reCAPTCHA — 420 КБ на
  *кожній* сторінці, бо форма-попап живе у футері.
- Безпека: відкритий user enumeration через REST, жодного security-заголовка,
  витік версії. Банера згоди на куки немає взагалі (GDPR).
- 7 сторінок без meta description, змістовні зображення без `alt`,
  viewport без `initial-scale`.
- Усі рядки інтерфейсу захардкоджені українською — шляху до другої мови нема.

## Підхід

Виміряй → зміни → виміряй, малими перевіреними кроками: кожна зміна проходила
функціональний Playwright-смоук (17 чеків: акордеон, попап, галерея, бургер,
нуль JS-помилок) і заміри Lighthouse до/після. Кожен коміт описує що, чому
і як верифіковано.

## Результати (до → після)

| Метрика | До (аудит прода) | Після (локалка, той самий контент) |
|---|---|---|
| Lighthouse mobile | 58 | **90+** |
| FCP / LCP | 7.4 c / 10.2 c | **2.6 c / ~2.8 c** |
| Вага сторінки (головна) | 1254 КБ / 70 зап. | **336 КБ / 51 зап.** |
| JavaScript | 697 КБ, render-blocking, jQuery | **75 КБ, defer, нуль jQuery** |
| CSS (головна) | 196 КБ глобально | **63 КБ, по блоках** |
| Безпека | enum відкритий, без заголовків | enum закритий, заголовки |
| Консент | відсутній | Complianz, 0 куків до згоди |
| i18n | хардкод | ~390 gettext, WPML-ready |

*Цифри «після» виміряні на локальному середовищі з ідентичним контентом і
плагінами; деплой на прод — наступний крок роадмапи.*

## Ключові рішення

**Асети по блоках.** Усі скрипти/стилі *реєструються* на `init`, але сторінка
*підключає* лише те, що реально рендерить: блокові CSS їдуть у `<head>` через
`has_block()` (без FOUC), а визначення ACF-блоків мають страховку
`enqueue_assets` для блоків поза контентом. Версії — через `filemtime()`,
без ручного кеш-бастингу. Саме це зменшило CSS головної з 196 до 63 КБ,
а JS — до 75 КБ.

**Відкладена reCAPTCHA (−420 КБ на першому рендері).** Попап «Консультація»
є на кожній сторінці, тому вимкнути reCAPTCHA по сторінках не можна. Натомість
тег google `api.js` нейтралізується (`src` → `data-src`) і відновлюється при
першій взаємодії (`pointerdown`/`keydown`/`scroll`/`touchstart`) — сабмітнути
форму без взаємодії неможливо, а CF7 і так оновлює v3-токен на change/submit.
Дві неочевидні пастки: CF7-шний `recaptcha/index.js` відкладати *не можна*
(він у `DOMContentLoaded` і не стартує, якщо довантажити після події), а stub
`grecaptcha.ready` з документації Google — багований (бачить сам себе і
викликає колбеки зарано); фікс — перевіряти `grecaptcha.execute`. Покрито
окремим тестом.

**Нуль jQuery.** Інлайн-скрипти футера переписані на vanilla JS, порізані по
файлах-фічах з маленьким хелпером `window.pbtSlide`, все з `defer` у футері.

**FAQ з одного джерела.** 11 питань існували двічі — у розмітці й у ручній
FAQPage JSON-LD, які вже розійшлися. Тепер один PHP-масив рендерить і
акордеон, і схему через `wp_json_encode()`.

**Безпека і приватність.** `inc/security.php`: закриті REST user enumeration
і `?author=`-архіви, користувачі прибрані з sitemap, security-заголовки
(X-Frame-Options, nosniff, Referrer-Policy, Permissions-Policy, HSTS),
generator прибрано. Консент через Complianz: нуль куків до згоди,
YouTube-заглушки, gtag за згодою.

**Готовність до WPML.** ~390 gettext-викликів з доменом `pbt` по всіх шаблонах
(включно з `alt`/`aria-label`/`title`), багаторядкові речення — цілісними
рядками, `wpml-config.xml` для CPT і полів Yoast. Гайд з установлення і
пастки: [WPML-PREP.md](WPML-PREP.md).

## Як запустити тести

Потрібна локальна інсталяція WordPress з цією темою (за замовчуванням
`http://pbt.local`, перевизначається через `PBT_BASE_URL`).

```bash
cd tests
npm install
npx playwright install chromium   # лише першого разу
npm test                          # смоук з 17 чеків + чек відкладеної reCAPTCHA
```

## Стек

WordPress 6.x/7.0 · PHP 8.x · ACF Pro (кастомні блоки в `blocks/`) ·
CPT `products`, `additional-product` · Swiper · GLightbox ·
на базі стартового каркаса BlankSlate (GPL).

## Автор / Author

**Volodymyr Prazdnikov** —
[LinkedIn](https://www.linkedin.com/in/volodymyr-prazdnikov-2516451ab/)

## Ліцензія / License

GNU General Public License v3 or later (inherited from BlankSlate).
