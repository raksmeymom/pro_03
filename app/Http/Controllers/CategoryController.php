<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Category;             // ✅ Add this
use Illuminate\Support\Facades\Auth; // ✅ Add this

class CategoryController extends Controller
{
    public function category()
    {
        $categories=Category::all();
        return view('category',compact('categories'));
    }

    public function store(Request $request)
    {
        Category::insert([
            'name' => $request->name,
            'user_id' => Auth::user()->id,
            'created_at' => now(),
        ]);

        return redirect()->back();
    }

    public function update(Request $request,$id)
    {
        Category::findOrFail($id)->update([
            'name' => $request->name,
            'user_id' => Auth::user()->id,
            'created_at' => now(),
        ]);

        return redirect()->back();
    }

    public function delete($id){
        Category::findOrFail($id)->delete();
        return redirect()->back();
    }
}
