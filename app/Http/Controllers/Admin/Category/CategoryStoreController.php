<?php

namespace App\Http\Controllers\Admin\Category;

use App\Helpers\CreateSlug;
use App\Http\Controllers\Public\Controller;
use App\Models\Category;
use App\Models\Product;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Monolog\Handler\IFTTTHandler;
use RealRashid\SweetAlert\Facades\Alert;

class CategoryStoreController extends Controller
{

    public function CraetCategoryShow(Request $request)
    {
        $categories = Category::whereNull('parent_id')->get();
        return view('Admin.Category.CategoryCreat' , compact('categories'));
    }

    private function persianSlug($string) {
        // حذف کاراکترهای غیر مجاز
        $string = preg_replace('/[^\p{L}\p{N}\s-]+/u', '', $string);
        // جایگزینی فاصله با -
        $string = preg_replace('/[\s]+/u', '-', $string);
        return mb_strtolower($string);
    }

    public function CraetCategory(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'parent_id' => 'nullable|exists:categories,id',
            'image' => 'required|image|mimes:jpg,jpeg,png,webp|max:2048', // عکس برای همه دسته‌ها الزامی شد
        ], [
            'name.required' => 'نام دسته بندی الزامی است.',
            'name.string'   => 'نام دسته بندی باید متن باشد.',
            'name.max'      => 'طول نام نباید بیش از ۲۵۵ کاراکتر باشد.',
            'image.required' => 'تصویر دسته بندی الزامی است.',
            'image.image'     => 'فایل ارسالی باید تصویر باشد.',
            'image.mimes'     => 'فرمت تصویر باید jpg، jpeg، png یا webp باشد.',
            'image.max'       => 'حجم تصویر نباید بیشتر از 2 مگابایت باشد.',
        ]);

        try {
            $imagePath = null;

            if ($request->file('image')){
                $image = $request->file('image');
                $imageName = time() . '.' . $image->extension();
                $image->move(public_path('category'), $imageName);
                $imagePath = 'category/' . $imageName;
            }

            $slug = CreateSlug::persian($validated['name']);

            Category::create([
                'name'      => $validated['name'],
                'slug'      => $slug,
                'parent_id' => $validated['parent_id'] ?? null,
                'image'     =>  $imagePath,
            ]);

            Alert::toast('دسته بندی با موفقیت ایجاد شد ✅', 'success')->position('top-end');

            return redirect()->route('categories');
        } catch (\Exception $e) {
            \Log::error('Category creation error: ' . $e->getMessage());
            Alert::toast('مشکلی پیش آمد، لطفاً دوباره تلاش کنید ❌', 'error')->position('bottom-end');
            return redirect()->back();
        }
    }
}
