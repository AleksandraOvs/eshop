<?php
defined('ABSPATH') || exit;

if (! $product_attributes) {
	return;
}
?>

<div class="woocommerce-product-attributes" aria-label="<?php esc_attr_e('Product Details', 'woocommerce'); ?>">
	<?php foreach ($product_attributes as $product_attribute_key => $product_attribute) : ?>
		<div class="woocommerce-product-attributes-item woocommerce-product-attributes-item--<?php echo esc_attr($product_attribute_key); ?>">

			<div class="woocommerce-product-attributes-item__label">
				<?php echo wp_kses_post($product_attribute['label']); ?>
			</div>

			<div class="woocommerce-product-attributes-item__value">
				<?php echo wp_kses_post($product_attribute['value']); ?>
			</div>

		</div>
	<?php endforeach; ?>
</div>