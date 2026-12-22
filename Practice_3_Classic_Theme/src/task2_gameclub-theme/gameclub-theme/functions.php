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
    wp_enqueue_style('gameclub-style', get_stylesheet_uri(), [], '1.0.0');

    wp_enqueue_script(
        'gameclub-script',
        get_template_directory_uri() . '/assets/js/script.js',
        [],
        '1.0.0',
        true
    );
}
add_action('wp_enqueue_scripts', 'gameclub_scripts');

/**
 * Самостоятельное функциональное изменение темы:
 * Автоматический расчет времени чтения статьи в минутах
 */
function gameclub_reading_time() {
    $content = get_post_field('post_content', get_the_ID());
    $word_count = count(preg_split('/\s+/', strip_tags($content)));
    $reading_time = ceil($word_count / 180); // 180 слов в минуту
    if ($reading_time < 1) $reading_time = 1;
    return '⏱ Время чтения: ~' . $reading_time . ' мин';
}
