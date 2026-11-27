<?php

/**
 * Plugin Name: Buttons
 * Plugin URI:  https://agorapress.extrovertednerd.com/
 * Description: [button url="..." style="primary|secondary|outline" size="sm|md|lg" new_tab="1"] shortcode with safe URLs and rel handling.
 * Version:     0.1.0
 * Author:      ExtrovertedNerd
 * Author URI:  https://extrovertednerd.com/
 * License:     GPL-2.0-or-later
 * License URI: https://www.gnu.org/licenses/gpl-2.0.html
 * Text Domain: ap-buttons
 * Requires PHP: 8.2
 * Requires at least: 0.4.0-beta
 *
 * @package AP_Buttons
 */

declare(strict_types=1);

if (!defined('AP_ABSPATH')) {
    exit;
}

const AP_BUTTONS_VERSION = '0.1.0';

if (!defined('AP_BUTTONS_FILE')) {
    define('AP_BUTTONS_FILE', __FILE__);
}
if (!defined('AP_BUTTONS_DIR')) {
    define('AP_BUTTONS_DIR', __DIR__);
}

$apExtInit = AP_BUTTONS_DIR . '/includes/plugin-init.php';
if (is_file($apExtInit)) {
    require_once $apExtInit;
}
