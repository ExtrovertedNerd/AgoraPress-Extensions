<?php

/**
 * Plugin Name: Old Post Notice
 * Plugin URI:  https://agorapress.extrovertednerd.com/
 * Description: Shows a configurable notice on posts older than N days ("This article is over 2 years old").
 * Version:     0.1.0
 * Author:      ExtrovertedNerd
 * Author URI:  https://extrovertednerd.com/
 * License:     GPL-2.0-or-later
 * License URI: https://www.gnu.org/licenses/gpl-2.0.html
 * Text Domain: ap-old-post-notice
 * Requires PHP: 8.2
 * Requires at least: 0.4.0-beta
 *
 * @package AP_Old_Post_Notice
 */

declare(strict_types=1);

if (!defined('AP_ABSPATH')) {
    exit;
}

const AP_OLD_POST_NOTICE_VERSION = '0.1.0';

if (!defined('AP_OLD_POST_NOTICE_FILE')) {
    define('AP_OLD_POST_NOTICE_FILE', __FILE__);
}
if (!defined('AP_OLD_POST_NOTICE_DIR')) {
    define('AP_OLD_POST_NOTICE_DIR', __DIR__);
}

$apExtInit = AP_OLD_POST_NOTICE_DIR . '/includes/plugin-init.php';
if (is_file($apExtInit)) {
    require_once $apExtInit;
}
