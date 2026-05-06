<?php
if (!function_exists('pbt_the_breadcrumbs')) {
    function pbt_the_breadcrumbs() {
        if (is_front_page()) {
            return;
        }

        $items = [];
        $home_url = home_url('/');
        $home_label = __('Головна', 'pbt');

        $items[] = [
            'label' => $home_label,
            'url'   => $home_url,
        ];

        if (is_home()) {
            $page_for_posts = (int) get_option('page_for_posts');

            if ($page_for_posts) {
                $items[] = [
                    'label' => get_the_title($page_for_posts),
                    'url'   => '',
                ];
            } else {
                $items[] = [
                    'label' => __('Блог', 'pbt'),
                    'url'   => '',
                ];
            }
        } elseif (is_page()) {
            $page_id = get_queried_object_id();
            $ancestors = array_reverse(get_post_ancestors($page_id));

            foreach ($ancestors as $ancestor_id) {
                $items[] = [
                    'label' => get_the_title($ancestor_id),
                    'url'   => get_permalink($ancestor_id),
                ];
            }

            $items[] = [
                'label' => get_the_title($page_id),
                'url'   => '',
            ];
        } elseif (is_singular()) {
            $post_id = get_queried_object_id();
            $post_type = get_post_type($post_id);
            $post_type_object = get_post_type_object($post_type);

            if ($post_type === 'post') {
                $page_for_posts = (int) get_option('page_for_posts');

                if ($page_for_posts) {
                    $items[] = [
                        'label' => get_the_title($page_for_posts),
                        'url'   => get_permalink($page_for_posts),
                    ];
                } else {
                    $items[] = [
                        'label' => __('Блог', 'pbt'),
                        'url'   => get_post_type_archive_link('post'),
                    ];
                }
            } elseif ($post_type_object) {
                if (!empty($post_type_object->has_archive)) {
                    $archive_label = apply_filters(
                        'pbt_breadcrumb_archive_label',
                        $post_type_object->labels->name,
                        $post_type,
                        $post_id
                    );

                    $items[] = [
                        'label' => $archive_label,
                        'url'   => get_post_type_archive_link($post_type),
                    ];
                }

                if (is_post_type_hierarchical($post_type)) {
                    $ancestors = array_reverse(get_post_ancestors($post_id));

                    foreach ($ancestors as $ancestor_id) {
                        $items[] = [
                            'label' => get_the_title($ancestor_id),
                            'url'   => get_permalink($ancestor_id),
                        ];
                    }
                }
            }

            $items[] = [
                'label' => get_the_title($post_id),
                'url'   => '',
            ];
        } elseif (is_post_type_archive()) {
            $post_type = get_query_var('post_type');

            if (is_array($post_type)) {
                $post_type = reset($post_type);
            }

            $post_type_object = get_post_type_object($post_type);

            if ($post_type_object) {
                $items[] = [
                    'label' => $post_type_object->labels->name,
                    'url'   => '',
                ];
            }
        } elseif (is_category() || is_tag() || is_tax()) {
            $term = get_queried_object();

            if ($term && !is_wp_error($term)) {
                $taxonomy = get_taxonomy($term->taxonomy);

                if ($taxonomy && !empty($taxonomy->object_type) && !in_array($term->taxonomy, ['category', 'post_tag'], true)) {
                    $related_post_type = $taxonomy->object_type[0];
                    $post_type_object = get_post_type_object($related_post_type);

                    if ($post_type_object && !empty($post_type_object->has_archive)) {
                        $items[] = [
                            'label' => $post_type_object->labels->name,
                            'url'   => get_post_type_archive_link($related_post_type),
                        ];
                    }
                }

                if (!empty($term->parent)) {
                    $parents = array_reverse(get_ancestors($term->term_id, $term->taxonomy, 'taxonomy'));

                    foreach ($parents as $parent_id) {
                        $parent_term = get_term($parent_id, $term->taxonomy);

                        if ($parent_term && !is_wp_error($parent_term)) {
                            $items[] = [
                                'label' => $parent_term->name,
                                'url'   => get_term_link($parent_term),
                            ];
                        }
                    }
                }

                $items[] = [
                    'label' => $term->name,
                    'url'   => '',
                ];
            }
        } elseif (is_search()) {
            $items[] = [
                /* translators: %s: пошуковий запит */
                'label' => sprintf(__('Пошук: %s', 'pbt'), get_search_query()),
                'url'   => '',
            ];
        } elseif (is_404()) {
            $items[] = [
                'label' => __('Сторінку не знайдено', 'pbt'),
                'url'   => '',
            ];
        } elseif (is_author()) {
            $author = get_queried_object();

            if ($author) {
                $items[] = [
                    /* translators: %s: імʼя автора */
                'label' => sprintf(__('Автор: %s', 'pbt'), $author->display_name),
                    'url'   => '',
                ];
            }
        } elseif (is_year()) {
            $items[] = [
                'label' => get_query_var('year'),
                'url'   => '',
            ];
        } elseif (is_month()) {
            $items[] = [
                'label' => get_the_date('F Y'),
                'url'   => '',
            ];
        } elseif (is_day()) {
            $items[] = [
                'label' => get_the_date(),
                'url'   => '',
            ];
        }

        if (count($items) < 2) {
            return;
        }
        ?>
        <nav class="breadcrumbs" aria-label="<?php esc_attr_e('Хлібні крихти', 'pbt'); ?>">
            <div class="container">
                <ol class="breadcrumbs__list" itemscope itemtype="https://schema.org/BreadcrumbList">
                    <?php foreach ($items as $index => $item) : ?>
                        <?php
                        $position = $index + 1;
                        $is_current = ($position === count($items));
                        ?>
                        <li
                            class="breadcrumbs__item<?php echo $is_current ? ' breadcrumbs__item--current' : ''; ?>"
                            itemprop="itemListElement"
                            itemscope
                            itemtype="https://schema.org/ListItem"
                        >
                            <?php if (!$is_current && !empty($item['url'])) : ?>
                                <a class="breadcrumbs__link" href="<?php echo esc_url($item['url']); ?>" itemprop="item">
                                    <span itemprop="name"><?php echo esc_html($item['label']); ?></span>
                                </a>
                            <?php else : ?>
                                <span class="breadcrumbs__current" aria-current="page" itemprop="name">
                                    <?php echo esc_html($item['label']); ?>
                                </span>
                            <?php endif; ?>

                            <meta itemprop="position" content="<?php echo esc_attr($position); ?>">
                        </li>
                    <?php endforeach; ?>
                </ol>
            </div>
        </nav>
        <?php
    }
}
