<?php

namespace App\Providers;

use App\Models\SiteSetting;
use App\Support\AdminFrontBar;
use App\Support\HtmlSanitizer;
use App\Support\MailConfig;
use App\Support\SeoBuilder;
use App\Support\VisitTracker;
use Illuminate\Pagination\Paginator;
use Illuminate\Support\Facades\Blade;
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
        Paginator::useBootstrapFour();

        try {
            MailConfig::apply();
        } catch (\Throwable) {
            // DB chưa sẵn sàng khi migrate
        }

        view()->composer('*', function ($view) {
            if (! array_key_exists('setting', $view->getData())) {
                static $setting = null;
                $setting ??= SiteSetting::current();
                $view->with('setting', $setting);
            }
        });

        view()->composer('public.layouts.site', function ($view) {
            $data = $view->getData();
            $setting = $data['setting'] ?? SiteSetting::current();
            if (! array_key_exists('seo', $data)) {
                $view->with('seo', SeoBuilder::fromViewData($data, $setting));
            }
            if (! array_key_exists('adminBar', $data)) {
                $view->with('adminBar', AdminFrontBar::resolve());
            }
            if (! array_key_exists('visitTotalFormatted', $data)) {
                try {
                    $view->with('visitTotalFormatted', VisitTracker::format(VisitTracker::total()));
                    $view->with('visitTodayFormatted', VisitTracker::format(VisitTracker::today()));
                } catch (\Throwable) {
                    $view->with('visitTotalFormatted', '0');
                    $view->with('visitTodayFormatted', '0');
                }
            }
        });

        Blade::directive('safeHtml', function ($expression) {
            return "<?php echo \\App\\Support\\HtmlSanitizer::clean($expression); ?>";
        });
    }
}
