<?php

namespace App\Providers;

use ErrorException;
use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        //
    }

    public function boot(): void
    {
        // PHP 8.6 compatibility: Laravel 12 session handlers do not yet
        // implement create_sid(), which PHP 8.6 reports as a warning.
        // Ignore that specific warning and deprecations; keep all other
        // errors behaving as Laravel normally does.
        set_error_handler(function ($level, $message, $file = '', $line = 0) {
            if ($level === E_DEPRECATED || $level === E_USER_DEPRECATED) {
                return true;
            }
            if (str_contains($message, 'SessionHandlerInterface is missing')) {
                return true;
            }
            if (error_reporting() & $level) {
                throw new ErrorException($message, 0, $level, $file, $line);
            }
            return true;
        });
    }
}
