<?php

/**
 * Plugin Name: Welcome Email
 * Plugin URI:  https://agorapress.extrovertednerd.com/
 * Description: Customizable welcome email sent to new users, with placeholders and a send-test button.
 * Version:     0.1.0
 * Author:      ExtrovertedNerd
 * Author URI:  https://extrovertednerd.com/
 * License:     GPL-2.0-or-later
 * License URI: https://www.gnu.org/licenses/gpl-2.0.html
 * Text Domain: ap-welcome-email
 * Requires PHP: 8.2
 * Requires at least: 0.4.0-beta
 *
 * @package AP_Welcome_Email
 */

declare(strict_types=1);

if (!defined('AP_ABSPATH')) {
    exit;
}

const AP_WELCOME_EMAIL_VERSION = '0.1.0';

if (!defined('AP_WELCOME_EMAIL_FILE')) {
    define('AP_WELCOME_EMAIL_FILE', __FILE__);
}
if (!defined('AP_WELCOME_EMAIL_DIR')) {
    define('AP_WELCOME_EMAIL_DIR', __DIR__);
}

$apExtInit = AP_WELCOME_EMAIL_DIR . '/includes/plugin-init.php';
if (is_file($apExtInit)) {
    require_once $apExtInit;
}
