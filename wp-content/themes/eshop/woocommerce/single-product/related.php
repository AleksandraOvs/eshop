<?php

if (!defined('ABSPATH')) {
    exit;
}

if ($related_products) :

    if (function_exists('wp_increase_content_media_count')) {
        $content_media_count = wp_increase_content_media_count(0);
        if ($content_media_count < wp_omit_loading_attr_threshold()) {
            wp_increase_content_media_count(wp_omit_loading_attr_threshold() - $content_media_count);
        }
    }
?>

    <div class="related products">

        <?php
        $heading = apply_filters(
            'woocommerce_product_related_products_heading',
            __('Related products', 'woocommerce')
        );

        if ($heading) :
        ?>
            <h2><?php echo esc_html($heading); ?></h2>
        <?php endif; ?>

        <!-- SWIPER -->
        <div class="swiper related-slider">
            <div class="swiper-wrapper">

                <?php foreach ($related_products as $related_product) : ?>

                    <?php
                    $post_object = get_post($related_product->get_id());
                    setup_postdata($GLOBALS['post'] = $post_object);
                    ?>

                    <div class="swiper-slide">
                        <?php wc_get_template_part('content', 'product'); ?>
                    </div>

                <?php endforeach; ?>

            </div>

            <!-- optional controls -->
            <div class="swiper-pagination"></div>
        </div>
    </div>

<?php
endif;

wp_reset_postdata();
?>

<script>
    document.addEventListener('DOMContentLoaded', () => {
        if (typeof Swiper === 'undefined') return;

        document.querySelectorAll('.related-slider').forEach(slider => {
            const isOneRow = slider.classList.contains('products-slider--one-row');

            new Swiper(slider, {
                slidesPerView: 4,
                spaceBetween: 20,

                pagination: {
                    el: slider.querySelector('.swiper-pagination'),
                    clickable: true,
                },

                breakpoints: {
                    1024: {
                        slidesPerView: 4,
                    },
                    768: {
                        slidesPerView: 2,
                    },
                    480: {
                        slidesPerView: 1.4,
                    }
                }
            });
        });
    });
</script>