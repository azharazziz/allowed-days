# AllowedDays Package - Internationalization Update

## Summary of Changes

Seluruh package telah dikonversi ke bahasa Inggris sebagai bahasa dasar (best practice) dengan dukungan multi-bahasa penuh melalui sistem `Lang`.

### Files Updated

✅ `src/AllowedDaysRule.php` - Converted to English with Lang integration
✅ `src/AllowedDaysHelper.php` - Converted to English with Lang integration  
✅ `src/Validator.php` - Converted to English with Laravel Rule support
✅ `examples.php` - Complete examples with language switching
✅ `README.md` - Full English documentation with language support examples

### Files Added

✨ `src/Lang.php` - New language/translation manager class
✨ `LANGUAGES.md` - Complete language documentation
✨ `INTERNATIONALIZATION.md` - This file

## Language Support

### Current Supported Languages

1. **English (en)** - Default language
   - All day names and messages in English
   - Automatically used if language not specified

2. **Indonesian (id)** - Fully translated
   - All day names and messages in Indonesian
   - Can be activated with `Lang::setLang('id')`

### Easy to Add New Languages

```php
use Azharazziz\AllowedDays\Lang;

// Add any language you want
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

## Key Features of Lang System

1. **Default English** - All source code and comments are in English (best practice)
2. **Easy Language Switching** - Use `Lang::setLang()` to change language
3. **Multiple Translations** - Support for day names and messages
4. **Custom Placeholders** - Use `:key` syntax for dynamic message content
5. **Extensible** - Easy to add new languages without code changes
6. **Backward Compatible** - Falls back to English if translation missing

## Usage Examples

### Setting Language

```php
use Azharazziz\AllowedDays\Lang;
use Azharazziz\AllowedDays\AllowedDaysHelper;

// Use English (default)
Lang::setLang('en');
echo AllowedDaysHelper::getDayName('2024-12-02'); // Monday

// Switch to Indonesian
Lang::setLang('id');
echo AllowedDaysHelper::getDayName('2024-12-02'); // Senin
```

### Getting Messages with Replacements

```php
use Azharazziz\AllowedDays\Lang;

Lang::setLang('en');
$message = Lang::get('attribute_only_allowed_on', [
    'attribute' => 'booking_date',
    'days' => 'Monday, Tuesday, Wednesday, Thursday, Friday',
]);
// Output: "The booking_date field is only allowed on: Monday, Tuesday, Wednesday, Thursday, Friday."

Lang::setLang('id');
$message = Lang::get('attribute_only_allowed_on', [
    'attribute' => 'tanggal_booking',
    'days' => 'Senin, Selasa, Rabu, Kamis, Jumat',
]);
// Output: "Field tanggal_booking hanya diizinkan pada: Senin, Selasa, Rabu, Kamis, Jumat."
```

### Getting All Available Languages

```php
use Azharazziz\AllowedDays\Lang;

$langs = Lang::getAvailableLangs();
// ['en', 'id']
```

## Implementation Details

### Lang Class Methods

```php
// Set current language
Lang::setLang(string $lang): void

// Get current language
Lang::getLang(): string

// Get day name by number
Lang::getDayName(int $dayNumber): string

// Get translated message with placeholders
Lang::get(string $key, array $replacements = []): string

// Get all day names in current language
Lang::getAllDayNames(): array

// Add custom translation
Lang::addTranslation(string $lang, string $type, array $translations): void

// Get all available languages
Lang::getAvailableLangs(): array
```

### How to Add French Support

```php
use Azharazziz\AllowedDays\Lang;

// Day names
Lang::addTranslation('fr', 'day_names', [
    1 => 'Lundi',
    2 => 'Mardi',
    3 => 'Mercredi',
    4 => 'Jeudi',
    5 => 'Vendredi',
    6 => 'Samedi',
    7 => 'Dimanche',
]);

// Messages
Lang::addTranslation('fr', 'messages', [
    'validation_failed' => 'Validation échouée.',
    'only_allowed_on' => 'Autorisé uniquement le: :days',
    'attribute_only_allowed_on' => 'Le champ :attribute n\'est autorisé que le: :days.',
    'invalid_rule' => 'Format de règle invalide.',
    'unknown_day' => 'Inconnu',
]);

// Use French
Lang::setLang('fr');
```

## Translation Keys Reference

### Day Names (day_names)
Must have 7 entries (1-7), one for each day of week.

### Messages (messages)
- `validation_failed` - Generic validation error message
- `only_allowed_on` - Message when only specific days allowed
- `attribute_only_allowed_on` - Error message for specific field
- `invalid_rule` - Error when rule format is invalid
- `unknown_day` - Fallback when day number unknown

## Migration Guide from Old Version

If you were using the old version (without Lang):

```php
// Old way (no longer works)
AllowedDaysRule::getDayName(1); // Returns 'Monday' always

// New way
Lang::setLang('id');
AllowedDaysRule::getDayName(1); // Returns 'Senin'
```

All other functionality remains the same.

## Best Practices

1. ✅ Always set language at the beginning of your application
2. ✅ Use placeholders (`:key`) for dynamic content in messages
3. ✅ Add complete translation sets (all 7 days + all message keys)
4. ✅ Test translations with different languages
5. ✅ Document which languages your application supports

## Testing Multiple Languages

```php
// examples.php demonstrates language switching:
// Run: php examples.php

// Includes:
// - English examples
// - Indonesian examples  
// - Custom Spanish translation example
// - Language availability check
```

## Future Enhancement Ideas

- Database-based translations
- JSON file support for translations
- Automatic language detection based on locale
- Laravel locale integration
- Framework-agnostic language configuration

---

**Note**: English is the base language in code comments and documentation. 
This follows international best practices for open-source PHP packages.
