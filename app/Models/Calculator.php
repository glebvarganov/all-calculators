<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

#[Fillable([
    'category_id',
    'slug',
    'title',
    'description',
    'meta_title',
    'meta_description',
    'meta_keywords',
    'template',
    'content',
    'sort_order',
    'published',
    'active',
])]
class Calculator extends Model
{
    use HasFactory;

    protected function casts(): array
    {
        return [
            'content' => 'array',
        ];
    }

    public function category()
    {
        return $this->belongsTo(Category::class);
    }

    public function scopePublished($query)
    {
        return $query->where('published', true);
    }
}
