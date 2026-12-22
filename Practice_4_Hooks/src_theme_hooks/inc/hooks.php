<?php
/**
 * Обработчики стандартных и собственных хуков
 */

if (!defined('ABSPATH')) {
    exit;
}

// Длина и окончание автоматически формируемого анонса
function gameclub_excerpt_length($length) {
    return 20;
}
add_filter('excerpt_length', 'gameclub_excerpt_length', 10);

function gameclub_excerpt_more($more) {
    return ' <a class="excerpt-more-link" href="' . esc_url(get_permalink()) . '">Читать далее…</a>';
}
add_filter('excerpt_more', 'gameclub_excerpt_more', 10);

// Фильтр заголовка только для записей рубрики «Акции» в основном цикле (без меню)
function gameclub_prefix_promo_title($title, $post_id = 0) {
    if (!is_admin() && in_the_loop() && is_main_query() && get_post_type($post_id) === 'post' && has_category('Акции', $post_id)) {
        return '[Акция] ' . $title;
    }
    return $title;
}
add_filter('the_title', 'gameclub_prefix_promo_title', 10, 2);

function gameclub_highlight_promo_title($title, $post_id = 0) {
    if (!is_admin() && in_the_loop() && is_main_query() && get_post_type($post_id) === 'post' && has_category('Акции', $post_id)) {
        return '★ ' . $title;
    }
    return $title;
}
add_filter('the_title', 'gameclub_highlight_promo_title', 20, 2);

// Условное сообщение перед текстом записи с меткой sale (только на отдельной записи)
function gameclub_sale_tag_notice($content) {
    if (!is_admin() && is_single() && in_the_loop() && is_main_query() && has_tag('sale')) {
        $notice = '<div class="sale-notice-box"><strong>Скидки и акции (sale):</strong> на игры из этого материала действуют специальные предложения.</div>';
        return $notice . $content;
    }
    return $content;
}
add_filter('the_content', 'gameclub_sale_tag_notice', 10);

// Собственный Filter приветственного текста (два последовательных обработчика)
function gameclub_filter_welcome_prefix($text) {
    return '★ ' . $text;
}
add_filter('gameclub_welcome_notice_text', 'gameclub_filter_welcome_prefix', 10);

function gameclub_filter_welcome_suffix($text) {
    return $text . ' — ' . do_shortcode('[year]');
}
add_filter('gameclub_welcome_notice_text', 'gameclub_filter_welcome_suffix', 20);

// Обработчики для theme_after_header (вызывается в header.php после <body>)
function gameclub_welcome_notice() {
    $text = apply_filters('gameclub_welcome_notice_text', 'Добро пожаловать на игровой сайт «Respawn»!');
    echo '<div class="welcome-notice-bar"><div class="container">' . esc_html($text) . '</div></div>';
}
add_action('theme_after_header', 'gameclub_welcome_notice', 10);

function gameclub_after_header_tip() {
    echo '<div class="after-header-status"><div class="container">Обзоры новинок, гайды и <a href="' . esc_url(home_url('/category/akcii/')) . '">актуальные акции</a>.</div></div>';
}
add_action('theme_after_header', 'gameclub_after_header_tip', 20);

// Action после каждой записи в архиве (передача 2 параметров: ID и заголовок)
function gameclub_archive_thanks_block($post_id, $post_title) {
    echo '<div class="archive-thanks-box">Спасибо за чтение! <span class="archive-thanks-meta">(#' . esc_html($post_id) . ')</span></div>';
}
add_action('gameclub_after_archive_post', 'gameclub_archive_thanks_block', 10, 2);

// Информационный баннер перед футером только на страницах отдельных записей
function gameclub_single_pre_footer_banner() {
    if (is_single() && !is_admin()) {
        echo '<div class="pre-footer-banner"><div class="container pre-footer-banner-inner">';
        echo '<span>Понравился материал? Посмотрите и другие статьи на сайте.</span>';
        echo '<a href="' . esc_url(home_url('/articles/')) . '" class="pre-footer-btn">Все статьи</a>';
        echo '</div></div>';
    }
}
add_action('gameclub_pre_footer_banner', 'gameclub_single_pre_footer_banner', 10);

// Блок социальных сетей перед закрывающим тегом </footer> (theme_before_footer)
function gameclub_footer_socials() {
    echo '<div class="footer-social-links">';
    echo '<a href="#vk">ВКонтакте</a> &bull; <a href="#tg">Telegram</a> &bull; <a href="#yt">YouTube</a>';
    echo '</div>';
}
add_action('theme_before_footer', 'gameclub_footer_socials', 10);

// Шорткод [year]
function gameclub_year_shortcode() {
    return date('Y');
}
add_shortcode('year', 'gameclub_year_shortcode');
