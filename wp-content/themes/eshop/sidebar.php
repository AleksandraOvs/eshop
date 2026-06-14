<?php
defined('ABSPATH') || exit;
?>

<aside id="secondary" class="widget-area">
    <?php if (is_active_sidebar('sidebar-woocommerce')) : ?>
        <?php dynamic_sidebar('sidebar-woocommerce'); ?>
    <?php else : ?>
        <?php do_action('woocommerce_sidebar'); ?>
    <?php endif; ?>
</aside>