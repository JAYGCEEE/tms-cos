<?php

namespace App\Providers;
use Flux\Flux;

use Livewire\Livewire;
use Illuminate\Support\Facades\Route;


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
        // Set subdirectory path for production
         if (str_contains(config('app.url'), '/tms')) {
        \Illuminate\Support\Facades\URL::forceRootUrl(config('app.url'));

    }
    
        //  Livewire::setUpdateRoute(function ($handle) {
        //     return Route::post('/tms/livewire/update', $handle);
        // });

        // // 👇 Set custom route for the main Livewire script
        // Livewire::setScriptRoute(function ($handle) {
        //     return Route::get('/reservation/livewire/livewire.js', $handle);
        // });
    }
}
