<?php

/**
 * Variable product add to cart
 *
 * This template can be overridden by copying it to yourtheme/woocommerce/single-product/add-to-cart/variable.php.
 *
 * HOWEVER, on occasion WooCommerce will need to update template files and you
 * (the theme developer) will need to copy the new files to your theme to
 * maintain compatibility. We try to do this as little as possible, but it does
 * happen. When this occurs the version of the template file will be bumped and
 * the readme will list any important changes.
 *
 * @see https://woocommerce.com/document/template-structure/
 * @package WooCommerce\Templates
 * @version 9.6.0
 */

defined('ABSPATH') || exit;

global $product;

$attribute_keys  = array_keys($attributes);
$variations_json = wp_json_encode($available_variations);
$variations_attr = function_exists('wc_esc_json') ? wc_esc_json($variations_json) : _wp_specialchars($variations_json, ENT_QUOTES, 'UTF-8', true);

do_action('woocommerce_before_add_to_cart_form'); ?>

<?php
// echo '<pre>';
// var_dump($available_variations);
// echo '</pre>';
?>
<form class="variations_form cart" action="<?php echo esc_url(apply_filters('woocommerce_add_to_cart_form_action', $product->get_permalink())); ?>" method="post" enctype='multipart/form-data' data-product_id="<?php echo absint($product->get_id()); ?>" data-product_variations="<?php echo $variations_attr; // WPCS: XSS ok. 
																																																																						?>">
	<?php do_action('woocommerce_before_variations_form'); ?>

	<?php if (empty($available_variations) && false !== $available_variations) : ?>
		<p class="stock out-of-stock"><?php echo esc_html(apply_filters('woocommerce_out_of_stock_message', __('This product is currently out of stock and unavailable.', 'woocommerce'))); ?></p>
	<?php else : ?>
		<div class="variations">
			<?php foreach ($attributes as $attribute_name => $options) : ?>

				<div class="variation-row">

					<div class="variation-label">
						<label for="<?php echo esc_attr(sanitize_title($attribute_name)); ?>">
							<?php echo wc_attribute_label($attribute_name); ?>
						</label>
					</div>

					<div class="variation-value">
						<?php
						wc_dropdown_variation_attribute_options(
							array(
								'options'   => $options,
								'attribute' => $attribute_name,
								'product'   => $product,
							)
						);

						echo end($attribute_keys) === $attribute_name
							? wp_kses_post(apply_filters(
								'woocommerce_reset_variations_link',
								'<a class="reset_variations" href="#" aria-label="' . esc_attr__('Clear options', 'woocommerce') . '">' . esc_html__('Clear', 'woocommerce') . '</a>'
							))
							: '';
						?>
					</div>

				</div>

			<?php endforeach; ?>
		</div>
		<div class="reset_variations_alert screen-reader-text" role="alert" aria-live="polite" aria-relevant="all"></div>
		<?php do_action('woocommerce_after_variations_table'); ?>

		<div class="product-price_wrap">


			<div class="single_variation_wrap__price">
				<div class="woocommerce-variation single_variation" role="alert" aria-relevant="additions"></div>

				<div class="stock-label">
					В наличии
				</div>
			</div>


			<div class="woocommerce-variation-add-to-cart variations_button">

				<div class="product-buy-actions-wrapper">

					<div class="quantity">
						<?php woocommerce_quantity_input(); ?>
					</div>

					<button type="submit" class="single_add_to_cart_button button alt">
						В корзину
						<div class="cart-icon">
							<svg width="18" height="18" viewBox="0 0 18 18" fill="none" xmlns="http://www.w3.org/2000/svg">
								<path d="M7.25 17.25C8.07843 17.25 8.75 16.5784 8.75 15.75C8.75 14.9216 8.07843 14.25 7.25 14.25C6.42157 14.25 5.75 14.9216 5.75 15.75C5.75 16.5784 6.42157 17.25 7.25 17.25Z" stroke="white" stroke-width="1.5" />
								<path d="M14.25 17.25C15.0784 17.25 15.75 16.5784 15.75 15.75C15.75 14.9216 15.0784 14.25 14.25 14.25C13.4216 14.25 12.75 14.9216 12.75 15.75C12.75 16.5784 13.4216 17.25 14.25 17.25Z" stroke="white" stroke-width="1.5" />
								<path d="M0.75 0.75H2.75L6.254 11.75H14.25" stroke="white" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round" />
								<path d="M5.4738 9.25L3.5498 3.25H16.0568C16.1361 3.2499 16.2142 3.26865 16.2848 3.3047C16.3554 3.34075 16.4164 3.39307 16.4628 3.45734C16.5092 3.52162 16.5397 3.596 16.5517 3.67435C16.5637 3.75271 16.5569 3.83279 16.5318 3.908L14.8648 8.908C14.8317 9.00752 14.768 9.0941 14.683 9.15548C14.5979 9.21685 14.4957 9.24992 14.3908 9.25H5.4738Z" stroke="white" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round" />
							</svg>
						</div>
					</button>



					<button type="button"
						class="btn one-click-button"
						data-product-id="<?php echo esc_attr($product->get_id()); ?>">
						Купить в 1 клик
					</button>

					<button type="button"
						class="btn trade-button"
						data-product-id="<?php echo esc_attr($product->get_id()); ?>">
						Получить по trade-in
						<div class="trade-in-icon">
							<svg width="16" height="18" viewBox="0 0 16 18" fill="none" xmlns="http://www.w3.org/2000/svg">
								<path d="M11.75 0.75L14.75 3.75L11.75 6.75M14.75 3.75H0.75V6.75M3.75 16.75L0.75 13.75L3.75 10.75M0.75 13.75H14.75V10.75" stroke="white" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round" />
							</svg>
						</div>
					</button>



				</div>

				<input type="hidden" name="add-to-cart" value="<?php echo esc_attr($product->get_id()); ?>" />
				<input type="hidden" name="product_id" value="<?php echo esc_attr($product->get_id()); ?>" />
				<input type="hidden" name="variation_id" class="variation_id" value="0" />

			</div>

		</div>
	<?php endif; ?>

	<?php do_action('woocommerce_after_variations_form'); ?>
</form>

<?php
do_action('woocommerce_after_add_to_cart_form');
