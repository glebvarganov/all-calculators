<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

#[Fillable([
    'parent_id',
    'slug',
    'title',
    'description',
    'meta_title',
    'meta_description',
    'meta_keywords',
    'icon',
    'color',
    'sort_order',
    'published',
])]
class Category extends Model
{
    use HasFactory;

    public function parent()
    {
        return $this->belongsTo(Category::class, 'parent_id');
    }

    public function children()
    {
        return $this->hasMany(Category::class, 'parent_id');
    }

    public function calculators()
    {
        return $this->hasMany(Calculator::class);
    }

    public function scopePublished($query)
    {
        return $query->where('published', true);
    }

    public function scopeRoots($query)
    {
        return $query->whereNull('parent_id');
    }
}
