<?php
declare(strict_types=1);

class AP_Verification_Meta_Tags {
    public static function clean(string $v): ?string {
        $v = trim($v);
        if (preg_match('/content="([^"]*)"/', $v, $m)) {
            $v = trim($m[1]);
        }
        if ($v === '') {
            return '';
        }
        return preg_match('/^[A-Za-z0-9_.=-]{1,200}$/', $v) ? $v : null;
    }

    public static function tags(AP_DB $db): array {
        $settings = AP_Verification_Meta_Store::all($db);
        $mapping = [
            'google' => 'google-site-verification',
            'bing' => 'msvalidate.01',
            'yandex' => 'yandex-verification',
            'pinterest' => 'p:domain_verify',
            'facebook' => 'facebook-domain-verification',
            'baidu' => 'baidu-site-verification',
        ];

        $result = [];
        foreach ($mapping as $key => $metaName) {
            $value = $settings[$key] ?? '';
            if ($value !== '') {
                $result[$metaName] = $value;
            }
        }
        return $result;
    }
}
