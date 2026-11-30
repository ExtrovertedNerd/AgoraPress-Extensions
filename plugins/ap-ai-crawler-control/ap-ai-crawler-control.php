<?php

/**
 * Plugin Name: AI Crawler Control
 * Plugin URI:  https://agorapress.extrovertednerd.com/
 * Description: One-click robots.txt rules to block or allow known AI training crawlers (GPTBot, CCBot, Google-Extended, ClaudeBot and others).
 * Version:     0.1.0
 * Author:      ExtrovertedNerd
 * Author URI:  https://extrovertednerd.com/
 * License:     GPL-2.0-or-later
 * License URI: https://www.gnu.org/licenses/gpl-2.0.html
 * Text Domain: ap-ai-crawler-control
 * Requires PHP: 8.2
 * Requires at least: 0.4.0-beta
 *
 * @package AP_Ai_Crawler_Control
 */

declare(strict_types=1);

if (!defined('AP_ABSPATH')) {
    exit;
}

const AP_AI_CRAWLER_CONTROL_VERSION = '0.1.0';

if (!defined('AP_AI_CRAWLER_CONTROL_FILE')) {
    define('AP_AI_CRAWLER_CONTROL_FILE', __FILE__);
}
if (!defined('AP_AI_CRAWLER_CONTROL_DIR')) {
    define('AP_AI_CRAWLER_CONTROL_DIR', __DIR__);
}

$apExtInit = AP_AI_CRAWLER_CONTROL_DIR . '/includes/plugin-init.php';
if (is_file($apExtInit)) {
    require_once $apExtInit;
}
