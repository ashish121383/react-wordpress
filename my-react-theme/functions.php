<?php
/**
 * Theme bootstrap file.
 *
 * @package MyReactTheme
 */

declare(strict_types=1);

if (! defined('ABSPATH')) {
    exit;
}

define('MY_REACT_THEME_VERSION', '1.0.0');
define('MY_REACT_THEME_PATH', get_template_directory());
define('MY_REACT_THEME_URI', get_template_directory_uri());

require_once MY_REACT_THEME_PATH . '/inc/setup.php';
require_once MY_REACT_THEME_PATH . '/inc/helpers.php';
require_once MY_REACT_THEME_PATH . '/inc/cpt.php';
require_once MY_REACT_THEME_PATH . '/inc/taxonomies.php';
require_once MY_REACT_THEME_PATH . '/inc/rest.php';
require_once MY_REACT_THEME_PATH . '/inc/acf-fields.php';
