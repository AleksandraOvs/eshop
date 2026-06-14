<?php if (!defined('ABSPATH')) exit;

/**
 * ==============================
 * ATTRIBUTES
 * ==============================
 */

$showTabs = !empty($attributes['showTabs'])
    && filter_var($attributes['showTabs'], FILTER_VALIDATE_BOOLEAN);

$catIds = wps_parse_ids($attributes['catIds'] ?? '');
$tagIds = wps_parse_ids($attributes['tagIds'] ?? '');
$postIds = wps_parse_ids($attributes['postIds'] ?? '');

/**
 * ==============================
 * QUERY
 * ==============================
 */

$args = [
    'post_type'      => 'post',
    'posts_per_page' => (int)($attributes['postsPerPage'] ?? 20),
    'post_status'    => 'publish',
    'orderby'        => $attributes['orderby'] ?? 'date',
    'order'          => $attributes['order'] ?? 'DESC',
];

if (!empty($postIds)) {
    $args['post__in'] = $postIds;
    $args['orderby'] = 'post__in';
}

if (!empty($catIds)) {
    $args['category__in'] = $catIds;
}

if (!empty($tagIds)) {
    $args['tag__in'] = $tagIds;
}

$posts = get_posts($args);

/**
 * ==============================
 * SHOW TABS LOGIC (FIXED)
 * ==============================
 */

$showTabsUI = false;

if ($showTabs) {

    // нет постов — табы не нужны
    if (!empty($posts)) {

        // все категории
        if (empty($catIds)) {
            $showTabsUI = true;
        }

        // несколько категорий
        elseif (count($catIds) > 1) {
            $showTabsUI = true;
        }
    }
}
?>

<?php if ($showTabsUI):

    if (!empty($catIds)) {
        $categories = get_categories([
            'include'    => $catIds,
            'hide_empty' => true
        ]);
    } else {
        $categories = get_categories(['hide_empty' => true]);
    }
?>

    <div class="posts-slider-categories">
        <button class="category-tab active" data-cat="all">Все</button>

        <?php foreach ($categories as $cat): ?>
            <button class="category-tab" data-cat="<?php echo esc_attr($cat->term_id); ?>">
                <?php echo esc_html($cat->name); ?>
            </button>
        <?php endforeach; ?>
    </div>

<?php endif; ?>


<div class="posts-slider swiper">
    <div class="swiper-wrapper">

        <?php foreach ($posts as $post_item):
            setup_postdata($post_item);

            $post_cats = wp_get_post_categories($post_item->ID);
        ?>

            <div class="swiper-slide"
                data-categories="<?php echo esc_attr(implode(',', $post_cats)); ?>">

                <a href="<?php echo get_permalink($post_item->ID); ?>">

                    <?php if (has_post_thumbnail($post_item->ID)): ?>
                        <?php echo get_the_post_thumbnail($post_item->ID, 'medium'); ?>
                    <?php endif; ?>

                    <h3><?php echo get_the_title($post_item->ID); ?></h3>

                </a>

            </div>

        <?php endforeach;
        wp_reset_postdata(); ?>

    </div>
</div>