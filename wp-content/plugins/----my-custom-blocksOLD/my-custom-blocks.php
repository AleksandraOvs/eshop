<?php
/*
Plugin Name: My custom Blocks
Description: Блоки Gutenberg
*/

if (!defined('ABSPATH')) exit;


if (!defined('ABSPATH')) exit;

add_action('init', function () {

    // 1️⃣ JS редактора
    wp_register_script(
        'my-custom-blocks-posts-slider-editor-script',
        plugins_url('blocks/posts-slider/index.js', __FILE__),
        ['wp-blocks', 'wp-element', 'wp-block-editor', 'wp-components'], // без wp-data для отладки
        '1.0',
        true
    );

    // 2️⃣ Стили редактора
    wp_register_style(
        'my-custom-blocks-posts-slider-editor-style',
        plugins_url('blocks/posts-slider/editor.css', __FILE__),
        [],
        '1.0'
    );

    // 3️⃣ Стили фронта
    wp_register_style(
        'my-custom-blocks-posts-slider-style',
        plugins_url('blocks/posts-slider/style.css', __FILE__),
        [],
        '1.0'
    );

    wp_register_script(
        'my-custom-blocks-posts-slider-frontend-script',
        plugins_url('blocks/posts-slider/frontend.js', __FILE__),
        [],
        '1.0',
        true
    );


    // 4️⃣ Регистрируем блок
    register_block_type(__DIR__ . '/blocks/posts-slider', [
        'editor_script' => 'my-custom-blocks-posts-slider-editor-script',
        'editor_style'  => 'my-custom-blocks-posts-slider-editor-style',
        'style'         => 'my-custom-blocks-posts-slider-style',
        'render_callback' => function ($attributes) {
            $render_file = __DIR__ . '/blocks/posts-slider/render.php';
            if (!file_exists($render_file)) return '';
            return include $render_file; // render.php возвращает готовый HTML
        }
    ]);
});

add_action('wp_enqueue_scripts', function () {
    if (!is_singular()) return;
    global $post;
    if (!$post || !has_block('my-custom-blocks/posts-slider', $post->post_content)) return;

    wp_enqueue_style('swiper');
    wp_enqueue_script('swiper');

    wp_enqueue_style('my-custom-blocks-posts-slider-style');
    wp_enqueue_script('my-custom-blocks-posts-slider-frontend-script');
});

// ------------------------------
// ------------------------------
// 1️⃣ Регистрация динамического блока Pics Slider
add_action('init', function () {

    register_block_type(__DIR__ . '/blocks/pics-slider');

    wp_register_script(
        'my-custom-blocks-pics-slider-editor-script',
        plugins_url('blocks/pics-slider/index.js', __FILE__),
        ['wp-blocks', 'wp-element', 'wp-block-editor', 'wp-components'],
        '1.0',
        true
    );

    wp_register_style(
        'my-custom-blocks-pics-slider-editor-style',
        plugins_url('blocks/pics-slider/editor.css', __FILE__),
        [],
        '1.0'
    );

    wp_register_style(
        'my-custom-blocks-pics-slider-style',
        plugins_url('blocks/pics-slider/frontend.css', __FILE__),
        [],
        '1.0'
    );
});

// ------------------------------
// 3️⃣ Скрипты и стили фронтенда
add_action('wp_enqueue_scripts', function () {
    global $post;
    if (!$post || empty($post->post_content)) return;

    if (!has_block('my-custom-blocks/pics-slider', $post->post_content)) return;

    // CSS фронтенда
    wp_enqueue_style(
        'my-custom-blocks-pics-slider-style',
        plugins_url('blocks/pics-slider/frontend.css', __FILE__),
        [],
        '1.0'
    );

    // Swiper (если еще не подключен)
    // wp_register_style(
    //     'swiper',
    //     'https://cdn.jsdelivr.net/npm/swiper@10/swiper-bundle.min.css',
    //     [],
    //     '10.0.0'
    // );
    // wp_register_script(
    //     'swiper',
    //     'https://cdn.jsdelivr.net/npm/swiper@10/swiper-bundle.min.js',
    //     [],
    //     '10.0.0',
    //     true
    // );
    // wp_enqueue_style('swiper');
    // wp_enqueue_script('swiper');

    // JS фронтенда
    wp_register_script(
        'my-custom-blocks-pics-slider-frontend-script',
        plugins_url('blocks/pics-slider/frontend.js', __FILE__),
        [],
        '1.0',
        true
    );
    wp_enqueue_script('my-custom-blocks-pics-slider-frontend-script');
});

// Регистрируем блок динамически
add_action('init', function () {
    register_block_type(__DIR__ . '/blocks/product-slider', [
        'render_callback' => function ($attributes) {

            // Буферизация рендеринга блока
            $render_file = __DIR__ . '/blocks/product-slider/render.php';
            if (!file_exists($render_file)) return '';

            ob_start();
            include $render_file;
            return ob_get_clean();
        }
    ]);
});

// ==============================
// Недавно просмотренные товары
// ==============================
add_action('init', function () {

    register_block_type(__DIR__ . '/blocks/recently-viewed-products');
});



// Слайдер категорий
add_action('init', function () {
    register_block_type(__DIR__ . '/blocks/categories-slider', [
        'render_callback' => function ($attributes) {
            $render_file = __DIR__ . '/blocks/categories-slider/render.php';
            if (!file_exists($render_file)) return '';

            ob_start();
            include $render_file;
            return ob_get_clean();
        }
    ]);
});

add_action('wp_enqueue_scripts', function () {
    if (!is_singular()) return; // только для страниц/постов
    global $post;
    if (!$post || empty($post->post_content)) return;

    // Проверяем наличие блока
    if (!has_block('my-custom-blocks/categories-slider', $post->post_content)) return;

    // Подключаем CSS блока
    wp_enqueue_style(
        'my-cat-slider-styles',
        plugins_url('blocks/categories-slider/cat-slider-style.css', __FILE__),
        [],
        '1.0'
    );

    // Подключаем JS блока
    wp_enqueue_script(
        'my-cat-slider-init',
        plugins_url('blocks/categories-slider/cat-slider.js', __FILE__),
        [], // зависимость от Swiper
        '1.0',
        true
    );
});

add_action('rest_api_init', function () {
    register_rest_field('product_cat', 'image', [
        'get_callback' => function ($term) {
            $thumbnail_id = get_term_meta($term['id'], 'thumbnail_id', true);
            if ($thumbnail_id) {
                $img = wp_get_attachment_image_src($thumbnail_id, 'medium');
                return [
                    'id' => $thumbnail_id,
                    'src' => $img ? $img[0] : '',
                ];
            } else {
                // плейсхолдер
                return [
                    'id' => 0,
                    'src' => plugins_url('blocks/_images/placeholder.svg', __FILE__),
                ];
            }
        },
        'schema' => null,
    ]);
});


// Стили для редактора (админки)
add_action('enqueue_block_editor_assets', function () {
    wp_enqueue_style(
        'my-slider-editor-styles',
        plugins_url('blocks/editor-style.css', __FILE__),
        [],
        '1.0'
    );
});


function track_post_views()
{
    if (!is_single()) return;

    global $post;
    if (!$post) return;

    set_post_views($post->ID);
}
add_action('wp_head', 'track_post_views');
