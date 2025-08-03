<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use Modules\Catalog\Models\Category;
use Illuminate\Support\Str;

class GenerateCategorySlugs extends Command
{
    /**
     * The name and signature of the console command.
     * php artisan categories:generate-slugs
     * @var string
     */
    protected $signature = 'categories:generate-slugs';
    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Generate slugs for categories where slug is NULL';

    /**
     * Execute the console command.
     */
    public function handle()
    {
        $categories = Category::whereNull('slug')->orWhere('slug', '')->get();

        if ($categories->isEmpty()) {
            $this->info('All categories already have slugs.');
            return;
        }

        foreach ($categories as $category) {
            $category->slug = $this->generateUniqueSlug($category->name);
            $category->save();
            $this->info("Slug generated for category: {$category->name} => {$category->slug}");
        }

        $this->info('Slugs have been generated successfully!');
    }

    /**
     * Generate a unique slug for the category.
     */
    private function generateUniqueSlug($name)
    {
        $slug = Str::slug($name);
        $count = Category::where('slug', 'LIKE', "$slug%")->count();

        return $count > 0 ? "{$slug}-{$count}" : $slug;
    }
}
