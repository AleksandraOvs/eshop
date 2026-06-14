<?php

defined('ABSPATH') || exit;

/**
 * WooCommerce router template
 * Перенаправляет вывод в кастомный шаблон архива
 */

if (
    is_shop() ||
    is_product_taxonomy()
) {
    wc_get_template('archive-custom.php');
    return;
}

get_header('shop');

if (!is_front_page()) {
    get_template_part('template-parts/page-header');
}
?>
<div class="woocommerce-page__content">
    <div class="container">

        <?php woocommerce_content(); ?>

        <?php
        /**
         * Закрывающие теги + сайдбар (если есть)
         */
        do_action('woocommerce_after_main_content');
        ?>

    </div>
</div>
<?php
get_footer('shop');
