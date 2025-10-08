<?php

namespace App\Providers;

use Illuminate\Support\Facades\DB;
use Illuminate\Support\ServiceProvider;

class DatabaseServiceProvider extends ServiceProvider
{
    /**
     * Register services.
     */
    public function register(): void
    {
        //
    }

    /**
     * Bootstrap services.
     */
    public function boot(): void
    {
        if (!config('database_mode.enabled')) {
            config(['database.default' => 'sqlite']);

            // Avoid database queries in code
            DB::macro('transaction', fn($callback) => $callback());
            DB::macro('beginTransaction', fn() => null);
            DB::macro('commit', fn() => null);
            DB::macro('rollBack', fn() => null);
        }
    }
}
