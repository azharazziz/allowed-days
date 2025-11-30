<?php

namespace Azharazziz\AllowedDays;

use Illuminate\Support\ServiceProvider;

/**
 * AllowedDays Service Provider for Laravel
 * 
 * Register this in config/app.php:
 * 'providers' => [
 *     Azharazziz\AllowedDays\AllowedDaysServiceProvider::class,
 * ]
 * 
 * Or in Laravel 11+, add to bootstrap/providers.php:
 * Azharazziz\AllowedDays\AllowedDaysServiceProvider::class,
 */
class AllowedDaysServiceProvider extends ServiceProvider
{
    /**
     * Register the service provider
     *
     * @return void
     */
    public function register()
    {
        // Set language to app locale if available
        if (function_exists('config') && config('app.locale')) {
            $locale = config('app.locale');
            
            // Map Laravel locales to package locales
            $localeMap = [
                'en' => 'en',
                'id' => 'id',
                'en-US' => 'en',
                'en-GB' => 'en',
                'id-ID' => 'id',
            ];
            
            $packageLocale = $localeMap[$locale] ?? 'en';
            Lang::setLang($packageLocale);
        }
    }

    /**
     * Boot the service provider
     *
     * @return void
     */
    public function boot()
    {
        // Register custom validation rule
        if (function_exists('validate')) {
            $this->registerValidationRule();
        }
    }

    /**
     * Register the validation rule
     *
     * @return void
     */
    private function registerValidationRule()
    {
        if (method_exists($this->app['validator'], 'extend')) {
            $this->app['validator']->extend(
                'allowed_days',
                function ($attribute, $value, $parameters, $validator) {
                    if (empty($parameters)) {
                        return false;
                    }
                    
                    $rule = 'allowed_days:' . implode(',', $parameters);
                    return AllowedDaysRule::validate($value, $rule);
                },
                'The :attribute field is only allowed on specific days.'
            );
        }
    }

    /**
     * Get the services provided by the provider
     *
     * @return array
     */
    public function provides()
    {
        return [];
    }
}
