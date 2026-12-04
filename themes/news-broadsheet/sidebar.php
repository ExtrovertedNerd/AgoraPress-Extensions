<?php

/**
 * Sidebar with the newsletter slot, then any extra widgets.
 *
 * Hidden on the Full Width page template.
 *
 * @package News_Broadsheet
 */

declare(strict_types=1);

if (function_exists('news_broadsheet_is_full_width') && news_broadsheet_is_full_width()) {
    return;
}

?>
<aside class="widget-area sheet-sidebar" id="secondary" aria-label="Sidebar">
<?php
if (function_exists('news_broadsheet_the_newsletter')) {
    news_broadsheet_the_newsletter();
}
if (function_exists('ap_is_active_sidebar') && ap_is_active_sidebar('sidebar-1')) {
    if (function_exists('ap_dynamic_sidebar')) {
        ap_dynamic_sidebar('sidebar-1');
    } elseif (class_exists('AP_Widgets', false)) {
        AP_Widgets::dynamicSidebar('sidebar-1');
    }
}
?>
</aside>
