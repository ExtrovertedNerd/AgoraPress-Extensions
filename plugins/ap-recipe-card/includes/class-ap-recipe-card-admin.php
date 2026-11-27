<?php

class AP_Recipe_Card_Admin {
    private static function esc($s) {
        return function_exists('ap_esc_html') ? ap_esc_html($s) : htmlspecialchars((string) $s, ENT_QUOTES, 'UTF-8');
    }

    public static function render(AP_DB $db, array $errors = []): void {
        foreach ($errors as $err) {
            echo '<p class="ap-recipe-card-error">' . self::esc($err) . '</p>';
        }

        $editId = (int) (AP_Recipe_Card_Kit::verifiedGet('ap-recipe-card-edit', 'recipe_edit') ?? 0);
        $row = $editId > 0 ? AP_Recipe_Card_Store::get($editId, $db) : null;

        echo '<h1>Recipe Card</h1>';
        echo '<form method="post">';
        echo '<input type="hidden" name="ap_action" value="recipe_card_save">';

        echo '<label for="ap_id">ID</label><input type="number" id="ap_id" name="id" value="' . self::esc(AP_Recipe_Card_Kit::old('id', (string) ($row['id'] ?? '0'))) . '"><br>';
        echo '<label for="ap_title">Title</label><input type="text" id="ap_title" name="title" value="' . self::esc(AP_Recipe_Card_Kit::old('title', (string) ($row['title'] ?? ''))) . '"><br>';
        echo '<label for="ap_servings">Servings</label><input type="number" id="ap_servings" name="servings" value="' . self::esc(AP_Recipe_Card_Kit::old('servings', (string) ($row['servings'] ?? '1'))) . '"><br>';
        echo '<label for="ap_prep">Prep Minutes</label><input type="number" id="ap_prep" name="prep_minutes" value="' . self::esc(AP_Recipe_Card_Kit::old('prep_minutes', (string) ($row['prep_minutes'] ?? '0'))) . '"><br>';
        echo '<label for="ap_cook">Cook Minutes</label><input type="number" id="ap_cook" name="cook_minutes" value="' . self::esc(AP_Recipe_Card_Kit::old('cook_minutes', (string) ($row['cook_minutes'] ?? '0'))) . '"><br>';
        echo '<label for="ap_ingredients">Ingredients</label><textarea id="ap_ingredients" name="ingredients">' . self::esc(AP_Recipe_Card_Kit::old('ingredients', (string) ($row['ingredients'] ?? ''))) . '</textarea><br>';
        echo '<label for="ap_steps">Steps</label><textarea id="ap_steps" name="steps">' . self::esc(AP_Recipe_Card_Kit::old('steps', (string) ($row['steps'] ?? ''))) . '</textarea><br>';
        echo '<label for="ap_notes">Notes</label><textarea id="ap_notes" name="notes">' . self::esc(AP_Recipe_Card_Kit::old('notes', (string) ($row['notes'] ?? ''))) . '</textarea><br>';

        echo '<button type="submit">Save Recipe</button>';
        echo '</form>';

        $recipes = AP_Recipe_Card_Store::all($db);
        echo '<h2>Recipes</h2>';
        if (empty($recipes)) {
            echo '<p>No recipes yet.</p>';
        } else {
            foreach ($recipes as $r) {
                $editUrl = AP_Recipe_Card_Kit::actionUrl('ap-recipe-card', 'ap-recipe-card-edit', ['recipe_edit' => (int) $r['id']]);
                echo '<p>ID: ' . self::esc($r['id']) . ', Title: ' . self::esc($r['title']) . ', Shortcode: [recipe id=' . self::esc($r['id']) . '] ';
                echo '<a href="' . self::esc($editUrl) . '">Edit</a></p>';
                echo '<form method="post"><input type="hidden" name="recipe_delete" value="' . (int) $r['id'] . '"><button type="submit">Delete</button></form>';
            }
        }
    }

    public static function handle(array $post, AP_DB $db, bool $nonceOk): array {
        if (!$nonceOk) {
            return ['ok' => false, 'errors' => ['Security check failed.']];
        }

        $deleteId = (int) ($post['recipe_delete'] ?? 0);
        if ($deleteId > 0) {
            return AP_Recipe_Card_Store::delete($deleteId, $db)
                ? ['ok' => true, 'errors' => []]
                : ['ok' => false, 'errors' => ['Failed to delete recipe.']];
        }

        $errors = [];
        $title = trim($post['title'] ?? '');
        if ($title === '') {
            $errors[] = 'Title is required.';
        } elseif (mb_strlen($title, 'UTF-8') > 200) {
            $errors[] = 'Title must be 200 characters or less.';
        }

        $servings = (int)($post['servings'] ?? 0);
        if ($servings < 1 || $servings > 100) {
            $errors[] = 'Servings must be between 1 and 100.';
        }

        $prep = (int)($post['prep_minutes'] ?? 0);
        if ($prep < 0 || $prep > 10000) {
            $errors[] = 'Prep minutes must be between 0 and 10000.';
        }

        $cook = (int)($post['cook_minutes'] ?? 0);
        if ($cook < 0 || $cook > 10000) {
            $errors[] = 'Cook minutes must be between 0 and 10000.';
        }

        $ingredients = trim($post['ingredients'] ?? '');
        if ($ingredients === '') {
            $errors[] = 'Ingredients are required.';
        }

        $steps = trim($post['steps'] ?? '');
        if ($steps === '') {
            $errors[] = 'Steps are required.';
        }

        if (!empty($errors)) {
            return ['ok' => false, 'errors' => $errors];
        }

        $data = [
            'title' => $title,
            'servings' => $servings,
            'prep_minutes' => $prep,
            'cook_minutes' => $cook,
            'ingredients' => $ingredients,
            'steps' => $steps,
            'notes' => trim($post['notes'] ?? ''),
        ];

        $id = (int)($post['id'] ?? 0);
        if ($id > 0) {
            $success = AP_Recipe_Card_Store::update($id, $data, $db);
        } else {
            $success = AP_Recipe_Card_Store::create($data, $db) !== false;
        }

        if ($success) {
            return ['ok' => true, 'errors' => []];
        }

        return ['ok' => false, 'errors' => ['Failed to save recipe.']];
    }

    public static function page(): void {
        AP_Recipe_Card_Kit::adminPage('ap-recipe-card-save', [self::class, 'render'], [self::class, 'handle']);
    }
}
