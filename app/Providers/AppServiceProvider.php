<?php

namespace App\Providers;

use App\Helpers\SeoHelper;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\ServiceProvider;
use Illuminate\Support\Facades\Session;
use Illuminate\Support\Facades\App;

class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     *
     * @return void
     */
    public function register() {}

    /**
     * Bootstrap any application services.
     *
     * @return void
     */
    public function boot()
    {

        app()->singleton('seo', function () {
            return new SeoHelper();
        });

        if (Session::has('locale')) {
            App::setLocale(Session::get('locale'));
        }

        Schema::defaultStringLength(191);
    }
}
