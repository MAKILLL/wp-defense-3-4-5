<?php do_action('gameclub_pre_footer_banner'); ?>

<footer class="game-footer">
    <div class="container">
        <p>&copy; <?php echo do_shortcode('[year]'); ?> <?php bloginfo('name'); ?></p>
    </div>
    <?php do_action('theme_before_footer'); ?>
</footer>

<?php wp_footer(); ?>
</body>
</html>
