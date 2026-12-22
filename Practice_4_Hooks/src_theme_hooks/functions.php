<?php
/**
 * GameClub Theme Functions
 */

function gameclub_setup() {
    add_theme_support('post-thumbnails');
    set_post_thumbnail_size(800, 450, true);
    add_theme_support('title-tag');

    register_nav_menus([
        'primary' => 'Главное навигационное меню'
    ]);
}
add_action('after_setup_theme', 'gameclub_setup');

function gameclub_scripts() {
    wp_enqueue_style('gameclub-style', get_stylesheet_uri(), [], '1.1.0');

    wp_enqueue_script(
        'gameclub-script',
        get_template_directory_uri() . '/assets/js/script.js',
        [],
        '1.1.0',
        true
    );
}
add_action('wp_enqueue_scripts', 'gameclub_scripts');

// Подключение обработчиков хуков и компонента (Практическая работа №4)
require_once get_template_directory() . '/inc/hooks.php';
require_once get_template_directory() . '/inc/post-insights.php';
