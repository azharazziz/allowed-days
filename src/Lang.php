<?php

namespace Azharazziz\AllowedDays;

/**
 * Language/Translation Manager
 * Supports multiple languages with English as the default language
 */
class Lang
{
    /**
     * Current language
     */
    private static string $currentLang = 'en';

    /**
     * Available translations
     */
    private static array $translations = [
        'en' => [
            'day_names' => [
                1 => 'Monday',
                2 => 'Tuesday',
                3 => 'Wednesday',
                4 => 'Thursday',
                5 => 'Friday',
                6 => 'Saturday',
                7 => 'Sunday',
            ],
            'messages' => [
                'validation_failed' => 'Validation failed.',
                'only_allowed_on' => 'Only allowed on: :days',
                'attribute_only_allowed_on' => 'The :attribute field is only allowed on: :days.',
                'invalid_rule' => 'Invalid rule format.',
                'unknown_day' => 'Unknown',
            ],
        ],
        'id' => [
            'day_names' => [
                1 => 'Senin',
                2 => 'Selasa',
                3 => 'Rabu',
                4 => 'Kamis',
                5 => 'Jumat',
                6 => 'Sabtu',
                7 => 'Minggu',
            ],
            'messages' => [
                'validation_failed' => 'Validasi gagal.',
                'only_allowed_on' => 'Hanya diizinkan pada: :days',
                'attribute_only_allowed_on' => 'Field :attribute hanya diizinkan pada: :days.',
                'invalid_rule' => 'Format rule tidak valid.',
                'unknown_day' => 'Tidak diketahui',
            ],
        ],
    ];

    /**
     * Set current language
     *
     * @param string $lang Language code (e.g., 'en', 'id')
     * @return void
     */
    public static function setLang(string $lang): void
    {
        if (isset(self::$translations[$lang])) {
            self::$currentLang = $lang;
        }
    }

    /**
     * Get current language
     *
     * @return string
     */
    public static function getLang(): string
    {
        return self::$currentLang;
    }

    /**
     * Get day name by number
     *
     * @param int $dayNumber Day number (1-7)
     * @return string
     */
    public static function getDayName(int $dayNumber): string
    {
        $dayNames = self::$translations[self::$currentLang]['day_names'] ?? [];
        return $dayNames[$dayNumber] ?? self::$translations[self::$currentLang]['messages']['unknown_day'];
    }

    /**
     * Get translated message
     *
     * @param string $key Message key
     * @param array $replacements Replacements for placeholders (:key => value)
     * @return string
     */
    public static function get(string $key, array $replacements = []): string
    {
        $message = self::$translations[self::$currentLang]['messages'][$key] ?? '';

        if (empty($message)) {
            // Fallback to English if key not found
            $message = self::$translations['en']['messages'][$key] ?? $key;
        }

        // Replace placeholders
        foreach ($replacements as $placeholder => $value) {
            $message = str_replace(':' . $placeholder, $value, $message);
        }

        return $message;
    }

    /**
     * Get all day names
     *
     * @return array
     */
    public static function getAllDayNames(): array
    {
        return self::$translations[self::$currentLang]['day_names'] ?? self::$translations['en']['day_names'];
    }

    /**
     * Add custom translation
     *
     * @param string $lang Language code
     * @param string $type Type of translation ('day_names' or 'messages')
     * @param array $translations
     * @return void
     */
    public static function addTranslation(string $lang, string $type, array $translations): void
    {
        if (!isset(self::$translations[$lang])) {
            self::$translations[$lang] = ['day_names' => [], 'messages' => []];
        }

        if (in_array($type, ['day_names', 'messages'])) {
            self::$translations[$lang][$type] = array_merge(
                self::$translations[$lang][$type] ?? [],
                $translations
            );
        }
    }

    /**
     * Get all available languages
     *
     * @return array
     */
    public static function getAvailableLangs(): array
    {
        return array_keys(self::$translations);
    }
}
