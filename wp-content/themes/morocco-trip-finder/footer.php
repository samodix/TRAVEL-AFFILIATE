</main><!-- .site-main -->

<footer class="site-footer">
    <div class="footer__container">
        <div class="footer__brand">
            <p>&copy; <?php echo esc_html(gmdate('Y')); ?> Morocco Trip Finder</p>
        </div>

        <nav class="footer__nav">
            <?php
            wp_nav_menu(array(
                'theme_location' => 'footer',
                'menu_class'     => 'footer__menu',
                'container'      => false,
                'fallback_cb'    => false,
                'depth'          => 1,
            ));
            ?>
        </nav>
    </div>
</footer>

<?php wp_footer(); ?>
</body>
</html>
