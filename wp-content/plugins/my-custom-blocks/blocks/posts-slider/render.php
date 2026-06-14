<?php
if (!defined('ABSPATH')) exit;
//echo 'RENDER OK';
$attributes = $block->attributes ?? [];

$showCategories = $attributes['showCategories'] ?? false;

$args = [
    'post_type'      => 'post',
    'posts_per_page' => 20,
    'post_status'    => 'publish',
    'orderby'        => 'date',
    'order'          => 'DESC',
];

$latest_posts = get_posts($args);
//if (!$latest_posts) return '';

if (!$latest_posts) {
    echo 'НЕТ ПОСТОВ';
    return;
}

ob_start();

// Табсы категорий
if ($showCategories) {
    $categories = get_categories(['hide_empty' => true]);
    if ($categories) {
        echo '<div class="posts-slider-categories">';
        // Первая кнопка — "Все"
        echo '<button class="category-tab active" data-cat="all">Все</button>';
        foreach ($categories as $cat) {
            echo '<button class="category-tab" data-cat="' . esc_attr($cat->term_id) . '">' . esc_html($cat->name) . '</button>';
        }
        echo '</div>';
    }
}

// Слайды
?>
<div class="posts-slider swiper">
    <div class="swiper-wrapper">
        <?php foreach ($latest_posts as $post_item) : setup_postdata($post_item);
            $post_cats = wp_get_post_categories($post_item->ID);
            $data_cats = implode(',', $post_cats);
        ?>
            <div class="swiper-slide" data-categories="<?php echo esc_attr($data_cats); ?>">
                <a class="hover-effect" href="<?php echo get_permalink($post_item->ID); ?>">
                    <?php
                    if (has_post_thumbnail($post_item->ID)) {
                        echo get_the_post_thumbnail($post_item->ID, 'medium');
                    } else {
                        $placeholder = plugins_url('blocks/_images/placeholder.svg', dirname(__DIR__));
                        echo '<img src="' . esc_url($placeholder) . '" alt="' . esc_attr(get_the_title($post_item->ID)) . '" />';
                    }
                    ?>
                    <div class="post-content">
                        <div class="post-content__meta">

                            <?php
                            // Дата публикации
                            $date = get_the_date('d.m.Y', $post_item->ID);

                            // Просмотры (кастомное поле)
                            $views = get_post_views($post_item->ID);

                            ?>

                            <p class="post-date"><?php echo esc_html($date); ?></p>
                            <div class="post-views">
                                <div class="posts-views__icon">
                                    <svg width="18" height="12" viewBox="0 0 18 12" fill="none" xmlns="http://www.w3.org/2000/svg">
                                        <path d="M8.70833 3.5625C8.07844 3.5625 7.47435 3.81272 7.02895 4.25812C6.58356 4.70352 6.33333 5.30761 6.33333 5.9375C6.33333 6.56739 6.58356 7.17148 7.02895 7.61688C7.47435 8.06228 8.07844 8.3125 8.70833 8.3125C9.33822 8.3125 9.94231 8.06228 10.3877 7.61688C10.8331 7.17148 11.0833 6.56739 11.0833 5.9375C11.0833 5.30761 10.8331 4.70352 10.3877 4.25812C9.94231 3.81272 9.33822 3.5625 8.70833 3.5625ZM8.70833 9.89583C7.65852 9.89583 6.6517 9.4788 5.90937 8.73646C5.16704 7.99413 4.75 6.98732 4.75 5.9375C4.75 4.88768 5.16704 3.88087 5.90937 3.13854C6.6517 2.3962 7.65852 1.97917 8.70833 1.97917C9.75815 1.97917 10.765 2.3962 11.5073 3.13854C12.2496 3.88087 12.6667 4.88768 12.6667 5.9375C12.6667 6.98732 12.2496 7.99413 11.5073 8.73646C10.765 9.4788 9.75815 9.89583 8.70833 9.89583ZM8.70833 0C4.75 0 1.36958 2.46208 0 5.9375C1.36958 9.41292 4.75 11.875 8.70833 11.875C12.6667 11.875 16.0471 9.41292 17.4167 5.9375C16.0471 2.46208 12.6667 0 8.70833 0Z" fill="#CCCCCC" />
                                    </svg>

                                </div>

                                <span><?php echo esc_html($views); ?></span>
                            </div>

                        </div>

                        <h3><?php echo get_the_title($post_item->ID); ?></h3>
                    </div>

                </a>
            </div>
        <?php endforeach;
        wp_reset_postdata(); ?>
    </div>

    <!-- <div class="swiper-button-next"></div>
    <div class="swiper-button-prev"></div> -->
    <!-- <div class="swiper-pagination"></div> -->
</div>
<?php
echo ob_get_clean();
