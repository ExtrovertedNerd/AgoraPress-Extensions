<?php
declare(strict_types=1);

class AP_Security_Txt_Admin
{
    private static function esc(string $s): string
    {
        if (function_exists('ap_esc_html')) {
            return ap_esc_html($s);
        }
        return htmlspecialchars($s, ENT_QUOTES, 'UTF-8');
    }

    public static function handle(array $post, AP_DB $db, bool $nonceOk): array
    {
        if (!$nonceOk) {
            return ['ok' => false, 'errors' => ['Security check failed.']];
        }

        $errors = [];
        $contact = trim($post['contact'] ?? '');
        $expires = trim($post['expires'] ?? '');
        $encryption = trim($post['encryption'] ?? '');
        $acknowledgments = trim($post['acknowledgments'] ?? '');
        $canonical = trim($post['canonical'] ?? '');
        $policy = trim($post['policy'] ?? '');
        $hiring = trim($post['hiring'] ?? '');
        $languages = trim($post['languages'] ?? '');

        $contactLines = array_filter(array_map('trim', explode("\n", $contact)));
        if (empty($contactLines)) {
            $errors[] = 'Contact is required.';
        } else {
            foreach ($contactLines as $line) {
                if (!AP_Security_Txt_Body::validContact($line)) {
                    $errors[] = 'Invalid contact URI.';
                    break;
                }
            }
        }

        if ($expires === '') {
            $errors[] = 'Expires is required.';
        } elseif (!AP_Security_Txt_Body::validExpires($expires)) {
            $errors[] = 'Expires must be a valid future date.';
        }
        if ($encryption !== '' && !(self::httpsUrl($encryption) || ((str_starts_with($encryption, 'openpgp4fpr:') || str_starts_with($encryption, 'dns:')) && !preg_match('/\s/', $encryption)))) {
            $errors[] = 'Encryption must be a https:// URL.';
        }
        foreach (['acknowledgments' => 'Acknowledgments', 'canonical' => 'Canonical', 'policy' => 'Policy', 'hiring' => 'Hiring'] as $f => $label) {
            if ($$f !== '' && !self::httpsUrl($$f)) {
                $errors[] = $label . ' must be a https:// URL.';
            }
        }

        if ($languages !== '') {
            $langs = array_map('trim', explode(',', $languages));
            foreach ($langs as $lang) {
                if (!preg_match('/^[A-Za-z]{2,3}(-[A-Za-z0-9]{2,8})*$/', $lang)) {
                    $errors[] = 'Invalid language code.';
                    break;
                }
            }
        }

        if (!empty($errors)) {
            return ['ok' => false, 'errors' => $errors];
        }

        AP_Security_Txt_Store::set('contact', $contact, $db);
        AP_Security_Txt_Store::set('expires', $expires, $db);
        AP_Security_Txt_Store::set('encryption', $encryption, $db);
        AP_Security_Txt_Store::set('acknowledgments', $acknowledgments, $db);
        AP_Security_Txt_Store::set('canonical', $canonical, $db);
        AP_Security_Txt_Store::set('policy', $policy, $db);
        AP_Security_Txt_Store::set('hiring', $hiring, $db);
        AP_Security_Txt_Store::set('languages', $languages, $db);

        return ['ok' => true, 'errors' => []];
    }

    private static function httpsUrl(string $v): bool
    {
        return str_starts_with($v, 'https://') && !preg_match('/\s/', $v) && strlen($v) > 8;
    }

    public static function page(): void
    {
        AP_Security_Txt_Kit::adminPage('ap-security-txt-save', [self::class, 'render'], [self::class, 'handle']);
    }

    public static function render(AP_DB $db, array $errors = []): void
    {
        echo '<h1>Security.txt Settings</h1>';

        foreach ($errors as $err) {
            echo '<p class="ap-security-txt-error">' . self::esc($err) . '</p>';
        }

        $contact = AP_Security_Txt_Store::get('contact', $db);
        $expires = AP_Security_Txt_Store::get('expires', $db);
        $encryption = AP_Security_Txt_Store::get('encryption', $db);
        $acknowledgments = AP_Security_Txt_Store::get('acknowledgments', $db);
        $canonical = AP_Security_Txt_Store::get('canonical', $db);
        $policy = AP_Security_Txt_Store::get('policy', $db);
        $hiring = AP_Security_Txt_Store::get('hiring', $db);
        $languages = AP_Security_Txt_Store::get('languages', $db);

        echo '<form method="post">';
        echo '<input type="hidden" name="ap_action" value="security_txt_save">';

        echo '<label for="ap_contact">Contact</label><br>';
        echo '<textarea id="ap_contact" name="contact">' . self::esc(AP_Security_Txt_Kit::old('contact', $contact)) . '</textarea><br>';

        echo '<label for="ap_expires">Expires</label><br>';
        echo '<input type="text" id="ap_expires" name="expires" value="' . self::esc(AP_Security_Txt_Kit::old('expires', $expires)) . '"><br>';

        echo '<label for="ap_encryption">Encryption</label><br>';
        echo '<input type="text" id="ap_encryption" name="encryption" value="' . self::esc(AP_Security_Txt_Kit::old('encryption', $encryption)) . '"><br>';

        echo '<label for="ap_acknowledgments">Acknowledgments</label><br>';
        echo '<input type="text" id="ap_acknowledgments" name="acknowledgments" value="' . self::esc(AP_Security_Txt_Kit::old('acknowledgments', $acknowledgments)) . '"><br>';

        echo '<label for="ap_canonical">Canonical</label><br>';
        echo '<input type="text" id="ap_canonical" name="canonical" value="' . self::esc(AP_Security_Txt_Kit::old('canonical', $canonical)) . '"><br>';

        echo '<label for="ap_policy">Policy</label><br>';
        echo '<input type="text" id="ap_policy" name="policy" value="' . self::esc(AP_Security_Txt_Kit::old('policy', $policy)) . '"><br>';

        echo '<label for="ap_hiring">Hiring</label><br>';
        echo '<input type="text" id="ap_hiring" name="hiring" value="' . self::esc(AP_Security_Txt_Kit::old('hiring', $hiring)) . '"><br>';

        echo '<label for="ap_languages">Languages</label><br>';
        echo '<input type="text" id="ap_languages" name="languages" value="' . self::esc(AP_Security_Txt_Kit::old('languages', $languages)) . '"><br>';

        echo '<button type="submit">Save</button>';
        echo '</form>';
    }
}
