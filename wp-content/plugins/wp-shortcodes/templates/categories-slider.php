<?php
if (!defined('ABSPATH')) exit;

$debug = false;

// ==============================
// SAFETY
// ==============================

if (!isset($attributes) || !is_array($attributes)) {
    $attributes = [];
}

// ==============================
// NORMALIZE INPUT
// ==============================

$raw_ids = $attributes['categoryids'] ?? '';

// ==============================
// PARSE IDS
// ==============================

$include_ids = [];

if ($raw_ids !== '') {

    $include_ids = array_values(array_unique(array_map(
        'intval',
        array_filter(array_map('trim', explode(',', $raw_ids)))
    )));
}

// ==============================
// QUERY ARGS
// ==============================

$args = [
    'taxonomy'   => 'product_cat',
    'hide_empty' => false,
];

// ==============================
// FILTER
// ==============================

if (!empty($include_ids)) {

    $args['include'] = $include_ids;
    $args['orderby'] = 'include';
    $args['order']   = 'ASC';
} else {

    $args['number'] = (int)($attributes['limit'] ?? 8);

    if (!empty($attributes['parentOnly'])) {
        $args['parent'] = 0;
    }

    switch ($attributes['order'] ?? 'name') {

        case 'name-desc':
            $args['orderby'] = 'name';
            $args['order']   = 'DESC';
            break;

        case 'count':
            $args['orderby'] = 'count';
            $args['order']   = 'DESC';
            break;

        case 'id':
            $args['orderby'] = 'term_id';
            $args['order']   = 'ASC';
            break;

        default:
            $args['orderby'] = 'name';
            $args['order']   = 'ASC';
            break;
    }
}

// ==============================
// GET TERMS
// ==============================

$categories = get_terms($args);

// ==============================
// DEBUG (НЕ ЛОМАЕТ ВЫВОД)
// ==============================

if ($debug) {

    echo '<pre style="background:#111;color:#0f0;padding:15px;font-size:12px;overflow:auto;margin-bottom:20px;">';

    echo "🔧 CATEGORIES SLIDER DEBUG\n\n";

    echo "RAW categoryIds:\n";
    var_dump($raw_ids);

    echo "\nPARSED IDS:\n";
    print_r($include_ids);

    echo "\nQUERY ARGS:\n";
    print_r($args);

    echo "\nRESULT COUNT: " . (is_array($categories) ? count($categories) : 0) . "\n";

    if (!empty($categories) && !is_wp_error($categories)) {

        echo "\nRESULT CATEGORIES:\n";

        foreach ($categories as $cat) {
            echo $cat->term_id . ' — ' . $cat->name . ' (' . $cat->count . ")\n";
        }
    } else {
        echo "\nNO CATEGORIES FOUND\n";
    }

    echo '</pre>';
}

// ==============================
// SAFETY CHECK (ТОЛЬКО ДЛЯ РАННЕГО ВЫХОДА)
// ==============================

if (empty($categories) || is_wp_error($categories)) {
    return;
}
?>

<!-- ============================== -->
<!-- OUTPUT -->
<!-- ============================== -->

<div class="swiper categories-slider">
    <div class="swiper-wrapper">

        <?php foreach ($categories as $cat) :

            $thumb_id = get_term_meta($cat->term_id, 'thumbnail_id', true);

            $img = $thumb_id
                ? wp_get_attachment_image($thumb_id, 'full')
                : wc_placeholder_img();

            $link = get_term_link($cat);
        ?>

            <div class="swiper-slide category-item">

                <a class="category-image hover-effect" href="<?php echo esc_url($link); ?>">
                    <?php echo $img; ?>
                </a>

                <h3><?php echo esc_html($cat->name); ?></h3>

                <div class="count">
                    <?php echo (int) $cat->count; ?>
                </div>

            </div>

        <?php endforeach; ?>

    </div>
</div>