<?php
declare(strict_types=1);

class AP_Hreflang_Groups {
    public static function validLang(string $l): bool {
        return (bool) preg_match('/^([a-z]{2,3}(-[A-Z]{2}|-[A-Za-z]{4})?|x-default)$/D', $l);
    }

    public static function alternates(int $postId, AP_DB $db, callable $permalink): array {
        $groupId = AP_Hreflang_Store::groupOf($postId, $db);
        if ($groupId === null) {
            return [];
        }

        $members = AP_Hreflang_Store::members($groupId, $db);
        $alts = [];
        foreach ($members as $member) {
            $lang = $member['lang'] ?? '';
            $url = $lang !== '' ? (string) $permalink((int) $member['post_id']) : '';
            if ($url !== '') {
                $alts[$lang] = $url;
            }
        }
        return $alts;
    }
}
