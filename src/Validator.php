<?php

namespace Azharazziz\AllowedDays;

/**
 * Validator for Laravel / Other Frameworks
 * 
 * Usage in Laravel:
 * 'date' => 'required|allowed_days:1,2,3,4,5'
 */
class Validator
{
    /**
     * Validate allowed days (for Laravel Rule)
     *
     * @param mixed $value
     * @param string $rule Format: allowed_days:1,2,3,4,5
     * @return bool
     *
     * Usage:
     * Validator::make($data, [
     *     'date' => ['required', 'date', new AllowedDays('1,2,3,4,5')]
     * ]);
     */
    public static function validateAllowedDays($value, string $rule): bool
    {
        return AllowedDaysRule::validate($value, $rule);
    }
}

/**
 * Rule class for Laravel
 * 
 * Usage:
 * new AllowedDays('1,2,3,4,5')
 * or
 * new AllowedDays([1, 2, 3, 4, 5])
 */
class AllowedDays
{
    protected $allowedDays = [];

    /**
     * Constructor
     *
     * @param array|string $days Array of days (1-7) or string 'N,N,N'
     */
    public function __construct($days)
    {
        if (is_string($days)) {
            $this->allowedDays = AllowedDaysHelper::parseRule('allowed_days:' . $days);
        } elseif (is_array($days)) {
            $this->allowedDays = array_unique(
                array_filter($days, fn($d) => is_int($d) && $d >= 1 && $d <= 7)
            );
        }
    }

    /**
     * Passes for Laravel Rule interface
     *
     * @param string $attribute
     * @param mixed $value
     * @return bool
     */
    public function passes($attribute, $value)
    {
        return AllowedDaysHelper::isAllowedDay($value, $this->allowedDays);
    }

    /**
     * Message for Laravel
     *
     * @return string
     */
    public function message()
    {
        $dayNames = array_map(
            fn($day) => Lang::getDayName($day),
            $this->allowedDays
        );

        return Lang::get('only_allowed_on', [
            'days' => implode(', ', $dayNames),
        ]) . '.';
    }
}
