<?php

defined('ABSPATH') || exit;

get_header('shop');
?>

<main id="primary" class="site-main woocommerce-page">

    <div class="woocommerce-page__content">

        <!-- 1. ЗАГОЛОВОК -->
        <div class="woocommerce-page__header">

            <?php get_template_part('template-parts/page-header'); ?>

            <div class="container">
                <h1 class="woocommerce-products-header__title page-title">
                    <?php woocommerce_page_title(); ?>
                </h1>
            </div>
        </div>

        <div class="archive-custom__top">
            <?php
            include_once ABSPATH . 'wp-admin/includes/plugin.php';

            if (is_plugin_active('wp-content/plugins/wp-shortcodes/wp-shortcodes.php')) {
                echo do_shortcode('[products_slider tags="1,2,3"]');
            }
            ?>
        </div>

        <!-- 2. ОСНОВНОЙ LAYOUT -->
        <div class="woocommerce-layout">
            <div class="container">

                <!-- TOOLBAR -->
                <?php if (woocommerce_product_loop()) : ?>
                    <div class="woocommerce-toolbar">

                        <button class="toggle-filter">
                            <div class="toggle-filter__icon">
                                <span></span>
                                <span></span>
                                <span></span>
                            </div>

                            <h3 class="filters-heading">Фильтры</h3>
                        </button>

                        <div class="woocommerce-toolbar__sorting">
                            <?php woocommerce_catalog_ordering(); ?>
                        </div>

                    </div>
                <?php endif; ?>

                <div class="woocommerce-layout__inner">
                    <!-- SIDEBAR -->
                    <aside class="woocommerce-layout__sidebar">
                        <div class="aside-head">
                            Фильтры
                            <svg width="12" height="12" viewBox="0 0 12 12" fill="none" xmlns="http://www.w3.org/2000/svg">
                                <path d="M0.75 10.75L10.75 0.75M0.75 0.75L10.75 10.75" stroke="white" stroke-width="1.5" stroke-linecap="round" />
                            </svg>
                        </div>
                        <?php if (is_active_sidebar('woocommerce-sidebar')) : ?>
                            <?php dynamic_sidebar('woocommerce-sidebar'); ?>
                        <?php else : ?>
                            <?php do_action('woocommerce_sidebar'); ?>
                        <?php endif; ?>
                    </aside>

                    <!-- CONTENT -->
                    <div class="woocommerce-layout__content">

                        <?php if (woocommerce_product_loop()) : ?>

                            <!-- ТОВАРЫ -->
                            <div class="woocommerce-products">
                                <?php woocommerce_product_loop_start(); ?>

                                <?php while (have_posts()) : the_post(); ?>
                                    <?php wc_get_template_part('content', 'product'); ?>
                                <?php endwhile; ?>

                                <?php woocommerce_product_loop_end(); ?>
                            </div>

                            <?php do_action('woocommerce_after_shop_loop'); ?>

                        <?php else : ?>

                            <?php do_action('woocommerce_no_products_found'); ?>

                        <?php endif; ?>

                    </div>
                </div>

            </div>

        </div>
    </div>

</main>

<?php
get_footer('shop');
