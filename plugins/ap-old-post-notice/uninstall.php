<?php

declare(strict_types=1);

// Runs only from the core plugin uninstaller, which defines AP_UNINSTALL_PLUGIN.
if (!defined('AP_UNINSTALL_PLUGIN')) {
    exit;
}

require_once __DIR__ . '/includes/plugin-init.php';

if (function_exists('ap_db') && class_exists('AP_Old_Post_Notice_Uninstall')) {
    AP_Old_Post_Notice_Uninstall::run(ap_db());
}
