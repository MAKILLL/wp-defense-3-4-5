<?php
get_header();
?>

<section class="hero-section">
    <div class="container">
        <h1 class="hero-title"><?php the_archive_title(); ?></h1>
        <p class="hero-subtitle">
            <?php
            $desc = get_the_archive_description();
            echo $desc ? wp_strip_all_tags($desc) : 'Подборка материалов выбранной рубрики портала «Respawn».';
            ?>
        </p>
    </div>
</section>

<main class="container" id="archive-materials">
    <h2 class="section-title">Публикации рубрики</h2>

    <?php if (have_posts()) : ?>
        <div class="cards-grid">
            <?php while (have_posts()) : the_post(); ?>
                <article id="post-<?php the_ID(); ?>" <?php post_class('game-card'); ?>>
                    <?php if (has_post_thumbnail()) : ?>
                        <div class="card-img-wrap">
                            <a href="<?php the_permalink(); ?>">
                                <?php the_post_thumbnail('medium_large'); ?>
                            </a>
                        </div>
                    <?php endif; ?>

                    <div class="card-content">
                        <span class="card-badge"><?php the_category(', '); ?></span>
                        <h3 class="card-title">
                            <a href="<?php the_permalink(); ?>"><?php the_title(); ?></a>
                        </h3>
                        <div class="card-desc">
                            <?php the_excerpt(); ?>
                        </div>
                        <?php do_action('gameclub_after_archive_post', get_the_ID(), get_the_title()); ?>
                    </div>
                </article>
            <?php endwhile; ?>
        </div>
    <?php else : ?>
        <p>В данной рубрике пока нет публикаций.</p>
    <?php endif; ?>
</main>

<?php
get_footer();
