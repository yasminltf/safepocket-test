<?php

namespace App\Providers;

use App\Helpers\BladeTranslationHelper;
use Illuminate\Support\ServiceProvider;
use Illuminate\Support\Facades\Blade;

class BladeTranslationServiceProvider extends ServiceProvider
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
        // Register the @trans directive for Blade templates
        Blade::directive('trans', function ($expression) {
            return "<?php echo App\Helpers\BladeTranslationHelper::trans($expression); ?>";
        });
        
        // Register the @transWithDefault directive for Blade templates
        Blade::directive('transWithDefault', function ($expression) {
            return "<?php echo App\Helpers\BladeTranslationHelper::transWithDefault($expression); ?>";
        });
        
        // Register the @hasTranslation directive for Blade templates
        Blade::directive('hasTranslation', function ($expression) {
            return "<?php echo App\Helpers\BladeTranslationHelper::hasTranslation($expression) ? 'true' : 'false'; ?>";
        });
    }
}
