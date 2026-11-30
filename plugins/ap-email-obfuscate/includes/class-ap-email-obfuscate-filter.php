<?php
declare(strict_types=1);

class AP_Email_Obfuscate_Filter
{
    /** On by default, like the settings page shows (QA AP-086). */
    public const DEFAULT_ENABLED = '1';

    public static function enabled(AP_DB $db): bool
    {
        return AP_Email_Obfuscate_Store::get('enabled', $db, self::DEFAULT_ENABLED) === '1';
    }

    public static function apply(string $html, AP_DB $db): string
    {
        if (!self::enabled($db)) {
            return $html;
        }
        $mode = AP_Email_Obfuscate_Store::get('mode', $db, 'entities');

        return AP_Email_Obfuscate_Encoder::rewrite($html, $mode === 'reverse' ? 'reverse' : 'entities');
    }

    /** Meta tags core builds from the post text (og:description, twitter:description) must not carry addresses either (QA AP-087). */
    public static function meta(array $meta, AP_DB $db): array
    {
        if (!self::enabled($db)) {
            return $meta;
        }
        foreach (['description', 'og:description', 'twitter:description'] as $key) {
            if (isset($meta[$key]) && is_string($meta[$key])) {
                $meta[$key] = AP_Email_Obfuscate_Encoder::mask($meta[$key]);
            }
        }

        return $meta;
    }
}
