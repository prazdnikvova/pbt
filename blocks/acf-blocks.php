<?php

add_filter('block_categories_all', function ($categories, $editor_context) {

  $custom_categories = [
    [
      'slug'  => 'text',
      'title' => __('Text', 'additional-fields'),
    ],
    [
      'slug'  => 'lists',
      'title' => __('Lists', 'additional-fields'),
    ],
    [
      'slug'  => 'banners',
      'title' => __('Banners', 'additional-fields'),
    ],
    [
      'slug'  => 'sliders',
      'title' => __('Sliders', 'additional-fields'),
    ],
    [
      'slug'  => 'tabs',
      'title' => __('Tabs', 'additional-fields'),
    ]
  ];

  return array_merge($categories, $custom_categories);

}, 10, 2);

add_action('acf/init', function () {

  if (!function_exists('acf_register_block_type')) {
    return;
  }

   $textdomain = 'additional-fields';
   $default_supports = [
    'align'  => true,
    'anchor' => true,
    'jsx'    => false,
  ];
  $blocks = [
    [
      'name'        => 'spacer',
      'title'       => __('Spacer', $textdomain),
      'description' => __('Spacer', $textdomain),
      'icon'        => 'cover-image',
      'keywords'    => ['spacer'],
      'category'    => 'layout',
      'template'    => '/blocks/spacer.php',
   ],
   [
     'name'        => 'seo-text',
     'title'       => __('SEO Текст', $textdomain),
     'description' => __('SEO Текст', $textdomain),
     'icon'        => 'cover-image',
     'keywords'    => ['text'],
     'category'    => 'text',
     'template'    => '/blocks/text/seo-text.php',
     'assets'      => ['pbt-seo-text'],
   ],
   [
     'name'        => 'text',
     'title'       => __('Текст', $textdomain),
     'description' => __('Текст', $textdomain),
     'icon'        => 'cover-image',
     'keywords'    => ['text'],
     'category'    => 'text',
     'template'    => '/blocks/text/text.php',
   ],
   [
     'name'        => 'all-products',
     'title'       => __('All products', $textdomain),
     'description' => __('Всі товари', $textdomain),
     'icon'        => 'cover-image',
     'keywords'    => ['lists', 'product'],
     'category'    => 'lists',
     'template'    => '/blocks/lists/all-products.php',
   ],
   [
     'name'        => 'additions-systems',
     'title'       => __('Additions to systems', $textdomain),
     'description' => __('Доповнення до систем', $textdomain),
     'icon'        => 'cover-image',
     'keywords'    => ['lists', 'product'],
     'category'    => 'lists',
     'template'    => '/blocks/lists/additions-systems.php',
   ],
   [
     'name'        => 'problems-section',
     'title'       => __('Problems Section', $textdomain),
     'description' => __('Які проблеми вирішує', $textdomain),
     'icon'        => 'cover-image',
     'keywords'    => ['lists', 'banner'],
     'category'    => 'lists',
     'template'    => '/blocks/lists/problems-section.php',
   ],
   [
     'name'        => 'addons-list',
     'title'       => __('Addons List', $textdomain),
     'description' => __('Опції та додаткові модулі', $textdomain),
     'icon'        => 'cover-image',
     'keywords'    => ['lists', 'banner'],
     'category'    => 'lists',
     'template'    => '/blocks/lists/addons-list.php',
   ],
   [
     'name'        => 'integration-steps',
     'title'       => __('Integration Steps', $textdomain),
     'description' => __('Як інтегрується з платформою', $textdomain),
     'icon'        => 'cover-image',
     'keywords'    => ['lists', 'banner'],
     'category'    => 'lists',
     'template'    => '/blocks/lists/integration-steps.php',
   ],
   [
     'name'        => 'how-we-work',
     'title'       => __('How We Work', $textdomain),
     'description' => __('Як ми працюємо', $textdomain),
     'icon'        => 'cover-image',
     'keywords'    => ['lists', 'steps', 'process'],
     'category'    => 'lists',
     'template'    => '/blocks/lists/how-we-work.php',
   ],
   [
     'name'        => 'scenarios-grid',
     'title'       => __('Scenarios Grid', $textdomain),
     'description' => __('Сценарії використання', $textdomain),
     'icon'        => 'cover-image',
     'keywords'    => ['lists', 'banner'],
     'category'    => 'lists',
     'template'    => '/blocks/lists/scenarios-grid.php',
   ],
   [
     'name'        => 'title-column-list-right',
     'title'       => __('Title column and list on the right', $textdomain),
     'description' => __('Колонка з назвою та список справа', $textdomain),
     'icon'        => 'cover-image',
     'keywords'    => ['lists', 'banner'],
     'category'    => 'lists',
     'template'    => '/blocks/lists/title-column-list-right.php',
   ],
   [
     'name'        => 'access-package',
     'title'       => __('Access package', $textdomain),
     'description' => __('Пакет доступу', $textdomain),
     'icon'        => 'cover-image',
     'keywords'    => ['lists', 'banner'],
     'category'    => 'lists',
     'template'    => '/blocks/lists/access-package.php',
   ],
   [
     'name'        => 'work-for-automation',
     'title'       => __('Work for your automation', $textdomain),
     'description' => __('Працюємо для вашої автоматизації', $textdomain),
     'icon'        => 'cover-image',
     'keywords'    => ['lists', 'banner'],
     'category'    => 'lists',
     'template'    => '/blocks/lists/work-for-automation.php',
   ],
   [
     'name'        => 'gallery-pictures-links',
     'title'       => __('Gallery of pictures and links', $textdomain),
     'description' => __('Галерея з картинок і посилань', $textdomain),
     'icon'        => 'cover-image',
     'keywords'    => ['lists', 'image'],
     'category'    => 'lists',
     'template'    => '/blocks/lists/gallery-pictures-links.php',
   ],
   [
     'name'        => 'team-section',
     'title'       => __('Team section', $textdomain),
     'description' => __('Розділ команди', $textdomain),
     'icon'        => 'cover-image',
     'keywords'    => ['lists', 'image'],
     'category'    => 'lists',
     'template'    => '/blocks/lists/team-section.php',
   ],
   [
     'name'        => 'list-certificates',
     'title'       => __('List of certificates', $textdomain),
     'description' => __('Список сертифікатів', $textdomain),
     'icon'        => 'cover-image',
     'keywords'    => ['lists', 'image'],
     'category'    => 'lists',
     'template'    => '/blocks/lists/list-certificates.php',
   ],
   [
     'name'        => 'cooperation-terms',
     'title'       => __('Cooperation terms', $textdomain),
     'description' => __('Умови співпраці', $textdomain),
     'icon'        => 'cover-image',
     'keywords'    => ['lists', 'banner'],
     'category'    => 'lists',
     'template'    => '/blocks/lists/cooperation-terms.php',
   ],
   [
     'name'        => 'partnership-advantages',
     'title'       => __('Partnership advantages', $textdomain),
     'description' => __('Переваги партнерства', $textdomain),
     'icon'        => 'cover-image',
     'keywords'    => ['lists', 'banner'],
     'category'    => 'lists',
     'template'    => '/blocks/lists/partnership-advantages.php',
   ],
   [
     'name'        => 'results-metrics',
     'title'       => __('Results metrics', $textdomain),
     'description' => __('Показники результатів', $textdomain),
     'icon'        => 'cover-image',
     'keywords'    => ['lists', 'banner'],
     'category'    => 'lists',
     'template'    => '/blocks/lists/results-metrics.php',
   ],
   [
     'name'        => 'usage-spheres',
     'title'       => __('Usage spheres', $textdomain),
     'description' => __('Сфери використання', $textdomain),
     'icon'        => 'cover-image',
     'keywords'    => ['lists', 'banner'],
     'category'    => 'lists',
     'template'    => '/blocks/lists/usage-spheres.php',
   ],
  [
    'name'        => 'automation-solutions',
    'title'       => __('Automation solutions', $textdomain),
    'description' => __('Рішення для автоматизації промислового прання', $textdomain),
    'icon'        => 'cover-image',
    'keywords'    => ['lists', 'automation', 'solutions'],
    'category'    => 'lists',
    'template'    => '/blocks/lists/automation-solutions.php',
  ],
   [
     'name'        => 'faq-contakt',
     'title'       => __('FAQ and Contakt', $textdomain),
     'description' => __('FAQ and Контакти', $textdomain),
     'icon'        => 'cover-image',
     'keywords'    => ['text', 'banner'],
     'category'    => 'tabs',
     'template'    => '/blocks/tabs/faq-contakt.php',
     'assets'      => ['pbt-faq'],
   ],
   [
     'name'        => 'vertical-tabs',
     'title'       => __('Vertical opening tabs', $textdomain),
     'description' => __('Таби з вертикальним відкриванням', $textdomain),
     'icon'        => 'cover-image',
     'keywords'    => ['text', 'banner'],
     'category'    => 'tabs',
     'template'    => '/blocks/tabs/vertical-tabs.php',
     'assets'      => ['pbt-ecosystem'],
   ],
   [
     'name'        => 'comparison-table',
     'title'       => __('Comparison table', $textdomain),
     'description' => __('Таблиця з порівнянням', $textdomain),
     'icon'        => 'cover-image',
     'keywords'    => ['text', 'table'],
     'category'    => 'tabs',
     'template'    => '/blocks/tabs/comparison-table.php',
     'assets'      => ['pbt-plans-table'],
   ],
   [
     'name'        => 'quiz',
     'title'       => __('Quiz', $textdomain),
     'description' => __('Опитування і форма', $textdomain),
     'icon'        => 'cover-image',
     'keywords'    => ['text', 'table'],
     'category'    => 'tabs',
     'template'    => '/blocks/tabs/quiz.php',
     'assets'      => ['pbt-quiz'],
   ],
   [
     'name'        => 'product-hero-details',
     'title'       => __('Product Hero Details', $textdomain),
     'description' => __('Product Hero Details', $textdomain),
     'icon'        => 'cover-image',
     'keywords'    => ['product', 'banner'],
     'category'    => 'banners',
     'template'    => '/blocks/banners/product-hero-details.php',
     'assets'      => ['pbt-slider', 'pbt-swiper', 'pbt-glightbox'],
   ],
   [
     'name'        => 'cta-banner',
     'title'       => __('CTA banner', $textdomain),
     'description' => __('Помарвнчевий банер', $textdomain),
     'icon'        => 'cover-image',
     'keywords'    => ['text', 'banner'],
     'category'    => 'banners',
     'template'    => '/blocks/banners/cta-banner.php',
   ],
   [
     'name'        => 'cta-banner-blue',
     'title'       => __('CTA banner blue', $textdomain),
     'description' => __('Синій банер', $textdomain),
     'icon'        => 'cover-image',
     'keywords'    => ['text', 'banner'],
     'category'    => 'banners',
     'template'    => '/blocks/banners/cta-banner-blue.php',
   ],
   [
     'name'        => 'workflow-process',
     'title'       => __('Workflow process', $textdomain),
     'description' => __('Робочий процес', $textdomain),
     'icon'        => 'cover-image',
     'keywords'    => ['text', 'banner'],
     'category'    => 'banners',
     'template'    => '/blocks/banners/workflow-process.php',
   ],
   [
     'name'        => 'featured-solution-hero',
     'title'       => __('Featured solution hero', $textdomain),
     'description' => __('Блок рекомендованих рішень', $textdomain),
     'icon'        => 'cover-image',
     'keywords'    => ['text', 'banner'],
     'category'    => 'banners',
     'template'    => '/blocks/banners/featured-solution-hero.php',
   ],
   [
     'name'        => 'column-2-text-img',
     'title'       => __('2 column text and big image', $textdomain),
     'description' => __('2 стовпці тексту та велике зображення', $textdomain),
     'icon'        => 'cover-image',
     'keywords'    => ['text', 'image'],
     'category'    => 'banners',
     'template'    => '/blocks/banners/column-2-text-img.php',
   ],
   [
     'name'        => 'rows-with-text-pictures',
     'title'       => __('Rows with text and pictures', $textdomain),
     'description' => __('Ряди з текстом та картинками', $textdomain),
     'icon'        => 'cover-image',
     'keywords'    => ['text', 'image'],
     'category'    => 'banners',
     'template'    => '/blocks/banners/rows-with-text-pictures.php',
   ],
   [
     'name'        => 'educational-videos',
     'title'       => __('Educational videos', $textdomain),
     'description' => __('Навчальні відео', $textdomain),
     'icon'        => 'cover-image',
     'keywords'    => ['text', 'image'],
     'category'    => 'banners',
     'template'    => '/blocks/banners/educational-videos.php',
   ],
   [
     'name'        => 'hero-about-us',
     'title'       => __('Hero Section about us', $textdomain),
     'description' => __('Головний блок про нас', $textdomain),
     'icon'        => 'cover-image',
     'keywords'    => ['text', 'image'],
     'category'    => 'banners',
     'template'    => '/blocks/banners/hero-about-us.php',
   ],
   [
     'name'        => 'partners-cta-hero',
     'title'       => __('Partners hero CTA', $textdomain),
     'description' => __('Перший блок партнерам', $textdomain),
     'icon'        => 'cover-image',
     'keywords'    => ['text', 'image'],
     'category'    => 'banners',
     'template'    => '/blocks/banners/partners-cta-hero.php',
   ],
   [
     'name'        => 'home-hero',
     'title'       => __('Home hero', $textdomain),
     'description' => __('Перший блок головна', $textdomain),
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
