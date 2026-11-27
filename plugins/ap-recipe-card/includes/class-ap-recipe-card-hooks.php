<?php

class AP_Recipe_Card_Hooks {
    public static function register(): bool {
        AP_Recipe_Card_Kit::style(dirname(__DIR__) . '/ap-recipe-card.php', 'ap-recipe-card', 'assets/css/ap-recipe-card.css', defined('AP_RECIPE_CARD_VERSION') ? (string) AP_RECIPE_CARD_VERSION : '0');
        if (function_exists('ap_add_shortcode')) {
            ap_add_shortcode('recipe', [AP_Recipe_Card_Card::class, 'shortcode']);
        }
        if (function_exists('ap_register_admin_page')) {
            ap_register_admin_page(self::adminPage());
        }
        return true;
    }

    public static function adminPage(): array {
        return [
            'id' => 'ap-recipe-card',
            'parent' => 'settings',
            'title' => 'Recipe Card',
            'menu' => 'Recipe Card',
            'capability' => 'manage_options',
            'callback' => [AP_Recipe_Card_Admin::class, 'page'],
            'plugin' => 'ap-recipe-card/ap-recipe-card.php'
        ];
    }
}
