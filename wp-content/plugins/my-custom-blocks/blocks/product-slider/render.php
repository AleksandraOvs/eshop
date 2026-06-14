<?php
if (!defined('ABSPATH')) exit;
//$debug = true; // ВКЛ / ВЫКЛ отладки

/**
 * Dynamic block render (Woo Product Slider)
 */

// ==============================
// защита от отсутствия атрибутов
// ==============================

if (!isset($attributes) || !is_array($attributes)) {
    $attributes = [];
}

// ==============================
// Атрибуты блока
// ==============================

$product_ids = !empty($attributes['productIds'])
    ? array_filter(array_map('absint', explode(',', $attributes['productIds'])))
    : [];

$categories = !empty($attributes['categories'])
    ? array_filter(array_map('sanitize_text_field', explode(',', $attributes['categories'])))
    : [];

$tags = !empty($attributes['tags'])
    ? array_filter(array_map('sanitize_text_field', explode(',', $attributes['tags'])))
    : [];

$order = $attributes['order'] ?? 'date';

// ==============================
// BASE QUERY ARGS (ВАЖНО)
// ==============================

$args = [
    'limit'     => 8,
    'status'    => 'publish',
    'return'    => 'objects',
    'tax_query' => []
];

$one_row = !empty($attributes['oneRow']);
// if ($debug) {
//     echo '<pre style="background:#111;color:#0f0;padding:15px;font-size:12px;">';
//     echo "ATTRIBUTES:\n";
//     print_r($attributes);

//     echo "\nPARSED DATA:\n";
//     echo "Product IDs:\n";
//     print_r($product_ids);

//     echo "Categories:\n";
//     print_r($categories);

//     echo "Tags:\n";
//     print_r($tags);

//     echo "\nARGS:\n";
//     print_r($args);
//     echo '</pre>';
// }

// ==============================
// MANUAL FILTERS
// ==============================

// 🔹 PRODUCT IDS (приоритет выше всего)
if (!empty($product_ids)) {
    $args['include'] = $product_ids;
}

// 🔹 CATEGORIES (slug → term_id)
if (!empty($categories)) {

    $cat_ids = [];

    foreach ($categories as $slug) {
        $term = get_term_by('slug', $slug, 'product_cat');
        if ($term && !is_wp_error($term)) {
            $cat_ids[] = (int) $term->term_id;
        }
    }

    if (!empty($cat_ids)) {
        $args['tax_query'][] = [
            'taxonomy' => 'product_cat',
            'field'    => 'term_id',
            'terms'    => $cat_ids
        ];
    }
}

// 🔹 TAGS (slug → term_id)
if (!empty($tags)) {

    $tag_ids = [];

    foreach ($tags as $slug) {
        $term = get_term_by('slug', $slug, 'product_tag');
        if ($term && !is_wp_error($term)) {
            $tag_ids[] = (int) $term->term_id;
        }
    }

    if (!empty($tag_ids)) {
        $args['tax_query'][] = [
            'taxonomy' => 'product_tag',
            'field'    => 'term_id',
            'terms'    => $tag_ids
        ];
    }
}

// 🔥 FIX: relation ONLY if multiple tax queries exist
if (count($args['tax_query']) > 1) {
    $args['tax_query']['relation'] = 'AND';
}

// ==============================
// SORTING
// ==============================

switch ($order) {

    case 'date-desc':
        $args['orderby'] = 'date';
        $args['order']   = 'DESC';
        break;

    case 'title':
        $args['orderby'] = 'title';
        $args['order']   = 'ASC';
        break;

    case 'price':
        $args['orderby']  = 'meta_value_num';
        $args['meta_key'] = '_price';
        $args['order']    = 'ASC';
        break;

    case 'price-desc':
        $args['orderby']  = 'meta_value_num';
        $args['meta_key'] = '_price';
        $args['order']    = 'DESC';
        break;

    default:
        $args['orderby'] = 'date';
        $args['order']   = 'ASC';
        break;
}

// ==============================
// QUERY (CORRECT WAY)
// ==============================

$query    = new WC_Product_Query($args);
$products = $query->get_products();

if (empty($products)) {
    echo '<p>Товары не найдены</p>';
    return;
}
?>

<div class="swiper products-slider <?php echo $one_row ? 'products-slider--one-row' : 'products-slider--two-rows'; ?>">
    <div class="swiper-wrapper">

        <?php foreach ($products as $product) : ?>
            <?php if (!$product) continue; ?>

            <div class="swiper-slide product-item <?php echo $one_row ? 'product-item--one-row' : 'product-item--two-rows'; ?>">

                <div class="product-image">
                    <a href="<?php echo esc_url($product->get_permalink()); ?>">
                        <?php echo $product->get_image(); ?>
                    </a>
                </div>

                <div class="product-content">

                    <h3>
                        <a href="<?php echo esc_url($product->get_permalink()); ?>">
                            <?php echo esc_html($product->get_name()); ?>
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

        <?php endforeach; ?>

    </div>
</div>

<?php
// if ($debug) {
//     echo '<pre style="background:#222;color:#0ff;padding:15px;font-size:12px;">';
//     echo "FOUND PRODUCTS:\n";

//     if (!empty($products)) {
//         foreach ($products as $p) {
//             echo $p->get_id() . ' - ' . $p->get_name() . "\n";
//         }
//     } else {
//         echo "NO PRODUCTS\n";
//     }

//     echo '</pre>';
// }
