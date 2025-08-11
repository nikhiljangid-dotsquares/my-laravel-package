<?php

namespace NikhilJangid\MyPackage;

use Illuminate\Support\ServiceProvider;
use Illuminate\Support\Facades\Route;

class MyPackageServiceProvider extends ServiceProvider
{
    public function boot()
    {
        // Load routes from package
        $this->loadRoutesFrom(__DIR__ . '/../routes/web.php');

        // Load views from package
        $this->loadViewsFrom(__DIR__ . '/../resources/views', 'mypackage');
    }

    public function register()
    {
        //
    }
}
