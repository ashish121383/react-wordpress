<?php
/**
 * Footer template.
 *
 * @package MyReactTheme
 */

declare(strict_types=1);
?>
<footer class="site-footer site-footer--fallback" aria-label="<?php esc_attr_e('Footer', 'my-react-theme'); ?>">
    <div class="site-footer__inner">
        <div class="site-footer__widgets">
            <?php if (is_active_sidebar('footer-1')) : ?>
                <?php dynamic_sidebar('footer-1'); ?>
            <?php endif; ?>
            <?php if (is_active_sidebar('footer-2')) : ?>
                <?php dynamic_sidebar('footer-2'); ?>
            <?php endif; ?>
        </div>
        <nav aria-label="<?php esc_attr_e('Footer menu', 'my-react-theme'); ?>">
            <?php
            wp_nav_menu(
                [
                    'theme_location' => 'footer',
                    'container'      => false,
                    'fallback_cb'    => '__return_empty_string',
                ]
            );
            ?>
        </nav>
        <p>
            <?php
            echo esc_html(
                sprintf(
                    /* translators: %s year */
                    __('Copyright %s. All rights reserved.', 'my-react-theme'),
                    gmdate('Y')
                )
            );
            ?>
        </p>
    </div>
</footer>
<?php wp_footer(); ?>
</body>
</html>
