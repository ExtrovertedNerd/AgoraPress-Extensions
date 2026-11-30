<?php
/**
 * Portable plugin foundation (vendored AgoraPress plugin kit 1.1.2).
 *
 * This is a generated copy of the shared AgoraPress plugin kit. Do not edit it by hand:
 * changes belong in the kit template and are re-vendored into each plugin.
 * Each plugin carries its own copy under its own class name, so plugins never depend on
 * each other or on unreleased core APIs, and two plugins with different kit versions can
 * be active together.
 *
 * Covers: schema SQL that works on SQLite and MySQL/MariaDB, install on activation (plus
 * a self-heal install for sites where the plugin was already active), a settings page
 * that checks capability and nonce before saving, null-safe shortcode content, and
 * uninstall that drops tables and deletes options by option_name.
 *
 * @license GPL-2.0-or-later
 */

declare(strict_types=1);

if (!class_exists('AP_Popular_Posts_Kit', false)) {
    final class AP_Popular_Posts_Kit
    {
        public const KIT_VERSION = '1.1.2';

        /** @var bool Set when a schema() statement failed during the current install run. */
        private static bool $failed = false;

        /** @var list<string> Errors from the last schema() calls (no secrets, SQL errors only). */
        private static array $errors = [];

        /** @var int Statements run through schema() (tests compare this with the SQL log). */
        private static int $ran = 0;

        /** @var array{file:string,stamp:string,version:string,install:callable}|null */
        private static ?array $boot = null;

        /** @var int|null Test-only acting user for adminPage(). */
        private static ?int $actAs = null;

        /** @var array<string,mixed> POST values of the last failed save (for old()). */
        private static array $old = [];

        /** @var bool unautop() filter registered. */
        private static bool $blockHooked = false;

        // ------------------------------------------------------------------
        // Schema
        // ------------------------------------------------------------------

        /**
         * Run CREATE TABLE / CREATE INDEX statements written in the portable subset
         * (SQLite style: INTEGER PRIMARY KEY AUTOINCREMENT, TEXT, INTEGER, REAL,
         * UNIQUE, DEFAULT, IF NOT EXISTS). On MySQL/MariaDB they are translated.
         * Returns false when any statement failed; errors() says why.
         */
        public static function schema(AP_DB $db, string ...$statements): bool
        {
            $ok = true;
            foreach ($statements as $sql) {
                $sql = trim($sql);
                if ($sql === '') {
                    continue;
                }
                self::$ran++;
                $sql = self::prefixNames($db, $sql);
                $driver = $db->getDriver();
                if ($driver === 'mysql' && self::isCreateIndex($sql)) {
                    $res = self::mysqlCreateIndex($db, $sql);
                } else {
                    $res = true;
                    foreach (self::translate($sql, $driver, self::flavor($db)) as $one) {
                        if ($db->query($one) === false) {
                            $res = false;
                            self::$errors[] = (string) $db->lastError();
                            break;
                        }
                    }
                }
                if (!$res) {
                    $ok = false;
                    self::$failed = true;
                }
            }
            return $ok;
        }

        /**
         * Add the site table prefix to a bare table name in CREATE TABLE and CREATE INDEX ... ON
         * (kit 1.1.1). Plugins pass either $db->table('x') or the bare name 'x'; both end up as the
         * prefixed table that $db->insert('x', ...) and uninstall use. Already prefixed names are kept.
         */
        public static function prefixNames(AP_DB $db, string $sql): string
        {
            $prefix = substr($db->table('x'), 0, -1);
            if ($prefix === '') {
                return $sql;
            }
            $fix = static function (array $m) use ($prefix): string {
                $name = $m[3];
                if (str_starts_with($name, $prefix)) {
                    return $m[0];
                }
                return $m[1] . $m[2] . $prefix . $name . $m[4];
            };
            $sql = preg_replace_callback('/^(CREATE\s+TABLE\s+(?:IF\s+NOT\s+EXISTS\s+)?)([`"\[]?)(\w+)([`"\]]?)/i', $fix, $sql) ?? $sql;
            return preg_replace_callback('/^(CREATE\s+(?:UNIQUE\s+)?INDEX\s+(?:IF\s+NOT\s+EXISTS\s+)?[`"\[]?\w+[`"\]]?\s+ON\s+)([`"\[]?)(\w+)([`"\]]?)/i', $fix, $sql) ?? $sql;
        }

        /** @return list<string> */
        public static function errors(): array
        {
            return self::$errors;
        }

        /** Number of statements schema() has run in this request. */
        public static function ran(): int
        {
            return self::$ran;
        }

        /** 'mariadb', 'mysql', 'sqlite' or 'pgsql'. */
        public static function flavor(AP_DB $db): string
        {
            $driver = $db->getDriver();
            if ($driver !== 'mysql') {
                return $driver;
            }
            try {
                $v = (string) $db->pdo()->getAttribute(PDO::ATTR_SERVER_VERSION);
            } catch (Throwable) {
                $v = '';
            }
            return stripos($v, 'mariadb') !== false ? 'mariadb' : 'mysql';
        }

        /**
         * Translate one portable CREATE TABLE for a driver. Pure function (no DB access).
         *
         * @return list<string>
         */
        public static function translate(string $sql, string $driver, string $flavor = 'mariadb'): array
        {
            $sql = rtrim(trim($sql), ';');
            // Always idempotent: install() also runs as a self-heal on later requests.
            $sql = preg_replace('/^CREATE\s+TABLE\s+(?!IF\s+NOT\s+EXISTS\b)/i', 'CREATE TABLE IF NOT EXISTS ', $sql) ?? $sql;
            if ($driver === 'sqlite') {
                return [preg_replace('/^CREATE\s+(UNIQUE\s+)?INDEX\s+(?!IF\s+NOT\s+EXISTS\b)/i', 'CREATE $1INDEX IF NOT EXISTS ', $sql) ?? $sql];
            }
            if (!preg_match('/^CREATE\s+TABLE\s+(IF\s+NOT\s+EXISTS\s+)?([`"\[]?[\w]+[`"\]]?)\s*\((.*)\)\s*(WITHOUT\s+ROWID)?$/is', $sql, $m)) {
                if ($driver === 'pgsql') {
                    return [$sql];
                }
                return [preg_replace('/\bAUTOINCREMENT\b/i', 'AUTO_INCREMENT', $sql) ?? $sql];
            }
            $table = self::unquote($m[2]);
            $ifne = trim($m[1]) !== '' ? 'IF NOT EXISTS ' : '';
            $parts = self::splitTop($m[3]);
            $cols = [];
            $constraints = [];
            foreach ($parts as $p) {
                $p = trim($p);
                if ($p === '') {
                    continue;
                }
                if (preg_match('/^(CONSTRAINT\s+\w+\s+)?(PRIMARY\s+KEY|UNIQUE|FOREIGN\s+KEY|CHECK)\b/i', $p)) {
                    $constraints[] = $p;
                } else {
                    $cols[] = self::parseColumn($p);
                }
            }
            $keyed = [];
            $pkCols = [];
            foreach ($constraints as $c) {
                if (preg_match('/^(?:CONSTRAINT\s+\w+\s+)?(PRIMARY\s+KEY|UNIQUE)\s*\((.*)\)/is', $c, $cm)) {
                    foreach (explode(',', $cm[2]) as $cn) {
                        $cn = self::unquote(trim(preg_replace('/\s+(ASC|DESC|COLLATE\s+\w+)\b.*$/i', '', trim($cn)) ?? ''));
                        $keyed[$cn] = true;
                        if (stripos($cm[1], 'PRIMARY') === 0) {
                            $pkCols[$cn] = true;
                        }
                    }
                }
            }
            if ($driver === 'pgsql') {
                return [self::pgsqlTable($table, $ifne, $cols, $constraints)];
            }
            $defs = [];
            $extraKeys = [];
            $textCols = [];
            foreach ($cols as $c) {
                [$def, $isText] = self::mysqlColumn($c, $flavor, isset($pkCols[$c['name']]));
                if ($isText) {
                    $textCols[$c['name']] = true;
                }
                if ($c['unique'] && !$c['pk']) {
                    $extraKeys[] = 'UNIQUE KEY ' . self::q('uq_' . $c['name']) . ' (' . self::keyPart($c['name'], $isText) . ')';
                }
                $defs[] = $def;
            }
            foreach ($constraints as $c) {
                if (preg_match('/^(?:CONSTRAINT\s+\w+\s+)?(PRIMARY\s+KEY|UNIQUE)\s*\((.*)\)/is', $c, $cm)) {
                    $names = [];
                    foreach (explode(',', $cm[2]) as $cn) {
                        $cn = self::unquote(trim(preg_replace('/\s+(ASC|DESC|COLLATE\s+\w+)\b.*$/i', '', trim($cn)) ?? ''));
                        $isPk = stripos($cm[1], 'PRIMARY') === 0;
                        $names[] = $isPk ? self::q($cn) : self::keyPart($cn, isset($textCols[$cn]));
                    }
                    if (stripos($cm[1], 'PRIMARY') === 0) {
                        $extraKeys[] = 'PRIMARY KEY (' . implode(', ', $names) . ')';
                    } else {
                        $extraKeys[] = 'UNIQUE KEY ' . self::q('uq_' . substr(md5($cm[2]), 0, 8)) . ' (' . implode(', ', $names) . ')';
                    }
                } elseif (preg_match('/^(CONSTRAINT\s+\w+\s+)?CHECK\b/i', $c)) {
                    $extraKeys[] = $c;
                }
                // FOREIGN KEY constraints are dropped: plugin tables reference core ids loosely.
            }
            $body = implode(",\n  ", array_merge($defs, $extraKeys));
            return ['CREATE TABLE ' . $ifne . self::q($table) . " (\n  " . $body . "\n) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci"];
        }

        private static function isCreateIndex(string $sql): bool
        {
            return (bool) preg_match('/^CREATE\s+(UNIQUE\s+)?INDEX\b/i', ltrim($sql));
        }

        /** MySQL/MariaDB CREATE INDEX: idempotent, text columns get a 191-char prefix. */
        private static function mysqlCreateIndex(AP_DB $db, string $sql): bool
        {
            if (!preg_match('/^CREATE\s+(UNIQUE\s+)?INDEX\s+(IF\s+NOT\s+EXISTS\s+)?([`"\[]?\w+[`"\]]?)\s+ON\s+([`"\[]?\w+[`"\]]?)\s*\((.*)\)\s*;?$/is', trim($sql), $m)) {
                self::$errors[] = 'unrecognised CREATE INDEX';
                return false;
            }
            $index = self::unquote($m[3]);
            $table = self::unquote($m[4]);
            $exists = $db->getVar(
                'SELECT COUNT(*) FROM information_schema.STATISTICS WHERE TABLE_SCHEMA = DATABASE() AND TABLE_NAME = ? AND INDEX_NAME = ?',
                [$table, $index]
            );
            if ((int) $exists > 0) {
                return true;
            }
            $types = [];
            foreach ($db->getResults(
                'SELECT COLUMN_NAME, DATA_TYPE FROM information_schema.COLUMNS WHERE TABLE_SCHEMA = DATABASE() AND TABLE_NAME = ?',
                [$table]
            ) as $r) {
                $r = (array) $r;
                $types[strtolower((string) ($r['COLUMN_NAME'] ?? ''))] = strtolower((string) ($r['DATA_TYPE'] ?? ''));
            }
            $parts = [];
            foreach (self::splitTop($m[5]) as $cn) {
                $dir = preg_match('/\s+(ASC|DESC)\s*$/i', $cn, $dm) ? ' ' . strtoupper($dm[1]) : '';
                $cn = self::unquote(trim(preg_replace('/\s+(ASC|DESC|COLLATE\s+\w+)\b.*$/i', '', trim($cn)) ?? ''));
                $isText = in_array($types[strtolower($cn)] ?? '', ['text', 'longtext', 'mediumtext', 'tinytext', 'blob', 'longblob'], true);
                $parts[] = self::keyPart($cn, $isText) . $dir;
            }
            $out = 'CREATE ' . (trim($m[1]) !== '' ? 'UNIQUE ' : '') . 'INDEX ' . self::q($index) . ' ON ' . self::q($table) . ' (' . implode(', ', $parts) . ')';
            if ($db->query($out) === false) {
                self::$errors[] = (string) $db->lastError();
                return false;
            }
            return true;
        }

        /** @return array{name:string,type:string,args:string,pk:bool,auto:bool,unique:bool,notnull:bool,default:?string} */
        private static function parseColumn(string $p): array
        {
            preg_match('/^([`"\[]?[\w]+[`"\]]?)\s*(.*)$/s', $p, $m);
            $name = self::unquote($m[1] ?? $p);
            $rest = $m[2] ?? '';
            $type = 'TEXT';
            $args = '';
            if (preg_match('/^([A-Za-z]+(?:\s+(?:UNSIGNED|PRECISION|VARYING))?)\s*(\([^)]*\))?/', $rest, $tm)
                && !preg_match('/^(PRIMARY|NOT|NULL|DEFAULT|UNIQUE|CHECK|REFERENCES|COLLATE|CONSTRAINT)\b/i', $rest)) {
                $type = strtoupper($tm[1]);
                $args = $tm[2] ?? '';
                $rest = substr($rest, strlen($tm[0]));
            }
            $default = null;
            if (preg_match("/\bDEFAULT\s+('(?:[^']|'')*'|\((?:[^()]|\([^()]*\))*\)|-?[0-9.]+|[A-Za-z_]+)/i", $rest, $dm)) {
                $default = $dm[1];
            }
            return [
                'name' => $name,
                'type' => $type,
                'args' => $args,
                'pk' => (bool) preg_match('/\bPRIMARY\s+KEY\b/i', $rest),
                'auto' => (bool) preg_match('/\bAUTOINCREMENT\b/i', $rest),
                'unique' => (bool) preg_match('/\bUNIQUE\b/i', $rest),
                'notnull' => (bool) preg_match('/\bNOT\s+NULL\b/i', $rest),
                'default' => $default,
            ];
        }

        /** @return array{0:string,1:bool} definition and whether it is a long text column */
        private static function mysqlColumn(array $c, string $flavor, bool $inCompositePk): array
        {
            $t = $c['type'];
            $isText = false;
            $isIntPk = $c['pk'] && in_array($t, ['INTEGER', 'INT', 'BIGINT'], true);
            if ($isIntPk) {
                return [self::q($c['name']) . ' BIGINT NOT NULL AUTO_INCREMENT PRIMARY KEY', false];
            }
            if (in_array($t, ['INTEGER', 'INT', 'BIGINT', 'MEDIUMINT', 'SMALLINT'], true)) {
                $sqlType = 'BIGINT';
            } elseif ($t === 'TINYINT' || $t === 'BOOLEAN' || $t === 'BOOL') {
                $sqlType = 'TINYINT' . ($c['args'] !== '' ? $c['args'] : '(1)');
            } elseif (in_array($t, ['REAL', 'FLOAT', 'DOUBLE', 'DOUBLE PRECISION'], true)) {
                $sqlType = 'DOUBLE';
            } elseif ($t === 'NUMERIC' || $t === 'DECIMAL') {
                $sqlType = 'DECIMAL' . ($c['args'] !== '' ? $c['args'] : '(20,6)');
            } elseif (in_array($t, ['VARCHAR', 'CHAR', 'CHARACTER VARYING'], true)) {
                $sqlType = ($t === 'CHAR' ? 'CHAR' : 'VARCHAR') . ($c['args'] !== '' ? $c['args'] : '(191)');
            } elseif (in_array($t, ['DATETIME', 'DATE', 'TIMESTAMP', 'TIME'], true)) {
                $sqlType = $t;
            } elseif ($t === 'BLOB') {
                $sqlType = 'LONGBLOB';
            } else {
                // TEXT, CLOB, STRING and anything unknown. A text primary key needs a real length.
                if ($c['pk'] || $inCompositePk) {
                    $sqlType = 'VARCHAR(191)';
                } else {
                    $sqlType = 'LONGTEXT';
                    $isText = true;
                }
            }
            $def = self::q($c['name']) . ' ' . $sqlType;
            if ($c['notnull'] || $c['pk'] || $inCompositePk) {
                $def .= ' NOT NULL';
            }
            if ($c['default'] !== null) {
                $d = $c['default'];
                if (strtoupper($d) === 'CURRENT_TIMESTAMP') {
                    if (!in_array($sqlType, ['DATETIME', 'TIMESTAMP'], true)) {
                        $def = self::q($c['name']) . ' DATETIME' . ($c['notnull'] ? ' NOT NULL' : '');
                        $isText = false;
                    }
                    $def .= ' DEFAULT CURRENT_TIMESTAMP';
                } elseif ($isText || $sqlType === 'LONGBLOB') {
                    // MariaDB takes a literal; MySQL 8 needs an expression in parentheses.
                    $def .= $flavor === 'mysql' ? ' DEFAULT (' . trim($d, '()') . ')' : ' DEFAULT ' . $d;
                } else {
                    $def .= ' DEFAULT ' . $d;
                }
            }
            if ($c['pk']) {
                $def .= ' PRIMARY KEY';
            }
            return [$def, $isText];
        }

        private static function pgsqlTable(string $table, string $ifne, array $cols, array $constraints): string
        {
            $defs = [];
            foreach ($cols as $c) {
                if ($c['pk'] && in_array($c['type'], ['INTEGER', 'INT', 'BIGINT'], true)) {
                    $defs[] = '"' . $c['name'] . '" BIGSERIAL PRIMARY KEY';
                    continue;
                }
                $type = match (true) {
                    in_array($c['type'], ['INTEGER', 'INT', 'BIGINT', 'MEDIUMINT', 'SMALLINT', 'TINYINT', 'BOOLEAN', 'BOOL'], true) => 'BIGINT',
                    in_array($c['type'], ['REAL', 'FLOAT', 'DOUBLE'], true) => 'DOUBLE PRECISION',
                    $c['type'] === 'DATETIME' => 'TIMESTAMP',
                    $c['type'] === 'BLOB' => 'BYTEA',
                    in_array($c['type'], ['VARCHAR', 'CHAR'], true) => $c['type'] . $c['args'],
                    default => 'TEXT',
                };
                $d = '"' . $c['name'] . '" ' . $type . ($c['notnull'] ? ' NOT NULL' : '');
                $d .= $c['default'] !== null ? ' DEFAULT ' . $c['default'] : '';
                $d .= $c['pk'] ? ' PRIMARY KEY' : ($c['unique'] ? ' UNIQUE' : '');
                $defs[] = $d;
            }
            foreach ($constraints as $c) {
                if (!preg_match('/FOREIGN\s+KEY/i', $c)) {
                    $defs[] = $c;
                }
            }
            return 'CREATE TABLE ' . $ifne . '"' . $table . '" (' . implode(', ', $defs) . ')';
        }

        private static function keyPart(string $col, bool $isText): string
        {
            return self::q($col) . ($isText ? '(191)' : '');
        }

        private static function q(string $id): string
        {
            return '`' . str_replace('`', '', $id) . '`';
        }

        private static function unquote(string $id): string
        {
            return trim($id, " \t\n\r`\"[]");
        }

        /** @return list<string> split on commas that are not inside parentheses or quotes */
        private static function splitTop(string $s): array
        {
            $out = [];
            $depth = 0;
            $buf = '';
            $quote = '';
            $len = strlen($s);
            for ($i = 0; $i < $len; $i++) {
                $ch = $s[$i];
                if ($quote !== '') {
                    $buf .= $ch;
                    if ($ch === $quote) {
                        $quote = '';
                    }
                    continue;
                }
                if ($ch === "'" || $ch === '"' || $ch === '`') {
                    $quote = $ch;
                } elseif ($ch === '(') {
                    $depth++;
                } elseif ($ch === ')') {
                    $depth--;
                } elseif ($ch === ',' && $depth === 0) {
                    $out[] = $buf;
                    $buf = '';
                    continue;
                }
                $buf .= $ch;
            }
            if (trim($buf) !== '') {
                $out[] = $buf;
            }
            return $out;
        }

        // ------------------------------------------------------------------
        // Portable writes
        // ------------------------------------------------------------------

        /**
         * Insert or update one row keyed by $keys (column => value). Works on every driver
         * (replaces SQLite-only INSERT OR REPLACE and ON CONFLICT). Returns false on error.
         */
        public static function upsert(AP_DB $db, string $table, array $keys, array $data): bool
        {
            $t = $db->table($table);
            $where = [];
            $params = [];
            foreach ($keys as $k => $v) {
                $where[] = self::qd($db, (string) $k) . ' = ?';
                $params[] = $v;
            }
            $n = $db->getVar('SELECT COUNT(*) FROM ' . $t . ' WHERE ' . implode(' AND ', $where), $params);
            if ($n === false || $n === null) {
                return false;
            }
            if ((int) $n > 0) {
                return $data === [] ? true : $db->update($table, $data, $keys) !== false;
            }
            return $db->insert($table, array_merge($data, $keys)) !== false;
        }

        /** Insert a row unless it would break a unique key (replaces INSERT OR IGNORE). */
        public static function insertIgnore(AP_DB $db, string $table, array $data): bool
        {
            $cols = [];
            $ph = [];
            foreach (array_keys($data) as $c) {
                $cols[] = self::qd($db, (string) $c);
                $ph[] = '?';
            }
            $verb = match ($db->getDriver()) {
                'mysql' => 'INSERT IGNORE INTO ',
                'pgsql' => 'INSERT INTO ',
                default => 'INSERT OR IGNORE INTO ',
            };
            $sql = $verb . $db->table($table) . ' (' . implode(', ', $cols) . ') VALUES (' . implode(', ', $ph) . ')';
            if ($db->getDriver() === 'pgsql') {
                $sql .= ' ON CONFLICT DO NOTHING';
            }
            return $db->query($sql, array_values($data)) !== false;
        }

        private static function qd(AP_DB $db, string $col): string
        {
            return $db->quoteIdentifier($col);
        }

        // ------------------------------------------------------------------
        // Install on activation (and self-heal for already active plugins)
        // ------------------------------------------------------------------

        /**
         * Call once from plugin-init.php. $install receives AP_DB and creates the tables
         * (through schema()). It runs on activation and, once per plugin version, on the
         * first request after an upgrade or for a plugin that was active before the kit.
         */
        public static function boot(string $mainFile, string $stampOption, string $version, callable $install): void
        {
            self::$boot = ['file' => $mainFile, 'stamp' => $stampOption, 'version' => $version, 'install' => $install];
            $run = static function () use ($stampOption, $version, $install): void {
                self::install($install, $stampOption, $version);
            };
            if (function_exists('ap_register_activation_hook')) {
                ap_register_activation_hook($mainFile, $run);
            }
            self::hookBlocks();
            if (function_exists('ap_add_action')) {
                ap_add_action('ap_loaded', static function () use ($stampOption, $version, $install): void {
                    if (!class_exists('AP_Options') || (string) AP_Options::get($stampOption, '') === $version) {
                        return;
                    }
                    self::install($install, $stampOption, $version);
                }, 1);
            }
        }

        /** @return array{file:string,stamp:string,version:string,install:callable}|null what boot() registered */
        public static function booted(): ?array
        {
            return self::$boot;
        }

        /** Run the install callback now. True when every schema() statement succeeded. */
        public static function install(callable $install, string $stampOption = '', string $version = '', ?AP_DB $db = null): bool
        {
            if ($db === null) {
                if (!function_exists('ap_db')) {
                    return false;
                }
                $db = ap_db();
            }
            self::$failed = false;
            self::$errors = [];
            try {
                $ret = $install($db);
            } catch (Throwable $e) {
                self::$errors[] = get_class($e) . ': ' . $e->getMessage();
                return false;
            }
            $ok = !self::$failed && $ret !== false;
            if ($ok && $stampOption !== '' && class_exists('AP_Options')) {
                AP_Options::update($stampOption, $version, $db, 'yes');
            }
            return $ok;
        }

        // ------------------------------------------------------------------
        // Settings page
        // ------------------------------------------------------------------

        /** Tests only: make adminPage() act as this user id (null = the logged-in user). */
        public static function actAs(?int $userId): void
        {
            self::$actAs = $userId;
        }

        /** Hidden nonce fields for a settings form. */
        public static function nonceField(string $action): string
        {
            if (function_exists('ap_nonce_field')) {
                return ap_nonce_field($action, '_ap_nonce', false, self::$actAs);
            }
            return '';
        }

        /**
         * Standard ACP settings page. On POST: check $capability for the current user,
         * verify the nonce for $action, call $handle($post, $db, $nonceOk) which returns
         * ['ok' => bool, 'errors' => list<string>]. Then print $render($db, $errors) with a
         * nonce field added to every POST form, and an inline notice.
         *
         * @param array<string,mixed>|null $post   request body (defaults to $_POST)
         * @param string|null              $method request method (defaults to REQUEST_METHOD)
         * @return array{ok: bool|null, errors: list<string>} null ok = nothing was posted
         */
        public static function adminPage(
            string $action,
            callable $render,
            callable $handle,
            string $capability = 'manage_options',
            ?AP_DB $db = null,
            ?array $post = null,
            ?string $method = null,
            ?int $userId = null
        ): array {
            $db = $db ?? (function_exists('ap_db') ? ap_db() : null);
            $method = strtoupper($method ?? (string) ($_SERVER['REQUEST_METHOD'] ?? 'GET'));
            $result = ['ok' => null, 'errors' => []];
            if ($db === null) {
                return $result;
            }
            self::$old = [];
            if ($method === 'POST') {
                $post = $post ?? $_POST;
                $userId = $userId ?? self::$actAs ?? (function_exists('ap_get_current_user_id') ? ap_get_current_user_id() : 0);
                $capOk = $userId > 0 && function_exists('ap_user_can') && ap_user_can($userId, $capability);
                $nonce = is_string($post['_ap_nonce'] ?? null) ? $post['_ap_nonce'] : '';
                $nonceOk = $capOk && $nonce !== '' && function_exists('ap_verify_nonce')
                    && ap_verify_nonce($nonce, $action, $userId) !== false;
                $clean = [];
                foreach ($post as $k => $v) {
                    if (!str_starts_with((string) $k, '_ap_')) {
                        $clean[$k] = $v;
                    }
                }
                if (!$capOk) {
                    $result = ['ok' => false, 'errors' => ['You do not have permission to change these settings.']];
                } else {
                    $r = $handle($clean, $db, $nonceOk);
                    if (is_array($r)) {
                        $result = ['ok' => (bool) ($r['ok'] ?? false), 'errors' => array_values(array_map('strval', (array) ($r['errors'] ?? [])))];
                    } else {
                        $result = ['ok' => (bool) $r, 'errors' => $r ? [] : ['Settings were not saved.']];
                    }
                    if (!$nonceOk && $result['ok'] === false && $result['errors'] === []) {
                        $result['errors'] = ['Security check failed. Reload the page and try again.'];
                    }
                }
            }
            if ($result['ok'] === false && isset($clean)) {
                self::$old = $clean;
            }
            ob_start();
            $render($db, $result['errors']);
            $html = (string) ob_get_clean();
            $field = self::nonceField($action);
            $html = preg_replace_callback('/<form\b[^>]*>/i', static function (array $m) use ($field): string {
                return preg_match('/method\s*=\s*["\']?post/i', $m[0]) ? $m[0] . $field : $m[0];
            }, $html) ?? $html;
            if ($result['ok'] === true) {
                echo '<div class="ap-notice ap-notice--success" role="status"><p>Settings saved.</p></div>';
            } elseif ($result['ok'] === false) {
                // Print each error once: skip the ones render() already shows inline (QA AP-038).
                foreach (array_unique($result['errors']) as $e) {
                    if (!str_contains($html, self::esc($e))) {
                        echo '<div class="ap-notice ap-notice--error" role="alert"><p>' . self::esc($e) . '</p></div>';
                    }
                }
            }
            echo $html;
            return $result;
        }

        public static function esc(string $s): string
        {
            return function_exists('ap_esc_html') ? ap_esc_html($s) : htmlspecialchars($s, ENT_QUOTES, 'UTF-8');
        }

        // ------------------------------------------------------------------
        // Shortcodes and assets
        // ------------------------------------------------------------------

        /** Core passes null content for self-closing shortcodes. */
        public static function content(?string $content): string
        {
            return $content ?? '';
        }

        /**
         * Value the user typed in the last failed save (so the form keeps it), else $default.
         * Use in render(): value="<?= esc(Kit::old('title', $stored)) ?>".
         */
        public static function old(string $key, string $default = ''): string
        {
            $v = self::$old[$key] ?? null;
            return is_scalar($v) ? (string) $v : $default;
        }

        /** Link to this settings page with a nonce for $action (for GET actions such as edit). */
        public static function actionUrl(string $page, string $action, array $args = []): string
        {
            $uid = self::$actAs ?? (function_exists('ap_get_current_user_id') ? ap_get_current_user_id() : 0);
            $nonce = function_exists('ap_create_nonce') ? ap_create_nonce($action, $uid) : '';
            return 'admin.php?' . http_build_query(['page' => $page] + $args + ['_ap_nonce' => $nonce]);
        }

        /**
         * $_GET[$key] when the request carries a valid nonce for $action and the user has
         * $capability; null otherwise. Use for GET actions such as loading a row to edit.
         *
         * @param array<string,mixed>|null $get defaults to $_GET
         */
        public static function verifiedGet(string $action, string $key, string $capability = 'manage_options', ?array $get = null, ?int $userId = null): ?string
        {
            $get = $get ?? $_GET;
            $v = $get[$key] ?? null;
            $nonce = $get['_ap_nonce'] ?? null;
            if (!is_scalar($v) || !is_string($nonce) || $nonce === '') {
                return null;
            }
            $uid = $userId ?? self::$actAs ?? (function_exists('ap_get_current_user_id') ? ap_get_current_user_id() : 0);
            if ($uid <= 0 || !function_exists('ap_user_can') || !ap_user_can($uid, $capability)) {
                return null;
            }
            if (!function_exists('ap_verify_nonce') || ap_verify_nonce($nonce, $action, $uid) === false) {
                return null;
            }
            return (string) $v;
        }

        /**
         * Shortcode attributes with one pair of surrounding quotes removed. The ACP visual
         * editor stores "..." as &quot;...&quot;, which core 0.4.0-beta parses as an unquoted
         * value that keeps the quotes, and splits a multi-word value into extra positional
         * attributes (QA AP-034). This joins those parts back and strips the quotes, including
         * &quot;, &#34;, &#039; and curly quotes. Call it first in every shortcode callback.
         *
         * @param array<int|string,mixed> $atts
         * @return array<int|string,mixed>
         */
        public static function atts(array $atts): array
        {
            $keys = array_keys($atts);
            $out = [];
            $skip = [];
            $n = count($keys);
            for ($i = 0; $i < $n; $i++) {
                if (isset($skip[$i])) {
                    continue;
                }
                $k = $keys[$i];
                $v = $atts[$k];
                if (!is_string($v)) {
                    $out[$k] = $v;
                    continue;
                }
                $v = self::decodeQuotes($v);
                if (is_string($k) && self::quoteAt($v, true) !== '' && !self::wrapped($v)) {
                    for ($j = $i + 1; $j < $n && is_int($keys[$j]); $j++) {
                        $part = self::decodeQuotes((string) $atts[$keys[$j]]);
                        $v .= ' ' . $part;
                        $skip[$j] = true;
                        if (self::quoteAt($part, false) !== '') {
                            break;
                        }
                    }
                }
                if (self::wrapped($v)) {
                    $v = mb_substr($v, 1, mb_strlen($v) - 2);
                }
                if (is_int($k)) {
                    $out[] = $v;
                } else {
                    $out[$k] = $v;
                }
            }
            return $out;
        }

        private static function decodeQuotes(string $v): string
        {
            for ($i = 0; $i < 2 && str_contains($v, '&'); $i++) {
                $v = html_entity_decode($v, ENT_QUOTES | ENT_HTML5, 'UTF-8');
            }
            return $v;
        }

        private static function quoteAt(string $v, bool $start): string
        {
            if ($v === '') {
                return '';
            }
            $c = $start ? mb_substr($v, 0, 1) : mb_substr($v, -1);
            return in_array($c, ['"', "'", "\u{201C}", "\u{201D}", "\u{2018}", "\u{2019}", "\u{2033}", "\u{201E}"], true) ? $c : '';
        }

        private static function wrapped(string $v): bool
        {
            return mb_strlen($v) >= 2 && self::quoteAt($v, true) !== '' && self::quoteAt($v, false) !== '';
        }

        /**
         * Mark block-level shortcode output (div, aside, h2, ul, table ...). The ACP editor
         * stores a shortcode inside <p>, and a block inside <p> is invalid HTML (QA AP-049).
         * unautop() (an ap_the_content filter registered by boot()) closes the paragraph
         * around marked blocks and drops the empty paragraphs left behind.
         */
        public static function block(string $html): string
        {
            return $html === '' ? '' : '<!--ap-kit-block-->' . $html . '<!--/ap-kit-block-->';
        }

        public static function unautop(mixed $html): mixed
        {
            if (!is_string($html) || !str_contains($html, '<!--ap-kit-block-->')) {
                return $html;
            }
            $out = '';
            $rest = $html;
            while (($a = strpos($rest, '<!--ap-kit-block-->')) !== false) {
                $b = strpos($rest, '<!--/ap-kit-block-->', $a);
                if ($b === false) {
                    break;
                }
                $before = $out . substr($rest, 0, $a);
                $open = self::lastMatch('/<p[\s>]/i', $before);
                $close = self::lastMatch('/<\/p>/i', $before);
                $inside = $open > $close;
                $block = substr($rest, $a + 19, $b - $a - 19);
                $out = $before . ($inside ? '</p>' : '') . $block . ($inside ? '<p>' : '');
                $rest = substr($rest, $b + 20);
            }
            $out .= $rest;
            $out = preg_replace('#<p>\s*(?:<br\s*/?>\s*)*</p>#i', '', $out) ?? $out;
            return str_replace(['<!--ap-kit-block-->', '<!--/ap-kit-block-->'], '', $out);
        }

        private static function lastMatch(string $re, string $s): int
        {
            if (preg_match_all($re, $s, $m, PREG_OFFSET_CAPTURE) && $m[0] !== []) {
                return (int) end($m[0])[1];
            }
            return -1;
        }

        private static function hookBlocks(): void
        {
            if (self::$blockHooked || !function_exists('ap_add_filter')) {
                return;
            }
            self::$blockHooked = true;
            ap_add_filter('ap_the_content', [self::class, 'unautop'], 99);
        }

        /** Enqueue a stylesheet shipped in the plugin on every front-end page. */
        public static function style(string $mainFile, string $handle, string $relPath, string $version): void
        {
            if (!function_exists('ap_add_action')) {
                return;
            }
            ap_add_action('ap_enqueue_scripts', static function () use ($mainFile, $handle, $relPath, $version): void {
                if (function_exists('ap_enqueue_style') && function_exists('ap_plugin_url') && function_exists('ap_plugin_basename')) {
                    ap_enqueue_style($handle, ap_plugin_url(ap_plugin_basename($mainFile), $relPath), [], $version);
                }
            });
        }

        // ------------------------------------------------------------------
        // Uninstall
        // ------------------------------------------------------------------

        /** True only while core runs this plugin's uninstall.php. */
        public static function uninstalling(): bool
        {
            return defined('AP_UNINSTALL_PLUGIN');
        }

        /**
         * Drop the plugin tables (unprefixed names) and delete options by option_name:
         * every option starting with $optionPrefix, plus $optionNames.
         */
        public static function uninstall(AP_DB $db, array $tables, string $optionPrefix, array $optionNames = []): bool
        {
            $ok = true;
            foreach ($tables as $t) {
                if ($db->query('DROP TABLE IF EXISTS ' . $db->table((string) $t)) === false) {
                    $ok = false;
                }
            }
            return self::deleteOptions($db, $optionPrefix, $optionNames) && $ok;
        }

        /** Delete options whose option_name starts with $prefix (LIKE wildcards escaped). */
        public static function deleteOptions(AP_DB $db, string $prefix, array $names = []): bool
        {
            $ok = true;
            if ($prefix !== '') {
                $like = strtr($prefix, ['!' => '!!', '%' => '!%', '_' => '!_']) . '%';
                $ok = $db->query('DELETE FROM ' . $db->table('options') . " WHERE option_name LIKE ? ESCAPE '!'", [$like]) !== false;
            }
            foreach ($names as $n) {
                if ($db->delete('options', ['option_name' => (string) $n]) === false) {
                    $ok = false;
                }
            }
            if (class_exists('AP_Options') && method_exists('AP_Options', 'flushCache')) {
                AP_Options::flushCache();
            }
            return $ok;
        }

        // ---- Request context (QA batch 3 AP-080/081: plugins called ap_get_post() with no id, ap_is_single(),
        // ap_current_user_id() ... none of which exist in core). These wrap the real core API.

        /** The post of the main query (a published or previewed single, or the loop post), or null. Before the loop starts it is posts[0]. */
        public static function currentPost(): ?AP_Post
        {
            $post = $GLOBALS['ap_post'] ?? null;
            if (!$post instanceof AP_Post && function_exists('ap_query')) {
                $q = ap_query();
                $post = $q->post ?? ($q->is_singular ? ($q->posts[0] ?? null) : null);
            }
            return $post instanceof AP_Post ? $post : null;
        }

        /** Id of {@see currentPost()}, 0 when there is none. */
        public static function currentPostId(): int
        {
            $post = self::currentPost();
            return $post instanceof AP_Post ? (int) $post->ID : 0;
        }

        /** True on a single post view of the main query (ap_is_single does not exist). */
        public static function isSingle(): bool
        {
            return function_exists('ap_query') && ap_query()->is_single === true && !ap_query()->is_404;
        }

        /** True on any singular view (post, page, other type). */
        public static function isSingular(): bool
        {
            return function_exists('ap_query') && ap_query()->is_singular === true && !ap_query()->is_404;
        }

        /** True when the main query is a feed (ap_is_feed does not exist). */
        public static function isFeed(): bool
        {
            return function_exists('ap_query') && ap_query()->is_feed === true;
        }

        /** Logged-in user id, 0 for guests (core: ap_get_current_user_id). */
        public static function currentUserId(): int
        {
            return function_exists('ap_get_current_user_id') ? (int) ap_get_current_user_id() : 0;
        }

        /** Request path without the query string, always starting with a slash. */
        public static function currentPath(): string
        {
            $path = (string) parse_url((string) ($_SERVER['REQUEST_URI'] ?? '/'), PHP_URL_PATH);
            return $path === '' ? '/' : $path;
        }
    }
}
