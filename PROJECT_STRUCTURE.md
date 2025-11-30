# AllowedDays Package - Project Structure

## 📁 Directory Structure

```
allowed-days/
├── src/
│   ├── AllowedDaysRule.php          # Core validation rule class
│   ├── AllowedDaysHelper.php        # Helper methods for easy usage
│   ├── Validator.php                # Laravel integration + AllowedDays rule class
│   └── Lang.php                     # NEW: Language/Translation manager
├── vendor/                          # Composer dependencies
├── composer.json                    # Project metadata & dependencies
├── README.md                        # Main documentation (English)
├── LANGUAGES.md                     # Language support documentation
├── INTERNATIONALIZATION.md          # I18n implementation details
├── examples.php                     # Usage examples with language switching
└── PROJECT_STRUCTURE.md             # This file
```

## 📄 File Descriptions

### `src/AllowedDaysRule.php` (147 lines)
**Core validation rule for allowed days**
- Main class: `AllowedDaysRule`
- Purpose: Validates if a date falls on allowed days of week
- Key methods:
  - `validate($value, $rule)` - Main validation method
  - `getMessage($attribute, $rule)` - Generate error messages
  - `getDayName($dayNumber)` - Get localized day name
  - `getAllDayNames()` - Get all day names for current language
- Uses: `Lang` class for translations
- Format: `allowed_days:1,2,3,4,5` (1=Monday, 7=Sunday)

### `src/AllowedDaysHelper.php` (128 lines)
**Helper class with convenient static methods**
- Main class: `AllowedDaysHelper`
- Purpose: Simplified API for common validation tasks
- Key methods:
  - `isAllowedDay($date, $allowedDays)` - Check if allowed
  - `validate($date, $rule)` - Validate with rule string
  - `isHoliday($date, $workDays)` - Check if holiday
  - `getDayOfWeek($date)` - Get day number (1-7)
  - `getDayName($date)` - Get day name for date
  - `parseRule($rule)` - Parse rule string to array
  - `getReadableMessage($rule)` - User-friendly message
- Uses: `AllowedDaysRule` and `Lang` classes
- Handles both string dates and timestamps

### `src/Validator.php` (79 lines)
**Laravel framework integration**
- Classes:
  - `Validator` - Static validator class
  - `AllowedDays` - Laravel Rule implementation (Illuminate\Contracts\Validation\Rule)
- Purpose: Deep Laravel integration for validation
- Key methods:
  - `Validator::validateAllowedDays($value, $rule)` - Static validation
  - `AllowedDays::passes($attribute, $value)` - Laravel Rule interface
  - `AllowedDays::message()` - Localized error message
- Uses: `AllowedDaysRule`, `AllowedDaysHelper`, and `Lang` classes
- Supports both string and array day formats

### `src/Lang.php` (159 lines) ⭐ NEW
**Language and translation management system**
- Main class: `Lang` - Static language manager
- Purpose: Handle multi-language support throughout package
- Current translations: English (en), Indonesian (id)
- Key methods:
  - `setLang($lang)` - Set current language
  - `getLang()` - Get current language
  - `getDayName($dayNumber)` - Get localized day name
  - `get($key, $replacements)` - Get translated message
  - `getAllDayNames()` - Get all day names
  - `addTranslation($lang, $type, $translations)` - Add custom language
  - `getAvailableLangs()` - List available languages
- Translation types:
  - `day_names` - 7 day names (1-7)
  - `messages` - Error and status messages
- Supports placeholder replacement (`:key` syntax)
- Fallback to English if translation missing

### `composer.json`
**Project metadata and dependencies**
- Package name: `azharazziz/allowed-days`
- Namespace: `Azharazziz\AllowedDays` via PSR-4 autoloading
- Author: azharazziz
- Current: No external dependencies (pure PHP)

### `README.md`
**Main documentation (English)**
- Installation instructions
- Basic usage examples with all 3 main classes
- Laravel integration examples
- Day codes reference table
- Language support explanation
- Multiple usage examples
- Features list
- API reference

### `LANGUAGES.md`
**Language support documentation**
- Supported languages list
- How to use `Lang` class
- How to add custom languages
- Translation keys reference
- Default translations reference
- Complete multi-language example
- Contributing guide for new translations

### `INTERNATIONALIZATION.md`
**Internationalization implementation details**
- Summary of changes
- Files updated and added
- Language support overview
- Key features of Lang system
- Usage examples
- Implementation details
- Migration guide
- Best practices
- Testing guide

### `examples.php`
**Complete usage examples**
- 10 comprehensive examples demonstrating:
  1. Work days validation (Monday-Friday)
  2. Array days validation
  3. Holiday checking
  4. Specific day validation
  5. Day information retrieval
  6. Rule parsing
  7. Timestamp validation
  8. Indonesian language usage
  9. Available languages check
  10. Custom language translation (Spanish)

## 🔄 Class Dependencies

```
Lang (independent)
  ↓ (used by)
AllowedDaysRule → AllowedDaysHelper → Validator
     ↓ (uses)
   Lang
```

## 🌍 Language Support Flow

```
Application
    ↓
Lang::setLang('id')     ← Set current language
    ↓
AllowedDaysHelper::getReadableMessage()
    ↓
AllowedDaysRule::getMessage()
    ↓
Lang::get('only_allowed_on', $replacements)
    ↓
Return localized message with :placeholder replaced
```

## 📚 Usage Workflow

### Simple Validation
```php
AllowedDaysHelper::validate($date, 'allowed_days:1,2,3,4,5')
→ Returns boolean
```

### With Error Message
```php
Lang::setLang('id');
AllowedDaysHelper::getReadableMessage('allowed_days:1,2,3,4,5')
→ Returns localized message
```

### Laravel Validation
```php
$request->validate([
    'date' => ['required', new AllowedDays('1,2,3,4,5')]
])
→ Laravel validates and shows localized error if invalid
```

## 🎯 Design Patterns

1. **Static Utility Pattern** - `AllowedDaysHelper`, `Lang`
2. **Singleton Pattern** - Lang class manages single language state
3. **Strategy Pattern** - Different validation methods
4. **Builder Pattern** - Rule string parsing
5. **Template Method Pattern** - Laravel Rule interface

## 🔐 Best Practices Implemented

✅ English as base language (international standard)
✅ Proper PSR-4 autoloading via Composer
✅ Comprehensive documentation
✅ Multiple usage examples
✅ Multi-language support
✅ Laravel integration
✅ Clear API with type hints
✅ Fallback mechanisms
✅ Easy extensibility
✅ No external dependencies

## 📝 Code Statistics

| File | Lines | Purpose |
|------|-------|---------|
| AllowedDaysRule.php | 147 | Core validation |
| AllowedDaysHelper.php | 128 | Helper methods |
| Validator.php | 79 | Laravel integration |
| Lang.php | 159 | Language management |
| examples.php | ~200 | Usage examples |
| README.md | ~250 | Documentation |
| LANGUAGES.md | ~300 | Language docs |
| INTERNATIONALIZATION.md | ~200 | I18n details |
| **TOTAL** | **~1,400** | **Complete package** |

## 🚀 How to Extend

### Add Support for Framework X
Create a new class similar to `Validator.php` implementing framework's Rule interface.

### Add New Language
```php
Lang::addTranslation('de', 'day_names', [...]);
Lang::addTranslation('de', 'messages', [...]);
Lang::setLang('de');
```

### Add New Validation Type
Extend `AllowedDaysRule` or add method to `AllowedDaysHelper`.

## ✨ Key Features Summary

- ✅ Validate specific days of week (ISO 8601: 1=Monday, 7=Sunday)
- ✅ Support timestamp and string dates
- ✅ Multi-language support (English default + Indonesian)
- ✅ Easy custom language addition
- ✅ Laravel validation integration
- ✅ Flexible API (helper methods + core classes)
- ✅ Clear error messages
- ✅ Zero external dependencies
- ✅ Comprehensive documentation
- ✅ Easy to use and extend

---

**Last Updated**: November 30, 2025
**Package Version**: 1.0
**PHP Requirement**: 7.4+
