<?php
declare(strict_types=1);

class AP_Security_Txt_Body
{
    private static function oneLine(string $v): string
    {
        return trim(str_replace(["\r", "\n"], ' ', $v));
    }

    public static function build(AP_DB $db): string
    {
        $contact = AP_Security_Txt_Store::get('contact', $db);
        $hasContact = false;
        if ($contact !== '') {
            foreach (explode("\n", $contact) as $line) {
                if (trim($line) !== '') {
                    $hasContact = true;
                    break;
                }
            }
        }

        $expires = AP_Security_Txt_Store::get('expires', $db);
        if (!$hasContact || !self::validExpires($expires)) {
            return '';
        }

        $output = '';
        foreach (explode("\n", $contact) as $line) {
            $trimmed = trim($line);
            if ($trimmed !== '') {
                $output .= "Contact: {$trimmed}\n";
            }
        }

        $fields = [
            'expires' => 'Expires',
            'encryption' => 'Encryption',
            'acknowledgments' => 'Acknowledgments',
            'languages' => 'Preferred-Languages',
            'canonical' => 'Canonical',
            'policy' => 'Policy',
            'hiring' => 'Hiring',
        ];

        foreach ($fields as $setting => $header) {
            $val = AP_Security_Txt_Store::get($setting, $db);
            if ($val !== '') {
                $output .= "{$header}: " . self::oneLine($val) . "\n";
            }
        }

        return $output;
    }

    public static function validContact(string $v): bool
    {
        return str_starts_with($v, 'mailto:') || str_starts_with($v, 'tel:') || str_starts_with($v, 'https://');
    }

    public static function validExpires(string $v): bool
    {
        if (!preg_match('/^(\d{4})-(\d{2})-(\d{2})T(\d{2}):(\d{2}):(\d{2})(Z|[+-]\d{2}:\d{2})$/', $v, $m)) {
            return false;
        }
        if (!checkdate((int) $m[2], (int) $m[3], (int) $m[1]) || (int) $m[4] > 23 || (int) $m[5] > 59 || (int) $m[6] > 59) {
            return false;
        }
        $t = strtotime($v);
        return $t !== false && $t > time();
    }
}
