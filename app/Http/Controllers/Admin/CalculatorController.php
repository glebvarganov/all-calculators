<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Calculator;
use App\Models\Category;
use Illuminate\Http\Request;

class CalculatorController extends Controller
{
    public function index()
    {
        $calculators = Calculator::with('category')
            ->orderBy('sort_order')
            ->paginate(20);

        return view('admin.calculators.index', compact('calculators'));
    }

    public function create()
    {
        $categories = Category::orderBy('title')->get();
        return view('admin.calculators.form', compact('categories'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'title' => 'required|string|max:255',
            'slug' => 'required|string|max:255|unique:calculators',
            'category_id' => 'required|exists:categories,id',
            'template' => 'required|string|max:255',
            'description' => 'nullable|string',
            'meta_title' => 'nullable|string|max:255',
            'meta_description' => 'nullable|string',
            'meta_keywords' => 'nullable|string',
            'sort_order' => 'nullable|integer',
            'published' => 'boolean',
            'content' => 'nullable|string',
        ]);

        $validated['published'] = $request->has('published');

        if ($request->has('content')) {
            $validated['content'] = json_decode($request->input('content'), true);
        }

        Calculator::create($validated);

        return redirect()->route('admin.calculators.index')->with('success', 'Calculator created successfully!');
    }

    public function edit(Calculator $calculator)
    {
        $categories = Category::orderBy('title')->get();
        return view('admin.calculators.form', compact('calculator', 'categories'));
    }

    public function update(Request $request, Calculator $calculator)
    {
        $validated = $request->validate([
            'title' => 'required|string|max:255',
            'slug' => "required|string|max:255|unique:calculators,slug,{$calculator->id}",
            'category_id' => 'required|exists:categories,id',
            'template' => 'required|string|max:255',
            'description' => 'nullable|string',
            'meta_title' => 'nullable|string|max:255',
            'meta_description' => 'nullable|string',
            'meta_keywords' => 'nullable|string',
            'sort_order' => 'nullable|integer',
            'published' => 'boolean',
            'content' => 'nullable|string',
        ]);

        $validated['published'] = $request->has('published');

        if ($request->has('content')) {
            $validated['content'] = json_decode($request->input('content'), true);
        }

        $calculator->update($validated);

        return redirect()->route('admin.calculators.index')->with('success', 'Calculator updated successfully!');
    }

    public function destroy(Calculator $calculator)
    {
        $calculator->delete();
        return redirect()->route('admin.calculators.index')->with('success', 'Calculator deleted successfully!');
    }
}
