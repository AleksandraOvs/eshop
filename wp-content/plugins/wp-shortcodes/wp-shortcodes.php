<?php
if (!defined('ABSPATH')) exit;

// ==============================
// GLOBAL ENQUEUE (FIXED)
// ==============================

function wps_enqueue_slider_assets()
{
    $base_url = plugin_dir_url(__FILE__);

    wp_enqueue_script(
        'wps-slider',
        $base_url . 'assets/js/products-slider.js',
        [],
        '1.0',
        true
    );

    wp_enqueue_script(
        'wps-cats-slider',
        $base_url . 'assets/js/cats-slider.js',
        [],
        '1.0',
        true
    );

    wp_enqueue_script(
        'wps-posts-slider',
        $base_url . 'assets/js/posts-slider.js',
        [],
        '1.0',
        true
    );

    wp_enqueue_style(
        'wps-slider-styles',
        $base_url . 'assets/css/products-slider.css',
        [],
        '1.0'
    );

    wp_enqueue_style(
        'wps-cats-slider-styles',
        $base_url . 'assets/css/cats-slider.css',
        [],
        '1.0'
    );

    wp_enqueue_style(
        'wps-posts-slider-styles',
        $base_url . 'assets/css/posts-slider.css',
        [],
        '1.0'
    );
}


// add_action('wp_enqueue_scripts', function () {

//     if (is_admin()) return;

//     global $post;
//     if (!($post instanceof WP_Post)) return;

//     $content = $post->post_content ?? '';

//     // fallback для Gutenberg / фильтров
//     if (empty($content)) {
//         $content = get_post_field('post_content', $post->ID);
//     }

//     // нормализуем (ВАЖНО)
//     $content = do_shortcode($content);

//     // ==============================
//     // PRODUCTS / CATEGORIES
//     // ==============================
//     if (
//         has_shortcode($content, 'products_slider') ||
//         has_shortcode($content, 'products_ids') ||
//         has_shortcode($content, 'product_categories_slider')
//     ) {
//         wps_enqueue_slider_assets();
//     }

//     // ==============================
//     // POSTS
//     // ==============================
//     if (has_shortcode($content, 'posts_slider')) {
//         wps_enqueue_posts_assets();
//     }
// }, 20);


// ==============================
// HELPERS
// ==============================

if (!function_exists('wps_parse_ids')) {
    function wps_parse_ids($value)
    {
        if (empty($value)) return [];
        return array_values(array_filter(array_map('intval', explode(',', $value))));
    }
}

// ==============================
// PRODUCTS SLIDER
// ==============================

function wps_render_products_slider($context)
{
    if (!class_exists('WooCommerce')) {
        return '<p>WooCommerce не активен</p>';
    }

    //wps_enqueue_slider_assets();

    $attributes = $context;

    ob_start();

    include plugin_dir_path(__FILE__) . 'templates/products-slider.php';

    return ob_get_clean();
}

// ==============================
// POSTS SLIDER
// ==============================

function wps_render_posts_slider($attributes)
{
    //wps_enqueue_posts_assets();

    ob_start();

    include plugin_dir_path(__FILE__) . 'templates/posts-slider.php';

    return ob_get_clean();
}

// ==============================
// [products_slider]
// ==============================

add_shortcode('products_slider', function ($atts) {

    if (!class_exists('WooCommerce')) {
        return '<p>WooCommerce не активен</p>';
    }

    // 💥 ГАРАНТИРОВАННО подключается всегда
    wps_enqueue_slider_assets();

    $atts = shortcode_atts([
        'ids' => '',
        'tags' => '',
        'categories' => '',
        'limit' => 8,
        'order' => 'date-desc',
        'one_row' => 'false',
        'recently_viewed' => 'false',
    ], $atts);

    $attributes = [
        'ids' => $atts['ids'],
        'tags' => $atts['tags'],
        'categories' => $atts['categories'],
        'limit' => (int)$atts['limit'],
        'order' => $atts['order'],
        'oneRow' => filter_var($atts['one_row'], FILTER_VALIDATE_BOOLEAN),
        'recently_viewed' => filter_var($atts['recently_viewed'], FILTER_VALIDATE_BOOLEAN),
    ];

    ob_start();
    include plugin_dir_path(__FILE__) . 'templates/products-slider.php';

    return ob_get_clean();
});

// ==============================
// [products_ids]
// ==============================

add_shortcode('products_ids', function ($atts) {

    $atts = shortcode_atts([
        'ids'     => '',
        'limit'   => 8,
        'order'   => 'date-desc',
        'one_row' => 'false'
    ], $atts);

    $ids = wps_parse_ids($atts['ids']);

    if (empty($ids)) {
        return '<p>Не указаны ID товаров</p>';
    }

    $context = [
        'mode'   => 'ids',
        'ids'    => $ids,
        'tags'   => [],
        'limit'  => (int)$atts['limit'],
        'order'  => $atts['order'],
        'oneRow' => filter_var($atts['one_row'], FILTER_VALIDATE_BOOLEAN)
    ];

    return wps_render_products_slider($context);
});

// ==============================
// CATEGORIES SLIDER
// ==============================

add_shortcode('product_categories_slider', function ($atts) {

    $attributes = shortcode_atts([
        'categoryids' => '',
        'limit'       => 8,
        'order'       => 'name',
        'parentonly'  => false,
    ], $atts);

    ob_start();

    include plugin_dir_path(__FILE__) . 'templates/categories-slider.php';

    return ob_get_clean();
});

// ==============================
// POSTS SLIDER
// ==============================

add_shortcode('posts_slider', function ($atts) {

    $atts = shortcode_atts([
        'show_categories' => 'false',
        'show_tabs'       => 'false',
        'cat_ids'         => '',
        'tag_ids'         => '',
        'post_ids'        => '',
        'posts_per_page'  => 20,
        'orderby'         => 'date',
        'order'           => 'DESC',
    ], $atts);

    $attributes = [
        'showTabs'       => filter_var($atts['show_tabs'], FILTER_VALIDATE_BOOLEAN),
        'showCategories' => filter_var($atts['show_categories'], FILTER_VALIDATE_BOOLEAN),
        'catIds'         => $atts['cat_ids'],
        'tagIds'         => $atts['tag_ids'],
        'postIds'        => $atts['post_ids'],
        'postsPerPage'   => (int)$atts['posts_per_page'],
        'orderby'        => $atts['orderby'],
        'order'          => $atts['order'],
    ];

    return wps_render_posts_slider($attributes);
});

// ==============================
// ADMIN PAGE
// ==============================

add_action('admin_menu', function () {
    add_menu_page(
        'WP Shortcodes',
        'WP Shortcodes',
        'manage_options',
        'products-shortcodes',
        'wps_render_admin_page',
        'dashicons-shortcode',
        56
    );
});

function wps_render_admin_page()
{
?>
    <div class="wrap">
        <h1>WP Shortcodes Plugin</h1>

        <p>
            Слайдеры товаров и категорий WooCommerce.
        </p>

        <!-- ============================== -->
        <!-- TABS NAV -->
        <!-- ============================== -->

        <h2 class="nav-tab-wrapper">
            <a href="#" class="nav-tab nav-tab-active" data-tab="products">🛍 Товары</a>
            <a href="#" class="nav-tab" data-tab="categories">🧩 Категории</a>
            <a href="#" class="nav-tab" data-tab="posts">📰 Записи</a>
            <a href="#" class="nav-tab" data-tab="params">⚙️ Параметры</a>
        </h2>

        <!-- ============================== -->
        <!-- TAB: PRODUCTS -->
        <!-- ============================== -->

        <div class="wps-tab-content active" data-content="products">

            <h2>🛍 Слайдер товаров</h2>

            <h3>[products_slider]</h3>

            <code>[products_slider tags="1,2,3"]</code><br><br>
            <code>[products_slider categories="10,15"]</code><br><br>
            <code>[products_slider categories="10" order="new"]</code><br><br>
            <code>[products_slider categories="10" order="old"]</code><br><br>
            <code>[products_slider categories="10" one_row="true"]</code>

            <br><br>

            <h3>[products_ids]</h3>

            <code>[products_ids ids="12,45,78"]</code><br><br>
            <code>[products_ids ids="12,45,78" order="price"]</code><br><br>
            <code>[products_ids ids="12,45,78" one_row="true"]</code>

            <hr>

            <h3>🕑 Недавно просмотренные товары</h3>

            <p>
                Позволяет выводить товары, которые пользователь недавно просматривал.
                Работает на основе cookie WooCommerce <code>woocommerce_recently_viewed</code>.
            </p>

            <p><strong>Базовый пример:</strong></p>
            <code>[products_slider recently_viewed="true"]</code>

            <p><strong>С лимитом:</strong></p>
            <code>[products_slider recently_viewed="true" limit="6"]</code>

            <p><strong>В одну строку:</strong></p>
            <code>[products_slider recently_viewed="true" one_row="true"]</code>

            <hr>

            <h4>⚙️ Особенности</h4>

            <ul>
                <li><strong>Игнорирует все фильтры</strong> (ids, tags, categories)</li>
                <li>Сохраняет порядок просмотра (последние — первыми)</li>
                <li>Работает только если пользователь уже открывал товары</li>
                <li>Использует cookie WooCommerce</li>
            </ul>

            <h4>🧠 Приоритет</h4>

            <ol>
                <li><strong>recently_viewed</strong> — самый высокий приоритет</li>
                <li>ids</li>
                <li>tags</li>
                <li>categories</li>
            </ol>

            <h4>⚠️ Важно</h4>

            <ul>
                <li>Если пользователь ничего не смотрел — блок будет пуст</li>
                <li>Сортировка <code>order</code> не применяется</li>
                <li>Работает только на фронтенде (не в админке)</li>
            </ul>

        </div>

        <!-- ============================== -->
        <!-- TAB: CATEGORIES -->
        <!-- ============================== -->

        <div class="wps-tab-content" data-content="categories">

            <h2>🧩 Слайдер категорий</h2>

            <code>[product_categories_slider categoryids="25,30"]</code><br><br>
            <code>[product_categories_slider limit="8"]</code><br><br>
            <code>[product_categories_slider parentonly="true"]</code><br><br>
            <code>[product_categories_slider order="count"]</code>

        </div>

        <!-- ============================== -->
        <!-- TAB: POSTS -->
        <!-- ============================== -->

        <div class="wps-tab-content" data-content="posts">

            <h2>📰 Слайдер постов</h2>

            <h3>[posts_slider]</h3>

            <code>[posts_slider]</code><br><br>
            <code>[posts_slider show_tabs="true"]</code><br><br>
            <code>[posts_slider cat_ids="3,5,8"]</code><br><br>
            <code>[posts_slider tag_ids="2,7"]</code><br><br>
            <code>[posts_slider post_ids="10,25,44"]</code><br><br>
            <code>[posts_slider posts_per_page="6"]</code><br><br>
            <code>[posts_slider orderby="rand"]</code>

            <hr>

            <h4>🧭 Табы категорий</h4>

            <p>
                Управляют отображением табов категорий в слайдере постов.
            </p>

            <code>[posts_slider show_tabs="true"]</code>

            <h4>⚙️ Логика отображения табов</h4>

            <ul>
                <li>Табы показываются только если <code>show_tabs="true"</code></li>
                <li>И выполняется одно из условий:</li>
                <ul>
                    <li>категории не заданы (выводятся все)</li>
                    <li>выбрано несколько категорий</li>
                </ul>
                <li>Если выбрана одна категория — табы скрываются</li>
            </ul>

            <h4>📌 Поведение табов</h4>

            <ul>
                <li>Всегда добавляется кнопка <strong>«Все»</strong></li>
                <li>Фильтрация работает на фронтенде (JS + data-categories)</li>
                <li>Категории берутся либо:
                    <ul>
                        <li>из выбранных <code>cat_ids</code></li>
                        <li>либо все категории (если фильтр не задан)</li>
                    </ul>
                </li>
            </ul>

            <hr>

            <h4>⚙️ Особенности</h4>

            <ul>
                <li>Поддерживает фильтрацию по категориям, тегам и ID постов</li>
                <li>Может отображать табы категорий (JS-фильтрация)</li>
                <li>Работает как универсальный слайдер записей</li>
            </ul>

            <h4>🧠 Приоритет</h4>

            <ol>
                <li><strong>post_ids</strong> — самый высокий приоритет</li>
                <li>cat_ids</li>
                <li>tag_ids</li>
            </ol>

            <h4>⚠️ Важно</h4>

            <ul>
                <li>Табы категорий работают на фронтенде через JS</li>
                <li>Если посты не найдены — выводится сообщение</li>
                <li>Все атрибуты должны быть в lowercase</li>
            </ul>

        </div>

        <!-- ============================== -->
        <!-- TAB: PARAMS -->
        <!-- ============================== -->

        <div class="wps-tab-content" data-content="params">

            <h2>⚙️ Параметры</h2>

            <table class="widefat striped">
                <thead>
                    <tr>
                        <th>Параметр</th>
                        <th>Описание</th>
                    </tr>
                </thead>
                <tbody>

                    <tr>
                        <td><strong>ids</strong></td>
                        <td>ID товаров</td>
                    </tr>
                    <tr>
                        <td><strong>tags</strong></td>
                        <td>ID тегов</td>
                    </tr>
                    <tr>
                        <td><strong>categories</strong></td>
                        <td>ID категорий товаров</td>
                    </tr>
                    <tr>
                        <td><strong>categoryids</strong></td>
                        <td>ID категорий (ВАЖНО: lowercase)</td>
                    </tr>
                    <tr>
                        <td><strong>limit</strong></td>
                        <td>Количество</td>
                    </tr>
                    <tr>
                        <td><strong>order</strong></td>
                        <td>Сортировка</td>
                    </tr>
                    <tr>
                        <td><strong>one_row</strong></td>
                        <td>1 строка (товары)</td>
                    </tr>
                    <tr>
                        <td><strong>parentonly</strong></td>
                        <td>Только родительские категории</td>
                    </tr>

                    <tr>
                        <td><strong>show_categories</strong></td>
                        <td>Показывать табы категорий (true/false)</td>
                    </tr>
                    <tr>
                        <td><strong>cat_ids</strong></td>
                        <td>ID категорий постов</td>
                    </tr>
                    <tr>
                        <td><strong>tag_ids</strong></td>
                        <td>ID тегов постов</td>
                    </tr>
                    <tr>
                        <td><strong>post_ids</strong></td>
                        <td>ID постов (имеет приоритет)</td>
                    </tr>
                    <tr>
                        <td><strong>posts_per_page</strong></td>
                        <td>Количество постов</td>
                    </tr>
                    <tr>
                        <td><strong>orderby</strong></td>
                        <td>Сортировка (date, title, rand)</td>
                    </tr>
                    <tr>
                        <td><strong>order</strong></td>
                        <td>Порядок (ASC / DESC)</td>
                    </tr>

                    <tr>
                        <td><strong>show_tabs</strong></td>
                        <td>Показывать табы категорий (true/false). Табы отображаются только при нескольких или всех категориях</td>
                    </tr>

                </tbody>
            </table>

            <br>

            <p><strong>⚠️ Важно:</strong> WordPress приводит все атрибуты к lowercase.</p>

        </div>

    </div>

    <!-- ============================== -->
    <!-- JS (ТАБЫ) -->
    <!-- ============================== -->

    <script>
        document.addEventListener('DOMContentLoaded', function() {

            const tabs = document.querySelectorAll('.nav-tab');
            const contents = document.querySelectorAll('.wps-tab-content');

            tabs.forEach(tab => {
                tab.addEventListener('click', function(e) {
                    e.preventDefault();

                    const target = this.dataset.tab;

                    // переключаем табы
                    tabs.forEach(t => t.classList.remove('nav-tab-active'));
                    this.classList.add('nav-tab-active');

                    // переключаем контент
                    contents.forEach(c => {
                        c.classList.remove('active');
                        if (c.dataset.content === target) {
                            c.classList.add('active');
                        }
                    });
                });
            });

        });
    </script>

    <!-- ============================== -->
    <!-- CSS -->
    <!-- ============================== -->

    <style>
        .wps-tab-content {
            display: none;
            margin-top: 20px;
        }

        .wps-tab-content.active {
            display: block;
        }

        code {
            display: inline-block;
            background: #f6f7f7;
            padding: 6px 10px;
            border-radius: 4px;
        }
    </style>

<?php
}
