<?php
declare(strict_types=1);

class AP_Callouts_Admin
{
    private static function esc(string $s): string
    {
        return function_exists('ap_esc_html') ? ap_esc_html($s) : htmlspecialchars($s, ENT_QUOTES, 'UTF-8');
    }

    private static function escAttr(string $s): string
    {
        return function_exists('ap_esc_attr') ? ap_esc_attr($s) : htmlspecialchars($s, ENT_QUOTES, 'UTF-8');
    }

    public static function render(AP_DB $db, array $errors = []): void
    {
        foreach ($errors as $err) {
            echo '<p class="ap-callouts-error">' . self::esc($err) . '</p>';
        }

        echo '<h1>Callout Settings</h1>';

        $info    = AP_Callouts_Store::get('label_info', $db, 'Note');
        $tip     = AP_Callouts_Store::get('label_tip', $db, 'Tip');
        $warning = AP_Callouts_Store::get('label_warning', $db, 'Warning');
        $danger  = AP_Callouts_Store::get('label_danger', $db, 'Danger');

        echo '<form method="post">';
        echo '<input type="hidden" name="ap_action" value="callouts_save">';

        echo '<p><label for="label_info">Info Label</label><br>';
        echo '<input type="text" id="label_info" name="label_info" value="' . self::escAttr($info) . '"></p>';

        echo '<p><label for="label_tip">Tip Label</label><br>';
        echo '<input type="text" id="label_tip" name="label_tip" value="' . self::escAttr($tip) . '"></p>';

        echo '<p><label for="label_warning">Warning Label</label><br>';
        echo '<input type="text" id="label_warning" name="label_warning" value="' . self::escAttr($warning) . '"></p>';

        echo '<p><label for="label_danger">Danger Label</label><br>';
        echo '<input type="text" id="label_danger" name="label_danger" value="' . self::escAttr($danger) . '"></p>';

        echo '<p><button type="submit">Save Changes</button></p>';
        echo '</form>';
    }

    public static function handle(array $post, AP_DB $db, bool $nonceOk): array
    {
        if (!$nonceOk) {
            return ['ok' => false, 'errors' => ['Security check failed.']];
        }

        $fields = ['label_info', 'label_tip', 'label_warning', 'label_danger'];
        $errors = [];

        foreach ($fields as $field) {
            $val = $post[$field] ?? '';
            if (!AP_Callouts_Types::validLabel((string) $val)) {
                $errors[] = "Invalid {$field}.";
            }
        }

        if (!empty($errors)) {
            return ['ok' => false, 'errors' => $errors];
        }

        foreach ($fields as $field) {
            AP_Callouts_Store::set($field, (string) ($post[$field] ?? ''), $db);
        }

        return ['ok' => true, 'errors' => []];
    }

    public static function page(): void
    {
        AP_Callouts_Kit::adminPage('ap-callouts-save', [self::class, 'render'], [self::class, 'handle']);
    }
}
