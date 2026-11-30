<?php
declare(strict_types=1);

class AP_Ads_Txt_Admin {
    public static function page(): void {
        AP_Ads_Txt_Kit::adminPage('ap-ads-txt-save', [self::class, 'render'], [self::class, 'handle']);
    }

    public static function render(AP_DB $db, array $errors = []): void {
        $esc = static function ($s) {
            if (function_exists('ap_esc_html')) {
                return ap_esc_html($s);
            }
            return htmlspecialchars((string) $s, ENT_QUOTES, 'UTF-8');
        };

        foreach ($errors as $err) {
            echo '<p class="ap-ads-txt-error">' . $esc($err) . '</p>';
        }

        echo '<h1>ads.txt Manager</h1>';

        $adsVal = AP_Ads_Txt_Store::get('ads', $db);
        $appAdsVal = AP_Ads_Txt_Store::get('app_ads', $db);

        echo '<form method="post">';
        echo '<input type="hidden" name="ap_action" value="ads_txt_save">';

        echo '<label for="ads_field">ads.txt</label>';
        echo '<textarea id="ads_field" name="ads">' . $esc(AP_Ads_Txt_Kit::old('ads', (string) $adsVal)) . '</textarea>';

        echo '<label for="app_ads_field">app-ads.txt</label>';
        echo '<textarea id="app_ads_field" name="app_ads">' . $esc(AP_Ads_Txt_Kit::old('app_ads', (string) $appAdsVal)) . '</textarea>';

        echo '<button type="submit">Save</button>';
        echo '</form>';
    }

    public static function handle(array $post, AP_DB $db, bool $nonceOk): array {
        if (!$nonceOk) {
            return ['ok' => false, 'errors' => ['Security check failed.']];
        }

        $adsBody = $post['ads'] ?? '';
        $appAdsBody = $post['app_ads'] ?? '';

        $allErrors = [];

        $adsErrors = AP_Ads_Txt_Lines::errors($adsBody);
        foreach ($adsErrors as $err) {
            $line = $err['line'] ?? '?';
            $text = $err['text'] ?? 'Invalid line';
            $allErrors[] = "ads.txt line {$line}: {$text}";
        }

        $appAdsErrors = AP_Ads_Txt_Lines::errors($appAdsBody);
        foreach ($appAdsErrors as $err) {
            $line = $err['line'] ?? '?';
            $text = $err['text'] ?? 'Invalid line';
            $allErrors[] = "app-ads.txt line {$line}: {$text}";
        }

        if (!empty($allErrors)) {
            return ['ok' => false, 'errors' => $allErrors];
        }

        AP_Ads_Txt_Store::set('ads', $adsBody, $db);
        AP_Ads_Txt_Store::set('app_ads', $appAdsBody, $db);

        return ['ok' => true, 'errors' => []];
    }
}
