<?php

namespace Concept24\BooleanEditIndex;

use Illuminate\Support\Facades\Route;
use Laravel\Nova\Nova;
use Laravel\Nova\Events\ServingNova;
use Illuminate\Support\ServiceProvider;

class FieldServiceProvider extends ServiceProvider
{
    /**
     * Bootstrap any application services.
     *
     * @return void
     */
    public function boot()
    {
        $this->app->booted(function(){
            $this->routes();
        });

        Nova::serving(function (ServingNova $event) {
            Nova::script('boolean-edit-index', __DIR__.'/../dist/js/field.js');
            Nova::style('boolean-edit-index', __DIR__.'/../dist/css/field.css');
        });
    }

    protected function routes()
    {
        if ($this->app->routesAreCached()){
            return;
        }

        Route::middleware(['nova'])
            ->prefix('concept24/boolean-edit-index')
            ->group(__DIR__.'/../routes/api.php');

    }

    /**
     * Register any application services.
     *
     * @return void
     */
    public function register()
    {
        //
    }
}
