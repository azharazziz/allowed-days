<?php

/**
 * AllowedDays Package Usage Examples
 */

require_once __DIR__ . '/vendor/autoload.php';

use Azharazziz\AllowedDays\AllowedDaysHelper;
use Azharazziz\AllowedDays\AllowedDaysRule;
use Azharazziz\AllowedDays\Lang;

echo "=== ALLOWED DAYS VALIDATION EXAMPLES ===\n\n";

// Set language to English (default)
Lang::setLang('en');

// Example 1: Work Days Validation (Monday - Friday)
echo "1. Work Days Validation (Monday - Friday)\n";
$date = '2024-12-02'; // Monday
$result = AllowedDaysHelper::validate($date, 'allowed_days:1,2,3,4,5');
echo "Date: $date\n";
echo "Day: " . AllowedDaysHelper::getDayName($date) . "\n";
echo "Valid: " . ($result ? 'Yes' : 'No') . "\n";
echo "Message: " . AllowedDaysHelper::getReadableMessage('allowed_days:1,2,3,4,5') . "\n\n";

// Example 2: Validation with Array Days
echo "2. Validation with Array Days\n";
$allowedDays = [1, 3, 5]; // Monday, Wednesday, Friday
$date = '2024-12-04'; // Wednesday
$result = AllowedDaysHelper::isAllowedDay($date, $allowedDays);
echo "Date: $date\n";
echo "Day: " . AllowedDaysHelper::getDayName($date) . "\n";
echo "Allowed days: Monday, Wednesday, Friday\n";
echo "Valid: " . ($result ? 'Yes' : 'No') . "\n\n";

// Example 3: Holiday Check (Opposite of Work Days)
echo "3. Holiday Check (Opposite of Work Days)\n";
$workDays = [1, 2, 3, 4, 5]; // Work days
$date = '2024-12-07'; // Saturday
$isHoliday = AllowedDaysHelper::isHoliday($date, $workDays);
echo "Date: $date\n";
echo "Day: " . AllowedDaysHelper::getDayName($date) . "\n";
echo "Is holiday: " . ($isHoliday ? 'Yes' : 'No') . "\n\n";

// Example 4: Specific Day Validation (Only Sunday)
echo "4. Specific Day Validation (Only Sunday)\n";
$allowedDays = [7]; // Only Sunday
$date = '2024-12-08'; // Sunday
$result = AllowedDaysHelper::isAllowedDay($date, $allowedDays);
echo "Date: $date\n";
echo "Day: " . AllowedDaysHelper::getDayName($date) . "\n";
echo "Valid (only Sunday): " . ($result ? 'Yes' : 'No') . "\n\n";

// Example 5: Get Day Information
echo "5. Get Day Information\n";
$date = '2024-11-30';
echo "Date: $date\n";
echo "Day: " . AllowedDaysHelper::getDayName($date) . "\n";
echo "Day Code: " . AllowedDaysHelper::getDayOfWeek($date) . "\n";
echo "All Days:\n";
foreach (AllowedDaysRule::getAllDayNames() as $code => $name) {
    echo "  $code = $name\n";
}
echo "\n";

// Example 6: Parse Rule String
echo "6. Parse Rule String\n";
$rule = 'allowed_days:1,2,3,4,5';
$days = AllowedDaysHelper::parseRule($rule);
echo "Rule: $rule\n";
echo "Parsed days: " . implode(', ', $days) . "\n";
echo "Message: " . AllowedDaysHelper::getReadableMessage($rule) . "\n\n";

// Example 7: Validation with Timestamp
echo "7. Validation with Timestamp\n";
$timestamp = strtotime('2024-12-09 10:30:00'); // Monday
$result = AllowedDaysHelper::validate($timestamp, 'allowed_days:1,2,3,4,5');
echo "Timestamp: $timestamp\n";
echo "Day: " . AllowedDaysHelper::getDayName($timestamp) . "\n";
echo "Valid (work days): " . ($result ? 'Yes' : 'No') . "\n\n";

// Example 8: Using Indonesian Language
echo "8. Using Indonesian Language\n";
Lang::setLang('id');
$date = '2024-12-02';
echo "Current Language: " . Lang::getLang() . "\n";
echo "Date: $date\n";
echo "Day: " . AllowedDaysHelper::getDayName($date) . "\n";
echo "Message: " . AllowedDaysHelper::getReadableMessage('allowed_days:1,2,3,4,5') . "\n\n";

// Example 9: Get Available Languages
echo "9. Available Languages\n";
Lang::setLang('en');
$langs = Lang::getAvailableLangs();
echo "Available languages: " . implode(', ', $langs) . "\n\n";

// Example 10: Custom Translation
echo "10. Custom Translation (Spanish)\n";
Lang::addTranslation('es', 'day_names', [
    1 => 'Lunes',
    2 => 'Martes',
    3 => 'Miércoles',
    4 => 'Jueves',
    5 => 'Viernes',
    6 => 'Sábado',
    7 => 'Domingo',
]);

Lang::addTranslation('es', 'messages', [
    'only_allowed_on' => 'Solo permitido en: :days',
]);

Lang::setLang('es');
$date = '2024-12-02';
echo "Current Language: " . Lang::getLang() . "\n";
echo "Date: $date\n";
echo "Day: " . AllowedDaysHelper::getDayName($date) . "\n";
echo "Message: " . AllowedDaysHelper::getReadableMessage('allowed_days:1,2,3,4,5') . "\n";
