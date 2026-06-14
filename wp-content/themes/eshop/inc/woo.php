<?php
defined('ABSPATH') || exit;

/**
 * =========================
 * SKU и теги товара под заголовком
 * =========================
 */
add_action('woocommerce_single_product_summary', 'post_header_info', 6);

function post_header_info()
{
    global $product;

    if (!$product) return;

    // SKU
    $sku = $product->get_sku();
    if ($sku) {
        echo '<div class="product-sku">Артикул: ' . esc_html($sku) . '</div>';
    }

    // Теги
    echo wc_get_product_tag_list(
        $product->get_id(),
        ', ',
        '<div class="product-tags">',
        '</div>'
    );
}

//не выводить meta на странице товара 
remove_action('woocommerce_single_product_summary', 'woocommerce_template_single_meta', 40);

//надпись на кнопке для вариативных товаров

add_filter('woocommerce_product_add_to_cart_text', 'custom_variable_add_to_cart_text', 10, 2);

function custom_variable_add_to_cart_text($text, $product)
{
    if ($product->is_type('variable')) {
        return 'Перейти';
    }
    return $text;
}

//цена "от ..." для вариативных товаров

add_filter('woocommerce_variable_price_html', 'custom_variable_price_from', 10, 2);

function custom_variable_price_from($price, $product)
{
    if ($product->is_type('variable')) {

        $min_price = $product->get_variation_price('min', true);

        if ($min_price) {
            $price = 'от ' . wc_price($min_price);
        }
    }

    return $price;
}

add_filter('woocommerce_hide_invisible_variations', '__return_false');
add_filter('woocommerce_available_variation', function ($data, $product, $variation) {
    $data['price_html'] = $variation->get_price_html();
    return $data;
}, 10, 3);


//кнопки для простого товара 
add_action('woocommerce_after_add_to_cart_button', function () {

    global $product;
    if (!$product || !$product->is_type('simple')) return;
?>

    <button type="button"
        class="btn one-click-button"
        data-product-id="<?php echo $product->get_id(); ?>">
        Купить в 1 клик
    </button>

    <button type="button"
        class="btn trade-button"
        data-product-id="<?php echo $product->get_id(); ?>">
        Получить по trade-in
    </button>

<?php
}, 20);

//кнопки для вариативного товара 
add_action('woocommerce_after_single_variation', function () {

    global $product;
    if (!$product || !$product->is_type('variable')) return;
?>

    <button type="button"
        class="btn one-click-button"
        data-product-id="<?php echo $product->get_id(); ?>">
        Купить в 1 клик
    </button>

    <button type="button"
        class="btn trade-button"
        data-product-id="<?php echo $product->get_id(); ?>">
        Получить по trade-in
    </button>

<?php
}, 20);

//общий wrapper - просто товар 
add_action('woocommerce_before_add_to_cart_button', function () {
    echo '<div class="product-buy-actions-wrapper">';
}, 5);

add_action('woocommerce_after_add_to_cart_button', function () {
    echo '</div>';
}, 50);

//убирает quantity только на single product:

add_filter('woocommerce_is_sold_individually', function ($return, $product) {
    if (is_product()) {
        return true;
    }
    return $return;
}, 10, 2);
