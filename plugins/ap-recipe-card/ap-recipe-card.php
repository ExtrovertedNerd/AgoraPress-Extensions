<?php

/**
 * Plugin Name: Recipe Card
 * Plugin URI:  https://agorapress.extrovertednerd.com/
 * Description: Recipe cards with ingredients, steps, times and servings, rendered by [recipe id=N] with Recipe JSON-LD.
 * Version:     0.1.0
 * Author:      ExtrovertedNerd
 * Author URI:  https://extrovertednerd.com/
 * License:     GPL-2.0-or-later
 * License URI: https://www.gnu.org/licenses/gpl-2.0.html
 * Text Domain: ap-recipe-card
 * Requires PHP: 8.2
 * Requires at least: 0.4.0-beta
 *
 * @package AP_Recipe_Card
 */

declare(strict_types=1);

if (!defined('AP_ABSPATH')) {
    exit;
}

const AP_RECIPE_CARD_VERSION = '0.1.0';

if (!defined('AP_RECIPE_CARD_FILE')) {
    define('AP_RECIPE_CARD_FILE', __FILE__);
}
if (!defined('AP_RECIPE_CARD_DIR')) {
    define('AP_RECIPE_CARD_DIR', __DIR__);
}

$apExtInit = AP_RECIPE_CARD_DIR . '/includes/plugin-init.php';
if (is_file($apExtInit)) {
    require_once $apExtInit;
}
