<?php

namespace App\Http\Controllers\Admin\Category;

use App\Helpers\CreateSlug;
use App\Http\Controllers\Public\Controller;
use App\Models\Category;
use App\Models\Product;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use RealRashid\SweetAlert\Facades\Alert;

class CategoryUpdateController extends Controller
{
    public function EditCategoryShow($slug)
    {
        $category = Category::where('slug', $slug)->firstOrFail();

        $categories = Category::whereNull('parent_id')->get();
        return view('Admin.Category.CategoryEdite', compact('category' , 'categories'));
    }


    public function EditCategory(Request $request, $slug)
    {
        $category = Category::where('slug', $slug)->firstOrFail();

        // همه دسته‌ها باید تصویر داشته باشند
        $rules = [
            'name' => 'required|string|max:255',
            'parent_id' => 'nullable|exists:categories,id',
            'image' => 'sometimes|image|mimes:jpg,jpeg,png,webp,svg|max:2048',
        ];

        $validated = $request->validate($rules);

        // اگر فایل تصویر جدید آپلود شد → حذف تصویر قبلی و ذخیره جدید
        if ($request->hasFile('image')) {
            if ($category->image && file_exists(public_path($category->image))) {
                unlink(public_path($category->image));
            }

            $file = $request->file('image');
            $filename = time() . '.' . $file->getClientOriginalExtension();
            $file->move(public_path('category'), $filename);
            $category->image = 'category/' . $filename;
        }

        $category->name = $validated['name'];
        $category->parent_id = $request->input('parent_id') ?: null;
        $category->slug = CreateSlug::persian($validated['name']);

        $category->save();

        Alert::toast('دسته‌بندی با موفقیت بروزرسانی شد ✅', 'success')->position('top-end');

        return redirect()->route('categories');
    }

}
