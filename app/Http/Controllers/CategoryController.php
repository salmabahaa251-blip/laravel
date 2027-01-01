<?php

namespace App\Http\Controllers;

use App\Models\category;
use App\Models\meals;
use Illuminate\Http\Request;

class CategoryController extends Controller
{
    public function index()
    {
        $cat = category::all();
        return view("category_view", compact('cat'));
    }

    public function stor(Request $request)
    {
        $data = $request->validate([
            "name" => "required|string|max:255",
            "descreption" => "required|string|max:255",
        ]);

        category::create($data);
        return redirect("/");
    }

    public function destroy($id)
    {
        $cat = category::findOrFail($id);
        $cat->delete();

        return redirect("/");
    }

    public function edeit($id)
    {
        $id_c = category::findOrFail($id);
        return view("edit_category", compact("id_c")); // غيّر الاسم حسب اسم ملف الـ View عندك
    }

    public function update(Request $request, $id)
    {
        $data = $request->validate([
            'name' => 'required|string|max:255',
            'descreption' => 'required|string|max:255',
        ]);

        $cat = category::findOrFail($id);
        $cat->update($data);

        return redirect("/");
    }
}