<?php

namespace App\Http\Controllers\Admin\Category;

use App\Http\Controllers\Public\Controller;
use App\Models\Category;
use Illuminate\Http\Request;

class CategoryIndexController extends Controller
{
    public function indexCategory()
    {


        $categories = Category::with('children')->whereNull('parent_id')->get();

        return view('Admin.Category.CategoryIndex', compact('categories'));
    }
}
