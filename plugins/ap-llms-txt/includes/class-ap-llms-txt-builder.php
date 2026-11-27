<?php
declare(strict_types=1);

class AP_Llms_Txt_Builder {
    private static function oneLine(string $v): string
    {
        return trim(preg_replace('/\s*[\r\n]+\s*/', ' ', $v) ?? '');
    }

    public static function build(AP_DB $db): string {
        $title = self::oneLine(AP_Llms_Txt_Store::getSetting('title', $db, ''));
        if ($title === '') {
            return '';
        }
        
        $summary = self::oneLine(AP_Llms_Txt_Store::getSetting('summary', $db, ''));
        $out = "# {$title}\n\n";
        
        if ($summary !== '') {
            $out .= "> {$summary}\n\n";
        }
        
        $links = AP_Llms_Txt_Store::links($db);
        if (empty($links)) {
            return $out;
        }
        
        $sections = [];
        foreach ($links as $link) {
            $sec = self::oneLine($link['section'] ?? 'General');
            if (!isset($sections[$sec])) {
                $sections[$sec] = [];
            }
            $sections[$sec][] = $link;
        }
        
        $first = true;
        foreach ($sections as $secName => $secLinks) {
            if (!$first) {
                $out .= "\n";
            }
            $first = false;
            $out .= "## " . self::oneLine($secName) . "\n";
            foreach ($secLinks as $l) {
                $line = "- [" . self::oneLine($l['title']) . "](" . self::oneLine($l['url']) . ")";
                if (!empty($l['note'])) {
                    $line .= ": " . self::oneLine($l['note']);
                }
                $out .= $line . "\n";
            }
        }
        
        return $out;
    }

    public static function serve(AP_DB $db): ?string {
        $enabled = AP_Llms_Txt_Store::getSetting('enabled', $db, '0');
        return $enabled === '1' ? self::build($db) : null;
    }
}
