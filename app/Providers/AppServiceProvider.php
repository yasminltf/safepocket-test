<?php

namespace App\Providers;

use App\Models\SupportTicket;
use App\Models\CommissionConfig;
use App\Models\FeeDeductionConfig;
use App\Observers\CommissionConfigObserver;
use App\Observers\FeeDeductionConfigObserver;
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

        // Register observers
        CommissionConfig::observe(CommissionConfigObserver::class);
        FeeDeductionConfig::observe(FeeDeductionConfigObserver::class);
    }
}
