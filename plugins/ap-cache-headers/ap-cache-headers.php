<?php

/**
 * Plugin Name: Cache Headers
 * Plugin URI:  https://agorapress.extrovertednerd.com/
 * Description: Sets Cache-Control / Expires headers for pages by visitor type and path rules (no page cache, just headers).
 * Version:     0.1.0
 * Author:      ExtrovertedNerd
 * Author URI:  https://extrovertednerd.com/
 * License:     GPL-2.0-or-later
 * License URI: https://www.gnu.org/licenses/gpl-2.0.html
 * Text Domain: ap-cache-headers
 * Requires PHP: 8.2
 * Requires at least: 0.4.0-beta
 *
 * @package AP_Cache_Headers
 */

declare(strict_types=1);

if (!defined('AP_ABSPATH')) {
    exit;
}

const AP_CACHE_HEADERS_VERSION = '0.1.0';

if (!defined('AP_CACHE_HEADERS_FILE')) {
    define('AP_CACHE_HEADERS_FILE', __FILE__);
}
if (!defined('AP_CACHE_HEADERS_DIR')) {
    define('AP_CACHE_HEADERS_DIR', __DIR__);
}

$apExtInit = AP_CACHE_HEADERS_DIR . '/includes/plugin-init.php';
if (is_file($apExtInit)) {
    require_once $apExtInit;
}
