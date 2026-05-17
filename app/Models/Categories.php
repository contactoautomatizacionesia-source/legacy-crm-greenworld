<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Categories extends Model
{
    protected $fillable = [
        'id',
        'name',
        'description',
        'body',
        'product_orders',
        'products_number',
        'parent_id',
        'rating',
        'slug',
        'publish',
        'image',
        'editor_message',
        'keywords'
    ];

    use HasFactory;

    public function parent()
    {
        return $this->belongsTo(Categories::class, 'parent_id', 'id');
    }

    public function children()
    {
        return $this->hasMany(Categories::class, 'parent_id');
    }
    public function parents()
    {
        return $this->parent()->with('parents');
    }
    public function getParentCategories()
    {
        $parentCategories = collect();

        $category = $this;
        while ($category) {
            $parentCategories->prepend($category);
            $category = $category->parent;
        }

        return $parentCategories;
    }
}
