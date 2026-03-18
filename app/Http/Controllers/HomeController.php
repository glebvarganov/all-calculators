<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\Calculator;

class HomeController extends Controller
{
    public function index()
    {
        $categories = Category::published()->roots()->withCount(['calculators' => function ($query) {
            $query->published();
        }])->orderBy('sort_order')->get();

        $popularCalculators = Calculator::published()->orderBy('sort_order')->take(6)->with('category')->get();

        $totalCalculators = Calculator::published()->count();
        $totalCategories = Category::published()->count();

        return view('pages.home', compact('categories', 'popularCalculators', 'totalCalculators', 'totalCategories'));
    }
}
