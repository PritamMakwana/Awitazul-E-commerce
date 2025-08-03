<?php

namespace CodeHunger\Admin\ProductsQualityQuiz\Models;


use Modules\Catalog\Models\Product;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class ProductsQualityQuiz extends Model
{
    use HasFactory;

    protected $table = 'products_quality_quiz';

    protected $guarded = [];

    /**
     * Get the product that owns the quality quiz.
     */
    public function product()
    {
        return $this->belongsTo(Product::class);
    }
}
