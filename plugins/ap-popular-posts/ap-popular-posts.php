<?php

/**
 * Plugin Name: Popular Posts
 * Plugin URI:  https://agorapress.extrovertednerd.com/
 * Description: Popular posts list by recent views ([popular_posts days="7" limit="5"]) using a daily view counter table.
 * Version:     0.1.0
 * Author:      ExtrovertedNerd
 * Author URI:  https://extrovertednerd.com/
 * License:     GPL-2.0-or-later
 * License URI: https://www.gnu.org/licenses/gpl-2.0.html
 * Text Domain: ap-popular-posts
 * Requires PHP: 8.2
 * Requires at least: 0.4.0-beta
 *
 * @package AP_Popular_Posts
 */

declare(strict_types=1);

if (!defined('AP_ABSPATH')) {
    exit;
}

const AP_POPULAR_POSTS_VERSION = '0.1.0';

if (!defined('AP_POPULAR_POSTS_FILE')) {
    define('AP_POPULAR_POSTS_FILE', __FILE__);
}
if (!defined('AP_POPULAR_POSTS_DIR')) {
    define('AP_POPULAR_POSTS_DIR', __DIR__);
}

$apExtInit = AP_POPULAR_POSTS_DIR . '/includes/plugin-init.php';
if (is_file($apExtInit)) {
    require_once $apExtInit;
}
