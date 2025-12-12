<?php

namespace App\Http\Controllers\Admin\Product;

use App\Http\Controllers\Public\Controller;
use App\Models\Category;
use App\Models\Product;
use Illuminate\Http\Request;

class ProductShowAllController extends Controller
{
    public function indexProduct(Request $request)
    {
        $query = Product::with('category');

        // جستجو بر اساس نام محصول
        if ($request->search) {
            $query->where('title', 'like', "%{$request->search}%");
        }

        // فیلتر بر اساس دسته‌بندی
        if ($request->category_id) {
            $query->where('category_id', $request->category_id);
        }

        $products = $query->orderBy('id', 'DESC')->paginate(15);
        $categories = Category::all();

        return view('Admin.Panel.ProductAll', compact('products', 'categories'));
    }
}
