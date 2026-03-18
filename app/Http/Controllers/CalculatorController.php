<?php

namespace App\Http\Controllers;

use App\Models\Calculator;

class CalculatorController extends Controller
{
    public function show($categorySlug, $calculatorSlug)
    {
        $calculator = Calculator::where('slug', $calculatorSlug)
            ->published()
            ->with('category')
            ->firstOrFail();

        return view('calculators.show', compact('calculator'));
    }
}
