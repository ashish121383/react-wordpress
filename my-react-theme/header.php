<?php
/**
 * Header template.
 *
 * @package MyReactTheme
 */

declare(strict_types=1);
?><!doctype html>
<html <?php language_attributes(); ?>>
<head>
    <meta charset="<?php bloginfo('charset'); ?>">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <?php wp_head(); ?>
</head>
<body <?php body_class(); ?>>
<?php wp_body_open(); ?>
<a class="skip-link screen-reader-text" href="#wp-main-content">
    <?php esc_html_e('Skip to content', 'my-react-theme'); ?>
</a>
<header class="site-header site-header--fallback" aria-label="<?php esc_attr_e('Main header', 'my-react-theme'); ?>">
    <div class="site-header__inner">
        <div class="site-header__branding">
            <?php if (has_custom_logo()) : ?>
                <?php the_custom_logo(); ?>
            <?php else : ?>
                <a href="<?php echo esc_url(home_url('/')); ?>" rel="home">
                    <?php bloginfo('name'); ?>
                </a>
            <?php endif; ?>
        </div>
        <nav class="site-header__nav" aria-label="<?php esc_attr_e('Primary menu', 'my-react-theme'); ?>">
            <?php
            wp_nav_menu(
                [
                    'theme_location' => 'primary',
                    'container'      => false,
                    'fallback_cb'    => '__return_empty_string',
                ]
            );
            ?>
        </nav>
    </div>
</header>
