<?php
declare(strict_types=1);

class AP_Ads_Txt_Lines {
    public static function body(string $which, AP_DB $db): string {
        $text = AP_Ads_Txt_Store::get($which, $db);
        $text = str_replace("\r\n", "\n", $text);
        if (trim($text) === '') {
            return '';
        }
        return rtrim($text, "\n") . "\n";
    }

    public static function errors(string $text): array {
        $lines = explode("\n", $text);
        $errors = [];
        foreach ($lines as $i => $raw) {
            $lineNum = $i + 1;
            $trimmed = trim($raw);
            if ($trimmed === '' || ($trimmed[0] ?? '') === '#') {
                continue;
            }
            if (preg_match('/^(contact|subdomain|ownerdomain|managerdomain)=/i', $trimmed)) {
                continue;
            }
            // An inline comment ("google.com, pub-1, DIRECT # note") is allowed.
            $record = trim(explode('#', $trimmed, 2)[0]);
            $fields = array_map('trim', explode(',', $record));
            $count = count($fields);
            // domain, account id, relationship, optional certification authority id
            if ($count < 3 || $count > 4) {
                $errors[] = ['line' => $lineNum, 'text' => $trimmed];
                continue;
            }
            $role = strtoupper($fields[2]);
            $domainOk = preg_match('/^(?=.{1,253}$)([a-z0-9]([a-z0-9-]{0,61}[a-z0-9])?\.)+[a-z][a-z0-9-]{1,62}$/i', $fields[0]) === 1;
            $idOk = preg_match('/^\S{1,100}$/', $fields[1]) === 1;
            $certOk = $count < 4 || preg_match('/^[A-Za-z0-9]{1,64}$/', $fields[3]) === 1;
            if (!$domainOk || !$idOk || !$certOk || ($role !== 'DIRECT' && $role !== 'RESELLER')) {
                $errors[] = ['line' => $lineNum, 'text' => $trimmed];
            }
        }
        return $errors;
    }
}
