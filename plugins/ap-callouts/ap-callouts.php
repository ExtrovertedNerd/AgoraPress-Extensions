<?php

/**
 * Plugin Name: Callout Boxes
 * Plugin URI:  https://agorapress.extrovertednerd.com/
 * Description: [callout type="info|tip|warning|danger" title="..."] shortcode for note/tip/warning boxes with configurable labels.
 * Version:     0.1.0
 * Author:      ExtrovertedNerd
 * Author URI:  https://extrovertednerd.com/
 * License:     GPL-2.0-or-later
 * License URI: https://www.gnu.org/licenses/gpl-2.0.html
 * Text Domain: ap-callouts
 * Requires PHP: 8.2
 * Requires at least: 0.4.0-beta
 *
 * @package AP_Callouts
 */

declare(strict_types=1);

if (!defined('AP_ABSPATH')) {
    exit;
}

const AP_CALLOUTS_VERSION = '0.1.0';

if (!defined('AP_CALLOUTS_FILE')) {
    define('AP_CALLOUTS_FILE', __FILE__);
}
if (!defined('AP_CALLOUTS_DIR')) {
    define('AP_CALLOUTS_DIR', __DIR__);
}

$apExtInit = AP_CALLOUTS_DIR . '/includes/plugin-init.php';
if (is_file($apExtInit)) {
    require_once $apExtInit;
}
