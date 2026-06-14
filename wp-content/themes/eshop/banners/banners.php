<?php
add_action('init', function () {
    register_post_type('banners', [
        'labels' => [
            'name' => 'Баннеры',
            'singular_name' => 'Баннер',
        ],
        'public' => true,
        'show_in_rest' => true, // важно для Gutenberg
        'supports' => ['title', 'editor', 'page-attributes'],
        'menu_icon' => 'dashicons-images-alt2',

    ]);
});


//carbon choose area

add_action('carbon_fields_register_fields', function () {

    \Carbon_Fields\Container::make('post_meta', 'Настройки баннера')
        ->where('post_type', '=', 'banners')
        ->add_fields([
            \Carbon_Fields\Field::make('set', 'banner_display', 'Где показывать')
                ->add_options([
                    'all'      => 'На всех страницах (кроме главной)',
                    'shop'     => 'Страница магазина',
                    'category' => 'Категории товаров',
                    'product'  => 'Страница товара',
                ])
        ]);
});


//condition function
function get_active_banner()
{

    $banners = get_posts([
        'post_type' => 'banners',
        'posts_per_page' => -1,
        'post_status' => 'publish',
        'orderby' => 'menu_order',
        'order' => 'ASC'
    ]);

    if (!$banners) return null;

    $matched = [
        'product'  => null,
        'category' => null,
        'shop'     => null,
        'all'      => null,
    ];

    foreach ($banners as $banner) {

        $rules = carbon_get_post_meta($banner->ID, 'banner_display');
        if (!$rules) continue;

        // product (highest priority)
        if (in_array('product', $rules) && is_product()) {
            $matched['product'] = $banner;
            continue;
        }

        // category
        if (in_array('category', $rules) && is_product_category()) {
            $matched['category'] = $banner;
            continue;
        }

        // shop
        if (in_array('shop', $rules) && is_shop()) {
            $matched['shop'] = $banner;
            continue;
        }

        // all (lowest priority)
        if (in_array('all', $rules) && !is_front_page()) {
            $matched['all'] = $banner;
        }
    }

    // строгий приоритет
    if ($matched['product']) return $matched['product'];
    if ($matched['category']) return $matched['category'];
    if ($matched['shop']) return $matched['shop'];
    if ($matched['all']) return $matched['all'];

    return null;
}

//editor styles
add_action('enqueue_block_editor_assets', function () {

    $screen = function_exists('get_current_screen') ? get_current_screen() : null;

    // показываем стили только в баннерах
    if (!$screen || $screen->post_type !== 'banners') {
        return;
    }

    wp_register_style('banner-editor-inline', false);
    wp_enqueue_style('banner-editor-inline');

    wp_add_inline_style('banner-editor-inline', '
        .top-banner {
  position: relative;
  min-height:80px;
  overflow: hidden;
}
.block-editor-block-list__block.wp-block.top-banner figure {
  position: absolute;
  top: 0;
  left: 0;
  width: 100%;
  height: 100%;
  z-index: 1;
}

.top-banner__content{
position:relative;
z-index:3;
max-width: 70%;
display:flex;
flex-direction:column;
gap: 10px;
padding:20px 0;
}

.top-banner__content p{
margin-bottom: 0;
}

.block-editor-block-list__block.wp-block.top-banner figure img {
  width: 100%;
  height: 100%;
  object-fit: cover;
  object-position: top center;
}
    ');
});

add_action('admin_notices', function () {

    $screen = get_current_screen();

    if (!$screen || $screen->post_type !== 'banners' || $screen->base !== 'edit') {
        return;
    }

    echo '<div class="notice notice-info" style="padding:10px 15px;">';

    echo '<strong>Баннеры:</strong><br><br>';

    echo 'Здесь управляются все баннеры сайта.<br>';
    echo 'Каждый баннер можно привязать к условиям показа:<br>';
    echo '• Страница магазина<br>';
    echo '• Категории товаров<br>';
    echo '• Страница товара<br>';
    echo '• Глобальные (везде, кроме главной)<br><br>';

    echo '<strong>Приоритет отображения:</strong><br>';
    echo 'Товар → Категория → Магазин → Все страницы<br><br>';

    echo '<em>Используется для динамического вывода на сайте.</em>';

    echo '</div>';
});
