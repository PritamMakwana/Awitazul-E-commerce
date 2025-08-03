<?php

namespace CodeHunger\Admin\ProductsQualityQuiz\Models;


use Modules\Catalog\Models\Product;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class ProductRatingAverage extends Model
{
    use HasFactory;

    protected $table = 'product_rating_averages';

    protected $guarded = [];

    /**
     * Get the product associated with the rating average.
     */
    public function product()
    {
        return $this->belongsTo(Product::class);
    }
}
