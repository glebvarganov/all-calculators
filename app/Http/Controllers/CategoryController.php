<?php

namespace App\Http\Controllers;

use App\Models\Category;

class CategoryController extends Controller
{
    public function show($slug)
    {
        $category = Category::where('slug', $slug)->published()->firstOrFail();

        // Если это подкатегория, загружаем ее калькуляторы
        if ($category->parent_id) {
            $category->load('calculators');
            $parent = $category->parent;
            $others = Category::published()->roots()->where('id', '!=', $parent->id)->take(3)->get();
            return view('pages.subcategory', compact('category', 'parent', 'others'));
        }

        // Если это главная категория, загружаем подкатегории с калькуляторами
        $subcategories = Category::where('parent_id', $category->id)->published()->orderBy('sort_order')->with('calculators')->get();
        $others = Category::published()->roots()->where('id', '!=', $category->id)->take(3)->get();

        return view('pages.category', compact('category', 'subcategories', 'others'));
    }
}
