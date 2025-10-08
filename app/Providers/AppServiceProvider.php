<?php

namespace App\Providers;

use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     */
    public function register(): void
    {
        $this->app->bind("App\Interfaces\EnquiryInterface", "App\Repositories\EnquiryRepository");
        $this->app->bind("App\Interfaces\ContactusInterface", "App\Repositories\ContactusRepository");
        $this->app->bind("App\Interfaces\NewsletterInterface", "App\Repositories\NewsletterRepository");
    }

    /**
     * Bootstrap any application services.
     */
    public function boot(): void
    {
        //
    }
}
