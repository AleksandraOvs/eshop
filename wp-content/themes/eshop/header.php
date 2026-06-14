<?php

/**
 * The header for our theme
 *
 * This is the template that displays all of the <head> section and everything up until <div id="content">
 *
 * @link https://developer.wordpress.org/themes/basics/template-files/#template-partials
 *
 * @package eshop
 */

?>
<!doctype html>
<html <?php language_attributes(); ?>>

<head>
    <meta charset="<?php bloginfo('charset'); ?>">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <link rel="profile" href="https://gmpg.org/xfn/11">

    <?php wp_head(); ?>
</head>

<body <?php body_class(); ?>>
    <?php wp_body_open(); ?>
    <div id="page" class="site">
        <a class="skip-link screen-reader-text" href="#primary"><?php esc_html_e('Skip to content', 'eshop'); ?></a>

        <header id="masthead" class="site-header">
            <div class="site-header-top">
                <div class="container">
                    <div class="site-branding">
                        <?php
                        $header_logo = get_theme_mod('header_logo');
                        $img = wp_get_attachment_image_src($header_logo, 'full');
                        if ($img) : echo '<a class="custom-logo-link" href="' . site_url() . '"><img src="' . $img[0] . '" alt=""></a>';
                        endif;
                        ?>
                    </div><!-- .site-branding -->

                    <div class="site-header__right">
                        <div class="site-header__right__nav">
                            <nav id="site-navigation" class="main-navigation">


                                <?php wp_nav_menu([
                                    'container' => false,
                                    'theme_location' => 'main',
                                    'walker' => new Custom_Walker_Nav_Menu,
                                    'depth' => 2,
                                ]); ?>

                            </nav><!-- #site-navigation -->
                            <div class="search-toggle">
                                <svg width="19" height="19" viewBox="0 0 19 19" fill="none" xmlns="http://www.w3.org/2000/svg">
                                    <path d="M13.417 7.45801C13.4169 6.67566 13.2623 5.90053 12.9629 5.17773C12.6635 4.45509 12.225 3.79825 11.6719 3.24512C11.1186 2.69183 10.4612 2.25256 9.73828 1.95312C9.01548 1.65378 8.24035 1.5 7.45801 1.5C6.67566 1.50004 5.90053 1.65373 5.17773 1.95312C4.45493 2.25256 3.79834 2.69189 3.24512 3.24512C2.69189 3.79834 2.25256 4.45493 1.95312 5.17773C1.65373 5.90053 1.50004 6.67566 1.5 7.45801C1.5 8.24035 1.65378 9.01548 1.95312 9.73828C2.25256 10.4612 2.69183 11.1186 3.24512 11.6719C3.79825 12.225 4.45509 12.6635 5.17773 12.9629C5.90053 13.2623 6.67566 13.4169 7.45801 13.417C8.24043 13.417 9.01541 13.2623 9.73828 12.9629C10.4612 12.6635 11.1186 12.2252 11.6719 11.6719C12.2252 11.1186 12.6635 10.4612 12.9629 9.73828C13.2623 9.01541 13.417 8.24043 13.417 7.45801ZM14.917 7.45801C14.917 8.43745 14.7234 9.40761 14.3486 10.3125C14.0698 10.9855 13.6944 11.6126 13.2354 12.1748L18.5303 17.4697C18.8232 17.7626 18.8232 18.2374 18.5303 18.5303C18.2374 18.8232 17.7626 18.8232 17.4697 18.5303L12.1748 13.2354C11.6126 13.6944 10.9855 14.0698 10.3125 14.3486C9.40761 14.7234 8.43745 14.917 7.45801 14.917C6.47874 14.9169 5.50923 14.7234 4.60449 14.3486C3.69968 13.9738 2.87711 13.4249 2.18457 12.7324C1.492 12.0399 0.942199 11.2174 0.567383 10.3125C0.192603 9.40765 0 8.4374 0 7.45801C4.2691e-05 6.47883 0.19272 5.50916 0.567383 4.60449C0.942199 3.69961 1.492 2.87714 2.18457 2.18457C2.87714 1.492 3.69961 0.942199 4.60449 0.567383C5.50916 0.19272 6.47883 4.2691e-05 7.45801 0C8.4374 0 9.40765 0.192603 10.3125 0.567383C11.2174 0.942199 12.0399 1.492 12.7324 2.18457C13.4249 2.87711 13.9738 3.69968 14.3486 4.60449C14.7234 5.50923 14.9169 6.47874 14.917 7.45801Z" fill="#CCCCCC" />
                                </svg>
                            </div>
                        </div>

                        <div class="site-header__right__widgets">
                            <!-- <button class="menu-toggle" aria-controls="primary-menu" aria-expanded="false">
                                <div class="bar"></div>
                                <div class="bar"></div>
                                <div class="bar"></div>
                            </button> -->
                            <button class="cat-menu-toggle">
                                <svg width="18" height="18" viewBox="0 0 18 18">
                                    <polyline id="globalnav-menutrigger-bread-bottom" fill="none" stroke="currentColor" stroke-width="1.2" stroke-linecap="round" stroke-linejoin="round" points="2 12, 16 12" class="globalnav-menutrigger-bread globalnav-menutrigger-bread-bottom">
                                        <animate id="globalnav-anim-menutrigger-bread-bottom-open" attributeName="points" keyTimes="0;0.5;1" dur="0.24s" begin="indefinite" fill="freeze" calcMode="spline" keySplines="0.42, 0, 1, 1;0, 0, 0.58, 1" values=" 2 12, 16 12; 2 9, 16 9; 3.5 15, 15 3.5"></animate>
                                        <animate id="globalnav-anim-menutrigger-bread-bottom-close" attributeName="points" keyTimes="0;0.5;1" dur="0.24s" begin="indefinite" fill="freeze" calcMode="spline" keySplines="0.42, 0, 1, 1;0, 0, 0.58, 1" values=" 3.5 15, 15 3.5; 2 9, 16 9; 2 12, 16 12"></animate>
                                    </polyline>
                                    <polyline id="globalnav-menutrigger-bread-top" fill="none" stroke="currentColor" stroke-width="1.2" stroke-linecap="round" stroke-linejoin="round" points="2 5, 16 5" class="globalnav-menutrigger-bread globalnav-menutrigger-bread-top">
                                        <animate id="globalnav-anim-menutrigger-bread-top-open" attributeName="points" keyTimes="0;0.5;1" dur="0.24s" begin="indefinite" fill="freeze" calcMode="spline" keySplines="0.42, 0, 1, 1;0, 0, 0.58, 1" values=" 2 5, 16 5; 2 9, 16 9; 3.5 3.5, 15 15"></animate>
                                        <animate id="globalnav-anim-menutrigger-bread-top-close" attributeName="points" keyTimes="0;0.5;1" dur="0.24s" begin="indefinite" fill="freeze" calcMode="spline" keySplines="0.42, 0, 1, 1;0, 0, 0.58, 1" values=" 3.5 3.5, 15 15; 2 9, 16 9; 2 5, 16 5"></animate>
                                    </polyline>
                                </svg>
                            </button>
                        </div>
                    </div>

                </div>
            </div>

            <div class="site-header-menu">
                <div class="container">
                    <?php wp_nav_menu([
                        'container' => false,
                        'theme_location'  => 'cats_menu',
                        'walker' => new Categories_Walker(),
                        'depth'           => 3,
                    ]); ?>
                </div>

            </div>
        </header><!-- #masthead -->