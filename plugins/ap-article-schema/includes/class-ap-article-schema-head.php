<?php
declare(strict_types=1);

class AP_Article_Schema_Head {
    public static function html(array $post, AP_DB $db): string {
        $data = AP_Article_Schema_Builder::data($post, $db);
        if (empty($data)) {
            return '';
        }

        $json = json_encode($data, JSON_UNESCAPED_SLASHES | JSON_HEX_TAG | JSON_HEX_AMP);
        if ($json === false) {
            return '';
        }

        return '<script type="application/ld+json">' . $json . '</script>';
    }
}
