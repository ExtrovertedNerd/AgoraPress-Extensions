<?php

/**
 * Plugin Name: LLMs.txt
 * Plugin URI:  https://agorapress.extrovertednerd.com/
 * Description: Generates /llms.txt (site summary plus a curated list of key pages for AI assistants), with opt-out.
 * Version:     0.1.0
 * Author:      ExtrovertedNerd
 * Author URI:  https://extrovertednerd.com/
 * License:     GPL-2.0-or-later
 * License URI: https://www.gnu.org/licenses/gpl-2.0.html
 * Text Domain: ap-llms-txt
 * Requires PHP: 8.2
 * Requires at least: 0.4.0-beta
 *
 * @package AP_Llms_Txt
 */

declare(strict_types=1);

if (!defined('AP_ABSPATH')) {
    exit;
}

const AP_LLMS_TXT_VERSION = '0.1.0';

if (!defined('AP_LLMS_TXT_FILE')) {
    define('AP_LLMS_TXT_FILE', __FILE__);
}
if (!defined('AP_LLMS_TXT_DIR')) {
    define('AP_LLMS_TXT_DIR', __DIR__);
}

$apExtInit = AP_LLMS_TXT_DIR . '/includes/plugin-init.php';
if (is_file($apExtInit)) {
    require_once $apExtInit;
}
