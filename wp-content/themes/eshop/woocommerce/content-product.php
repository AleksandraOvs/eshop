<?php
defined('ABSPATH') || exit;

global $product;

if (! is_a($product, WC_Product::class) || ! $product->is_visible()) {
    return;
}

$product_id = $product->get_id();
$product_link = get_permalink($product_id);
?>

<li <?php wc_product_class('product-item', $product); ?>>

    <div class="product-image">
        <a href="<?php echo esc_url($product_link); ?>">
            <?php
            // картинка товара
            echo $product->get_image('woocommerce_thumbnail');
            ?>
        </a>
    </div>

    <div class="product-content">

        <h3>
            <a href="<?php echo esc_url($product_link); ?>">
                <?php echo esc_html($product->get_name()); ?>
            </a>
        </h3>

        <div class="product-add-to-cart">

            <?php
            // кнопка "в корзину" (с AJAX)
            woocommerce_template_loop_add_to_cart();
            ?>

            <div class="price">
                <?php echo $product->get_price_html(); ?>
            </div>

        </div>

    </div>

</li>