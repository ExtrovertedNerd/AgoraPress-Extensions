<?php
declare(strict_types=1);

class AP_Llms_Txt_Admin {

    private static function esc($s): string {
        return function_exists('ap_esc_html') ? ap_esc_html($s) : htmlspecialchars((string) $s, ENT_QUOTES, 'UTF-8');
    }

    public static function render(AP_DB $db, array $errors = []): void {
        $title = AP_Llms_Txt_Store::getSetting('title', $db, '');
        $summary = AP_Llms_Txt_Store::getSetting('summary', $db, '');
        $enabled = AP_Llms_Txt_Store::getSetting('enabled', $db, '0');
        $links = AP_Llms_Txt_Store::links($db);

        echo '<h1>LLMs.txt Settings</h1>';

        foreach ($errors as $err) {
            echo '<p class="ap-llms-txt-error">' . self::esc($err) . '</p>';
        }

        echo '<form method="post">';
        echo '<input type="hidden" name="ap_action" value="llms_txt_save">';

        echo '<label for="ap_llms_enabled">Enabled</label>';
        echo '<input type="checkbox" id="ap_llms_enabled" name="enabled" value="1"' . ($enabled === '1' ? ' checked' : '') . '>';
        echo '<br>';

        echo '<label for="ap_llms_title">Title (max 120)</label>';
        echo '<input type="text" id="ap_llms_title" name="title" value="' . self::esc(AP_Llms_Txt_Kit::old('title', $title)) . '" maxlength="120" required>';
        echo '<br>';

        echo '<label for="ap_llms_summary">Summary (max 500)</label>';
        echo '<textarea id="ap_llms_summary" name="summary" maxlength="500">' . self::esc(AP_Llms_Txt_Kit::old('summary', $summary)) . '</textarea>';
        echo '<br>';

        echo '<label for="ap_llms_new_section">New Section</label>';
        echo '<input type="text" id="ap_llms_new_section" name="new_section" value="' . self::esc(AP_Llms_Txt_Kit::old('new_section')) . '">';
        echo '<br>';

        echo '<label for="ap_llms_new_title">New Title</label>';
        echo '<input type="text" id="ap_llms_new_title" name="new_title" value="' . self::esc(AP_Llms_Txt_Kit::old('new_title')) . '">';
        echo '<br>';

        echo '<label for="ap_llms_new_url">New URL</label>';
        echo '<input type="url" id="ap_llms_new_url" name="new_url" value="' . self::esc(AP_Llms_Txt_Kit::old('new_url')) . '">';
        echo '<br>';

        echo '<label for="ap_llms_new_note">New Note</label>';
        echo '<input type="text" id="ap_llms_new_note" name="new_note" value="' . self::esc(AP_Llms_Txt_Kit::old('new_note')) . '">';
        echo '<br>';

        echo '<label for="ap_llms_delete_link">Delete Link ID</label>';
        echo '<input type="number" id="ap_llms_delete_link" name="delete_link">';
        echo '<br>';

        echo '<button type="submit">Save Settings</button>';
        echo '</form>';

        echo '<h2>Links</h2>';
        if (!empty($links)) {
            echo '<ul>';
            foreach ($links as $link) {
                $l = is_array($link) ? $link : (array) $link;
                echo '<li>' . self::esc((string)$l['id']) . ': ' . self::esc((string)$l['section']) . ' - ' . self::esc((string)$l['title']) . ' (' . self::esc((string)$l['url']) . ')</li>';
            }
            echo '</ul>';
        }
    }

    public static function handle(array $post, AP_DB $db, bool $nonceOk): array {
        if (!$nonceOk) {
            return ['ok' => false, 'errors' => ['Security check failed.']];
        }

        $errors = [];
        $enabled = $post['enabled'] ?? '0';
        if (!in_array($enabled, ['0', '1'], true)) {
            $errors[] = 'Invalid enabled value.';
        }

        $title = trim($post['title'] ?? '');
        if ($title === '') {
            $errors[] = 'Title is required.';
        } elseif (self::multiLine($title)) {
            $errors[] = 'Title must be one line.';
        } elseif (mb_strlen($title, 'UTF-8') > 120) {
            $errors[] = 'Title exceeds 120 characters.';
        }

        $summary = trim($post['summary'] ?? '');
        $summary = trim(preg_replace('/\s*[\r\n]+\s*/', ' ', $summary) ?? '');
        if (mb_strlen($summary, 'UTF-8') > 500) {
            $errors[] = 'Summary exceeds 500 characters.';
        }

        $newTitle = trim($post['new_title'] ?? '');
        $newSection = trim($post['new_section'] ?? '');
        $newUrl = trim($post['new_url'] ?? '');
        $newNote = trim($post['new_note'] ?? '');

        $adding = $newTitle !== '' || $newSection !== '' || $newUrl !== '' || $newNote !== '';
        if ($adding) {
            if ($newTitle === '') {
                $errors[] = 'Link title is required when adding a link.';
            } elseif (self::multiLine($newTitle)) {
                $errors[] = 'Link title must be one line.';
            }
            if ($newSection === '') {
                $errors[] = 'Section is required when adding a link.';
            } elseif (self::multiLine($newSection)) {
                $errors[] = 'Section must be one line.';
            }
            if ((!str_starts_with($newUrl, 'http://') && !str_starts_with($newUrl, 'https://')) || preg_match('/\s/', $newUrl)) {
                $errors[] = 'URL must start with http:// or https://.';
            }
            if (self::multiLine($newNote)) {
                $errors[] = 'Note must be one line.';
            }
        }

        if (!empty($errors)) {
            return ['ok' => false, 'errors' => $errors];
        }

        AP_Llms_Txt_Store::setSetting('enabled', $enabled, $db);
        AP_Llms_Txt_Store::setSetting('title', $title, $db);
        AP_Llms_Txt_Store::setSetting('summary', $summary, $db);

        if ($adding) {
            AP_Llms_Txt_Store::addLink([
                'section' => $newSection,
                'title' => $newTitle,
                'url' => $newUrl,
                'note' => $newNote,
                'sort' => 0
            ], $db);
        }

        $deleteId = filter_var($post['delete_link'] ?? null, FILTER_VALIDATE_INT);
        if ($deleteId !== false && $deleteId > 0) {
            AP_Llms_Txt_Store::deleteLink($deleteId, $db);
        }

        return ['ok' => true, 'errors' => []];
    }

    private static function multiLine(string $v): bool { return preg_match('/[\r\n]/', $v) === 1; }

    public static function page(): void {
        AP_Llms_Txt_Kit::adminPage('ap-llms-txt-save', [self::class, 'render'], [self::class, 'handle']);
    }
}
