# PBT — WordPress theme for pbt.com.ua

Кастомна тема сайту [pbt.com.ua](https://pbt.com.ua) — системи дозування та IoT-рішення
для пралень.

## Стек

- WordPress (тестовано до 7.0), PHP 8.x
- Побудована на базі стартового каркаса **BlankSlate** (GNU GPL)
- **Advanced Custom Fields Pro** — гнучкі поля та ACF-блоки (`blocks/`)
- Кастомні типи записів: `products`, `additional-product`
- Swiper (слайдери), GLightbox (галереї)

## Структура

| Шлях | Призначення |
|------|-------------|
| `page-home.php`, `page-contacts.php`, `page-text.php` | шаблони сторінок |
| `single-products.php` | шаблон товару (CPT products) |
| `blocks/` | ACF-блоки (banners, lists, tabs) |
| `assets/` | css, js, swiper, glightbox, icons |
| `functions.php` | налаштування теми, реєстрація асетів |

## Автор

**Volodymyr Prazdnikov**
[LinkedIn](https://www.linkedin.com/in/volodymyr-prazdnikov-2516451ab/)

## Ліцензія

GNU General Public License v3 or Later — успадковано від BlankSlate.
