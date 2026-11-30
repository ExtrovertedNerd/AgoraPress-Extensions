<?php

/**
 * Plugin Name: Key Takeaways
 * Plugin URI:  https://agorapress.extrovertednerd.com/
 * Description: Per-post TL;DR / key takeaways box stored per post id, shown at the top of the post.
 * Version:     0.1.0
 * Author:      ExtrovertedNerd
 * Author URI:  https://extrovertednerd.com/
 * License:     GPL-2.0-or-later
 * License URI: https://www.gnu.org/licenses/gpl-2.0.html
 * Text Domain: ap-post-summary
 * Requires PHP: 8.2
 * Requires at least: 0.4.0-beta
 *
 * @package AP_Post_Summary
 */

declare(strict_types=1);

if (!defined('AP_ABSPATH')) {
    exit;
}

const AP_POST_SUMMARY_VERSION = '0.1.0';

if (!defined('AP_POST_SUMMARY_FILE')) {
    define('AP_POST_SUMMARY_FILE', __FILE__);
}
if (!defined('AP_POST_SUMMARY_DIR')) {
    define('AP_POST_SUMMARY_DIR', __DIR__);
}

$apExtInit = AP_POST_SUMMARY_DIR . '/includes/plugin-init.php';
if (is_file($apExtInit)) {
    require_once $apExtInit;
}
