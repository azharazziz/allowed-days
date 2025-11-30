<?php

namespace Azharazziz\AllowedDays;

/**
 * Helper class for AllowedDays validation
 */
class AllowedDaysHelper
{
    /**
     * Check if a date is allowed based on allowed days
     *
     * @param string|int $date Date (format Y-m-d or timestamp)
     * @param array $allowedDays Array of allowed days (1-7)
     * @return bool
     *
     * @example
     * AllowedDaysHelper::isAllowedDay('2024-11-30', [1, 2, 3, 4, 5]); // Monday-Friday
     * AllowedDaysHelper::isAllowedDay(time(), [1, 3, 5]); // Monday, Wednesday, Friday
     */
    public static function isAllowedDay($date, array $allowedDays): bool
    {
        try {
            if (is_numeric($date)) {
                $dateTime = new \DateTime();
                $dateTime->setTimestamp((int) $date);
            } else {
                $dateTime = new \DateTime((string) $date);
            }

            $dayOfWeek = (int) $dateTime->format('N');
            return in_array($dayOfWeek, $allowedDays);
        } catch (\Exception $e) {
            return false;
        }
    }

    /**
     * Validate using rule string format
     *
     * @param string|int $date Date (format Y-m-d or timestamp)
     * @param string $rule Rule in format: allowed_days:1,2,3,4,5
     * @return bool
     *
     * @example
     * AllowedDaysHelper::validate('2024-11-30', 'allowed_days:1,2,3,4,5'); // Monday-Friday
     */
    public static function validate($date, string $rule): bool
    {
        return AllowedDaysRule::validate($date, $rule);
    }

    /**
     * Check if a date is a holiday (opposite of allowed days)
     *
     * @param string|int $date Date (format Y-m-d or timestamp)
     * @param array $workDays Array of work days (1-7)
     * @return bool
     *
     * @example
     * AllowedDaysHelper::isHoliday('2024-12-01', [1, 2, 3, 4, 5]); // Returns true if it's a holiday
     */
    public static function isHoliday($date, array $workDays): bool
    {
        return !self::isAllowedDay($date, $workDays);
    }

    /**
     * Get day of week for a specific date
     *
     * @param string|int $date Date (format Y-m-d or timestamp)
     * @return int|null Day (1-7) or null if invalid
     *
     * @example
     * AllowedDaysHelper::getDayOfWeek('2024-11-30'); // Returns 6 (Saturday)
     */
    public static function getDayOfWeek($date): ?int
    {
        try {
            if (is_numeric($date)) {
                $dateTime = new \DateTime();
                $dateTime->setTimestamp((int) $date);
            } else {
                $dateTime = new \DateTime((string) $date);
            }

            return (int) $dateTime->format('N');
        } catch (\Exception $e) {
            return null;
        }
    }

    /**
     * Get day name from a date
     *
     * @param string|int $date Date (format Y-m-d or timestamp)
     * @return string|null
     *
     * @example
     * AllowedDaysHelper::getDayName('2024-11-30'); // Returns 'Saturday'
     */
    public static function getDayName($date): ?string
    {
        $day = self::getDayOfWeek($date);
        return $day !== null ? Lang::getDayName($day) : null;
    }

    /**
     * Parse rule string to array of days
     *
     * @param string $rule Rule in format: allowed_days:1,2,3,4,5
     * @return array Array of allowed days
     *
     * @example
     * AllowedDaysHelper::parseRule('allowed_days:1,2,3,4,5'); // [1, 2, 3, 4, 5]
     */
    public static function parseRule(string $rule): array
    {
        if (!str_contains($rule, ':')) {
            return [];
        }

        $parts = explode(':', $rule);
        if (count($parts) !== 2) {
            return [];
        }

        $daysString = $parts[1];
        $days = array_map('trim', explode(',', $daysString));
        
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
     * Get user-friendly validation message
     *
     * @param string $rule Rule in format: allowed_days:1,2,3,4,5
     * @return string
     *
     * @example
     * AllowedDaysHelper::getReadableMessage('allowed_days:1,2,3,4,5');
     * // Output: "Only allowed on: Monday, Tuesday, Wednesday, Thursday, Friday"
     */
    public static function getReadableMessage(string $rule): string
    {
        $allowedDays = self::parseRule($rule);
        
        if (empty($allowedDays)) {
            return Lang::get('invalid_rule');
        }

        $dayNames = array_map(
            fn($day) => Lang::getDayName($day),
            $allowedDays
        );

        return Lang::get('only_allowed_on', [
            'days' => implode(', ', $dayNames),
        ]);
    }
}
