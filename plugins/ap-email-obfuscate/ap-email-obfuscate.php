<?php

/**
 * Plugin Name: Email Obfuscator
 * Plugin URI:  https://agorapress.extrovertednerd.com/
 * Description: Protects email addresses in post content from harvesters by encoding them as HTML entities and rewriting mailto links.
 * Version:     0.1.0
 * Author:      ExtrovertedNerd
 * Author URI:  https://extrovertednerd.com/
 * License:     GPL-2.0-or-later
 * License URI: https://www.gnu.org/licenses/gpl-2.0.html
 * Text Domain: ap-email-obfuscate
 * Requires PHP: 8.2
 * Requires at least: 0.4.0-beta
 *
 * @package AP_Email_Obfuscate
 */

declare(strict_types=1);

if (!defined('AP_ABSPATH')) {
    exit;
}

const AP_EMAIL_OBFUSCATE_VERSION = '0.1.0';

if (!defined('AP_EMAIL_OBFUSCATE_FILE')) {
    define('AP_EMAIL_OBFUSCATE_FILE', __FILE__);
}
if (!defined('AP_EMAIL_OBFUSCATE_DIR')) {
    define('AP_EMAIL_OBFUSCATE_DIR', __DIR__);
}

$apExtInit = AP_EMAIL_OBFUSCATE_DIR . '/includes/plugin-init.php';
if (is_file($apExtInit)) {
    require_once $apExtInit;
}
