<?php namespace App\Providers;

use Illuminate\Support\ServiceProvider;

class PiwikServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     *
     * @return void
     */
    public function register()
    {
        $this->app->singleton('Piwik', function($app) {
            return new \PiwikTracker(1, 'http://stats.arneman.me');
        });
    }
}
