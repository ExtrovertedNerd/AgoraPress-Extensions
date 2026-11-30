<?php

/**
 * Plugin Name: Ads.txt Manager
 * Plugin URI:  https://agorapress.extrovertednerd.com/
 * Description: Edit and serve /ads.txt and /app-ads.txt with line validation.
 * Version:     0.1.0
 * Author:      ExtrovertedNerd
 * Author URI:  https://extrovertednerd.com/
 * License:     GPL-2.0-or-later
 * License URI: https://www.gnu.org/licenses/gpl-2.0.html
 * Text Domain: ap-ads-txt
 * Requires PHP: 8.2
 * Requires at least: 0.4.0-beta
 *
 * @package AP_Ads_Txt
 */

declare(strict_types=1);

if (!defined('AP_ABSPATH')) {
    exit;
}

const AP_ADS_TXT_VERSION = '0.1.0';

if (!defined('AP_ADS_TXT_FILE')) {
    define('AP_ADS_TXT_FILE', __FILE__);
}
if (!defined('AP_ADS_TXT_DIR')) {
    define('AP_ADS_TXT_DIR', __DIR__);
}

$apExtInit = AP_ADS_TXT_DIR . '/includes/plugin-init.php';
if (is_file($apExtInit)) {
    require_once $apExtInit;
}
