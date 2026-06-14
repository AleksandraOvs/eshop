<?php
if (!defined('ABSPATH')) exit;

$attributes = $block->attributes ?? [];
$limit = !empty($attributes['limit']) ? (int)$attributes['limit'] : 3;

/**
 * Получаем просмотренные товары
 */
$viewed = !empty($_COOKIE['woocommerce_recently_viewed'])
    ? explode('|', wp_unslash($_COOKIE['woocommerce_recently_viewed']))
    : [];

$viewed = array_filter(array_map('absint', $viewed));
$viewed = array_values(array_unique($viewed));
$viewed = array_reverse($viewed);
$viewed = array_slice($viewed, 0, $limit);

/**
 * Если нет просмотренных товаров
 */
if (empty($viewed)) {
    echo '<p>Нет просмотренных товаров</p>';
    return;
}

/**
 * Запрос товаров
 */
$query = new WP_Query([
    'post_type'      => 'product',
    'post__in'       => $viewed,
    'posts_per_page' => $limit,
    'orderby'        => 'post__in'
]);

if (!$query->have_posts()) {
    echo '<p>Нет товаров</p>';
    return;
}
?>

<h2>Вы недавно смотрели</h2>

<div class="swiper recently-viewed-products">
    <div class="swiper-wrapper">

        <?php while ($query->have_posts()) : $query->the_post();

            global $product;

            if (!$product) continue;
        ?>

            <div class="swiper-slide product-item">



                <div class="product-image">
                    <a href="<?php echo esc_url(get_permalink()); ?>">
                        <?php echo woocommerce_get_product_thumbnail(); ?>
                    </a>
                </div>

                <div class="product-content">
                    <h3 class="product-title">
                        <a href="<?php echo esc_url($product->get_permalink()); ?>">
                            <?php echo esc_html(get_the_title()); ?>
                        </a>
                    </h3>

                    <div class="product-add-to-cart">

                        <?php
                        echo apply_filters(
                            'woocommerce_loop_add_to_cart_link',
                            sprintf(
                                '<a href="%s" data-quantity="1" class="button add_to_cart_button ajax_add_to_cart" data-product_id="%s" data-product_sku="%s">%s</a>',
                                esc_url($product->add_to_cart_url()),
                                esc_attr($product->get_id()),
                                esc_attr($product->get_sku()),
                                esc_html($product->add_to_cart_text())
                            ),
                            $product
                        );
                        ?>

                        <div class="price">
                            <?php echo wp_kses_post($product->get_price_html()); ?>
                        </div>
                    </div>

                </div>


            </div>

        <?php endwhile; ?>

    </div>
</div>

<?php
wp_reset_postdata();
