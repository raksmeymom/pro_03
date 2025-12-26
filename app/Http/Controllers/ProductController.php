<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Product;
use App\Models\Category;
use App\Models\Subcategory;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\File;

class ProductController extends Controller
{
    // List all products
    public function index()
    {
        $products = Product::with('category', 'subcategory', 'user')->get();

        $categories = Category::all();
        return view('product', compact('products','categories'));
    }

    // Store Product
    public function store(Request $request)
    {
        $imageName = null;
        if ($request->hasFile('image')) {
            $imageName = time().'_'.$request->image->getClientOriginalName();
            $request->image->move(public_path('products'), $imageName);
        }

        Product::create([
            'name'        => $request->name,
            'price'       => $request->price,
            'qty'         => $request->qty,
            'description' => $request->description,
            'category_id' => $request->category_id,
            'user_id'     => Auth::id(),
            'image'       => $imageName,
        ]);

        return redirect()->back()->with('success', 'Product Added Successfully');
    }

    // Update Product
    public function update(Request $request, $id)
    {
        $product = Product::findOrFail($id);
        $imageName = $product->image;

        if ($request->hasFile('image')) {
            if ($imageName && File::exists(public_path('products/'.$imageName))) {
                File::delete(public_path('products/'.$imageName));
            }
            $imageName = time().'_'.$request->image->getClientOriginalName();
            $request->image->move(public_path('products'), $imageName);
        }

        $product->update([
            'name'        => $request->name,
            'price'       => $request->price,
            'qty'         => $request->qty,
            'description' => $request->description,
            'category_id' => $request->category_id,
            'user_id'     => Auth::id(),
            'image'       => $imageName,
        ]);

        return redirect()->back()->with('success', 'Product Updated Successfully');
    }

    // Delete Product
    public function delete($id)
    {
        $product = Product::findOrFail($id);

        if ($product->image && File::exists(public_path('products/'.$product->image))) {
            File::delete(public_path('products/'.$product->image));
        }

        $product->delete();
        return redirect()->back()->with('success', 'Product Deleted Successfully');
    }

     public function getSubcategories($category_id)
    {
        return Subcategory::where('category_id', $category_id)->get();
    }
}
