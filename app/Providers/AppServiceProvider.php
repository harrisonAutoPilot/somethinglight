<?php

namespace App\Providers;

use App\Models\SiteSetting;
use App\Support\Tray;
use Illuminate\Support\Facades\Blade;
use Illuminate\Support\Facades\View;
use Illuminate\Support\ServiceProvider;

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
        Blade::directive('naira', function ($expression) {
            return "<?php echo \\App\\Support\\Money::naira($expression); ?>";
        });

        View::composer('layouts.site', function ($view) {
            $view->with('cartCount', Tray::count());
            $view->with('sameDayOpen', SiteSetting::bool('same_day_open'));
            $view->with('banner', SiteSetting::get('banner', 'Same-day plates leave the kitchen within about 90 minutes while the pass is open.'));
        });
    }
}
