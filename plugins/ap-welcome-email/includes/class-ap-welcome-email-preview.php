<?php
declare(strict_types=1);

class AP_Welcome_Email_Preview {
    public static function render(AP_DB $db): string {
        $subjectTpl = AP_Welcome_Email_Store::get('subject', $db, '');
        $bodyTpl = AP_Welcome_Email_Store::get('body', $db, '');

        $sampleVars = [
            'username' => 'New User',
            'site' => 'My Site',
            'site_url' => 'https://example.com',
            'login_url' => 'https://example.com/login',
        ];

        $composed = AP_Welcome_Email_Mailer::compose(['subject' => $subjectTpl, 'body' => $bodyTpl], $sampleVars);

        $esc = function_exists('ap_esc_html') ? 'ap_esc_html' : function($s) { return htmlspecialchars($s, ENT_QUOTES, 'UTF-8'); };

        $escSubject = $esc($composed['subject']);
        $escBody = $esc($composed['body']);

        return '<div class="ap-welcome-email-preview">' .
               '<h3 class="ap-welcome-email-preview__title">Email Preview</h3>' .
               '<pre class="ap-welcome-email-preview__content">' . $escSubject . "\n" . $escBody . '</pre>' .
               '</div>';
    }
}
