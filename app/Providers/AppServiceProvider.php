<?php

namespace App\Providers;

use App\Models\Notification;
use App\Models\SupportTicket;
use App\Models\Language;
use App\Observers\LanguageObserver;
use App\Observers\NotificationObserver;
use App\Policies\SupportTicketPolicy;
use Illuminate\Support\Facades\Gate;
use Illuminate\Support\Facades\Vite;
use Illuminate\Support\ServiceProvider;
use Illuminate\Support\Facades\URL;

class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     */
    public function register(): void
    {
        //
    }

    /**
     * Bootstrap any application services.
     */
    public function boot(): void
    {
        Vite::prefetch(concurrency: 3);

        if(config('app.env') === 'production' || config('app.force_https')) {
            URL::forceScheme('https');
        }

        Gate::policy(SupportTicket::class, SupportTicketPolicy::class);

        // Register model observers
        Notification::observe(NotificationObserver::class);
        // Language::observe(LanguageObserver::class);
    }
}
