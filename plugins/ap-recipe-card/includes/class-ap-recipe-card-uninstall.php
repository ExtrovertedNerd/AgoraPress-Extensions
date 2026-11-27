<?php
declare(strict_types=1);

class AP_Recipe_Card_Uninstall {
    public static function run(AP_DB $db): bool {
        return AP_Recipe_Card_Kit::uninstall($db, ['recipe_card_recipes'], 'recipe_card_', ['recipe_card_kit_schema']);
    }
}
