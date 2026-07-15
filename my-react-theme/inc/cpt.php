<?php
/**
 * Custom post types.
 *
 * @package MyReactTheme
 */

declare(strict_types=1);

if (! defined('ABSPATH')) {
    exit;
}

add_action('init', 'my_react_theme_register_cpts');

/**
 * Register all content post types.
 */
function my_react_theme_register_cpts(): void
{
    $types = [
        'show' => ['name' => __('Shows', 'my-react-theme'), 'single' => __('Show', 'my-react-theme')],
        'movie' => ['name' => __('Movies', 'my-react-theme'), 'single' => __('Movie', 'my-react-theme')],
        'series' => ['name' => __('Series', 'my-react-theme'), 'single' => __('Series Item', 'my-react-theme')],
        'episode' => ['name' => __('Episodes', 'my-react-theme'), 'single' => __('Episode', 'my-react-theme')],
        'actor' => ['name' => __('Actors', 'my-react-theme'), 'single' => __('Actor', 'my-react-theme')],
        'director' => ['name' => __('Directors', 'my-react-theme'), 'single' => __('Director', 'my-react-theme')],
        'studio' => ['name' => __('Studios', 'my-react-theme'), 'single' => __('Studio', 'my-react-theme')],
        'media_genre' => ['name' => __('Genres (CPT)', 'my-react-theme'), 'single' => __('Genre Entry', 'my-react-theme')],
        'media_language' => ['name' => __('Languages (CPT)', 'my-react-theme'), 'single' => __('Language Entry', 'my-react-theme')],
    ];

    foreach ($types as $slug => $labels) {
        register_post_type(
            $slug,
            [
                'labels' => [
                    'name'          => $labels['name'],
                    'singular_name' => $labels['single'],
                ],
                'public'            => true,
                'show_in_rest'      => true,
                'menu_icon'         => 'dashicons-video-alt3',
                'supports'          => ['title', 'editor', 'excerpt', 'thumbnail', 'author', 'comments', 'revisions'],
                'has_archive'       => true,
                'rewrite'           => ['slug' => $slug . 's'],
                'publicly_queryable'=> true,
            ]
        );
    }
}
