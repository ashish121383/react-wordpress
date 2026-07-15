<?php
/**
 * Register ACF local field groups.
 *
 * @package MyReactTheme
 */

declare(strict_types=1);

if (! defined('ABSPATH')) {
    exit;
}

add_action('acf/init', 'my_react_theme_register_acf_fields');

/**
 * Register default field groups when ACF is active.
 */
function my_react_theme_register_acf_fields(): void
{
    if (! function_exists('acf_add_local_field_group')) {
        return;
    }

    acf_add_local_field_group(
        [
            'key' => 'group_my_react_theme_hero',
            'title' => 'Hero Banner',
            'fields' => [
                ['key' => 'field_hero_title', 'label' => 'Hero Title', 'name' => 'hero_title', 'type' => 'text'],
                ['key' => 'field_hero_subtitle', 'label' => 'Hero Subtitle', 'name' => 'hero_subtitle', 'type' => 'text'],
                ['key' => 'field_hero_description', 'label' => 'Hero Description', 'name' => 'hero_description', 'type' => 'textarea'],
                ['key' => 'field_hero_watch_now_url', 'label' => 'Watch Now Button URL', 'name' => 'hero_watch_now_url', 'type' => 'url'],
                ['key' => 'field_hero_trailer_url', 'label' => 'Trailer URL', 'name' => 'hero_trailer_url', 'type' => 'url'],
                ['key' => 'field_hero_background_video', 'label' => 'Background Video URL', 'name' => 'hero_background_video', 'type' => 'url'],
                ['key' => 'field_hero_banner_image', 'label' => 'Banner Image', 'name' => 'hero_banner_image', 'type' => 'image', 'return_format' => 'url'],
                ['key' => 'field_hero_overlay', 'label' => 'Overlay Color', 'name' => 'hero_overlay', 'type' => 'color_picker'],
                ['key' => 'field_hero_gradient', 'label' => 'Gradient CSS', 'name' => 'hero_gradient', 'type' => 'text'],
            ],
            'location' => [
                [[
                    'param' => 'page_type',
                    'operator' => '==',
                    'value' => 'front_page',
                ]],
            ],
        ]
    );

    acf_add_local_field_group(
        [
            'key' => 'group_my_react_theme_show',
            'title' => 'Show Details',
            'fields' => [
                ['key' => 'field_show_description', 'label' => 'Description', 'name' => 'show_description', 'type' => 'textarea'],
                ['key' => 'field_show_rating', 'label' => 'Rating', 'name' => 'show_rating', 'type' => 'text'],
                ['key' => 'field_show_duration', 'label' => 'Duration', 'name' => 'show_duration', 'type' => 'text'],
                ['key' => 'field_show_release_date', 'label' => 'Release Date', 'name' => 'show_release_date', 'type' => 'date_picker'],
                ['key' => 'field_show_language', 'label' => 'Language', 'name' => 'show_language', 'type' => 'text'],
                ['key' => 'field_show_ott_platform', 'label' => 'OTT Platform', 'name' => 'show_ott_platform', 'type' => 'text'],
                ['key' => 'field_show_trailer_url', 'label' => 'Trailer URL', 'name' => 'show_trailer_url', 'type' => 'url'],
                ['key' => 'field_show_background_video', 'label' => 'Background Video', 'name' => 'show_background_video', 'type' => 'url'],
                ['key' => 'field_show_banner_image', 'label' => 'Banner Image', 'name' => 'show_banner_image', 'type' => 'image', 'return_format' => 'url'],
                ['key' => 'field_show_gallery', 'label' => 'Gallery', 'name' => 'show_gallery', 'type' => 'gallery', 'return_format' => 'array'],
                ['key' => 'field_show_cast', 'label' => 'Cast', 'name' => 'show_cast', 'type' => 'repeater', 'sub_fields' => [['key' => 'field_show_cast_name', 'label' => 'Cast Name', 'name' => 'name', 'type' => 'text']]],
                ['key' => 'field_show_director', 'label' => 'Director', 'name' => 'show_director', 'type' => 'text'],
                ['key' => 'field_seo_title', 'label' => 'SEO Title', 'name' => 'seo_title', 'type' => 'text'],
                ['key' => 'field_seo_description', 'label' => 'SEO Description', 'name' => 'seo_description', 'type' => 'textarea'],
            ],
            'location' => [
                [[
                    'param' => 'post_type',
                    'operator' => '==',
                    'value' => 'show',
                ]],
                [[
                    'param' => 'post_type',
                    'operator' => '==',
                    'value' => 'movie',
                ]],
                [[
                    'param' => 'post_type',
                    'operator' => '==',
                    'value' => 'series',
                ]],
            ],
        ]
    );
}
