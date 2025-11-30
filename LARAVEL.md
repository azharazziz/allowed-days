# AllowedDays - Laravel Integration Guide

Complete guide for using AllowedDays package with Laravel framework.

## Installation

### Step 1: Install via Composer

```bash
composer require azharazziz/allowed-days
```

### Step 2: Register Service Provider (Optional but Recommended)

#### Laravel 5.1 - 10.x

Edit `config/app.php` and add to `providers` array:

```php
'providers' => [
    // ... other providers
    Azharazziz\AllowedDays\AllowedDaysServiceProvider::class,
],
```

#### Laravel 11+

Edit `bootstrap/providers.php` and add:

```php
return [
    Azharazziz\AllowedDays\AllowedDaysServiceProvider::class,
];
```

### Step 3: Set Default Language (Optional)

The service provider automatically sets language to Laravel's `app.locale`.

To override, add to your service provider's `boot()` method:

```php
use Azharazziz\AllowedDays\Lang;

public function boot()
{
    Lang::setLang('id'); // or 'en', 'es', etc.
}
```

## Usage Methods

### Method 1: Using Rule Class (Recommended)

Best for modern Laravel with custom rule classes.

```php
use Azharazziz\AllowedDays\AllowedDays;

// In controller
$request->validate([
    'booking_date' => ['required', 'date', new AllowedDays('1,2,3,4,5')],
]);

// With array format
$request->validate([
    'delivery_date' => ['required', 'date', new AllowedDays([1, 2, 3, 4, 5])],
]);
```

#### Custom Error Message

```php
use Azharazziz\AllowedDays\AllowedDays;

$request->validate([
    'booking_date' => [
        'required',
        'date',
        (new AllowedDays('1,2,3,4,5'))->message()
    ],
]);
```

#### Example: Work Days Validation

```php
use Azharazziz\AllowedDays\AllowedDays;

public function store(Request $request)
{
    $validated = $request->validate([
        'name' => 'required|string',
        'booking_date' => ['required', 'date', new AllowedDays('1,2,3,4,5')],
    ]);
    
    // Process validated data
}
```

### Method 2: Using String Rule (After Service Provider Registration)

If you registered the service provider:

```php
$request->validate([
    'booking_date' => 'required|date|allowed_days:1,2,3,4,5',
]);
```

### Method 3: Helper Method

Using `AllowedDaysHelper` directly:

```php
use Azharazziz\AllowedDays\AllowedDaysHelper;

if (AllowedDaysHelper::validate($request->booking_date, 'allowed_days:1,2,3,4,5')) {
    // Valid
} else {
    // Invalid - show error
}
```

## Common Use Cases

### Work Days Only (Monday-Friday)

```php
$request->validate([
    'delivery_date' => ['required', 'date', new AllowedDays('1,2,3,4,5')],
]);
```

### Weekends Only (Saturday-Sunday)

```php
$request->validate([
    'event_date' => ['required', 'date', new AllowedDays('6,7')],
]);
```

### Specific Days Only

```php
// Monday, Wednesday, Friday
$request->validate([
    'appointment_date' => ['required', 'date', new AllowedDays('1,3,5')],
]);
```

### Combined Rules

```php
$request->validate([
    'booking_date' => [
        'required',
        'date',
        'after:today',
        new AllowedDays('1,2,3,4,5'),
    ],
    'customer_name' => 'required|string|max:100',
]);
```

### With Custom Messages

```php
$request->validate(
    [
        'booking_date' => ['required', 'date', new AllowedDays('1,2,3,4,5')],
    ],
    [
        'booking_date.required' => 'Booking date is required',
        'booking_date.date' => 'Booking date must be a valid date',
        // Custom rule message
    ]
);
```

## Localization

### Using Indonesian

The service provider automatically detects Laravel locale.

```php
// In config/app.php
'locale' => 'id',

// Now all messages in Indonesian
$rule = new AllowedDays('1,2,3,4,5');
// message() returns: "Hanya diizinkan pada: Senin, Selasa, Rabu, Kamis, Jumat."
```

### Manually Set Language

```php
use Azharazziz\AllowedDays\Lang;

// In your middleware or service provider
Lang::setLang('id');
```

### Custom Language

```php
use Azharazziz\AllowedDays\Lang;

Lang::addTranslation('es', 'day_names', [
    1 => 'Lunes', 2 => 'Martes', 3 => 'Miércoles',
    4 => 'Jueves', 5 => 'Viernes', 6 => 'Sábado', 7 => 'Domingo',
]);

Lang::addTranslation('es', 'messages', [
    'only_allowed_on' => 'Solo permitido en: :days',
]);

Lang::setLang('es');
```

## Form Validation Examples

### Basic Form Validation

```php
// routes/web.php
Route::post('/bookings', [BookingController::class, 'store'])->name('bookings.store');

// app/Http/Controllers/BookingController.php
use Azharazziz\AllowedDays\AllowedDays;

public function store(Request $request)
{
    $validated = $request->validate([
        'customer_name' => 'required|string|max:100',
        'email' => 'required|email',
        'booking_date' => ['required', 'date', 'after:today', new AllowedDays('1,2,3,4,5')],
        'notes' => 'nullable|string|max:500',
    ]);
    
    // Save booking
    Booking::create($validated);
    
    return redirect()->route('bookings.index')->with('success', 'Booking created!');
}
```

### With Form Request Validation

```php
// app/Http/Requests/StoreBookingRequest.php
namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Azharazziz\AllowedDays\AllowedDays;

class StoreBookingRequest extends FormRequest
{
    public function authorize()
    {
        return true;
    }

    public function rules()
    {
        return [
            'customer_name' => 'required|string|max:100',
            'email' => 'required|email',
            'booking_date' => [
                'required',
                'date',
                'after:today',
                new AllowedDays('1,2,3,4,5'),
            ],
            'notes' => 'nullable|string|max:500',
        ];
    }

    public function messages()
    {
        return [
            'booking_date.required' => 'Please select a booking date',
            'booking_date.date' => 'Please provide a valid date',
            'booking_date.after' => 'Booking date must be in the future',
        ];
    }
}

// app/Http/Controllers/BookingController.php
public function store(StoreBookingRequest $request)
{
    $validated = $request->validated();
    Booking::create($validated);
    
    return redirect()->route('bookings.index')->with('success', 'Booking created!');
}
```

### API Validation

```php
// app/Http/Controllers/Api/BookingController.php
public function store(Request $request)
{
    $validated = $request->validate([
        'customer_name' => 'required|string',
        'booking_date' => ['required', 'date', new AllowedDays('1,2,3,4,5')],
    ]);
    
    $booking = Booking::create($validated);
    
    return response()->json([
        'success' => true,
        'data' => $booking,
    ], 201);
}
```

## Conditional Validation

### Rule Depending on Another Field

```php
public function rules()
{
    return [
        'delivery_type' => 'required|in:standard,express',
        'delivery_date' => [
            'required',
            'date',
            $this->delivery_type === 'standard' 
                ? new AllowedDays('1,2,3,4,5')  // Work days only
                : new AllowedDays('6,7'),        // Weekends only
        ],
    ];
}
```

### Using after() Rule

```php
public function rules()
{
    return [
        'booking_date' => [
            'required',
            'date',
            'after_or_equal:' . now()->addDays(1)->format('Y-m-d'),
            new AllowedDays('1,2,3,4,5'),
        ],
    ];
}
```

## Custom Messages in Blade

```blade
<!-- resources/views/bookings/create.blade.php -->
<form method="POST" action="{{ route('bookings.store') }}">
    @csrf
    
    <div class="form-group">
        <label for="booking_date">Booking Date</label>
        <input 
            type="date" 
            name="booking_date" 
            id="booking_date"
            class="form-control @error('booking_date') is-invalid @enderror"
        >
        @error('booking_date')
            <span class="invalid-feedback">{{ $message }}</span>
        @enderror
    </div>
    
    <button type="submit" class="btn btn-primary">Book</button>
</form>
```

## Testing

### Unit Test Example

```php
// tests/Feature/BookingTest.php
namespace Tests\Feature;

use Tests\TestCase;

class BookingTest extends TestCase
{
    public function test_booking_validates_allowed_days()
    {
        $response = $this->post('/bookings', [
            'customer_name' => 'John Doe',
            'email' => 'john@example.com',
            'booking_date' => '2024-12-07', // Saturday (not allowed)
        ]);
        
        $response->assertSessionHasErrors('booking_date');
    }
    
    public function test_booking_accepts_valid_date()
    {
        $response = $this->post('/bookings', [
            'customer_name' => 'John Doe',
            'email' => 'john@example.com',
            'booking_date' => '2024-12-02', // Monday (allowed)
        ]);
        
        $response->assertRedirect(route('bookings.index'));
    }
}
```

## Troubleshooting

### Message Not Localizing

**Problem:** Message shows in English even though language is set to Indonesian

**Solution:** Make sure service provider is registered and `Lang::setLang()` is called:

```php
use Azharazziz\AllowedDays\Lang;

// In AppServiceProvider boot()
public function boot()
{
    Lang::setLang(config('app.locale'));
}
```

### Rule Not Working

**Problem:** `allowed_days` rule not recognized

**Solution:** 
1. Register the service provider
2. Or use `new AllowedDays()` class instead
3. Or call validation method directly

```php
use Azharazziz\AllowedDays\AllowedDaysHelper;

// Direct method
if (AllowedDaysHelper::validate($date, 'allowed_days:1,2,3,4,5')) {
    // Valid
}
```

### Custom Locale Not Working

**Problem:** Custom language translation not showing

**Solution:** Add translation before validation:

```php
use Azharazziz\AllowedDays\Lang;

public function boot()
{
    Lang::addTranslation('custom', 'day_names', [...]);
    Lang::addTranslation('custom', 'messages', [...]);
    Lang::setLang('custom');
}
```

## Best Practices

1. **Register Service Provider** - Recommended for cleaner integration
2. **Use Form Requests** - For complex validation logic
3. **Set Language in Service Provider** - Do it once, use everywhere
4. **Use Array Rule Format** - More readable in blade templates
5. **Test Validation** - Always test with different dates

## Laravel Versions Compatibility

| Laravel Version | Status |
|-----------------|--------|
| 5.1 - 5.8 | ✅ Supported |
| 6.x - 8.x | ✅ Supported |
| 9.x - 11.x | ✅ Supported |
| 11.x+ | ✅ Supported |

## API Reference for Laravel

### AllowedDays Class (Rule)

```php
new AllowedDays($days)
```

**Parameters:**
- `$days` (string|array) - Days (1-7) or formatted string

**Methods:**
- `passes($attribute, $value)` - Check if passes
- `message()` - Get error message

### AllowedDaysHelper (Static Methods)

```php
AllowedDaysHelper::validate($date, $rule)
AllowedDaysHelper::isAllowedDay($date, $days)
AllowedDaysHelper::isHoliday($date, $workDays)
AllowedDaysHelper::getDayOfWeek($date)
AllowedDaysHelper::getDayName($date)
AllowedDaysHelper::getReadableMessage($rule)
```

### Lang (Static Methods)

```php
Lang::setLang($locale)
Lang::getLang()
Lang::getDayName($dayNumber)
Lang::get($key, $replacements)
Lang::addTranslation($lang, $type, $translations)
Lang::getAvailableLangs()
```

---

**Ready to use with Laravel!** Start with the examples above and adapt to your needs. 🚀
