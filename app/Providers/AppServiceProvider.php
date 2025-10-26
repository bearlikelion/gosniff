<?php namespace App\Providers;

use Illuminate\Support\ServiceProvider;
use Illuminate\View\Engines\CompilerEngine;
use Illuminate\View\Compilers\BladeCompiler;

class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     *
     * @return void
     */
    public function register()
    {
        $app = app();
        $resolver = view()->getEngineResolver();

        $resolver->register('blade', function () use ($app) {
            $basePath = $app->basePath();
            $views = new \Illuminate\Filesystem\Filesystem($basePath.'/resources/views');

            // Illuminate\Filesystem\Filesystem
            $blade = new BladeCompiler($views, $basePath.'/storage/framework/views');
            $blade->setContentTags('[[', ']]');
            $blade->setEscapedContentTags('[!!', '!!]');

            return new CompilerEngine($blade);
        });
    }
}
