# AllowedDays - Validation Package

A PHP package for validating allowed days of the week. Support multiple languages including English (default) and Indonesian.

## Installation

```bash
composer require azharazziz/allowed-days
```

## Basic Usage

### Using AllowedDaysHelper (Simplest Way)

```php
use Azharazziz\AllowedDays\AllowedDaysHelper;
use Azharazziz\AllowedDays\Lang;

// Validate using rule string format
AllowedDaysHelper::validate('2024-11-30', 'allowed_days:1,2,3,4,5'); // true/false

// Validate using array of days
AllowedDaysHelper::isAllowedDay('2024-11-30', [1, 2, 3, 4, 5]); // true/false

// With timestamp
AllowedDaysHelper::isAllowedDay(time(), [1, 2, 3, 4, 5]); // true/false

// Check if holiday
AllowedDaysHelper::isHoliday('2024-11-30', [1, 2, 3, 4, 5]); // true if holiday

// Get day name
AllowedDaysHelper::getDayName('2024-11-30'); // 'Saturday'

// Get user-friendly message
AllowedDaysHelper::getReadableMessage('allowed_days:1,2,3,4,5');
// Output: "Only allowed on: Monday, Tuesday, Wednesday, Thursday, Friday"
```

### Using AllowedDaysRule (More Control)

```php
use Azharazziz\AllowedDays\AllowedDaysRule;

// Validate
AllowedDaysRule::validate('2024-11-30', 'allowed_days:1,2,3,4,5'); // true/false

// Get error message
AllowedDaysRule::getMessage('date', 'allowed_days:1,2,3,4,5');

// Get day name
AllowedDaysRule::getDayName(1); // 'Monday'
AllowedDaysRule::getDayName(6); // 'Saturday'

// Get all day names
AllowedDaysRule::getAllDayNames();
// Output: [1 => 'Monday', 2 => 'Tuesday', ..., 7 => 'Sunday']
```

### Laravel Integration

```php
use Azharazziz\AllowedDays\AllowedDays;

// In validation rules
$validated = $request->validate([
    'booking_date' => ['required', 'date', new AllowedDays('1,2,3,4,5')],
    // or
    'delivery_date' => ['required', 'date', new AllowedDays([1, 2, 3, 4, 5])],
]);
```

## Day Codes (1-7)

| Code | Day |
|------|-----|
| 1 | Monday |
| 2 | Tuesday |
| 3 | Wednesday |
| 4 | Thursday |
| 5 | Friday |
| 6 | Saturday |
| 7 | Sunday |

## Language Support

The package uses a `Lang` class for managing translations. Currently supports **English** (default) and **Indonesian**.

### Change Language

```php
use Azharazziz\AllowedDays\Lang;

// Set to Indonesian
Lang::setLang('id');

// Set back to English
Lang::setLang('en');

// Get current language
Lang::getLang(); // 'en' or 'id'

// Get available languages
Lang::getAvailableLangs(); // ['en', 'id']
```

### Add Custom Translation

```php
use Azharazziz\AllowedDays\Lang;

// Add Spanish translation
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
    'attribute_only_allowed_on' => 'El campo :attribute solo está permitido en: :days.',
]);

Lang::setLang('es');
```

## Implementation Examples

### Example 1: Work Days Validation (Monday - Friday)

```php
use Azharazziz\AllowedDays\AllowedDaysHelper;

$date = '2024-12-02'; // Monday

if (AllowedDaysHelper::validate($date, 'allowed_days:1,2,3,4,5')) {
    echo "Delivery can be made on business days";
} else {
    echo "Delivery cannot be made on weekends";
}
```

### Example 2: Holiday Check (Opposite of Work Days)

```php
use Azharazziz\AllowedDays\AllowedDaysHelper;

$date = '2024-12-07'; // Saturday
$workDays = [1, 2, 3, 4, 5]; // Business days

if (AllowedDaysHelper::isHoliday($date, $workDays)) {
    echo "No transaction allowed on holidays";
}
```

### Example 3: Specific Day Validation

```php
use Azharazziz\AllowedDays\AllowedDaysHelper;

// Only Monday, Wednesday, and Friday
$allowedDays = [1, 3, 5];

if (AllowedDaysHelper::isAllowedDay('2024-12-04', $allowedDays)) {
    echo "Schedule available"; // Wednesday
}
```

### Example 4: Get Day Information

```php
use Azharazziz\AllowedDays\AllowedDaysHelper;

$date = '2024-11-30';

echo "Day: " . AllowedDaysHelper::getDayName($date); // Saturday
echo "Code: " . AllowedDaysHelper::getDayOfWeek($date); // 6
```

## Features

✅ Validate allowed days with string rule format  
✅ Support array of days  
✅ Support timestamp and string date formats  
✅ Support various date formats (Y-m-d, and other valid formats)  
✅ Laravel Rule integration  
✅ Multi-language support (English as default, Indonesian)  
✅ Add custom translations easily  
✅ Get day names in different languages  

## Rule Format

```
allowed_days:1          // Only Monday
allowed_days:1,5        // Monday and Friday
allowed_days:1,2,3,4,5  // Monday - Friday (business days)
allowed_days:6,7        // Saturday and Sunday (weekends)
```

## API Reference

### Lang Class

- `setLang(string $lang)` - Set current language
- `getLang()` - Get current language
- `getDayName(int $dayNumber)` - Get day name by number
- `get(string $key, array $replacements = [])` - Get translated message
- `getAllDayNames()` - Get all day names in current language
- `addTranslation(string $lang, string $type, array $translations)` - Add custom translation
- `getAvailableLangs()` - Get all available language codes

### AllowedDaysHelper Class

- `isAllowedDay($date, array $allowedDays)` - Check if date is allowed
- `validate($date, string $rule)` - Validate using rule format
- `isHoliday($date, array $workDays)` - Check if date is holiday
- `getDayOfWeek($date)` - Get day of week (1-7)
- `getDayName($date)` - Get day name for date
- `parseRule(string $rule)` - Parse rule string to array of days
- `getReadableMessage(string $rule)` - Get user-friendly message

### AllowedDaysRule Class

- `validate($value, string $rule)` - Validate value
- `getMessage(string $attribute, string $rule)` - Get error message
- `getDayName(int $dayNumber)` - Get day name
- `getAllDayNames()` - Get all day names

### AllowedDays Class (Laravel)

- `__construct($days)` - Constructor accepts string or array
- `passes($attribute, $value)` - Passes method for Laravel Rule
- `message()` - Message method for Laravel Rule

## License

MIT
