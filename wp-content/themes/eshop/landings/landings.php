<?php

/**
 * =========================
 * CPT: Landing
 * =========================
 */
add_action('init', function () {

    register_post_type('landing', [
        'labels' => [
            'name' => 'Лендинги',
            'singular_name' => 'Лендинг',
        ],
        'public' => true,
        'show_in_rest' => true,
        'supports' => ['title', 'editor', 'thumbnail'],
        'menu_icon' => 'dashicons-welcome-widgets-menus',
    ]);
});


/**
 * =========================
 * Carbon Fields: привязка к категории
 * =========================
 */
add_action('carbon_fields_register_fields', function () {

    \Carbon_Fields\Container::make('post_meta', 'Настройки лендинга')
        ->where('post_type', '=', 'landing')
        ->add_fields([
            \Carbon_Fields\Field::make('association', 'landing_category', 'Категория товаров')
                ->set_types([
                    [
                        'type' => 'term',
                        'taxonomy' => 'product_cat',
                    ]
                ])
        ]);
});


/**
 * =========================
 * Получение лендинга по категории товара
 * (с учётом родителя)
 * =========================
 */
function get_landing_by_product_category($product_id)
{
    $terms = get_the_terms($product_id, 'product_cat');

    if (empty($terms) || is_wp_error($terms)) {
        return false;
    }

    // сначала самые глубокие категории
    usort($terms, function ($a, $b) {
        return $b->parent - $a->parent;
    });

    foreach ($terms as $term) {

        $current = $term;

        while ($current) {

            $landings = get_posts([
                'post_type'      => 'landing',
                'posts_per_page' => -1,
                'post_status'    => 'publish',
            ]);

            foreach ($landings as $landing) {

                $cats = carbon_get_post_meta($landing->ID, 'landing_category');

                if (!empty($cats)) {
                    foreach ($cats as $cat) {

                        if ((int) $cat['id'] === (int) $current->term_id) {
                            return $landing->ID;
                        }
                    }
                }
            }

            $current = $current->parent
                ? get_term($current->parent, 'product_cat')
                : false;
        }
    }

    return false;
}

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

            $product_id = get_queried_object_id();

            $landing_id = get_landing_by_product_category($product_id);

            if ($landing_id) {
                echo '<div class="product-landing">';
                echo apply_filters(
                    'the_content',
                    get_post_field('post_content', $landing_id)
                );
                echo '</div>';
            } else {
                echo '<p>Описание отсутствует</p>';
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

add_action('admin_notices', function () {

    $screen = get_current_screen();

    if (!$screen || $screen->post_type !== 'landing' || $screen->base !== 'edit') {
        return;
    }

    echo '<div class="notice notice-info" style="padding:10px 15px;">';

    echo '<strong>Лендинги:</strong><br><br>';

    echo 'Здесь отображаются лендинги для товаров.<br>';
    echo 'Каждый лендинг привязывается к категории товаров с помощью полей на странице редактирования лендинга.<br>';
    echo 'Приоритет: дочерняя категория → родительская.<br><br>';

    echo '<em>Редактирование лендинга происходит через Gutenberg.</em>';

    echo '</div>';
});
