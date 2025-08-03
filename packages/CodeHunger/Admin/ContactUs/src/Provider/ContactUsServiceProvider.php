<?php

namespace CodeHunger\Admin\ContactUs\Provider;

use Illuminate\Support\ServiceProvider;

class ContactUsServiceProvider extends ServiceProvider
{
    public function boot()
    {
        $this->loadMigrationsFrom(base_path('packages/CodeHunger/Admin/ContactUs/src/Database/Migrations'));
        $this->loadRoutesFrom(base_path('packages/CodeHunger/Admin/ContactUs/src/Routes/web.php'));
        $this->loadViewsFrom(base_path('packages/CodeHunger/Admin/ContactUs/src/Resources/views'), 'contact-us');
    }

    public function register()
    {
    }
}
