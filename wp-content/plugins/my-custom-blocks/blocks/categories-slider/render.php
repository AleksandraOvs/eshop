<?php
if (!defined('ABSPATH')) exit;

// --- ЧИСТИМ И ПРОВЕРЯЕМ ID ---
$include_ids = [];

if (!empty($attributes['categoryIds'])) {
    $include_ids = explode(',', $attributes['categoryIds']);
    $include_ids = array_map('trim', $include_ids);
    $include_ids = array_filter($include_ids, function ($id) {
        return is_numeric($id);
    });
    $include_ids = array_map('intval', $include_ids);
}

// 🔥 DEBUG (временно включи)
/// echo '<pre>'; print_r($include_ids); echo '</pre>';

$args = [
    'taxonomy'   => 'product_cat',
    'hide_empty' => false,
];

if (!empty($include_ids)) {

    // ✅ КРИТИЧЕСКИЙ МОМЕНТ
    $args['include'] = $include_ids;

    // 👇 БЕЗ ЭТОГО include часто игнорится
    $args['orderby'] = 'include';

    // 👇 иногда WP требует явно указать
    $args['order'] = 'ASC';
} else {

    $args['number'] = 8;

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

$categories = get_terms($args);

// echo '<pre>';
// print_r($categories);
// echo '</pre>';

if (is_wp_error($categories) || empty($categories)) return;
?>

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
                    <?php echo intval($cat->count); ?>
                </div>
            </div>
        <?php endforeach; ?>
    </div>
</div>