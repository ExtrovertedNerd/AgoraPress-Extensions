<?php
declare(strict_types=1);

class AP_Popular_Posts_Uninstall {
    public static function run(AP_DB $db): bool {
        return AP_Popular_Posts_Kit::uninstall($db, ['popular_posts_daily', 'popular_posts_settings', 'popular_posts_seen'], 'popular_posts_', ['popular_posts_kit_schema']);
    }
}
