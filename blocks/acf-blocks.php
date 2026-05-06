<?php

add_filter('block_categories_all', function ($categories, $editor_context) {

  $custom_categories = [
    [
      'slug'  => 'text',
      'title' => __('Text', 'pbt'),
    ],
    [
      'slug'  => 'lists',
      'title' => __('Lists', 'pbt'),
    ],
    [
      'slug'  => 'banners',
      'title' => __('Banners', 'pbt'),
    ],
    [
      'slug'  => 'sliders',
      'title' => __('Sliders', 'pbt'),
    ],
    [
      'slug'  => 'tabs',
      'title' => __('Tabs', 'pbt'),
    ]
  ];

  return array_merge($categories, $custom_categories);

}, 10, 2);

add_action('acf/init', function () {

  if (!function_exists('acf_register_block_type')) {
    return;
  }

   $default_supports = [
    'align'  => true,
    'anchor' => true,
    'jsx'    => false,
  ];
  $blocks = [
    [
      'name'        => 'spacer',
      'title'       => __('Spacer', 'pbt'),
      'description' => __('Spacer', 'pbt'),
      'icon'        => 'cover-image',
      'keywords'    => ['spacer'],
      'category'    => 'layout',
      'template'    => '/blocks/spacer.php',
   ],
   [
     'name'        => 'seo-text',
     'title'       => __('SEO Текст', 'pbt'),
     'description' => __('SEO Текст', 'pbt'),
     'icon'        => 'cover-image',
     'keywords'    => ['text'],
     'category'    => 'text',
     'template'    => '/blocks/text/seo-text.php',
     'assets'      => ['pbt-seo-text'],
   ],
   [
     'name'        => 'text',
     'title'       => __('Текст', 'pbt'),
     'description' => __('Текст', 'pbt'),
     'icon'        => 'cover-image',
     'keywords'    => ['text'],
     'category'    => 'text',
     'template'    => '/blocks/text/text.php',
   ],
   [
     'name'        => 'all-products',
     'title'       => __('All products', 'pbt'),
     'description' => __('Всі товари', 'pbt'),
     'icon'        => 'cover-image',
     'keywords'    => ['lists', 'product'],
     'category'    => 'lists',
     'template'    => '/blocks/lists/all-products.php',
   ],
   [
     'name'        => 'additions-systems',
     'title'       => __('Additions to systems', 'pbt'),
     'description' => __('Доповнення до систем', 'pbt'),
     'icon'        => 'cover-image',
     'keywords'    => ['lists', 'product'],
     'category'    => 'lists',
     'template'    => '/blocks/lists/additions-systems.php',
   ],
   [
     'name'        => 'problems-section',
     'title'       => __('Problems Section', 'pbt'),
     'description' => __('Які проблеми вирішує', 'pbt'),
     'icon'        => 'cover-image',
     'keywords'    => ['lists', 'banner'],
     'category'    => 'lists',
     'template'    => '/blocks/lists/problems-section.php',
   ],
   [
     'name'        => 'addons-list',
     'title'       => __('Addons List', 'pbt'),
     'description' => __('Опції та додаткові модулі', 'pbt'),
     'icon'        => 'cover-image',
     'keywords'    => ['lists', 'banner'],
     'category'    => 'lists',
     'template'    => '/blocks/lists/addons-list.php',
   ],
   [
     'name'        => 'integration-steps',
     'title'       => __('Integration Steps', 'pbt'),
     'description' => __('Як інтегрується з платформою', 'pbt'),
     'icon'        => 'cover-image',
     'keywords'    => ['lists', 'banner'],
     'category'    => 'lists',
     'template'    => '/blocks/lists/integration-steps.php',
   ],
   [
     'name'        => 'how-we-work',
     'title'       => __('How We Work', 'pbt'),
     'description' => __('Як ми працюємо', 'pbt'),
     'icon'        => 'cover-image',
     'keywords'    => ['lists', 'steps', 'process'],
     'category'    => 'lists',
     'template'    => '/blocks/lists/how-we-work.php',
   ],
   [
     'name'        => 'scenarios-grid',
     'title'       => __('Scenarios Grid', 'pbt'),
     'description' => __('Сценарії використання', 'pbt'),
     'icon'        => 'cover-image',
     'keywords'    => ['lists', 'banner'],
     'category'    => 'lists',
     'template'    => '/blocks/lists/scenarios-grid.php',
   ],
   [
     'name'        => 'title-column-list-right',
     'title'       => __('Title column and list on the right', 'pbt'),
     'description' => __('Колонка з назвою та список справа', 'pbt'),
     'icon'        => 'cover-image',
     'keywords'    => ['lists', 'banner'],
     'category'    => 'lists',
     'template'    => '/blocks/lists/title-column-list-right.php',
   ],
   [
     'name'        => 'access-package',
     'title'       => __('Access package', 'pbt'),
     'description' => __('Пакет доступу', 'pbt'),
     'icon'        => 'cover-image',
     'keywords'    => ['lists', 'banner'],
     'category'    => 'lists',
     'template'    => '/blocks/lists/access-package.php',
   ],
   [
     'name'        => 'work-for-automation',
     'title'       => __('Work for your automation', 'pbt'),
     'description' => __('Працюємо для вашої автоматизації', 'pbt'),
     'icon'        => 'cover-image',
     'keywords'    => ['lists', 'banner'],
     'category'    => 'lists',
     'template'    => '/blocks/lists/work-for-automation.php',
   ],
   [
     'name'        => 'gallery-pictures-links',
     'title'       => __('Gallery of pictures and links', 'pbt'),
     'description' => __('Галерея з картинок і посилань', 'pbt'),
     'icon'        => 'cover-image',
     'keywords'    => ['lists', 'image'],
     'category'    => 'lists',
     'template'    => '/blocks/lists/gallery-pictures-links.php',
   ],
   [
     'name'        => 'team-section',
     'title'       => __('Team section', 'pbt'),
     'description' => __('Розділ команди', 'pbt'),
     'icon'        => 'cover-image',
     'keywords'    => ['lists', 'image'],
     'category'    => 'lists',
     'template'    => '/blocks/lists/team-section.php',
   ],
   [
     'name'        => 'list-certificates',
     'title'       => __('List of certificates', 'pbt'),
     'description' => __('Список сертифікатів', 'pbt'),
     'icon'        => 'cover-image',
     'keywords'    => ['lists', 'image'],
     'category'    => 'lists',
     'template'    => '/blocks/lists/list-certificates.php',
   ],
   [
     'name'        => 'cooperation-terms',
     'title'       => __('Cooperation terms', 'pbt'),
     'description' => __('Умови співпраці', 'pbt'),
     'icon'        => 'cover-image',
     'keywords'    => ['lists', 'banner'],
     'category'    => 'lists',
     'template'    => '/blocks/lists/cooperation-terms.php',
   ],
   [
     'name'        => 'partnership-advantages',
     'title'       => __('Partnership advantages', 'pbt'),
     'description' => __('Переваги партнерства', 'pbt'),
     'icon'        => 'cover-image',
     'keywords'    => ['lists', 'banner'],
     'category'    => 'lists',
     'template'    => '/blocks/lists/partnership-advantages.php',
   ],
   [
     'name'        => 'results-metrics',
     'title'       => __('Results metrics', 'pbt'),
     'description' => __('Показники результатів', 'pbt'),
     'icon'        => 'cover-image',
     'keywords'    => ['lists', 'banner'],
     'category'    => 'lists',
     'template'    => '/blocks/lists/results-metrics.php',
   ],
   [
     'name'        => 'usage-spheres',
     'title'       => __('Usage spheres', 'pbt'),
     'description' => __('Сфери використання', 'pbt'),
     'icon'        => 'cover-image',
     'keywords'    => ['lists', 'banner'],
     'category'    => 'lists',
     'template'    => '/blocks/lists/usage-spheres.php',
   ],
  [
    'name'        => 'automation-solutions',
    'title'       => __('Automation solutions', 'pbt'),
    'description' => __('Рішення для автоматизації промислового прання', 'pbt'),
    'icon'        => 'cover-image',
    'keywords'    => ['lists', 'automation', 'solutions'],
    'category'    => 'lists',
    'template'    => '/blocks/lists/automation-solutions.php',
  ],
   [
     'name'        => 'faq-contakt',
     'title'       => __('FAQ and Contakt', 'pbt'),
     'description' => __('FAQ and Контакти', 'pbt'),
     'icon'        => 'cover-image',
     'keywords'    => ['text', 'banner'],
     'category'    => 'tabs',
     'template'    => '/blocks/tabs/faq-contakt.php',
     'assets'      => ['pbt-faq'],
   ],
   [
     'name'        => 'vertical-tabs',
     'title'       => __('Vertical opening tabs', 'pbt'),
     'description' => __('Таби з вертикальним відкриванням', 'pbt'),
     'icon'        => 'cover-image',
     'keywords'    => ['text', 'banner'],
     'category'    => 'tabs',
     'template'    => '/blocks/tabs/vertical-tabs.php',
     'assets'      => ['pbt-ecosystem'],
   ],
   [
     'name'        => 'comparison-table',
     'title'       => __('Comparison table', 'pbt'),
     'description' => __('Таблиця з порівнянням', 'pbt'),
     'icon'        => 'cover-image',
     'keywords'    => ['text', 'table'],
     'category'    => 'tabs',
     'template'    => '/blocks/tabs/comparison-table.php',
     'assets'      => ['pbt-plans-table'],
   ],
   [
     'name'        => 'quiz',
     'title'       => __('Quiz', 'pbt'),
     'description' => __('Опитування і форма', 'pbt'),
     'icon'        => 'cover-image',
     'keywords'    => ['text', 'table'],
     'category'    => 'tabs',
     'template'    => '/blocks/tabs/quiz.php',
     'assets'      => ['pbt-quiz'],
   ],
   [
     'name'        => 'product-hero-details',
     'title'       => __('Product Hero Details', 'pbt'),
     'description' => __('Product Hero Details', 'pbt'),
     'icon'        => 'cover-image',
     'keywords'    => ['product', 'banner'],
     'category'    => 'banners',
     'template'    => '/blocks/banners/product-hero-details.php',
     'assets'      => ['pbt-slider', 'pbt-swiper', 'pbt-glightbox'],
   ],
   [
     'name'        => 'cta-banner',
     'title'       => __('CTA banner', 'pbt'),
     'description' => __('Помарвнчевий банер', 'pbt'),
     'icon'        => 'cover-image',
     'keywords'    => ['text', 'banner'],
     'category'    => 'banners',
     'template'    => '/blocks/banners/cta-banner.php',
   ],
   [
     'name'        => 'cta-banner-blue',
     'title'       => __('CTA banner blue', 'pbt'),
     'description' => __('Синій банер', 'pbt'),
     'icon'        => 'cover-image',
     'keywords'    => ['text', 'banner'],
     'category'    => 'banners',
     'template'    => '/blocks/banners/cta-banner-blue.php',
   ],
   [
     'name'        => 'workflow-process',
     'title'       => __('Workflow process', 'pbt'),
     'description' => __('Робочий процес', 'pbt'),
     'icon'        => 'cover-image',
     'keywords'    => ['text', 'banner'],
     'category'    => 'banners',
     'template'    => '/blocks/banners/workflow-process.php',
   ],
   [
     'name'        => 'featured-solution-hero',
     'title'       => __('Featured solution hero', 'pbt'),
     'description' => __('Блок рекомендованих рішень', 'pbt'),
     'icon'        => 'cover-image',
     'keywords'    => ['text', 'banner'],
     'category'    => 'banners',
     'template'    => '/blocks/banners/featured-solution-hero.php',
   ],
   [
     'name'        => 'column-2-text-img',
     'title'       => __('2 column text and big image', 'pbt'),
     'description' => __('2 стовпці тексту та велике зображення', 'pbt'),
     'icon'        => 'cover-image',
     'keywords'    => ['text', 'image'],
     'category'    => 'banners',
     'template'    => '/blocks/banners/column-2-text-img.php',
   ],
   [
     'name'        => 'rows-with-text-pictures',
     'title'       => __('Rows with text and pictures', 'pbt'),
     'description' => __('Ряди з текстом та картинками', 'pbt'),
     'icon'        => 'cover-image',
     'keywords'    => ['text', 'image'],
     'category'    => 'banners',
     'template'    => '/blocks/banners/rows-with-text-pictures.php',
   ],
   [
     'name'        => 'educational-videos',
     'title'       => __('Educational videos', 'pbt'),
     'description' => __('Навчальні відео', 'pbt'),
     'icon'        => 'cover-image',
     'keywords'    => ['text', 'image'],
     'category'    => 'banners',
     'template'    => '/blocks/banners/educational-videos.php',
   ],
   [
     'name'        => 'hero-about-us',
     'title'       => __('Hero Section about us', 'pbt'),
     'description' => __('Головний блок про нас', 'pbt'),
     'icon'        => 'cover-image',
     'keywords'    => ['text', 'image'],
     'category'    => 'banners',
     'template'    => '/blocks/banners/hero-about-us.php',
   ],
   [
     'name'        => 'partners-cta-hero',
     'title'       => __('Partners hero CTA', 'pbt'),
     'description' => __('Перший блок партнерам', 'pbt'),
     'icon'        => 'cover-image',
     'keywords'    => ['text', 'image'],
     'category'    => 'banners',
     'template'    => '/blocks/banners/partners-cta-hero.php',
   ],
   [
     'name'        => 'home-hero',
     'title'       => __('Home hero', 'pbt'),
     'description' => __('Перший блок головна', 'pbt'),
     'icon'        => 'cover-image',
     'keywords'    => ['text', 'image'],
     'category'    => 'banners',
     'template'    => '/blocks/banners/home-hero.php',
     'assets'      => ['pbt-home-hero'],
   ],
 ];

 foreach ($blocks as $b) {
  $args = [
    'name'            => $b['name'],
    'title'           => $b['title'],
    'description'     => $b['description'],
    'category'        => $b['category'] ?? 'layout',
    'icon'            => $b['icon'] ?? 'block-default',
    'keywords'        => $b['keywords'] ?? [],
    'mode'            => 'preview',
    'supports'        => $default_supports,
    'render_template' => get_template_directory() . ($b['template'] ?? ''),
  ];

  // Асети блока: підключаються лише на сторінках, де блок реально присутній.
  // Хендли реєструються в pbt_register_assets() (functions.php).
  // Блоковий CSS з pbt_block_style_map() додається автоматично; основний шлях
  // для нього — has_block у pbt_enqueue_assets (head), це страховка (footer)
  // для рендера поза контентом і для превʼю в редакторі.
  $style_map = pbt_block_style_map();
  $asset_handles = $b['assets'] ?? [];
  if (isset($style_map[$b['name']])) {
    $asset_handles[] = 'pbt-' . $style_map[$b['name']];
  }
  if (!empty($asset_handles)) {
    $args['enqueue_assets'] = function () use ($asset_handles) {
      foreach ($asset_handles as $handle) {
        if (wp_script_is($handle, 'registered')) {
          wp_enqueue_script($handle);
        }
        if (wp_style_is($handle, 'registered')) {
          wp_enqueue_style($handle);
        }
      }
    };
  }

  acf_register_block_type($args);
}

});

// Групи полів блоків, зареєстровані через PHP (замість acf-json)
require_once __DIR__ . '/fields/faq-contakt-fields.php';
