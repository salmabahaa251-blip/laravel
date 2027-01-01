<?php

namespace App\Http\Controllers;

use App\Models\category;
use App\Models\meals;
use Illuminate\Http\Request;

class MealsController extends Controller
{
    public function index()
    {
        $meals = meals::with('category')->latest()->get();
        $categories = Category::orderBy('name')->get();
        return view('meals.index', compact('meals', 'categories'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'price' => 'required|numeric|min:0',
            'category_id' => 'required|exists:categories,id',
        ]);

        meals::create($validated);
        return redirect()->route('meals.index')->with('success', 'meals added successfully.');
    }

    public function destroy(meals $meal)
    {
        $meal->delete();
        return redirect()->route('meals.index')->with('success', 'meals deleted successfully.');
    }
}