<?php

/**
 * Plugin Name: Gallery
 * Plugin URI:  https://agorapress.extrovertednerd.com/
 * Description: Photographer-grade albums, embeds, and a fullscreen film-strip player. Uses the AgoraPress media library.
 * Version:     1.0.1
 * Author:      ExtrovertedNerd
 * Author URI:  https://extrovertednerd.com/
 * License:     GPL-2.0-or-later
 * License URI: https://www.gnu.org/licenses/gpl-2.0.html
 * Text Domain: ap-gallery
 * Requires PHP: 8.2
 * Requires at least: 0.4.0-beta
 *
 * @package AP_Gallery
 */

declare(strict_types=1);

if (!defined('AP_ABSPATH')) {
    exit;
}

const APG_VERSION = '1.0.1';
const APG_TYPE = 'ap_gallery';
const APG_META_ITEMS = '_apg_items';
const APG_META_INTERVAL = '_apg_interval';
const APG_META_LAYOUT = '_apg_layout';
const APG_OPTION = 'apg_settings';
const APG_PAGE = 60;
const APG_SIZES_GRID = '(max-width: 40rem) 50vw, 12rem';
const APG_SIZES_JUSTIFIED = '(max-width: 40rem) 100vw, 24rem';
const APG_SIZES_STAGE = '(max-width: 40rem) 100vw, 40rem';

define('APG_DIR', __DIR__);
define('APG_FILE', __FILE__);

require_once APG_DIR . '/includes/class-ap-gallery-kit.php';
require_once APG_DIR . '/includes/helpers.php';
require_once APG_DIR . '/includes/post-type.php';
require_once APG_DIR . '/includes/rewrites.php';
require_once APG_DIR . '/includes/render.php';
require_once APG_DIR . '/includes/shortcodes.php';
require_once APG_DIR . '/includes/admin.php';

apg_register_post_type();

if (function_exists('ap_register_activation_hook')) {
    ap_register_activation_hook(__FILE__, 'apg_activate');
    ap_register_deactivation_hook(__FILE__, 'apg_deactivate');
}

if (function_exists('ap_add_action')) {
    ap_add_action('ap_plugins_loaded', 'apg_register_post_type');
    ap_add_action('ap_enqueue_scripts', 'apg_enqueue_public_assets');
}

if (function_exists('ap_add_filter')) {
    ap_add_filter('ap_template_include', 'apg_filter_template_include', 8, 2);
    ap_add_filter('ap_template_hierarchy', 'apg_filter_template_hierarchy', 8, 2);
    ap_add_filter('ap_format_content', 'apg_filter_format_content', 20, 5);
    ap_add_filter('ap_allowed_html', 'apg_filter_allowed_html', 10, 1);
    ap_add_filter('ap_the_content', ['AP_Gallery_Kit', 'unautop'], 99);
}

$apgPluginFile = function_exists('ap_plugin_basename')
    ? ap_plugin_basename(__FILE__)
    : 'ap-gallery/ap-gallery.php';
if ($apgPluginFile === '') {
    $apgPluginFile = 'ap-gallery/ap-gallery.php';
}

if (function_exists('ap_register_admin_page')) {
    $cap = 'upload_files';
    if (function_exists('ap_current_user_can') && !ap_current_user_can('upload_files')
        && function_exists('ap_get_current_user_id') && ap_get_current_user_id() > 0
        && !apg_cap_exists('upload_files')
    ) {
        $cap = 'manage_options';
    }
    ap_register_admin_page([
        'id' => 'ap-gallery',
        'parent' => 'plugins',
        'title' => 'Galleries',
        'menu' => 'Galleries',
        'capability' => $cap,
        'callback' => 'apg_render_admin',
        'plugin' => $apgPluginFile,
        'position' => 40,
    ]);
}

function apg_activate(): void
{
    apg_register_post_type();
    apg_ensure_settings();
    if (function_exists('ap_flush_rewrite_rules')) {
        ap_flush_rewrite_rules();
    }
}

function apg_deactivate(): void
{
    if (function_exists('ap_flush_rewrite_rules')) {
        ap_flush_rewrite_rules();
    }
}
