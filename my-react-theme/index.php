<?php
/**
 * Main template file.
 *
 * @package MyReactTheme
 */

declare(strict_types=1);

get_header();
?>
<main id="wp-main-content">
    <div id="my-react-theme-root" data-route="<?php echo esc_attr(my_react_theme_current_url()); ?>"></div>
</main>
<?php
get_footer();
