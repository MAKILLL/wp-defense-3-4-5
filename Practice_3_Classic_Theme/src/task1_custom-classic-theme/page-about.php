<?php
/*
 * Template Name: Шаблон страницы О нас (page-about.php)
 */
get_header();

// Индикатор Template Hierarchy
custom_show_template_hierarchy_badge('page-about.php (специализированный шаблон по ярлыку page-{slug}.php)');
?>

<?php while (have_posts()) : the_post(); ?>
    <article id="page-<?php the_ID(); ?>" <?php post_class('entry-page special-about-page'); ?>>
        <header class="entry-header">
            <h1 class="entry-title"><?php the_title(); ?></h1>
        </header>

        <?php if (has_post_thumbnail()) : ?>
            <div class="entry-thumbnail">
                <?php the_post_thumbnail('large'); ?>
            </div>
        <?php endif; ?>

        <div class="entry-content">
            <?php the_content(); ?>
        </div>
    </article>
<?php endwhile; ?>

<?php
get_footer();
