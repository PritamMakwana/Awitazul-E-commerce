<?php

namespace CodeHunger\Admin\Quiz\Provider;

use Illuminate\Support\ServiceProvider;

class QuizServiceProvider extends ServiceProvider
{
    public function boot()
    {
        $this->loadMigrationsFrom(base_path('packages/CodeHunger/Admin/Quiz/src/Database/Migrations'));
        $this->loadRoutesFrom(base_path('packages/CodeHunger/Admin/Quiz/src/Routes/web.php'));
        $this->loadViewsFrom(base_path('packages/CodeHunger/Admin/Quiz/src/Resources/views'), 'quiz');
    }

    public function register()
    {
    }
}
