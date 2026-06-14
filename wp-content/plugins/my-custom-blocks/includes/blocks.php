<?php
if (!defined('ABSPATH')) exit;

/**
 * Регистрация всех Gutenberg блоков
 */
add_action('init', function () {

    // Posts Slider
    register_block_type(MCB_PATH . 'blocks/posts-slider');

    //Recently vieweved
    register_block_type(MCB_PATH . '/blocks/recently-viewed-products');

    // Pics Slider
    register_block_type(MCB_PATH . 'blocks/pics-slider');

    // Product Slider
    register_block_type(MCB_PATH . 'blocks/product-slider', [
        'render_callback' => function ($attributes, $content, $block) {

            $file = MCB_PATH . 'blocks/product-slider/render.php';
            if (!file_exists($file)) return '';

            ob_start();

            // ПРОБРАСЫВАЕМ атрибуты вручную
            include $file;

            return ob_get_clean();
        }
    ]);


    // Categories Slider
    register_block_type(MCB_PATH . 'blocks/categories-slider', [
        'render_callback' =>  function ($attributes) {
            $file = MCB_PATH . 'blocks/categories-slider/render.php';
            if (!file_exists($file)) return '';

            ob_start();
            include $file;
            return ob_get_clean();
        }
    ]);
});


add_filter('register_block_type_args', function ($args, $name) {

    // если есть заглавные буквы — логируем
    if (preg_match('/[A-Z]/', $name)) {

        error_log('❌ BLOCK NAME ERROR: ' . $name);

        // покажем стек вызова (кто вызвал)
        $trace = debug_backtrace(DEBUG_BACKTRACE_IGNORE_ARGS, 10);

        foreach ($trace as $i => $item) {
            if (isset($item['file'])) {
                error_log("   {$i}: " . $item['file'] . ':' . ($item['line'] ?? ''));
            }
        }
    }

    return $args;
}, 10, 2);
