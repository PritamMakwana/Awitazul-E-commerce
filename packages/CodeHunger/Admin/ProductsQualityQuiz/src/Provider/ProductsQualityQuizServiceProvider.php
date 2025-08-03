<?php

namespace CodeHunger\Admin\ProductsQualityQuiz\Provider;

use Illuminate\Support\ServiceProvider;

class ProductsQualityQuizServiceProvider extends ServiceProvider
{
    public function boot()
    {
        $this->loadMigrationsFrom(base_path('packages/CodeHunger/Admin/ProductsQualityQuiz/src/Database/Migrations'));
        $this->loadRoutesFrom(base_path('packages/CodeHunger/Admin/ProductsQualityQuiz/src/Routes/web.php'));
        $this->loadViewsFrom(base_path('packages/CodeHunger/Admin/ProductsQualityQuiz/src/Resources/views'), 'products-quality-quiz');
    }

    public function register()
    {
    }
}
