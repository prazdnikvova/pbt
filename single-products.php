<?php get_header(); ?>

<?php
$home_url = home_url('/');
$catalog_url = home_url('/products/');
?>
<nav class="breadcrumbs breadcrumbs--products" aria-label="<?php esc_attr_e('Хлібні крихти', 'pbt'); ?>">
    <div class="container">
        <ol class="breadcrumbs__list" itemscope itemtype="https://schema.org/BreadcrumbList">
            <li
                class="breadcrumbs__item"
                itemprop="itemListElement"
                itemscope
                itemtype="https://schema.org/ListItem"
            >
                <a class="breadcrumbs__link" href="<?php echo esc_url($home_url); ?>" itemprop="item">
                    <span itemprop="name"><?php esc_html_e('Головна', 'pbt'); ?></span>
                </a>
                <meta itemprop="position" content="1">
            </li>
                <li
                    class="breadcrumbs__item"
                    itemprop="itemListElement"
                    itemscope
                    itemtype="https://schema.org/ListItem"
                >
                    <a class="breadcrumbs__link" href="<?php echo esc_url($catalog_url); ?>" itemprop="item">
                        <span itemprop="name"><?php esc_html_e('Каталог', 'pbt'); ?></span>
                    </a>
                    <meta itemprop="position" content="2">
                </li>

                <li
                    class="breadcrumbs__item breadcrumbs__item--current"
                    itemprop="itemListElement"
                    itemscope
                    itemtype="https://schema.org/ListItem"
                >
                    <span class="breadcrumbs__current" aria-current="page" itemprop="name">
                        <?php the_title(); ?>
                    </span>
                    <meta itemprop="position" content="3">
                </li>
        </ol>
    </div>
</nav>

<?php the_content(); ?>

<?php get_footer(); ?>
