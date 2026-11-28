<?php

declare(strict_types=1);

// Runs only from the core plugin uninstaller, which defines AP_UNINSTALL_PLUGIN.
if (!defined('AP_UNINSTALL_PLUGIN')) {
    exit;
}

require_once __DIR__ . '/includes/class-ap-gallery-kit.php';

if (function_exists('ap_db')) {
    // Drop the settings option only. Leave album posts and media library files.
    AP_Gallery_Kit::uninstall(ap_db(), [], '', ['apg_settings']);
}
