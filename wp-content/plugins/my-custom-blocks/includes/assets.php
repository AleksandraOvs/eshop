<?php
if (!defined('ABSPATH')) exit;
/**
 * 📌 Стили для редактора (Gutenberg)
 */
add_action('enqueue_block_editor_assets', function () {

    wp_enqueue_style(
        'mcb-editor-style',
        MCB_URL . 'editor-style.css', // файл в корне плагина
        [],
        '1.0'
    );
});
/**
 * Подключение Swiper + ассетов блоков
 */
add_action('wp_enqueue_scripts', function () {

    if (!is_singular()) return;

    global $post;
    if (!$post || empty($post->post_content)) return;

    $content = $post->post_content;

    /**
     * 📌 Swiper (глобально для всех слайдеров)
     */
    // if (
    //     has_block('my-custom-blocks/posts-slider', $content) ||
    //     has_block('my-custom-blocks/pics-slider', $content) ||
    //     has_block('my-custom-blocks/categories-slider', $content)
    // ) {
    //     wp_enqueue_style('swiper');
    //     wp_enqueue_script('swiper');
    // }

    /**
     * 📌 Product slider
     */
    if (has_block('my-custom-blocks/product-slider', $content)) {
        wp_enqueue_style(
            'mcb-product-slider-style',
            MCB_URL . 'blocks/product-slider/slider-style.css',
            [],
            '1.0'
        );

        wp_enqueue_script(
            'mcb-product-slider',
            MCB_URL . 'blocks/product-slider/slider.js',
            [],
            '1.0',
            true
        );
    }

    /**
     * 📌 Posts slider
     */
    if (has_block('my-custom-blocks/posts-slider', $content)) {
        wp_enqueue_style(
            'mcb-posts-slider-style',
            MCB_URL . 'blocks/posts-slider/style.css',
            [],
            '1.0'
        );

        wp_enqueue_script(
            'mcb-posts-slider-frontend',
            MCB_URL . 'blocks/posts-slider/frontend.js',
            [],
            '1.0',
            true
        );
    }

    /**
     * 📌 Pics slider
     */
    if (has_block('my-custom-blocks/pics-slider', $content)) {
        wp_enqueue_style(
            'mcb-pics-slider-style',
            MCB_URL . 'blocks/pics-slider/frontend.css',
            [],
            '1.0'
        );

        wp_enqueue_script(
            'mcb-pics-slider-frontend',
            MCB_URL . 'blocks/pics-slider/frontend.js',
            [],
            '1.0',
            true
        );
    }

    /**
     * 📌 Categories slider
     */
    if (has_block('my-custom-blocks/categories-slider', $content)) {
        wp_enqueue_style(
            'mcb-categories-slider-style',
            MCB_URL . 'blocks/categories-slider/cat-slider-style.css',
            [],
            '1.0'
        );

        wp_enqueue_script(
            'mcb-categories-slider',
            MCB_URL . 'blocks/categories-slider/cat-slider.js',
            [],
            '1.0',
            true
        );
    }

    /**
     * 📌 Recently viewed
     */
    if (has_block('my-custom-blocks/recently-viewed-products', $content)) {
        wp_enqueue_style(
            'mcb-rv-products-style',
            MCB_URL . 'blocks/recently-viewed-products/recently-slider-style.css',
            [],
            '1.0'
        );

        wp_enqueue_script(
            'mcb-rv-products-slider',
            MCB_URL . 'blocks/recently-viewed-products/recently-slider.js',
            [],
            '1.0',
            true
        );
    }
});
