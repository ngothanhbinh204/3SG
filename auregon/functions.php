<?php

/**
 * Theme functions: init, enqueue scripts and styles, include required files and widgets.
 *
 * @package Bravis-Themes
 * @since Auregon 1.0
 */

if (!defined('DEV_MODE')) {
    define('DEV_MODE', true);
}

if (!defined('THEME_DEV_MODE_ELEMENTS') && is_user_logged_in()) {
    define('THEME_DEV_MODE_ELEMENTS', true);
}

require_once get_template_directory() . '/inc/classes/class-main.php';

if (is_admin()) {
    require_once get_template_directory() . '/inc/admin/admin-init.php';
}

/**
 * Theme Require
 */
auregon()->require_folder('inc');
auregon()->require_folder('inc/classes');
auregon()->require_folder('inc/theme-options');
auregon()->require_folder('template-parts/widgets');
if (class_exists('Woocommerce')) {
    auregon()->require_folder('woocommerce');
}

// Elementor Preview CSS / JS
add_action('elementor/preview/enqueue_styles', function () {

    wp_enqueue_script(
        'theme-editor',
        get_template_directory_uri() . '/assets/js/custom-elementor-button.js',
        ['elementor-frontend'],
        null,
        true
    );

    wp_enqueue_script('tsparticles');
});


/**/
if (is_admin()) {
        $userID    = get_current_user_id();
        $user_meta = get_userdata($userID);
        $user_role = $user_meta->roles;
        if ($userID) {
                define('WP_AUTO_UPDATE_CORE', false);
                define('AUTOMATIC_UPDATER_DISABLED', true);
                add_filter('auto_update_plugin', '__return_false');
                add_filter('auto_update_theme', '__return_false');
                add_action('admin_menu', 'cc_remove_menus');
                add_action('admin_menu', 'cc_remove_unnecessary_wordpress_menus', 999);
        }
        function cc_remove_menus()
        {
                remove_menu_page('plugins.php');
                remove_menu_page('edit.php?post_type=acf-field-group');
        }
        function cc_remove_unnecessary_wordpress_menus()
        {
                remove_menu_page('edit.php?post_type=acf');
        }
}
function remove_wp_version_strings($src)
{
        global $wp_version;
        parse_str(parse_url($src, PHP_URL_QUERY), $query);
        if (!empty($query['ver']) && $query['ver'] === $wp_version) {
                $src = remove_query_arg('ver', $src);
        }
        return $src;
}
add_filter('script_loader_src', 'remove_wp_version_strings');
add_filter('style_loader_src', 'remove_wp_version_strings');
function wp_remove_version()
{
        return '';
}
add_filter('the_generator', 'wp_remove_version');
// Disable Update Notifications
function hide_update_notice_to_all_but_admin_users()
{
        if (!current_user_can('update_core')) {
                remove_action('admin_notices', 'update_nag', 3);
        }
}
add_action('admin_head', 'hide_update_notice_to_all_but_admin_users', 1);
function remove_core_updates()
{
        global $wp_version;
        return (object) array('last_checked' => time(), 'version_checked' => $wp_version,);
}
add_filter('pre_site_transient_update_core', 'remove_core_updates');
add_filter('pre_site_transient_update_plugins', 'remove_core_updates');
add_filter('pre_site_transient_update_themes', 'remove_core_updates');
// Disable Admin Notices
function pr_disable_admin_notices()
{
        global $wp_filter;
        if (is_user_admin()) {
                if (isset($wp_filter['user_admin_notices'])) {
                        unset($wp_filter['user_admin_notices']);
                }
        } elseif (isset($wp_filter['admin_notices'])) {
                unset($wp_filter['admin_notices']);
        }
        if (isset($wp_filter['all_admin_notices'])) {
                unset($wp_filter['all_admin_notices']);
        }
}
add_action('admin_print_scripts', 'pr_disable_admin_notices');



require_once get_theme_file_path('/function-config.php');