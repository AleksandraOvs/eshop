
<?php
add_filter('woocommerce_product_tabs', function ($tabs) {

    /**
     * =========================
     * УДАЛЯЕМ стандартное описание
     * =========================
     */
    if (isset($tabs['description'])) {
        unset($tabs['description']);
    }

    /**
     * =========================
     * ПЕРЕИМЕНОВАНИЕ ХАРАКТЕРИСТИК
     * =========================
     */
    if (isset($tabs['additional_information'])) {
        $tabs['additional_information']['title'] = 'Характеристики';
    }

    /**
     * =========================
     * ОПИСАНИЕ (лендинг)
     * =========================
     */
    $tabs['landing_description'] = [
        'title'    => 'Описание',
        'callback' => function () {

            global $post;

            $landing_id = get_landing_by_product_category($post->ID);

            if ($landing_id) {
                echo '<div class="product-landing">';
                echo apply_filters(
                    'the_content',
                    get_post_field('post_content', $landing_id)
                );
                echo '</div>';
            }
        }
    ];

    /**
     * =========================
     * ЖЁСТКО ЗАДАЁМ ПОРЯДОК
     * =========================
     */
    $ordered_tabs = [];

    // 1. Описание
    if (isset($tabs['landing_description'])) {
        $ordered_tabs['landing_description'] = $tabs['landing_description'];
    }

    // 2. Характеристики
    if (isset($tabs['additional_information'])) {
        $ordered_tabs['additional_information'] = $tabs['additional_information'];
    }

    // 3. Остальные вкладки (если есть)
    foreach ($tabs as $key => $tab) {
        if (!isset($ordered_tabs[$key])) {
            $ordered_tabs[$key] = $tab;
        }
    }

    return $ordered_tabs;
}, 99);


/**
 * =========================
 * Удаляем отзывы
 * =========================
 */
add_filter('woocommerce_product_tabs', function ($tabs) {

    if (isset($tabs['reviews'])) {
        unset($tabs['reviews']);
    }

    return $tabs;
}, 100);

/**
 * =========================
 * Удаляем отзывы
 * =========================
 */
add_filter('woocommerce_product_tabs', function ($tabs) {

    if (isset($tabs['reviews'])) {
        unset($tabs['reviews']);
    }

    return $tabs;
}, 100);
