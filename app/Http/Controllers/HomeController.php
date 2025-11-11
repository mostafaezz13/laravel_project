<?php
namespace App\Http\Controllers;

use App\Models\Meal;
use App\Models\Category;

class HomeController extends Controller
{
    public function index()
    {
        $meals = Meal::with('category')->latest()->get();
        $categories = Category::all();
        return view('home', compact('meals', 'categories'));
    }

    public function category($id)
    {
        $meals = Meal::where('category_id', $id)->with('category')->latest()->get();
        $categories = Category::all();
        return view('home', compact('meals', 'categories'));
    }

    public function showMeal($id)
    {
        $meal = Meal::with('category')->findOrFail($id);
        return view('meals.show', compact('meal'));
    }
}
