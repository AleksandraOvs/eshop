<?php
defined('ABSPATH') || exit;
global $product;
?>

<div class="product-buy-block">



    <!-- Цена -->
    <div class="product-buy-block__price">
        <?php woocommerce_template_single_price(); ?>
    </div>

    <!-- Наличие -->
    <div class="product-buy-block__stock">
        <?php wc_get_stock_html($product); ?>
    </div>

    <!-- Кнопки (твои кастомные) -->
    <div class="product-buy-block__actions">
        <button class="btn popup-open" data-popup="one">Купить в 1 клик</button>
    </div>

    <!-- Форма добавления в корзину -->
    <div class="product-buy-block__form">
        <?php
        if ($product->is_type('variable')) {

            $attributes = $product->get_variation_attributes();
            $available_variations = $product->get_available_variations();
            $selected_attributes = $product->get_default_attributes();

            wc_get_template(
                'single-product/add-to-cart/variable.php',
                [
                    'available_variations' => $available_variations,
                    'attributes' => $attributes,
                    'selected_attributes' => $selected_attributes,
                ]
            );
        } elseif ($product->is_type('simple')) {
            wc_get_template('single-product/add-to-cart/simple.php');
        }
        ?>
    </div>

</div>

<script>
    jQuery(function($) {

        const stockBlock = $('.product-buy-block__stock');

        // при выборе вариации
        $('form.variations_form').on('found_variation', function(event, variation) {
            if (variation.availability_html) {
                stockBlock.html(variation.availability_html);
            }
        });

        // если сбросили вариацию
        $('form.variations_form').on('reset_data', function() {
            stockBlock.html('');
        });

    });
</script>