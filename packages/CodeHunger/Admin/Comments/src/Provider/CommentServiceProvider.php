<?php

namespace CodeHunger\Admin\Comments\Provider;

use Illuminate\Support\ServiceProvider;

class CommentServiceProvider extends ServiceProvider
{
    public function boot()
    {
        $this->loadMigrationsFrom(base_path('packages/CodeHunger/Admin/Comments/src/Database/Migrations'));
        $this->loadRoutesFrom(base_path('packages/CodeHunger/Admin/Comments/src/Routes/web.php'));
        $this->loadViewsFrom(base_path('packages/CodeHunger/Admin/Comments/src/Resources/views'), 'comments');
    }

    public function register()
    {
    }
}
