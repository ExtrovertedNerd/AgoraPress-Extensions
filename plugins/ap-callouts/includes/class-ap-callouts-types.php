<?php
declare(strict_types=1);

class AP_Callouts_Types
{
    public static function all(): array
    {
        return ['info', 'tip', 'warning', 'danger'];
    }

    public static function label(string $type, AP_DB $db): string
    {
        $value = trim(AP_Callouts_Store::get('label_' . $type, $db));
        if ($value !== '') {
            return $value;
        }
        $defaults = ['info' => 'Note', 'tip' => 'Tip', 'warning' => 'Warning', 'danger' => 'Danger'];
        return $defaults[$type] ?? ucfirst($type);
    }

    public static function validLabel(string $v): bool
    {
        return mb_strlen(trim($v), 'UTF-8') <= 40;
    }

    public static function normalize(string $t): string
    {
        $lower = strtolower($t);
        if (in_array($lower, self::all(), true)) {
            return $lower;
        }
        return 'info';
    }
}
