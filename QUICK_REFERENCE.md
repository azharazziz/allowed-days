# 🚀 AllowedDays Quick Reference Guide

## Installation
```bash
composer require azharazziz/allowed-days
```

## Basic Validation

### English (Default)
```php
use Azharazziz\AllowedDays\AllowedDaysHelper;

// Simple validation
AllowedDaysHelper::validate('2024-12-02', 'allowed_days:1,2,3,4,5'); // true

// Get day name
AllowedDaysHelper::getDayName('2024-12-02'); // 'Monday'

// Get message
AllowedDaysHelper::getReadableMessage('allowed_days:1,2,3,4,5');
// "Only allowed on: Monday, Tuesday, Wednesday, Thursday, Friday"
```

### Indonesian
```php
use Azharazziz\AllowedDays\Lang;

Lang::setLang('id');
AllowedDaysHelper::getDayName('2024-12-02'); // 'Senin'
```

## Day Codes

| Code | English | Indonesian |
|------|---------|------------|
| 1 | Monday | Senin |
| 2 | Tuesday | Selasa |
| 3 | Wednesday | Rabu |
| 4 | Thursday | Kamis |
| 5 | Friday | Jumat |
| 6 | Saturday | Sabtu |
| 7 | Sunday | Minggu |

## Rule Format

```
allowed_days:1              // Only Monday
allowed_days:1,2,3,4,5      // Monday to Friday (work days)
allowed_days:6,7            // Saturday and Sunday (weekends)
allowed_days:1,3,5          // Monday, Wednesday, Friday
```

## AllowedDaysHelper Methods

```php
// Check if allowed
isAllowedDay($date, $allowedDays): bool

// Validate with rule
validate($date, $rule): bool

// Check if holiday
isHoliday($date, $workDays): bool

// Get day of week (1-7)
getDayOfWeek($date): ?int

// Get day name
getDayName($date): ?string

// Parse rule string
parseRule($rule): array

// Get readable message
getReadableMessage($rule): string
```

## Lang Methods

```php
// Set language
Lang::setLang('id'); // or 'en'

// Get current language
Lang::getLang(): string

// Get day name
Lang::getDayName(1): string // 'Monday' or 'Senin'

// Get translated message
Lang::get('only_allowed_on', ['days' => 'Monday, Friday']): string

// Get all day names
Lang::getAllDayNames(): array

// Add custom language
Lang::addTranslation('es', 'day_names', [
    1 => 'Lunes', 2 => 'Martes', // ...
]);

// Available languages
Lang::getAvailableLangs(): array
```

## Laravel Integration

```php
use Azharazziz\AllowedDays\AllowedDays;

$request->validate([
    'booking_date' => ['required', 'date', new AllowedDays('1,2,3,4,5')],
]);
```

## Common Use Cases

### Work Days Only
```php
AllowedDaysHelper::validate($date, 'allowed_days:1,2,3,4,5')
```

### Weekends Only
```php
AllowedDaysHelper::validate($date, 'allowed_days:6,7')
```

### Specific Days
```php
AllowedDaysHelper::isAllowedDay($date, [1, 3, 5]) // Mon, Wed, Fri
```

### Holiday Check
```php
AllowedDaysHelper::isHoliday($date, [1,2,3,4,5]) // Weekend?
```

### Get Day Name
```php
AllowedDaysHelper::getDayName($date) // Returns day name
```

### Validate Array
```php
$days = [1, 2, 3, 4, 5];
AllowedDaysHelper::isAllowedDay('2024-12-02', $days)
```

## Multi-Language Support

### English (Default - No Setup Needed)
```php
AllowedDaysHelper::getDayName('2024-12-02') // Monday
```

### Indonesian
```php
Lang::setLang('id');
AllowedDaysHelper::getDayName('2024-12-02') // Senin
```

### Add Spanish
```php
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
```

## Date Formats Supported

```php
// String format
AllowedDaysHelper::validate('2024-12-02', 'allowed_days:1,2,3,4,5')

// Timestamp
AllowedDaysHelper::validate(time(), 'allowed_days:1,2,3,4,5')

// Any valid DateTime format
AllowedDaysHelper::validate('12/02/2024', 'allowed_days:1,2,3,4,5')
AllowedDaysHelper::validate('2024-12-02 10:30:00', 'allowed_days:1,2,3,4,5')
```

## Error Handling

```php
$result = AllowedDaysHelper::validate($date, $rule);

if ($result) {
    echo "Valid!";
} else {
    echo AllowedDaysHelper::getReadableMessage($rule);
}
```

## Conditional Validation

```php
use Azharazziz\AllowedDays\AllowedDaysHelper;

// Work days only
if (AllowedDaysHelper::validate($date, 'allowed_days:1,2,3,4,5')) {
    // Process work day logic
} elseif (AllowedDaysHelper::isHoliday($date, [1,2,3,4,5])) {
    // Handle weekend/holiday
}
```

## Laravel Validation Rule

```php
use Azharazziz\AllowedDays\AllowedDays;

// Custom rule
$rules = [
    'booking_date' => [
        'required',
        'date',
        new AllowedDays('1,2,3,4,5'), // Work days only
    ],
];

$validated = $request->validate($rules);
```

## Get Info

```php
use Azharazziz\AllowedDays\AllowedDaysHelper;
use Azharazziz\AllowedDays\AllowedDaysRule;

// Day of week (1-7)
$day = AllowedDaysHelper::getDayOfWeek('2024-12-02'); // 1

// Day name
$name = AllowedDaysHelper::getDayName('2024-12-02'); // Monday

// All days
$all = AllowedDaysRule::getAllDayNames(); 
// [1 => 'Monday', 2 => 'Tuesday', ...]

// Current language
$lang = Lang::getLang(); // 'en'

// Available languages
$langs = Lang::getAvailableLangs(); // ['en', 'id']
```

## Documentation Files

- **README.md** - Main documentation and examples
- **LANGUAGES.md** - Language support guide
- **INTERNATIONALIZATION.md** - I18n details
- **PROJECT_STRUCTURE.md** - Project architecture
- **examples.php** - 10 working code examples

## Examples

Run examples to see package in action:
```bash
php examples.php
```

Shows:
- English validation
- Indonesian translation
- Array validation
- Holiday checking
- Timestamp support
- Custom languages

## API Endpoint (Summary)

| Class | Method | Purpose |
|-------|--------|---------|
| AllowedDaysHelper | validate() | Main validation |
| AllowedDaysHelper | isAllowedDay() | Check if allowed |
| AllowedDaysHelper | isHoliday() | Check if holiday |
| AllowedDaysHelper | getDayOfWeek() | Get day number |
| AllowedDaysHelper | getDayName() | Get day name |
| AllowedDaysHelper | getReadableMessage() | Get message |
| AllowedDaysRule | validate() | Core validation |
| AllowedDaysRule | getMessage() | Error message |
| AllowedDaysRule | getDayName() | Day name |
| Lang | setLang() | Set language |
| Lang | getLang() | Get language |
| Lang | getDayName() | Day name translated |
| Lang | get() | Get message |
| Lang | addTranslation() | Add language |

## Pro Tips

1. **Set language once at app start**
   ```php
   Lang::setLang('id'); // in your bootstrap file
   ```

2. **Use getReadableMessage() for user messages**
   ```php
   echo AllowedDaysHelper::getReadableMessage($rule);
   ```

3. **Cache language setting**
   ```php
   Lang::setLang(config('app.locale')); // if using Laravel
   ```

4. **Add multiple translations at once**
   ```php
   Lang::addTranslation('fr', 'day_names', [...]);
   Lang::addTranslation('fr', 'messages', [...]);
   ```

5. **Check supported days before validating**
   ```php
   $days = AllowedDaysHelper::parseRule('allowed_days:1,2,3');
   // Use $days for further logic
   ```

---

**Need help?** Check the documentation files:
- Installation → README.md
- Languages → LANGUAGES.md
- Architecture → PROJECT_STRUCTURE.md
- Technical Details → INTERNATIONALIZATION.md

Happy coding! 🎉
