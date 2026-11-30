<?php
declare(strict_types=1);

class AP_Post_Summary_Box
{
    public static function render(int $postId, AP_DB $db): string
    {
        $summary = AP_Post_Summary_Store::get($postId, $db);
        if (!$summary) {
            return '';
        }

        $heading = $summary['heading'] ?? '';
        if ($heading === '') {
            $heading = 'Key takeaways';
        }

        $rawPoints = $summary['points'] ?? '';
        $lines = explode("\n", $rawPoints);
        $points = [];
        foreach ($lines as $line) {
            $trimmed = trim($line);
            if ($trimmed !== '') {
                $points[] = $trimmed;
            }
        }

        if (empty($points)) {
            return '';
        }

        $escapedHeading = function_exists('ap_esc_html') ? ap_esc_html($heading) : htmlspecialchars($heading, ENT_QUOTES, 'UTF-8');

        $liHtml = '';
        foreach ($points as $p) {
            $escapedPoint = function_exists('ap_esc_html') ? ap_esc_html($p) : htmlspecialchars($p, ENT_QUOTES, 'UTF-8');
            $liHtml .= '<li>' . $escapedPoint . '</li>';
        }

        return '<aside class="ap-post-summary">' .
               '<h2>' . $escapedHeading . '</h2>' .
               '<ul>' . $liHtml . '</ul>' .
               '</aside>';
    }
}
