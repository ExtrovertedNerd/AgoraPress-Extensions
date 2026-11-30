<?php
declare(strict_types=1);

class AP_Welcome_Email_Mailer {
    public static function compose(array $tpl, array $vars): array {
        $subject = $tpl['subject'] ?? '';
        $body = $tpl['body'] ?? '';

        foreach ($vars as $key => $value) {
            $placeholder = '{' . $key . '}';
            $subject = str_replace($placeholder, (string) $value, $subject);
            $body = str_replace($placeholder, (string) $value, $body);
        }

        $subject = str_replace(["\r", "\n"], '', $subject);
        $subject = mb_substr($subject, 0, 200);

        return ['subject' => $subject, 'body' => $body];
    }

    public static function send(string $to, array $tpl, array $vars, ?callable $send = null): bool {
        if (!filter_var($to, FILTER_VALIDATE_EMAIL)) {
            return false;
        }

        $composed = self::compose($tpl, $vars);
        $subject = $composed['subject'];
        $body = $composed['body'];

        if ($send !== null) {
            return (bool) $send($to, $subject, $body);
        }

        if (function_exists('ap_mail')) {
            return (bool) ap_mail($to, $subject, $body);
        }

        return false;
    }
}
