<?php
get_header();
?>

<main class="container" style="padding-top: 40px; padding-bottom: 50px;">
    <div class="content-layout">
        <div class="main-column">
            <?php while (have_posts()) : the_post(); ?>
                <article id="post-<?php the_ID(); ?>" <?php post_class('main-article'); ?>>
                    <h1 class="single-title"><?php the_title(); ?></h1>
                    
                    <div class="reading-badge">
                        ⏱ <?php echo gameclub_reading_time(); ?>
                    </div>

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
        </div>

        <aside class="sidebar-column">
            <div class="sidebar-widget">
                <h3 class="widget-title">О клубе «Respawn»</h3>
                <p style="color: #64748b; font-size: 14px; line-height: 1.6;">
                    Информационный сайт и сообщество любителей видеоигр: честные обзоры, турнирная аналитика и руководства по оптимизации.
                </p>
            </div>

            <div class="sidebar-widget">
                <h3 class="widget-title">Основные рубрики</h3>
                <ul style="list-style: none; padding-left: 0; margin: 0; line-height: 2.2; font-size: 14px; color: #334155;">
                    <li>🎮 <strong>Обзоры игр:</strong> новинки ПК и консолей</li>
                    <li>⚡ <strong>Киберспорт:</strong> анализ меты и тактик</li>
                    <li>🛠 <strong>Гайды:</strong> оптимизация FPS и Windows</li>
                </ul>
            </div>

            <div class="sidebar-widget">
                <h3 class="widget-title">Сообщество игроков</h3>
                <p style="color: #64748b; font-size: 14px; line-height: 1.6; margin: 0;">
                    💬 <strong>Discord:</strong> discord.gg/gameclub-respawn<br>
                    📢 <strong>Telegram:</strong> t.me/gameclub_respawn<br>
                    ✉️ <strong>Связь:</strong> editor@gameclub.local
                </p>
            </div>
        </aside>
    </div>
</main>

<?php
get_footer();
