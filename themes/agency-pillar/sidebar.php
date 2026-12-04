<?php

/**
 * Primary sidebar. Renders nothing when the area has no widgets.
 *
 * @package Agency_Pillar
 */

declare(strict_types=1);

if (!function_exists('ap_is_active_sidebar') || !ap_is_active_sidebar('sidebar-1')) {
    return;
}

?>
<aside class="widget-area widget-area--sidebar" id="secondary" aria-label="Sidebar">
<?php
if (function_exists('ap_dynamic_sidebar')) {
    ap_dynamic_sidebar('sidebar-1');
} elseif (class_exists('AP_Widgets', false)) {
    AP_Widgets::dynamicSidebar('sidebar-1');
}
?>
</aside>
