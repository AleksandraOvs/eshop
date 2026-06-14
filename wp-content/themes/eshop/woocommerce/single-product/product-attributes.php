<?php
defined('ABSPATH') || exit;

global $product;

if (! $product) {
    return;
}

$attributes = $product->get_attributes();

if (empty($attributes)) {
    return;
}
?>

<div class="woocommerce-product-attributes">
    <?php foreach ($attributes as $attribute_key => $attribute) :

        if ($attribute->is_taxonomy()) {
            $terms = wc_get_product_terms($product->get_id(), $attribute->get_name(), ['fields' => 'names']);
            $value = implode(', ', $terms);
            $label = wc_attribute_label($attribute->get_name());
        } else {
            $value = implode(', ', $attribute->get_options());
            $label = $attribute->get_name();
        }
    ?>
        <div class="woocommerce-product-attributes-item">
            <div class="woocommerce-product-attributes-item__label">
                <?php echo esc_html($label); ?>
            </div>

            <div class="woocommerce-product-attributes-item__value">
                <?php echo esc_html($value); ?>
            </div>
        </div>

    <?php endforeach; ?>
</div>