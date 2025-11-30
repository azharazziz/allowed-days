<?php

namespace Azharazziz\AllowedDays;

/**
 * Validation rule for allowed days
 * Format: allowed_days:1,2,3,4,5
 * 1 = Monday, 2 = Tuesday, 3 = Wednesday, 4 = Thursday, 5 = Friday, 6 = Saturday, 7 = Sunday
 * ISO 8601 Standard: 1 = Monday, 7 = Sunday
 */
class AllowedDaysRule
{
    /**
     * Rule name
     */
    public const RULE_NAME = 'allowed_days';

    /**
     * Validate if a date has one of the allowed days
     *
     * @param mixed $value Value to validate (timestamp or date string)
     * @param string $rule Rule in format: allowed_days:1,2,3,4,5
     * @return bool
     */
    public static function validate($value, string $rule): bool
    {
        // Parse rule to get allowed days
        $allowedDays = self::parseRule($rule);

        if (empty($allowedDays)) {
            return false;
        }

        // Get day of week from value
        $dayOfWeek = self::getDayOfWeek($value);

        if ($dayOfWeek === null) {
            return false;
        }

        return in_array($dayOfWeek, $allowedDays);
    }

    /**
     * Parse rule to extract allowed days
     *
     * @param string $rule
     * @return array
     */
    private static function parseRule(string $rule): array
    {
        // Format: allowed_days:1,2,3,4,5
        if (!str_contains($rule, ':')) {
            return [];
        }

        $parts = explode(':', $rule);
        if (count($parts) !== 2) {
            return [];
        }

        $daysString = $parts[1];
        $days = array_map('trim', explode(',', $daysString));
        
        // Filter only valid days (1-7)
        $allowedDays = [];
        foreach ($days as $day) {
            if (is_numeric($day)) {
                $dayNum = (int) $day;
                if ($dayNum >= 1 && $dayNum <= 7) {
                    $allowedDays[] = $dayNum;
                }
            }
        }

        return array_unique($allowedDays);
    }

    /**
     * Get day of week from a date (1-7)
     * 1 = Monday, 7 = Sunday (ISO 8601 standard)
     *
     * @param mixed $value Timestamp or date string (format: Y-m-d or timestamp)
     * @return int|null
     */
    private static function getDayOfWeek($value): ?int
    {
        try {
            if (is_numeric($value)) {
                // Assume it's a timestamp
                $date = new \DateTime();
                $date->setTimestamp((int) $value);
            } else {
                // Assume it's a date string
                $date = new \DateTime((string) $value);
            }

            // Use format 'N' to get ISO 8601 day of week (1=Monday, 7=Sunday)
            return (int) $date->format('N');
        } catch (\Exception $e) {
            return null;
        }
    }

    /**
     * Get error message
     *
     * @param string $attribute
     * @param string $rule
     * @return string
     */
    public static function getMessage(string $attribute, string $rule): string
    {
        $allowedDays = self::parseRule($rule);
        $dayNames = array_map(
            fn($day) => Lang::getDayName($day),
            $allowedDays
        );

        return Lang::get('attribute_only_allowed_on', [
            'attribute' => $attribute,
            'days' => implode(', ', $dayNames),
        ]);
    }

    /**
     * Get day name by number
     *
     * @param int $dayNumber
     * @return string
     */
    public static function getDayName(int $dayNumber): string
    {
        return Lang::getDayName($dayNumber);
    }

    /**
     * Get all day names
     *
     * @return array
     */
    public static function getAllDayNames(): array
    {
        return Lang::getAllDayNames();
    }
}
