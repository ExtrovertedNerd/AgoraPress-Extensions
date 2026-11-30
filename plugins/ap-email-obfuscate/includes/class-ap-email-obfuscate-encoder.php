<?php
declare(strict_types=1);

class AP_Email_Obfuscate_Encoder
{
    public static function entities(string $s): string
    {
        $out = '';
        $len = strlen($s);
        for ($i = 0; $i < $len; $i++) {
            $out .= '&#' . ord($s[$i]) . ';';
        }
        return $out;
    }

    public static function find(string $text): array
    {
        preg_match_all('/[A-Za-z0-9._%+-]+@[A-Za-z0-9.-]+\.[A-Za-z]{2,}/', $text, $matches);
        return $matches[0] ?? [];
    }

    /** Plain-text masking for places that cannot hold markup (meta tag content). */
    public static function mask(string $text): string
    {
        return preg_replace('/[A-Za-z0-9._%+-]+@[A-Za-z0-9.-]+\.[A-Za-z]{2,}/', '[email hidden]', $text) ?? $text;
    }

    /** Reverse mode: the address is stored backwards and shown the right way round with CSS. */
    public static function reversed(string $address): string
    {
        $rev = implode('', array_reverse(preg_split('//u', $address, -1, PREG_SPLIT_NO_EMPTY) ?: [$address]));

        return '<span class="ap-email-obfuscate-reversed" style="unicode-bidi:bidi-override;direction:rtl">' . self::entities($rev) . '</span>';
    }

    public static function rewrite(string $html, string $mode = 'entities'): string
    {
        $protected = '/(<(?:code|pre|script|style|textarea)[^>]*>.*?<\/(?:code|pre|script|style|textarea)>)/is';
        $parts = preg_split($protected, $html, -1, PREG_SPLIT_DELIM_CAPTURE | PREG_SPLIT_NO_EMPTY);

        $result = '';
        foreach ($parts as $part) {
            if (preg_match('/^<(?:code|pre|script|style|textarea)[^>]*>.*?<\/(?:code|pre|script|style|textarea)>/is', $part)) {
                $result .= $part;
            } else {
                $result .= self::encodeSplit($part, $mode);
            }
        }
        return $result;
    }

    /** Markup is encoded as entities (it sits in attributes such as href); text between tags follows the mode. */
    private static function encodeSplit(string $part, string $mode): string
    {
        if ($mode !== 'reverse') {
            return self::encodePart($part);
        }
        $pieces = preg_split('/(<[^>]*>)/', $part, -1, PREG_SPLIT_DELIM_CAPTURE | PREG_SPLIT_NO_EMPTY) ?: [$part];
        $out = '';
        foreach ($pieces as $piece) {
            if ($piece[0] === '<') {
                $out .= self::encodePart($piece);
            } else {
                $out .= preg_replace_callback('/[A-Za-z0-9._%+-]+@[A-Za-z0-9.-]+\.[A-Za-z]{2,}/', static fn($m) => self::reversed($m[0]), $piece);
            }
        }

        return $out;
    }

    private static function encodePart(string $text): string
    {
        $text = preg_replace_callback(
            '/(mailto:)([A-Za-z0-9._%+-]+@[A-Za-z0-9.-]+\.[A-Za-z]{2,})/i',
            function($m) {
                return self::entities($m[1] . $m[2]);
            },
            $text
        );

        $text = preg_replace_callback(
            '/[A-Za-z0-9._%+-]+@[A-Za-z0-9.-]+\.[A-Za-z]{2,}/',
            function($m) {
                return self::entities($m[0]);
            },
            $text
        );

        return $text;
    }
}
