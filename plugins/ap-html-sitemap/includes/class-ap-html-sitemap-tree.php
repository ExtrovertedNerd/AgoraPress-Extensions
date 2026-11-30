<?php
declare(strict_types=1);

class AP_Html_Sitemap_Tree {
    public static function ids(string $csv): array {
        $parts = array_map('trim', explode(',', $csv));
        $ids = [];
        $seen = [];
        foreach ($parts as $part) {
            $val = (int) $part;
            if ($val > 0 && !isset($seen[$val])) {
                $ids[] = $val;
                $seen[$val] = true;
            }
        }
        return $ids;
    }

    public static function group(array $rows, array $excludeIds, int $limit): array {
        $excludeSet = array_flip($excludeIds);
        $grouped = [];
        $order = [];

        foreach ($rows as $row) {
            if (isset($excludeSet[$row['id']])) {
                continue;
            }

            $type = $row['type'] ?? 'other';

            if (!isset($grouped[$type])) {
                $grouped[$type] = [];
                $order[] = $type;
            }

            if (count($grouped[$type]) < $limit) {
                $grouped[$type][] = $row;
            }
        }

        $result = [];
        if (isset($grouped['page'])) {
            $result['page'] = $grouped['page'];
            $order = array_values(array_diff($order, ['page']));
        }

        foreach ($order as $type) {
            $result[$type] = $grouped[$type];
        }

        return $result;
    }
}
