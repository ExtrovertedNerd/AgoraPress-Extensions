<?php

class AP_Recipe_Card_Schema {
    public static function duration(int $minutes): string {
        if ($minutes <= 0) {
            return 'PT0M';
        }
        $hours = intdiv($minutes, 60);
        $mins = $minutes % 60;
        $str = 'PT';
        if ($hours > 0) {
            $str .= $hours . 'H';
        }
        if ($mins > 0) {
            $str .= $mins . 'M';
        }
        return $str;
    }

    public static function data(array $recipe, string $image = ''): array {
        $ingredients = array_filter(array_map('trim', explode("\n", $recipe['ingredients'] ?? '')));
        $steps = array_filter(array_map('trim', explode("\n", $recipe['steps'] ?? '')));
        
        $instructions = [];
        foreach ($steps as $step) {
            $instructions[] = ['@type' => 'HowToStep', 'text' => $step];
        }
        
        $prep = (int) ($recipe['prep_minutes'] ?? 0);
        $cook = (int) ($recipe['cook_minutes'] ?? 0);
        $total = $prep + $cook;
        
        $data = [
            '@context' => 'https://schema.org',
            '@type' => 'Recipe',
            'name' => $recipe['title'] ?? '',
            'recipeYield' => ($recipe['servings'] ?? 1) . ' servings',
            'recipeIngredient' => array_values($ingredients),
            'recipeInstructions' => $instructions,
            'prepTime' => self::duration($prep),
            'cookTime' => self::duration($cook),
            'totalTime' => self::duration($total),
        ];
        $notes = trim((string) ($recipe['notes'] ?? ''));
        if ($notes !== '') { $data['description'] = $notes; }
        $date = substr((string) ($recipe['created_at'] ?? ''), 0, 10);
        if ($date !== '') { $data['datePublished'] = $date; }
        $site = function_exists('ap_get_option') ? trim((string) ap_get_option('blogname', '')) : '';
        if ($site !== '') { $data['author'] = ['@type' => 'Organization', 'name' => $site]; }
        if (str_starts_with($image, 'https://') && !preg_match('/\s/', $image)) { $data['image'] = $image; }
        return $data;
    }
}
