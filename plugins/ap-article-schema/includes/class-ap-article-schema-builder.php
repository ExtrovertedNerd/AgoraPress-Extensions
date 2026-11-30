<?php
declare(strict_types=1);

class AP_Article_Schema_Builder {
    public static function data(array $post, AP_DB $db): array {
        $title = $post['title'] ?? '';
        $url = $post['url'] ?? '';

        if ($title === '' || $url === '') {
            return [];
        }

        $type = AP_Article_Schema_Store::get('type', $db, 'BlogPosting');
        $publisherName = AP_Article_Schema_Store::get('publisher_name', $db, '');
        $publisherLogo = AP_Article_Schema_Store::get('publisher_logo', $db, '');

        $schema = [
            '@context' => 'https://schema.org',
            '@type' => $type,
            'headline' => mb_substr($title, 0, 110),
            'mainEntityOfPage' => $url,
        ];

        if (isset($post['published']) && ($ts = strtotime($post['published'])) !== false) {
            $schema['datePublished'] = gmdate('c', $ts);
        }
        if (isset($post['modified']) && ($ts = strtotime($post['modified'])) !== false) {
            $schema['dateModified'] = gmdate('c', $ts);
        }
        if (!empty($post['author'])) {
            $schema['author'] = [
                '@type' => 'Person',
                'name' => $post['author'],
            ];
        }
        if (!empty($publisherName) || !empty($publisherLogo)) {
            $schema['publisher'] = [
                '@type' => 'Organization',
                'name' => $publisherName,
            ];
            if (!empty($publisherLogo)) {
                $schema['publisher']['logo'] = [
                    '@type' => 'ImageObject',
                    'url' => $publisherLogo,
                ];
            }
        }
        if (!empty($post['image'])) {
            $schema['image'] = $post['image'];
        }
        if (!empty($post['excerpt'])) {
            $schema['description'] = $post['excerpt'];
        }

        return $schema;
    }

    public static function validType(string $t): bool {
        return in_array($t, ['Article', 'BlogPosting', 'NewsArticle'], true);
    }
}
