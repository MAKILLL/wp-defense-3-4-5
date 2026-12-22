<?php
get_header();
?>

<main class="container" style="padding-top: 40px; padding-bottom: 50px;">
    <div class="content-layout">
        <div class="main-column">
            <?php while (have_posts()) : the_post(); ?>
                <article id="post-<?php the_ID(); ?>" <?php post_class('main-article'); ?>>
                    <h1 class="single-title"><?php the_title(); ?></h1>

                    <?php if (has_post_thumbnail()) : ?>
                        <div class="single-img">
                            <?php the_post_thumbnail('large'); ?>
                        </div>
                    <?php endif; ?>

                    <div class="single-content">
                        <?php the_content(); ?>
                    </div>
                </article>
            <?php endwhile; ?>

            <?php gameclub_render_post_insights(); ?>
        </div>

        <aside class="sidebar-column">
            <div class="sidebar-widget">
                <h3 class="widget-title">О портале</h3>
                <p style="color: #64748b; font-size: 14px; line-height: 1.6;">
                    <?php bloginfo('description'); ?>
                </p>
            </div>

            <div class="sidebar-widget">
                <h3 class="widget-title">Рубрики</h3>
                <ul style="list-style: none; padding-left: 0; margin: 0; line-height: 2.1; font-size: 14px;">
                    <?php wp_list_categories(['title_li' => '', 'show_count' => true]); ?>
                </ul>
            </div>
        </aside>
    </div>
</main>

<?php
get_footer();
