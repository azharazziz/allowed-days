# Language Support Documentation

AllowedDays package supports multi-language through the `Lang` class. English is the default language.

## Supported Languages

### 1. English (en) - Default
- Day names: Monday, Tuesday, Wednesday, Thursday, Friday, Saturday, Sunday
- Default messages in English

### 2. Indonesian (id)
- Day names: Senin, Selasa, Rabu, Kamis, Jumat, Sabtu, Minggu
- Messages translated to Indonesian

## Using Lang Class

```php
use Azharazziz\AllowedDays\Lang;

// Set language to Indonesian
Lang::setLang('id');

// Get current language
$currentLang = Lang::getLang(); // 'id'

// Get available languages
$availableLangs = Lang::getAvailableLangs(); // ['en', 'id']
```

## Adding Custom Language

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

// Add Spanish messages
Lang::addTranslation('es', 'messages', [
    'validation_failed' => 'La validación falló.',
    'only_allowed_on' => 'Solo permitido en: :days',
    'attribute_only_allowed_on' => 'El campo :attribute solo está permitido en: :days.',
    'invalid_rule' => 'Formato de regla inválido.',
    'unknown_day' => 'Desconocido',
]);

// Switch to Spanish
Lang::setLang('es');
```

## Translation Keys

### Day Names (day_names)
```php
[
    1 => 'Monday',    // or 'Senin', 'Lunes', etc.
    2 => 'Tuesday',   // or 'Selasa', 'Martes', etc.
    3 => 'Wednesday', // or 'Rabu', 'Miércoles', etc.
    4 => 'Thursday',  // or 'Kamis', 'Jueves', etc.
    5 => 'Friday',    // or 'Jumat', 'Viernes', etc.
    6 => 'Saturday',  // or 'Sabtu', 'Sábado', etc.
    7 => 'Sunday',    // or 'Minggu', 'Domingo', etc.
]
```

### Messages (messages)
```php
[
    'validation_failed' => 'Validation failed.',
    'only_allowed_on' => 'Only allowed on: :days',
    'attribute_only_allowed_on' => 'The :attribute field is only allowed on: :days.',
    'invalid_rule' => 'Invalid rule format.',
    'unknown_day' => 'Unknown',
]
```

## Message Placeholders

Messages support placeholder replacement using `:key` syntax.

### Available Placeholders

- `:days` - Days of week (e.g., "Monday, Tuesday, Wednesday")
- `:attribute` - Field name/attribute (e.g., "booking_date")

### Example

```php
use Azharazziz\AllowedDays\Lang;

Lang::setLang('en');

// Getting a message with replacements
$message = Lang::get('attribute_only_allowed_on', [
    'attribute' => 'booking_date',
    'days' => 'Monday, Tuesday, Wednesday, Thursday, Friday',
]);

// Output: "The booking_date field is only allowed on: Monday, Tuesday, Wednesday, Thursday, Friday."
```

## Default Translations

### English (en)
```php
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
```

### Indonesian (id)
```php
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
```

## Complete Example with Multiple Languages

```php
use Azharazziz\AllowedDays\AllowedDaysHelper;
use Azharazziz\AllowedDays\Lang;

// Example with English
Lang::setLang('en');
echo AllowedDaysHelper::getDayName('2024-12-02'); // Monday
echo AllowedDaysHelper::getReadableMessage('allowed_days:1,2,3,4,5');
// Output: "Only allowed on: Monday, Tuesday, Wednesday, Thursday, Friday"

// Switch to Indonesian
Lang::setLang('id');
echo AllowedDaysHelper::getDayName('2024-12-02'); // Senin
echo AllowedDaysHelper::getReadableMessage('allowed_days:1,2,3,4,5');
// Output: "Hanya diizinkan pada: Senin, Selasa, Rabu, Kamis, Jumat"

// Add and use custom language
Lang::addTranslation('fr', 'day_names', [
    1 => 'Lundi',
    2 => 'Mardi',
    3 => 'Mercredi',
    4 => 'Jeudi',
    5 => 'Vendredi',
    6 => 'Samedi',
    7 => 'Dimanche',
]);

Lang::addTranslation('fr', 'messages', [
    'only_allowed_on' => 'Autorisé uniquement le: :days',
]);

Lang::setLang('fr');
echo AllowedDaysHelper::getDayName('2024-12-02'); // Lundi
echo AllowedDaysHelper::getReadableMessage('allowed_days:1,2,3,4,5');
// Output: "Autorisé uniquement le: Lundi, Mardi, Mercredi, Jeudi, Vendredi"
```

## Contributing New Translations

If you want to contribute a new language translation, please submit a pull request with:

1. Day names for all 7 days
2. All required message keys
3. A test example in the examples.php file

Thank you for contributing!
