<?php
declare(strict_types=1);

class AP_Post_Summary_Rules
{
    public const MAX_POINTS = 10;

    /** Every non-blank line, trimmed. */
    public static function allPoints(string $raw): array
    {
        $raw = str_replace(["\r\n", "\r"], "\n", $raw);
        $result = [];
        foreach (explode("\n", $raw) as $line) {
            $trimmed = trim($line);
            if ($trimmed !== '') {
                $result[] = $trimmed;
            }
        }
        return $result;
    }

    /** The points that are shown: at most MAX_POINTS. */
    public static function points(string $raw): array
    {
        return array_slice(self::allPoints($raw), 0, self::MAX_POINTS);
    }

    public static function validate(int $postId, string $points, string $heading): array
    {
        $errors = [];
        if ($postId < 1) {
            $errors[] = 'Post ID must be positive.';
        }
        // Lengths count characters, not bytes (QA AP-105); every line is checked, none is cut off silently (QA AP-106).
        $parsedPoints = self::allPoints($points);
        if (empty($parsedPoints)) {
            $errors[] = 'At least one point is required.';
        } else {
            if (count($parsedPoints) > self::MAX_POINTS) {
                $errors[] = 'At most ' . self::MAX_POINTS . ' points are allowed.';
            }
            foreach ($parsedPoints as $p) {
                if (mb_strlen($p) > 300) {
                    $errors[] = 'Each point must be 300 characters or less.';
                    break;
                }
            }
        }
        if (mb_strlen($heading) > 80) {
            $errors[] = 'Heading must be 80 characters or less.';
        }
        return $errors;
    }
}
