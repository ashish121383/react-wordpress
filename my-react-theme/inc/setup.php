<?php
/**
 * Theme setup and asset loading.
 *
 * @package MyReactTheme
 */

declare(strict_types=1);

if (! defined('ABSPATH')) {
    exit;
}

add_action('after_setup_theme', 'my_react_theme_setup');
add_action('widgets_init', 'my_react_theme_widgets_init');
add_action('wp_enqueue_scripts', 'my_react_theme_enqueue_assets', 20);

/**
 * Register supports and menus.
 */
function my_react_theme_setup(): void
{
    load_theme_textdomain('my-react-theme', MY_REACT_THEME_PATH . '/languages');

    add_theme_support('title-tag');
    add_theme_support('post-thumbnails');
    add_theme_support('custom-logo', ['height' => 80, 'width' => 220, 'flex-width' => true, 'flex-height' => true]);
    add_theme_support('html5', ['search-form', 'gallery', 'caption', 'style', 'script']);
    add_theme_support('customize-selective-refresh-widgets');

    add_image_size('show-poster', 420, 630, true);
    add_image_size('show-backdrop', 1600, 900, true);
    add_image_size('show-thumb', 320, 180, true);

    register_nav_menus(
        [
            'primary' => __('Primary Menu', 'my-react-theme'),
            'footer'  => __('Footer Menu', 'my-react-theme'),
            'social'  => __('Social Menu', 'my-react-theme'),
        ]
    );
}

/**
 * Register widget areas.
 */
function my_react_theme_widgets_init(): void
{
    $sidebars = [
        'sidebar-main' => __('Main Sidebar', 'my-react-theme'),
        'footer-1'     => __('Footer Column 1', 'my-react-theme'),
        'footer-2'     => __('Footer Column 2', 'my-react-theme'),
        'footer-3'     => __('Footer Column 3', 'my-react-theme'),
    ];

    foreach ($sidebars as $id => $name) {
        register_sidebar(
            [
                'name'          => $name,
                'id'            => $id,
                'before_widget' => '<section id="%1$s" class="widget %2$s">',
                'after_widget'  => '</section>',
                'before_title'  => '<h3 class="widget-title">',
                'after_title'   => '</h3>',
            ]
        );
    }
}

/**
 * Enqueue theme and built frontend assets.
 */
function my_react_theme_enqueue_assets(): void
{
    wp_enqueue_style('my-react-theme-style', get_stylesheet_uri(), [], MY_REACT_THEME_VERSION);

    $manifest = my_react_theme_get_manifest();
    if (empty($manifest['src/main.jsx']['file'])) {
        return;
    }

    $entry = $manifest['src/main.jsx'];
    $script_src = MY_REACT_THEME_URI . '/dist/' . ltrim($entry['file'], '/');
    wp_enqueue_script('my-react-theme-app', $script_src, [], MY_REACT_THEME_VERSION, true);

    if (! empty($entry['css']) && is_array($entry['css'])) {
        foreach ($entry['css'] as $index => $css_file) {
            wp_enqueue_style(
                'my-react-theme-app-' . (string) $index,
                MY_REACT_THEME_URI . '/dist/' . ltrim((string) $css_file, '/'),
                [],
                MY_REACT_THEME_VERSION
            );
        }
    }

    wp_localize_script(
        'my-react-theme-app',
        'MyReactTheme',
        [
            'restUrl'   => esc_url_raw(rest_url('my-react-theme/v1/')),
            'wpRestUrl' => esc_url_raw(rest_url('wp/v2/')),
            'nonce'     => wp_create_nonce('wp_rest'),
            'siteUrl'   => esc_url_raw(home_url('/')),
            'themeUrl'  => esc_url_raw(MY_REACT_THEME_URI),
            'route'     => my_react_theme_current_url(),
        ]
    );
}
