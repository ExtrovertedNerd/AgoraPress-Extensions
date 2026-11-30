<?php

/**
 * Plugin Name: Site Verification
 * Plugin URI:  https://agorapress.extrovertednerd.com/
 * Description: Adds search engine and social site-verification meta tags (Google, Bing, Yandex, Pinterest, Facebook domain) to <head>.
 * Version:     0.1.0
 * Author:      ExtrovertedNerd
 * Author URI:  https://extrovertednerd.com/
 * License:     GPL-2.0-or-later
 * License URI: https://www.gnu.org/licenses/gpl-2.0.html
 * Text Domain: ap-verification-meta
 * Requires PHP: 8.2
 * Requires at least: 0.4.0-beta
 *
 * @package AP_Verification_Meta
 */

declare(strict_types=1);

if (!defined('AP_ABSPATH')) {
    exit;
}

const AP_VERIFICATION_META_VERSION = '0.1.0';

if (!defined('AP_VERIFICATION_META_FILE')) {
    define('AP_VERIFICATION_META_FILE', __FILE__);
}
if (!defined('AP_VERIFICATION_META_DIR')) {
    define('AP_VERIFICATION_META_DIR', __DIR__);
}

$apExtInit = AP_VERIFICATION_META_DIR . '/includes/plugin-init.php';
if (is_file($apExtInit)) {
    require_once $apExtInit;
}
