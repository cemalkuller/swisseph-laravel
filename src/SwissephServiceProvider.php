<?php

namespace CemalKuller\Swisseph;

use Illuminate\Support\ServiceProvider;
use CemalKuller\Swisseph\Services\SwissephService;

class SwissephServiceProvider extends ServiceProvider
{
    public function register()
    {
        $this->mergeConfigFrom(__DIR__.'/../config/swisseph.php','swisseph');
        $this->app->singleton('swisseph', function(){
            return new SwissephService();
        });
    }

    public function boot()
    {
        $this->publishes([
            __DIR__.'/../config/swisseph.php' => config_path('swisseph.php'),
        ], 'swisseph');
    }
}
