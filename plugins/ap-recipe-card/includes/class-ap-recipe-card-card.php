<?php

class AP_Recipe_Card_Card {
    private static function esc($s) {
        return function_exists('ap_esc_html') ? ap_esc_html($s) : htmlspecialchars((string) $s, ENT_QUOTES, 'UTF-8');
    }

    public static function render(int $id, AP_DB $db, string $image = ''): string {
        $recipe = AP_Recipe_Card_Store::get($id, $db);
        if ($recipe === null) {
            return '';
        }

        $ingredients = array_filter(array_map('trim', explode("\n", $recipe['ingredients'] ?? '')));
        $steps = array_filter(array_map('trim', explode("\n", $recipe['steps'] ?? '')));

        $out = '<div class="ap-recipe-card">';
        $out .= '<h2>' . self::esc($recipe['title']) . '</h2>';
        $out .= '<p class="ap-recipe-card-meta">';
        $out .= 'Prep: ' . (int) ($recipe['prep_minutes'] ?? 0) . ' min, ';
        $out .= 'Cook: ' . (int) ($recipe['cook_minutes'] ?? 0) . ' min, ';
        $out .= 'Servings: ' . (int) ($recipe['servings'] ?? 1);
        $out .= '</p>';

        $out .= '<ul class="ap-recipe-card-ingredients">';
        foreach ($ingredients as $ing) {
            $out .= '<li>' . self::esc($ing) . '</li>';
        }
        $out .= '</ul>';

        $out .= '<ol class="ap-recipe-card-steps">';
        foreach ($steps as $step) {
            $out .= '<li>' . self::esc($step) . '</li>';
        }
        $out .= '</ol>';

        if (!empty($recipe['notes'])) {
            $out .= '<p class="ap-recipe-card-notes">' . self::esc($recipe['notes']) . '</p>';
        }

        $schema = AP_Recipe_Card_Schema::data($recipe, $image);
        $out .= '<script type="application/ld+json">' . json_encode($schema, JSON_HEX_TAG) . '</script>';
        $out .= '</div>';

        return AP_Recipe_Card_Kit::block($out);
    }

    public static function shortcode(array $atts, ?string $content = null): string {
        $atts = AP_Recipe_Card_Kit::atts($atts);
        $content = AP_Recipe_Card_Kit::content($content);
        $image = (string) ($atts['image'] ?? '');
        $id = (int) ($atts['id'] ?? 0);
        if (function_exists('ap_db')) {
            return self::render($id, ap_db(), $image);
        }
        return '';
    }
}
