<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Subcategory;
use App\Models\Category; // ✅ FIXED (capital C)
use Illuminate\Support\Facades\Auth;

class SubcategoryController extends Controller
{
    public function index()
    {
        $categories = Category::all();
        $subcategories = Subcategory::with('category')->get();

        return view('subcategory', compact('categories', 'subcategories'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'name'        => 'required|string|max:255',
            'category_id' => 'required|exists:categories,id',
        ]);

        Subcategory::create([
            'name'        => $request->name,
            'category_id' => $request->category_id,
            'user_id'     => Auth::id(),
        ]);

        return redirect()->back()->with('success', 'Subcategory added successfully');
    }

    // ✅ THIS IS WHAT WAS MISSING
    public function update(Request $request, $id)
    {
        $request->validate([
            'name'        => 'required|string|max:255',
            'category_id' => 'required|exists:categories,id',
        ]);

        $subcategory = Subcategory::findOrFail($id);

        $subcategory->update([
            'name'        => $request->name,
            'category_id' => $request->category_id,
        ]);

        return redirect()->back()->with('success', 'Subcategory updated successfully');
    }

    public function delete($id)
    {
        Subcategory::findOrFail($id)->delete();

        return redirect()->back()->with('success', 'Subcategory deleted successfully');
    }
}
