<div class="mobile-menu">

    <?php
    // wp_nav_menu([
    //     'container' => false,
    //     'walker' => new Custom_Walker_Nav_Menu,
    //     'depth' => 2,
    // ]);
    ?>

    <?php
    wp_nav_menu([
        'container' => false,
        'theme_location'  => 'cats_menu',
        'walker' => new Categories_Walker(),
        'depth'           => 3,
    ]);
    ?>

</div>