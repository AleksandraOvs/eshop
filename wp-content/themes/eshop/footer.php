<?php if (is_active_sidebar('eshop-footer-area')) { ?>
    <div id="content-footer-section" class="row clearfix">
        <?php
        // Calling the header sidebar if it exists.
        dynamic_sidebar('eshop-footer-area');
        ?>
    </div>
<?php } ?>
<footer id="colophon" class="rsrc-footer" role="contentinfo">
    <div class="row rsrc-author-credits">
        <p class="text-center">
            <?php printf(__('Proudly powered by %s', 'e-shop'), '<a href="' . esc_url(__('https://wordpress.org/', 'e-shop')) . '">WordPress</a>'); ?>
            <span class="sep"> | </span>
            <?php printf(__('Theme: %1$s by %2$s', 'e-shop'), '<a href="http://themes4wp.com/theme/e-shop" title="' . esc_attr__('Free WooCommerce WordPress Theme', 'e-shop') . '">E-shop</a>', 'Themes4WP'); ?>
        </p>
    </div>
</footer>
<div id="back-top">
    <a href="#top">
        <span></span>
    </a>
</div>

<!--</div> end main container -->

<?php get_template_part('template-parts/mobile-menu') ?>

<div class="current-temp"
    style="position: fixed;
  background: rgba(255,255,255,.7);
  color: #404040;
  padding: 5px 10px;
  font-size: 10px;
  bottom: 10px;
  right: 10px;">
    <?php echo get_current_template() ?>
</div>

<?php wp_footer(); ?>
</body>

</html>