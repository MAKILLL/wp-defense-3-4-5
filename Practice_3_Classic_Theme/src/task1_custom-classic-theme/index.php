<?php
get_header();

// Индикатор Template Hierarchy
custom_show_template_hierarchy_badge('index.php (базовый шаблон по умолчанию)');
?>

<div class="posts-archive">
    <h2>Последние публикации</h2>

    <?php if (have_posts()) : ?>
        <div class="posts-grid">
            <?php while (have_posts()) : the_post(); ?>
                <article id="post-<?php the_ID(); ?>" <?php post_class('post-card'); ?>>
                    <?php if (has_post_thumbnail()) : ?>
                        <div class="post-card-thumb">
                            <a href="<?php the_permalink(); ?>">
                                <?php the_post_thumbnail('medium_large'); ?>
                            </a>
                        </div>
                    <?php endif; ?>

                    <div class="post-card-body">
                        <h3 class="post-card-title">
                            <a href="<?php the_permalink(); ?>"><?php the_title(); ?></a>
                        </h3>

                        <div class="post-card-excerpt">
                            <?php the_excerpt(); ?>
                        </div>

                        <a href="<?php the_permalink(); ?>" class="post-card-link">Читать статью &rarr;</a>
                    </div>
                </article>
            <?php endwhile; ?>
        </div>
    <?php else : ?>
        <p>Материалов пока нет.</p>
    <?php endif; ?>
</div>

<?php
get_footer();
