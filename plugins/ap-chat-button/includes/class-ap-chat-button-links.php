<?php
declare(strict_types=1);

class AP_Chat_Button_Links {
    /**
     * Digits of a phone number, or '' when the text is not one (QA AP-108). Allowed: an optional leading +, digits, and the
     * separators space, dot, hyphen and parentheses; 7 to 15 digits.
     */
    public static function phoneDigits(string $target): string {
        $target = trim($target);
        if (preg_match('/^\+?[0-9][0-9 ().-]*$/D', $target) !== 1) {
            return '';
        }
        $digits = preg_replace('/[^0-9]/', '', $target);
        return strlen($digits) >= 7 && strlen($digits) <= 15 ? $digits : '';
    }

    public static function url(string $channel, string $target, string $message): string {
        $channel = strtolower(trim($channel));
        
        switch ($channel) {
            case 'whatsapp':
                $digits = self::phoneDigits($target);
                if ($digits === '') {
                    return '';
                }
                $url = 'https://wa.me/' . $digits;
                if ($message !== '') {
                    $url .= '?text=' . rawurlencode($message);
                }
                return $url;
                
            case 'telegram':
                $user = ltrim($target, '@');
                if (!preg_match('/^[A-Za-z0-9_.]{3,64}$/', $user)) {
                    return '';
                }
                return 'https://t.me/' . $user;
                
            case 'signal':
                $phone = self::phoneDigits($target);
                if ($phone === '') {
                    return '';
                }
                return 'https://signal.me/#p/+' . $phone;
                
            case 'messenger':
                $user = ltrim($target, '@');
                if (!preg_match('/^[A-Za-z0-9_.]{3,64}$/', $user)) {
                    return '';
                }
                return 'https://m.me/' . $user;
                
            case 'sms':
                $digits = self::phoneDigits($target);
                if ($digits === '') {
                    return '';
                }
                return 'sms:' . (str_starts_with(trim($target), '+') ? '+' : '') . $digits;
                
            case 'email':
                if (!filter_var($target, FILTER_VALIDATE_EMAIL)) {
                    return '';
                }
                $url = 'mailto:' . $target;
                if ($message !== '') {
                    $url .= '?subject=' . rawurlencode($message);
                }
                return $url;
                
            default:
                return '';
        }
    }

    /**
     * Whether the button is hidden on $path. A rule matches the path exactly, or as a prefix that ends on a "/" boundary
     * (/checkout hides /checkout, /checkout/pay and /checkout?x=1, not /checkouts). The rule "/" matches the home page only
     * ($isHome), never every page (QA AP-107): with plain permalinks every post has the path "/", so it must not hide those.
     */
    public static function hidden(string $path, array $prefixes, bool $isHome = true): bool {
        foreach ($prefixes as $prefix) {
            $rule = rtrim((string) $prefix, '/');
            if ($rule === '') {
                if ($path === '/' && $isHome) {
                    return true;
                }
                continue;
            }
            if ($path === $rule || strpos($path, $rule . '/') === 0) {
                return true;
            }
        }
        return false;
    }
}
