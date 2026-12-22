<?php
/**
 * Custom Classic Theme functions
 */

if (!function_exists('custom_classic_theme_setup')) {
    function custom_classic_theme_setup() {
        // Поддержка миниатюр записей
        add_theme_support('post-thumbnails');
        set_post_thumbnail_size(800, 450, true);

        // Поддержка тега title
        add_theme_support('title-tag');

        // Регистрация меню
        register_nav_menus([
            'primary' => 'Главное меню'
        ]);
    }
}
add_action('after_setup_theme', 'custom_classic_theme_setup');

// Подключение стилей и JavaScript
function custom_classic_theme_scripts() {
    // Основные стили темы
    wp_enqueue_style(
        'custom-classic-style',
        get_stylesheet_uri(),
        [],
        '1.0'
    );

    // Пользовательский JavaScript
    wp_enqueue_script(
        'custom-classic-main',
        get_template_directory_uri() . '/assets/js/main.js',
        [],
        '1.0',
        true
    );
}
add_action('wp_enqueue_scripts', 'custom_classic_theme_scripts');

// Функция отображения используемого файла шаблона (для проверки Template Hierarchy)
function custom_show_template_hierarchy_badge($template_name) {
    echo '<div class="template-badge">';
    echo 'Используется шаблон: <code>' . esc_html($template_name) . '</code>';
    echo '</div>';
}
