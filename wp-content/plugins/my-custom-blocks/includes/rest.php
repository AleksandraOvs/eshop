<?php
if (!defined('ABSPATH')) exit;

/**
 * Добавляем изображение категории товара в REST API
 */
add_action('rest_api_init', function () {

    register_rest_field('product_cat', 'image', [
        'get_callback' => function ($term) {

            $thumbnail_id = get_term_meta($term['id'], 'thumbnail_id', true);

            if ($thumbnail_id) {
                $img = wp_get_attachment_image_src($thumbnail_id, 'medium');

                return [
                    'id'  => $thumbnail_id,
                    'src' => $img ? $img[0] : '',
                ];
            }

            return [
                'id'  => 0,
                'src' => MCB_URL . 'blocks/_images/placeholder.svg',
            ];
        },
        'schema' => null,
    ]);
});
