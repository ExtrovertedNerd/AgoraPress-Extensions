<?php
declare(strict_types=1);

class AP_Welcome_Email_Hooks {
    public static function register(): bool {
        ap_add_action('ap_user_created', [self::class, 'created'], 10, 4);
        // Core fires no action when a pending account is verified (QA AP-110): the request hook below finds those accounts.
        ap_add_action('ap_loaded', [self::class, 'loaded']);
        if (function_exists('ap_register_admin_page')) {
            ap_register_admin_page(self::adminPage());
        }
        return true;
    }

    public static function adminPage(): array {
        return [
            'id' => 'ap-welcome-email',
            'parent' => 'settings',
            'title' => 'Welcome Email',
            'menu' => 'Welcome Email',
            'capability' => 'manage_options',
            'callback' => [AP_Welcome_Email_Admin::class, 'page'],
            'plugin' => 'ap-welcome-email/ap-welcome-email.php',
        ];
    }

    public const PENDING_OPTION = 'welcome_email_pending';
    public const CHECK_OPTION = 'welcome_email_last_check';
    /** Seconds between two looks at the waiting accounts, and how long an account is waited for (the verification link expires). */
    public const CHECK_EVERY = 60;
    public const WAIT_MAX = 2592000;

    public static function created(int $userId, string $login = '', string $email = '', mixed $status = null): void {
        if (!function_exists('ap_db')) {
            return;
        }
        $db = ap_db();
        if (!$db) {
            return;
        }
        // Accounts waiting for e-mail verification (core: AP_Registration::STATUS_PENDING = 1) are remembered and
        // mailed once they are active (QA AP-110).
        if ((int) $status === 1) {
            $queue = self::queue($db);
            $queue[$userId] = time();
            self::saveQueue($queue, $db);
            return;
        }
        self::welcome($db, $login, $email, $userId);
    }

    /** Send the welcome mail to one active account, when the plugin is enabled. */
    private static function welcome($db, string $login, string $email, int $userId = 0): bool {
        if (AP_Welcome_Email_Store::get('enabled', $db, '') !== '1') {
            return false;
        }
        $username = $login;
        if ($email === '' && $userId > 0 && function_exists('ap_get_user_by')) {
            $user = ap_get_user_by('id', $userId, $db);
            $email = $user ? (string) $user->user_email : '';
            $username = $user ? (string) $user->user_login : $login;
        }
        if ($email === '') {
            return false;
        }
        $subject = AP_Welcome_Email_Store::get('subject', $db, '');
        $body = AP_Welcome_Email_Store::get('body', $db, '');
        if ($subject === '' || $body === '') {
            return false;
        }
        return AP_Welcome_Email_Mailer::send($email, ['subject' => $subject, 'body' => $body], self::vars($db, $username));
    }

    /** @return array<int,int> waiting user id => time they were created */
    private static function queue($db): array {
        $q = ap_get_option(self::PENDING_OPTION, [], $db);
        $out = [];
        foreach (is_array($q) ? $q : [] as $id => $at) {
            if ((int) $id > 0) {
                $out[(int) $id] = (int) $at;
            }
        }
        return $out;
    }

    private static function saveQueue(array $queue, $db): void {
        if ($queue === []) {
            ap_delete_option(self::PENDING_OPTION, $db);
            return;
        }
        // Keep the newest 500; the list is read on every request while it is not empty.
        arsort($queue);
        ap_update_option(self::PENDING_OPTION, array_slice($queue, 0, 500, true), $db);
    }

    /** Mail the waiting accounts that are active now; drop the deleted and the too old. Returns the number of mails sent. */
    public static function checkPending($db, int $now): int {
        $queue = self::queue($db);
        if ($queue === []) {
            return 0;
        }
        foreach ($queue as $id => $at) {
            if ($now - $at > self::WAIT_MAX) {
                unset($queue[$id]);
            }
        }
        $found = [];
        if ($queue !== []) {
            $ids = array_keys($queue);
            $marks = implode(',', array_fill(0, count($ids), '?'));
            $stmt = $db->query('SELECT ID, user_login, user_email, user_status FROM ' . $db->table('users') . ' WHERE ID IN (' . $marks . ')', $ids);
            foreach ($stmt === false ? [] : $stmt as $row) {
                $found[(int) $row->ID] = $row;
            }
        }
        $ready = [];
        foreach ($queue as $id => $at) {
            if (!isset($found[$id])) {
                unset($queue[$id]);
            } elseif ((int) $found[$id]->user_status === 0) {
                unset($queue[$id]);
                $ready[] = $found[$id];
            }
        }
        // Take the accounts out of the queue first, so a second request cannot mail them again.
        self::saveQueue($queue, $db);
        $sent = 0;
        foreach ($ready as $row) {
            if (self::welcome($db, (string) $row->user_login, (string) $row->user_email, (int) $row->ID)) {
                $sent++;
            }
        }
        return $sent;
    }

    /** At most one look per minute, and no work at all while nobody is waiting. */
    public static function maybeCheck($db, int $now): int {
        if (self::queue($db) === []) {
            return 0;
        }
        if ($now - (int) ap_get_option(self::CHECK_OPTION, 0, $db) < self::CHECK_EVERY) {
            return 0;
        }
        ap_update_option(self::CHECK_OPTION, $now, $db);
        return self::checkPending($db, $now);
    }

    public static function loaded(): void {
        try {
            $db = function_exists('ap_db') ? ap_db() : null;
            if ($db) {
                self::maybeCheck($db, time());
            }
        } catch (Throwable $e) {
            // Never break a page because of a welcome mail.
        }
    }

    /** Template variables. Core stores the site name as `blogname` and the address as `siteurl`. */
    public static function vars($db, string $username): array {
        $site = function_exists('ap_get_option') ? trim((string) ap_get_option('blogname', 'AgoraPress', $db)) : 'AgoraPress';
        $url = function_exists('ap_get_option') ? rtrim((string) ap_get_option('siteurl', '', $db), '/') : '';
        return [
            'username' => $username,
            'site' => $site !== '' ? $site : 'AgoraPress',
            'site_url' => $url,
            'login_url' => $url . '/ap-admin/login.php',
        ];
    }
}
