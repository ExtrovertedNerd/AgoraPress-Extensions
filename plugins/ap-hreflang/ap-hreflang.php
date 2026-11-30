<?php

/**
 * Plugin Name: Hreflang
 * Plugin URI:  https://agorapress.extrovertednerd.com/
 * Description: Link translations of the same content across languages and output <link rel="alternate" hreflang> tags.
 * Version:     0.1.0
 * Author:      ExtrovertedNerd
 * Author URI:  https://extrovertednerd.com/
 * License:     GPL-2.0-or-later
 * License URI: https://www.gnu.org/licenses/gpl-2.0.html
 * Text Domain: ap-hreflang
 * Requires PHP: 8.2
 * Requires at least: 0.4.0-beta
 *
 * @package AP_Hreflang
 */

declare(strict_types=1);

if (!defined('AP_ABSPATH')) {
    exit;
}

const AP_HREFLANG_VERSION = '0.1.0';

if (!defined('AP_HREFLANG_FILE')) {
    define('AP_HREFLANG_FILE', __FILE__);
}
if (!defined('AP_HREFLANG_DIR')) {
    define('AP_HREFLANG_DIR', __DIR__);
}

$apExtInit = AP_HREFLANG_DIR . '/includes/plugin-init.php';
if (is_file($apExtInit)) {
    require_once $apExtInit;
}
