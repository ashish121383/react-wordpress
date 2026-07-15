<?php
/**
 * Theme helpers.
 *
 * @package MyReactTheme
 */

declare(strict_types=1);

if (! defined('ABSPATH')) {
    exit;
}

/**
 * Read Vite manifest.
 *
 * @return array<string, mixed>
 */
function my_react_theme_get_manifest(): array
{
    static $manifest;

    if (is_array($manifest)) {
        return $manifest;
    }

    $manifest_path = MY_REACT_THEME_PATH . '/dist/.vite/manifest.json';
    if (! file_exists($manifest_path)) {
        $manifest = [];
        return $manifest;
    }

    $json = file_get_contents($manifest_path);
    if ($json === false) {
        $manifest = [];
        return $manifest;
    }

    $decoded = json_decode($json, true);
    $manifest = is_array($decoded) ? $decoded : [];
    return $manifest;
}

/**
 * Get current URL safely.
 */
function my_react_theme_current_url(): string
{
    $uri = wp_unslash($_SERVER['REQUEST_URI'] ?? '/');
    $uri = esc_url_raw($uri);
    return home_url($uri);
}
