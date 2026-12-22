<?php
/**
 * Простой функциональный компонент на основе хуков (Задание 4)
 * Выводит блок сведений о записи и похожие публикации рубрики.
 */

if (!defined('ABSPATH')) {
    exit;
}

// Получение похожих записей из базы данных WordPress
function gameclub_get_related_posts($post_id, $limit = 3) {
    $cats = wp_get_post_categories($post_id);
    $args = [
        'post_type'      => 'post',
        'post_status'    => 'publish',
        'posts_per_page' => $limit,
        'post__not_in'   => [$post_id],
    ];
    if (!empty($cats)) {
        $args['category__in'] = $cats;
    }
    $related = get_posts($args);
    if (empty($related)) {
        unset($args['category__in']);
        $related = get_posts($args);
    }
    return $related;
}

// Собственный Filter заголовка компонента (2 обработчика для демонстрации priority)
function gameclub_insights_filter_category($title, $post_id, $count) {
    $cats = get_the_category($post_id);
    $cat_name = !empty($cats) ? $cats[0]->name : 'Статьи';
    return '[' . $cat_name . '] ' . $title;
}
add_filter('gameclub_insights_heading', 'gameclub_insights_filter_category', 10, 3);

function gameclub_insights_filter_count($title, $post_id, $count) {
    return '[Похожих: ' . intval($count) . '] ' . $title;
}
add_filter('gameclub_insights_heading', 'gameclub_insights_filter_count', 20, 3);

// Action 1 (priority 10): основные сведения о публикации (2 параметра)
function gameclub_insights_render_meta($post_id, $cat_name) {
    $date = get_the_date('d.m.Y', $post_id);
    $author = get_the_author_meta('display_name', get_post_field('post_author', $post_id));
    if (!$author) {
        $author = 'Редакция «Respawn»';
    }
    echo '<p class="insights-meta-line">';
    echo 'Рубрика: <strong>' . esc_html($cat_name) . '</strong> | ';
    echo 'Дата: <strong>' . esc_html($date) . '</strong> | ';
    echo 'Автор: <strong>' . esc_html($author) . '</strong>';
    echo '</p>';
}
add_action('gameclub_insights_before', 'gameclub_insights_render_meta', 10, 2);

// Action 1 (priority 20): метки текущей публикации (2 параметра)
function gameclub_insights_render_tags($post_id, $cat_name) {
    $tags = get_the_tags($post_id);
    $list = [];
    if ($tags && !is_wp_error($tags)) {
        foreach ($tags as $t) {
            $list[] = $t->name;
        }
    }
    $tags_text = !empty($list) ? implode(', ', $list) : 'нет';
    echo '<p class="insights-stats-row">Запись #' . esc_html($post_id) . ' — Метки: <strong>' . esc_html($tags_text) . '</strong></p>';
}
add_action('gameclub_insights_before', 'gameclub_insights_render_tags', 20, 2);

// Action 2: список похожих материалов
function gameclub_insights_render_related($post_id, $related_posts) {
    echo '<div class="insights-related-block">';
    echo '<h4 class="insights-subtitle">Похожие публикации:</h4>';
    if (!empty($related_posts)) {
        echo '<ul class="insights-related-list">';
        foreach ($related_posts as $rel) {
            echo '<li><a href="' . esc_url(get_permalink($rel->ID)) . '">' . esc_html(get_the_title($rel->ID)) . '</a></li>';
        }
        echo '</ul>';
    } else {
        echo '<p>Других записей не найдено.</p>';
    }
    echo '</div>';
}
add_action('gameclub_insights_after', 'gameclub_insights_render_related', 10, 2);

// Условный вывод компонента только на страницах отдельных записей
function gameclub_render_post_insights() {
    if (!is_single() || get_post_type() !== 'post') {
        return;
    }

    $post_id = get_queried_object_id() ? get_queried_object_id() : get_the_ID();
    $cats = get_the_category($post_id);
    $cat_name = !empty($cats) ? $cats[0]->name : 'Статьи';
    $related = gameclub_get_related_posts($post_id, 3);

    $heading = apply_filters('gameclub_insights_heading', 'Информация о материале', $post_id, count($related));

    echo '<section class="post-insights-panel">';
    echo '<h3 class="insights-title">' . esc_html($heading) . '</h3>';
    do_action('gameclub_insights_before', $post_id, $cat_name);
    do_action('gameclub_insights_after', $post_id, $related);
    echo '</section>';
}
