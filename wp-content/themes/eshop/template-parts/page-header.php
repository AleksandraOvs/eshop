<!-- Start Page Header Wrapper -->
<div class="page-header-wrapper">

    <?php
    if (!is_front_page()) {

        $banner = get_active_banner();

        if ($banner) {
            echo '<div class="banner-item">';
            echo apply_filters('the_content', $banner->post_content);
            echo '</div>';
        }
    }
    ?>
    <div class="container">
        <?php site_breadcrumbs() ?>
    </div>

    <!-- <div class="container">
        <?php
        /**
         * Уведомления, результаты поиска и т.д.
         */
        //do_action('woocommerce_before_main_content');
        ?>
    </div> -->

</div>
<!-- End Page Header Wrapper -->