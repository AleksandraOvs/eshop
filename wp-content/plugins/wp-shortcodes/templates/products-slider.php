<?php
if (!defined('ABSPATH')) exit;

$debug = false; // ← выключи на проде

// ==============================
// UNIQUE SLIDER ID
// ==============================

$slider_id = 'products-slider-' . uniqid();

if ($debug) {
    echo '<div class="slider-debug-wrapper" style="border:2px solid red;margin:20px 0;padding:10px;">';
    echo '<strong>SLIDER ID: ' . esc_html($slider_id) . '</strong>';
}

// ==============================
// LIMIT / ORDER / ONE ROW
// ==============================

$limit   = (int)($attributes['limit'] ?? 8);
$order   = $attributes['order'] ?? 'date-desc';
$one_row = !empty($attributes['oneRow']);

// ==============================
// IDS
// ==============================

$ids = $attributes['ids'] ?? [];
if (!is_array($ids)) {
    $ids = explode(',', $ids);
}
$ids = array_filter(array_map('intval', $ids));

// ==============================
// TAGS
// ==============================

$tags = $attributes['tags'] ?? [];
if (!is_array($tags)) {
    $tags = explode(',', $tags);
}
$tags = array_filter(array_map('intval', $tags));

$tag_slugs = [];
foreach ($tags as $id) {
    $term = get_term((int)$id, 'product_tag');
    if ($term && !is_wp_error($term)) {
        $tag_slugs[] = $term->slug;
    }
}

// ==============================
// CATEGORIES
// ==============================

$categories = $attributes['categories'] ?? [];
if (!is_array($categories)) {
    $categories = explode(',', $categories);
}
$categories = array_filter(array_map('intval', $categories));

$cat_slugs = [];
foreach ($categories as $id) {
    $term = get_term((int)$id, 'product_cat');
    if ($term && !is_wp_error($term)) {
        $cat_slugs[] = $term->slug;
    }
}

// ==============================
// BASE QUERY
// ==============================

$args = [
    'limit'  => $limit,
    'status' => 'publish',
    'return' => 'objects',
];

// ==============================
// FILTER LOGIC
// ==============================

if (!empty($ids)) {

    $args['include'] = $ids;
    $args['orderby'] = 'post__in';
} else {

    if (!empty($tag_slugs)) {
        $args['tag'] = $tag_slugs;
    }

    if (!empty($cat_slugs)) {
        $args['category'] = $cat_slugs;
    }
}

// ==============================
// RECENTLY VIEWED
// ==============================

// объявляем ВСЕ переменные заранее (важно!)
$recently_viewed_attr = filter_var(
    $attributes['recently_viewed'] ?? false,
    FILTER_VALIDATE_BOOLEAN
);

$recently_viewed = false;
$viewed_cookie_raw = $_COOKIE['woocommerce_recently_viewed'] ?? '';
$viewed = [];

// логика только если включен режим
if ($recently_viewed_attr) {

    if (!empty($viewed_cookie_raw)) {

        $viewed_cookie = wp_unslash($viewed_cookie_raw);
        $viewed_cookie = str_replace('%7C', '|', $viewed_cookie);

        $viewed = preg_split('/[|,]/', $viewed_cookie);

        $viewed = array_filter(array_map('absint', $viewed));
        $viewed = array_values(array_unique($viewed));
        $viewed = array_reverse($viewed);
        $viewed = array_slice($viewed, 0, $limit);
    }

    if (!empty($viewed)) {

        $args = [
            'include' => $viewed,
            'limit'   => $limit,
            'orderby' => 'post__in',
            'status'  => 'publish',
            'return'  => 'objects',
        ];

        $recently_viewed = true;
    } else {

        if ($debug) {
            echo '<p style="color:red;">Нет недавно просмотренных товаров</p>';
        }

        $products = [];
        return;
    }
}

// ==============================
// DEBUG: RECENTLY
// ==============================

if ($debug) {
    echo '<pre style="background:#111;color:#0f0;padding:10px;">';
    echo "=== RECENTLY DEBUG ===\n";
    echo "SLIDER: {$slider_id}\n\n";

    echo "RECENTLY ATTR:\n";
    var_dump($recently_viewed_attr);

    echo "\nCOOKIE RAW:\n";
    var_dump($viewed_cookie_raw);

    echo "\nPARSED IDS:\n";
    print_r($viewed);

    echo "\nFINAL FLAG:\n";
    var_dump($recently_viewed);

    echo '</pre>';
}

// ==============================
// SORTING
// ==============================

if (!$recently_viewed) {

    switch ($order) {

        case 'date-asc':
            $args['orderby'] = 'date';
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

        case 'title':
            $args['orderby'] = 'title';
            $args['order']   = 'ASC';
            break;

        default:
            $args['orderby'] = 'date';
            $args['order']   = 'DESC';
            break;
    }
}

// ==============================
// DEBUG: MAIN
// ==============================

if ($debug) {
    echo '<pre style="background:#111;color:#0ff;padding:15px;">';

    echo "=== MAIN DEBUG ===\n";
    echo "SLIDER: {$slider_id}\n\n";

    echo "ATTRIBUTES:\n";
    print_r($attributes);

    echo "\nARGS:\n";
    print_r($args);

    echo '</pre>';
}

// ==============================
// QUERY
// ==============================

$query    = new WC_Product_Query($args);
$products = $query->get_products();

// ==============================
// DEBUG: PRODUCTS
// ==============================

if ($debug) {
    echo '<pre style="background:#000;color:#0ff;padding:15px;">';

    echo "=== PRODUCTS ===\n";
    echo "SLIDER: {$slider_id}\n\n";

    if ($products) {
        foreach ($products as $p) {
            echo $p->get_id() . ' — ' . $p->get_name() . "\n";
        }
    } else {
        echo "NO PRODUCTS\n";
    }

    echo '</pre>';
}

// ==============================
// EMPTY CHECK
// ==============================

if (empty($products)) {
    echo '<p>Товары не найдены</p>';
    if ($debug) echo '</div>';
    return;
}
?>

<?php if ($recently_viewed && !empty($products)) : ?>
    <h2 class="products-slider-title">Вы недавно смотрели</h2>
<?php endif; ?>

<div id="<?php echo esc_attr($slider_id); ?>"
    class="swiper products-slider <?php echo $one_row ? 'products-slider--one-row' : 'products-slider--two-rows'; ?>">

    <div class="swiper-wrapper">

        <?php foreach ($products as $product) : ?>
            <div class="swiper-slide product-item">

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

    <div class="swiper-pagination"></div>
</div>

<?php
if ($debug) {
    echo '</div>';
}
?>