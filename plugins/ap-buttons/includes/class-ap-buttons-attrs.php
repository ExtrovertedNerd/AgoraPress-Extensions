<?php
declare(strict_types=1);

class AP_Buttons_Attrs {
    public static function safeUrl(string $u): string {
        $u = trim($u);
        if ($u === '') {
            return '#';
        }
        if (str_contains($u, '\\') || str_starts_with($u, '//')) {
            return '#';
        }
        $lower = strtolower($u);
        if (str_starts_with($lower, 'http://') ||
            str_starts_with($lower, 'https://') ||
            str_starts_with($lower, 'mailto:') ||
            str_starts_with($lower, 'tel:') ||
            str_starts_with($lower, '/') ||
            str_starts_with($lower, '#') ||
            str_starts_with($lower, '?')) {
            return $u;
        }
        return '#';
    }

    public static function normalize(array $atts, string $defaultStyle = 'primary', string $defaultSize = 'md'): array {
        $url = self::safeUrl((string) ($atts['url'] ?? ''));
        $style = strtolower((string) ($atts['style'] ?? $defaultStyle));
        $size = strtolower((string) ($atts['size'] ?? $defaultSize));
        $newTab = isset($atts['new_tab']) && in_array(strtolower((string) $atts['new_tab']), ['1', 'true', 'yes'], true);
        $text = (string) ($atts['text'] ?? '');

        if (!in_array($style, ['primary', 'secondary', 'outline'], true)) {
            $style = $defaultStyle;
        }
        if (!in_array($size, ['sm', 'md', 'lg'], true)) {
            $size = $defaultSize;
        }

        return [
            'url' => $url,
            'style' => $style,
            'size' => $size,
            'new_tab' => $newTab,
            'text' => $text,
        ];
    }
}
