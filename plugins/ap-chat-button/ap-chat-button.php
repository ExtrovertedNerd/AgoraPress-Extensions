<?php

/**
 * Plugin Name: Chat Button
 * Plugin URI:  https://agorapress.extrovertednerd.com/
 * Description: Floating contact button linking to WhatsApp, Telegram, Signal, Messenger, SMS or email, with position and page rules.
 * Version:     0.1.0
 * Author:      ExtrovertedNerd
 * Author URI:  https://extrovertednerd.com/
 * License:     GPL-2.0-or-later
 * License URI: https://www.gnu.org/licenses/gpl-2.0.html
 * Text Domain: ap-chat-button
 * Requires PHP: 8.2
 * Requires at least: 0.4.0-beta
 *
 * @package AP_Chat_Button
 */

declare(strict_types=1);

if (!defined('AP_ABSPATH')) {
    exit;
}

const AP_CHAT_BUTTON_VERSION = '0.1.0';

if (!defined('AP_CHAT_BUTTON_FILE')) {
    define('AP_CHAT_BUTTON_FILE', __FILE__);
}
if (!defined('AP_CHAT_BUTTON_DIR')) {
    define('AP_CHAT_BUTTON_DIR', __DIR__);
}

$apExtInit = AP_CHAT_BUTTON_DIR . '/includes/plugin-init.php';
if (is_file($apExtInit)) {
    require_once $apExtInit;
}
