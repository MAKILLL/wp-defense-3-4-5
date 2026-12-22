<?php
/**
 * Twenty Twenty-One Child functions and definitions
 */

function twentytwentyone_child_enqueue_styles() {
    // Подключаем стили родительской темы
    wp_enqueue_style(
        'parent-style',
        get_template_directory_uri() . '/style.css'
    );

    // Подключаем стили дочерней темы
    wp_enqueue_style(
        'child-style',
        get_stylesheet_uri(),
        ['parent-style'],
        wp_get_theme()->get('Version')
    );
}
add_action('wp_enqueue_scripts', 'twentytwentyone_child_enqueue_styles');
