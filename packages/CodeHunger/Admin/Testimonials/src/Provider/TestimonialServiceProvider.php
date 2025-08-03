<?php

namespace CodeHunger\Admin\Testimonials\Provider;

use Illuminate\Support\ServiceProvider;

class TestimonialServiceProvider extends ServiceProvider
{
    public function boot()
    {
        $this->loadMigrationsFrom(base_path('packages/CodeHunger/Admin/Testimonials/src/Database/Migrations'));
        $this->loadRoutesFrom(base_path('packages/CodeHunger/Admin/Testimonials/src/Routes/web.php'));
        $this->loadViewsFrom(base_path('packages/CodeHunger/Admin/Testimonials/src/Resources/views'), 'testimonials');
    }

    public function register()
    {
    }
}
