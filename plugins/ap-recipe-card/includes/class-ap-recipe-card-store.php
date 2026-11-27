<?php

class AP_Recipe_Card_Store {
    public static function install($db): bool {
        $table = $db->table('recipe_card_recipes');
        $sql = "CREATE TABLE IF NOT EXISTS {$table} (
            id INTEGER PRIMARY KEY AUTOINCREMENT,
            title TEXT NOT NULL,
            servings INTEGER NOT NULL DEFAULT 1,
            prep_minutes INTEGER NOT NULL DEFAULT 0,
            cook_minutes INTEGER NOT NULL DEFAULT 0,
            ingredients TEXT NOT NULL,
            steps TEXT NOT NULL,
            notes TEXT NOT NULL DEFAULT '',
            created_at TEXT NOT NULL
        )";
        return AP_Recipe_Card_Kit::schema($db, $sql);
    }

    private static function validate(array $data): bool {
        $title = trim($data['title'] ?? '');
        if ($title === '' || mb_strlen($title, 'UTF-8') > 200) {
            return false;
        }
        $servings = (int)($data['servings'] ?? 1);
        if ($servings < 1 || $servings > 100) {
            return false;
        }
        $prep = (int)($data['prep_minutes'] ?? 0);
        $cook = (int)($data['cook_minutes'] ?? 0);
        if ($prep < 0 || $prep > 10000 || $cook < 0 || $cook > 10000) {
            return false;
        }
        if (trim($data['ingredients'] ?? '') === '') {
            return false;
        }
        if (trim($data['steps'] ?? '') === '') {
            return false;
        }
        return true;
    }

    public static function create(array $data, $db): int|false {
        if (!self::validate($data)) {
            return false;
        }
        $data['created_at'] = date('Y-m-d H:i:s');
        $id = $db->insert('recipe_card_recipes', $data);
        if ($id === false) {
            return false;
        }
        return (int) $id;
    }

    public static function get(int $id, $db): ?array {
        $table = $db->table('recipe_card_recipes');
        $sql = "SELECT * FROM {$table} WHERE id = " . (int) $id;
        $stmt = $db->query($sql);
        if ($stmt === false) {
            return null;
        }
        $row = $stmt->fetch();
        if ($row === false) {
            return null;
        }
        return get_object_vars($row);
    }

    public static function update(int $id, array $partial, $db): bool {
        $existing = self::get($id, $db);
        if ($existing === null) {
            return false;
        }
        $merged = array_merge($existing, $partial);
        if (!self::validate($merged)) {
            return false;
        }
        return $db->update('recipe_card_recipes', $partial, ['id' => $id]) !== false;
    }

    public static function all($db): array {
        $table = $db->table('recipe_card_recipes');
        $sql = "SELECT * FROM {$table} ORDER BY id DESC";
        $stmt = $db->query($sql);
        if ($stmt === false) {
            return [];
        }
        $rows = [];
        while ($row = $stmt->fetch()) {
            $rows[] = get_object_vars($row);
        }
        return $rows;
    }

    public static function delete(int $id, $db): bool {
        return $db->delete('recipe_card_recipes', ['id' => $id]) !== false;
    }
}
