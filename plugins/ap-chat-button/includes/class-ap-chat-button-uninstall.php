<?php
declare(strict_types=1);

class AP_Chat_Button_Uninstall {
    public static function run(AP_DB $db): bool {
        return AP_Chat_Button_Kit::uninstall($db, ['chat_button_settings'], 'chat_button_', ['chat_button_kit_schema']);
    }
}
