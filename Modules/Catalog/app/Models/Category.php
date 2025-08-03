<?php

namespace Modules\Catalog\Models;

use Illuminate\Support\Str;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Category extends Model
{
    use HasFactory;

    protected $guarded = [];

    /**
     * Boot function to automatically generate a slug when creating or updating.
     */
    protected static function boot()
    {
        parent::boot();

        static::creating(function ($category) {
            $category->slug = static::generateSlug($category->name);
        });

        static::updating(function ($category) {
            $category->slug = static::generateSlug($category->name, $category->id);
        });
    }

    /**
     * Generate a unique slug for the category.
     */
    private static function generateSlug($name, $id = null)
    {
        $slug = Str::slug($name);
        $count = static::where('slug', $slug)->when($id, function ($query) use ($id) {
            return $query->where('id', '!=', $id);
        })->count();

        return $count > 0 ? "{$slug}-{$count}" : $slug;
    }
}
