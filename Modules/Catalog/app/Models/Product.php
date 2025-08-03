<?php

namespace Modules\Catalog\Models;

use Modules\Catalog\Models\Category;
use Illuminate\Database\Eloquent\Model;
use Modules\Catalog\Models\ProductGallery;
use CodeHunger\Admin\Comments\Models\Comment;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use CodeHunger\Admin\ProductsQualityQuiz\Models\ProductsQualityQuiz;
use CodeHunger\Admin\ProductsQualityQuiz\Models\ProductRatingAverage;

class Product extends Model
{
    use HasFactory;

    protected $guarded = [];

    public function category()
    {
        return $this->belongsTo(Category::class);
    }

    public function gallery()
    {
        return $this->hasMany(ProductGallery::class);
    }

    /**
     * Relationship: A product has many comments.
     */
    public function comments()
    {
        return $this->hasMany(Comment::class);
    }

    public function qualityQuiz()
    {
        return $this->hasOne(ProductsQualityQuiz::class);
    }

    public function ratingAverage()
    {
        return $this->hasOne(ProductRatingAverage::class);
    }
}
