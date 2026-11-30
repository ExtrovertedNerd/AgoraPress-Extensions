<?php
declare(strict_types=1);

class AP_Old_Post_Notice_Age
{
    public static function isOld(string $published, int $days, string $now): bool
    {
        if ($days < 1) {
            return false;
        }
        $pubTs = strtotime($published);
        $nowTs = strtotime($now);
        if ($pubTs === false || $nowTs === false) {
            return false;
        }
        $diffDays = ($nowTs - $pubTs) / 86400;
        return $diffDays > $days;
    }

    public static function years(string $published, string $now): int
    {
        try {
            $pub = new DateTime($published);
            $nowDt = new DateTime($now);
            if ($nowDt < $pub) {
                return 0;
            }
            $interval = $nowDt->diff($pub);
            return (int) $interval->y;
        } catch (\Exception $e) {
            return 0;
        }
    }

    public static function validDays(string $v): bool
    {
        if (!ctype_digit($v)) {
            return false;
        }
        $num = (int) $v;
        return $num >= 1 && $num <= 36500;
    }

    public static function message(string $tpl, string $published, string $now): string
    {
        $years = self::years($published, $now);
        $date = date('Y-m-d', strtotime($published));
        return str_replace(['{years}', '{date}'], [(string) $years, $date], $tpl);
    }
}
