<?php
/**
 * Custom taxonomies.
 *
 * @package MyReactTheme
 */

declare(strict_types=1);

if (! defined('ABSPATH')) {
    exit;
}

add_action('init', 'my_react_theme_register_taxonomies');

/**
 * Register custom taxonomies for media content.
 */
function my_react_theme_register_taxonomies(): void
{
    $targets = ['show', 'movie', 'series', 'episode'];
    $taxonomies = [
        'genre' => __('Genre', 'my-react-theme'),
        'language' => __('Language', 'my-react-theme'),
        'country' => __('Country', 'my-react-theme'),
        'year' => __('Year', 'my-react-theme'),
        'show_category' => __('Category', 'my-react-theme'),
        'platform' => __('Platform', 'my-react-theme'),
        'age_rating' => __('Age Rating', 'my-react-theme'),
    ];

    foreach ($taxonomies as $slug => $label) {
        register_taxonomy(
            $slug,
            $targets,
            [
                'labels' => [
                    'name'          => $label,
                    'singular_name' => $label,
                ],
                'public'       => true,
                'show_ui'      => true,
                'show_in_rest' => true,
                'hierarchical' => in_array($slug, ['genre', 'show_category'], true),
                'rewrite'      => ['slug' => $slug],
            ]
        );
    }
}
