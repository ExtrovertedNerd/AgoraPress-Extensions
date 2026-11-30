<?php

/**
 * Plugin Name: HTML Sitemap
 * Plugin URI:  https://agorapress.extrovertednerd.com/
 * Description: [html_sitemap] shortcode listing pages and recent posts grouped by type, with exclusions and limits.
 * Version:     0.1.0
 * Author:      ExtrovertedNerd
 * Author URI:  https://extrovertednerd.com/
 * License:     GPL-2.0-or-later
 * License URI: https://www.gnu.org/licenses/gpl-2.0.html
 * Text Domain: ap-html-sitemap
 * Requires PHP: 8.2
 * Requires at least: 0.4.0-beta
 *
 * @package AP_Html_Sitemap
 */

declare(strict_types=1);

if (!defined('AP_ABSPATH')) {
    exit;
}

const AP_HTML_SITEMAP_VERSION = '0.1.0';

if (!defined('AP_HTML_SITEMAP_FILE')) {
    define('AP_HTML_SITEMAP_FILE', __FILE__);
}
if (!defined('AP_HTML_SITEMAP_DIR')) {
    define('AP_HTML_SITEMAP_DIR', __DIR__);
}

$apExtInit = AP_HTML_SITEMAP_DIR . '/includes/plugin-init.php';
if (is_file($apExtInit)) {
    require_once $apExtInit;
}
