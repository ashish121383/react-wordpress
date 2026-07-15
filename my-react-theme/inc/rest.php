<?php
/**
 * Custom REST endpoints.
 *
 * @package MyReactTheme
 */

declare(strict_types=1);

if (! defined('ABSPATH')) {
    exit;
}

add_action('rest_api_init', 'my_react_theme_register_rest_routes');

/**
 * Register all custom endpoints.
 */
function my_react_theme_register_rest_routes(): void
{
    register_rest_route(
        'my-react-theme/v1',
        '/menu/(?P<location>[a-zA-Z0-9_-]+)',
        [
            'methods'             => 'GET',
            'callback'            => 'my_react_theme_rest_get_menu',
            'permission_callback' => 'my_react_theme_rest_public_permission',
        ]
    );

    register_rest_route(
        'my-react-theme/v1',
        '/footer',
        [
            'methods'             => 'GET',
            'callback'            => 'my_react_theme_rest_get_footer',
            'permission_callback' => 'my_react_theme_rest_public_permission',
        ]
    );

    register_rest_route(
        'my-react-theme/v1',
        '/hero',
        [
            'methods'             => 'GET',
            'callback'            => 'my_react_theme_rest_get_hero',
            'permission_callback' => 'my_react_theme_rest_public_permission',
        ]
    );

    register_rest_route(
        'my-react-theme/v1',
        '/shows',
        [
            'methods'             => 'GET',
            'callback'            => 'my_react_theme_rest_get_shows',
            'permission_callback' => 'my_react_theme_rest_public_permission',
            'args'                => [
                'page'     => ['sanitize_callback' => 'absint', 'default' => 1],
                'per_page' => ['sanitize_callback' => 'absint', 'default' => 12],
                'search'   => ['sanitize_callback' => 'sanitize_text_field'],
                'orderby'  => ['sanitize_callback' => 'sanitize_key', 'default' => 'date'],
                'order'    => ['sanitize_callback' => 'sanitize_text_field', 'default' => 'DESC'],
                'type'     => ['sanitize_callback' => 'sanitize_key', 'default' => 'all'],
            ],
        ]
    );

    register_rest_route(
        'my-react-theme/v1',
        '/shows/(?P<id>\d+)',
        [
            'methods'             => 'GET',
            'callback'            => 'my_react_theme_rest_get_show',
            'permission_callback' => 'my_react_theme_rest_public_permission',
        ]
    );

    register_rest_route(
        'my-react-theme/v1',
        '/shows/(?P<id>\d+)/related',
        [
            'methods'             => 'GET',
            'callback'            => 'my_react_theme_rest_get_related_shows',
            'permission_callback' => 'my_react_theme_rest_public_permission',
        ]
    );
}

/**
 * Validate REST requests and nonce for write methods.
 */
function my_react_theme_rest_public_permission(WP_REST_Request $request): bool
{
    if ($request->get_method() === 'GET') {
        return true;
    }

    $nonce = $request->get_header('X-WP-Nonce');
    return wp_verify_nonce((string) $nonce, 'wp_rest') === 1;
}

/**
 * Return menu tree for requested location.
 */
function my_react_theme_rest_get_menu(WP_REST_Request $request): WP_REST_Response
{
    $location = sanitize_key((string) $request['location']);
    $locations = get_nav_menu_locations();
    if (! isset($locations[$location])) {
        return new WP_REST_Response(['items' => []], 200);
    }

    $menu_items = wp_get_nav_menu_items((int) $locations[$location]) ?: [];
    $items = [];
    foreach ($menu_items as $item) {
        $items[] = [
            'id'        => (int) $item->ID,
            'title'     => wp_strip_all_tags((string) $item->title),
            'url'       => esc_url_raw((string) $item->url),
            'target'    => sanitize_text_field((string) $item->target),
            'parent'    => (int) $item->menu_item_parent,
            'classes'   => array_map('sanitize_html_class', (array) $item->classes),
            'order'     => (int) $item->menu_order,
            'megaMenu'  => in_array('menu-item--mega', (array) $item->classes, true),
        ];
    }

    $logo_id = (int) get_theme_mod('custom_logo');
    $logo_url = $logo_id ? wp_get_attachment_image_url($logo_id, 'full') : '';

    return new WP_REST_Response(
        [
            'items'    => $items,
            'siteName' => sanitize_text_field((string) get_bloginfo('name')),
            'logo'     => esc_url_raw((string) $logo_url),
        ],
        200
    );
}

/**
 * Return footer data from options + widgets.
 */
function my_react_theme_rest_get_footer(): WP_REST_Response
{
    $social = [];
    $social_links = get_option('my_react_theme_social_links', []);
    if (is_array($social_links)) {
        foreach ($social_links as $item) {
            $social[] = [
                'label' => sanitize_text_field($item['label'] ?? ''),
                'url'   => esc_url_raw($item['url'] ?? ''),
            ];
        }
    }

    $footer_data = [
        'logo'        => esc_url_raw(get_theme_mod('custom_logo') ? wp_get_attachment_image_url((int) get_theme_mod('custom_logo'), 'full') : ''),
        'copyright'   => sanitize_text_field((string) get_option('my_react_theme_footer_copy', 'All rights reserved.')),
        'contact'     => [
            'email' => sanitize_email((string) get_option('admin_email')),
            'phone' => sanitize_text_field((string) get_option('my_react_theme_contact_phone', '')),
        ],
        'newsletter'  => [
            'title'       => sanitize_text_field((string) get_option('my_react_theme_newsletter_title', 'Subscribe to updates')),
            'description' => sanitize_text_field((string) get_option('my_react_theme_newsletter_description', '')),
        ],
        'social'      => $social,
    ];

    return new WP_REST_Response($footer_data, 200);
}

/**
 * Return hero/banner data.
 */
function my_react_theme_rest_get_hero(): WP_REST_Response
{
    $hero_page_id = (int) get_option('page_on_front');
    if ($hero_page_id <= 0) {
        return new WP_REST_Response([], 200);
    }

    $acf = function_exists('get_fields') ? (array) get_fields($hero_page_id) : [];
    $hero = [
        'title'          => sanitize_text_field((string) ($acf['hero_title'] ?? get_the_title($hero_page_id))),
        'subtitle'       => sanitize_text_field((string) ($acf['hero_subtitle'] ?? '')),
        'description'    => sanitize_textarea_field((string) ($acf['hero_description'] ?? '')),
        'watchNowUrl'    => esc_url_raw((string) ($acf['hero_watch_now_url'] ?? '#')),
        'trailerUrl'     => esc_url_raw((string) ($acf['hero_trailer_url'] ?? '')),
        'backgroundImage'=> esc_url_raw((string) ($acf['hero_banner_image'] ?? get_the_post_thumbnail_url($hero_page_id, 'show-backdrop'))),
        'backgroundVideo'=> esc_url_raw((string) ($acf['hero_background_video'] ?? '')),
        'overlay'        => sanitize_hex_color((string) ($acf['hero_overlay'] ?? '#000000')),
        'gradient'       => sanitize_text_field((string) ($acf['hero_gradient'] ?? 'linear-gradient(135deg, rgba(9,11,16,0.95), rgba(17,19,24,0.65))')),
    ];

    return new WP_REST_Response($hero, 200);
}

/**
 * Return paginated show listing.
 */
function my_react_theme_rest_get_shows(WP_REST_Request $request): WP_REST_Response
{
    $page = max(1, (int) $request['page']);
    $per_page = min(24, max(1, (int) $request['per_page']));
    $search = sanitize_text_field((string) ($request['search'] ?? ''));
    $orderby = sanitize_key((string) $request['orderby']);
    $order = strtoupper(sanitize_text_field((string) $request['order'])) === 'ASC' ? 'ASC' : 'DESC';

    $post_type = ['show', 'movie', 'series'];
    $requested_type = sanitize_key((string) ($request['type'] ?? 'all'));
    if (in_array($requested_type, ['show', 'movie', 'series'], true)) {
        $post_type = [$requested_type];
    }

    $query = new WP_Query(
        [
            'post_type'      => $post_type,
            'post_status'    => 'publish',
            'paged'          => $page,
            'posts_per_page' => $per_page,
            's'              => $search,
            'orderby'        => $orderby,
            'order'          => $order,
        ]
    );

    $items = array_map('my_react_theme_map_show_card', (array) $query->posts);
    return new WP_REST_Response(
        [
            'items'      => array_values(array_filter($items)),
            'pagination' => [
                'page'      => $page,
                'perPage'   => $per_page,
                'total'     => (int) $query->found_posts,
                'totalPage' => (int) $query->max_num_pages,
            ],
        ],
        200
    );
}

/**
 * Return one show.
 */
function my_react_theme_rest_get_show(WP_REST_Request $request): WP_REST_Response
{
    $post_id = absint($request['id']);
    $post = get_post($post_id);
    if (! $post instanceof WP_Post || ! in_array($post->post_type, ['show', 'movie', 'series', 'episode'], true)) {
        return new WP_REST_Response(['message' => __('Show not found', 'my-react-theme')], 404);
    }

    $mapped = my_react_theme_map_single_show($post);
    return new WP_REST_Response($mapped, 200);
}

/**
 * Return related shows by shared genres.
 */
function my_react_theme_rest_get_related_shows(WP_REST_Request $request): WP_REST_Response
{
    $post_id = absint($request['id']);
    $terms = wp_get_post_terms($post_id, 'genre', ['fields' => 'ids']);
    if (is_wp_error($terms)) {
        $terms = [];
    }

    $query = new WP_Query(
        [
            'post_type'      => ['show', 'movie', 'series'],
            'post_status'    => 'publish',
            'post__not_in'   => [$post_id],
            'posts_per_page' => 8,
            'tax_query'      => ! empty($terms) ? [
                [
                    'taxonomy' => 'genre',
                    'field'    => 'term_id',
                    'terms'    => $terms,
                ],
            ] : [],
        ]
    );

    return new WP_REST_Response(
        [
            'items' => array_values(array_filter(array_map('my_react_theme_map_show_card', (array) $query->posts))),
        ],
        200
    );
}

/**
 * Map show list card.
 *
 * @param WP_Post $post Post object.
 */
function my_react_theme_map_show_card($post): array
{
    if (! $post instanceof WP_Post) {
        return [];
    }

    $fields = function_exists('get_fields') ? (array) get_fields($post->ID) : [];

    return [
        'id'          => $post->ID,
        'type'        => sanitize_key($post->post_type),
        'title'       => wp_strip_all_tags(get_the_title($post)),
        'description' => sanitize_textarea_field((string) ($fields['show_description'] ?? get_the_excerpt($post))),
        'poster'      => esc_url_raw(get_the_post_thumbnail_url($post, 'show-poster') ?: ''),
        'thumbnail'   => esc_url_raw(get_the_post_thumbnail_url($post, 'show-thumb') ?: ''),
        'duration'    => sanitize_text_field((string) ($fields['show_duration'] ?? '')),
        'releaseDate' => sanitize_text_field((string) ($fields['show_release_date'] ?? get_the_date('c', $post))),
        'language'    => sanitize_text_field((string) ($fields['show_language'] ?? '')),
        'rating'      => sanitize_text_field((string) ($fields['show_rating'] ?? '')),
        'genre'       => wp_get_post_terms($post->ID, 'genre', ['fields' => 'names']),
        'url'         => esc_url_raw(get_permalink($post)),
    ];
}

/**
 * Map single show details.
 */
function my_react_theme_map_single_show(WP_Post $post): array
{
    $fields = function_exists('get_fields') ? (array) get_fields($post->ID) : [];
    $gallery = [];
    if (! empty($fields['show_gallery']) && is_array($fields['show_gallery'])) {
        foreach ($fields['show_gallery'] as $image) {
            if (is_array($image) && ! empty($image['url'])) {
                $gallery[] = esc_url_raw((string) $image['url']);
            }
        }
    }

    return array_merge(
        my_react_theme_map_show_card($post),
        [
            'content'        => wp_kses_post(apply_filters('the_content', (string) $post->post_content)),
            'poster'         => esc_url_raw((string) ($fields['show_banner_image'] ?? get_the_post_thumbnail_url($post, 'show-backdrop'))),
            'gallery'        => $gallery,
            'trailerUrl'     => esc_url_raw((string) ($fields['show_trailer_url'] ?? '')),
            'cast'           => array_values(array_filter(array_map('sanitize_text_field', (array) ($fields['show_cast'] ?? [])))),
            'director'       => sanitize_text_field((string) ($fields['show_director'] ?? '')),
            'episodes'       => array_values(array_filter((array) ($fields['show_episodes'] ?? []))),
            'ottPlatform'    => sanitize_text_field((string) ($fields['show_ott_platform'] ?? '')),
            'seoTitle'       => sanitize_text_field((string) ($fields['seo_title'] ?? get_the_title($post))),
            'seoDescription' => sanitize_textarea_field((string) ($fields['seo_description'] ?? wp_strip_all_tags(get_the_excerpt($post)))),
        ]
    );
}
