<?php

/**
 * Plugin Name: Article Schema
 * Plugin URI:  https://agorapress.extrovertednerd.com/
 * Description: Adds Article / BlogPosting JSON-LD (headline, dates, author, image, publisher) to single posts.
 * Version:     0.1.0
 * Author:      ExtrovertedNerd
 * Author URI:  https://extrovertednerd.com/
 * License:     GPL-2.0-or-later
 * License URI: https://www.gnu.org/licenses/gpl-2.0.html
 * Text Domain: ap-article-schema
 * Requires PHP: 8.2
 * Requires at least: 0.4.0-beta
 *
 * @package AP_Article_Schema
 */

declare(strict_types=1);

if (!defined('AP_ABSPATH')) {
    exit;
}

const AP_ARTICLE_SCHEMA_VERSION = '0.1.0';

if (!defined('AP_ARTICLE_SCHEMA_FILE')) {
    define('AP_ARTICLE_SCHEMA_FILE', __FILE__);
}
if (!defined('AP_ARTICLE_SCHEMA_DIR')) {
    define('AP_ARTICLE_SCHEMA_DIR', __DIR__);
}

$apExtInit = AP_ARTICLE_SCHEMA_DIR . '/includes/plugin-init.php';
if (is_file($apExtInit)) {
    require_once $apExtInit;
}
