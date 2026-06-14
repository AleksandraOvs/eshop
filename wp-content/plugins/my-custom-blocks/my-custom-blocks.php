<?php
/*
Plugin Name: My Custom Blocks
Description: Gutenberg блоки
Version: 1.0
Author: PurpleWeb
*/

if (!defined('ABSPATH')) exit;

/**
 * Путь к плагину
 */
define('MCB_PATH', plugin_dir_path(__FILE__));
define('MCB_URL', plugin_dir_url(__FILE__));

/**
 * Подключение модулей
 */
//регистрация блоков
require_once MCB_PATH . 'includes/blocks.php';
//enqueue
require_once MCB_PATH . 'includes/assets.php';
//REST API (категории, картинки)
require_once MCB_PATH . 'includes/rest.php';
