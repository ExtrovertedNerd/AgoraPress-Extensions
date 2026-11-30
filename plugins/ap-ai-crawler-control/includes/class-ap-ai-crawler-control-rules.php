<?php
declare(strict_types=1);

class AP_Ai_Crawler_Control_Rules {
    public static function known(): array {
        return [
            'GPTBot' => 'OpenAI',
            'ChatGPT-User' => 'OpenAI',
            'CCBot' => 'Common Crawl',
            'Google-Extended' => 'Google',
            'ClaudeBot' => 'Anthropic',
            'PerplexityBot' => 'Perplexity',
            'Bytespider' => 'ByteDance',
            'Applebot-Extended' => 'Apple',
            'meta-externalagent' => 'Meta',
            'Amazonbot' => 'Amazon',
        ];
    }

    public static function validToken(string $t): bool {
        return preg_match('/^[A-Za-z0-9._-]{1,64}$/', $t) === 1;
    }

    public static function append(string $robots, AP_DB $db): string {
        $blocked = AP_Ai_Crawler_Control_Store::get('blocked', $db);
        $extra = AP_Ai_Crawler_Control_Store::get('extra', $db);

        $known = self::known();
        $tokens = [];

        if ($blocked !== '') {
            foreach (preg_split('/[\n\r,]+/', $blocked) as $t) {
                $t = trim($t);
                if ($t !== '' && isset($known[$t])) {
                    $tokens[$t] = true;
                }
            }
        }
        if ($extra !== '') {
            foreach (preg_split('/[\n\r,]+/', $extra) as $t) {
                $t = trim($t);
                if ($t !== '' && self::validToken($t)) {
                    $tokens[$t] = true;
                }
            }
        }

        if (empty($tokens)) {
            return $robots;
        }

        if (substr($robots, -1) !== "\n") {
            $robots .= "\n";
        }
        $robots .= "\n";

        foreach (array_keys($tokens) as $token) {
            $robots .= "User-agent: {$token}\nDisallow: /\n";
        }

        return $robots;
    }
}
