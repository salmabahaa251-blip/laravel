<?php

namespace App\Http\Controllers;

use App\Models\meals;
use Illuminate\Http\Request;

class HomeController extends Controller
{
    public function index()
    {
        $meals = meals::with('category')->latest()->get();
        return view('home', compact('meals'));
    }
}
