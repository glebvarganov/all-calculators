<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Calculator;
use App\Models\Category;

class DashboardController extends Controller
{
    public function index()
    {
        $categoriesTotal = Category::count();
        $calculatorsTotal = Calculator::count();
        $publishedCalculators = Calculator::where('published', true)->count();
        $unpublishedCalculators = Calculator::where('published', false)->count();

        $recentCalculators = Calculator::with('category')
            ->orderBy('created_at', 'desc')
            ->take(10)
            ->get();

        return view('admin.dashboard', compact(
            'categoriesTotal',
            'calculatorsTotal',
            'publishedCalculators',
            'unpublishedCalculators',
            'recentCalculators'
        ));
    }
}
