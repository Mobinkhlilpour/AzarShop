<?php

namespace App\Http\Controllers\Admin\Category;

use App\Http\Controllers\Public\Controller;
use App\Models\Category;
use App\Models\Product;
use Illuminate\Http\Request;

class CategoryProductController extends Controller
{
    public function show($id)
    {
        $category = Category::findOrFail($id);
        $products = Product::where('category_id', $id)->get();

        return view('Admin.Category.CategoryProduct', compact('category', 'products'));
    }
}
