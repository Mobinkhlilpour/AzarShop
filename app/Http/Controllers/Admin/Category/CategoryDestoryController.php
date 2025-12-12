<?php

namespace App\Http\Controllers\Admin\Category;

use App\Http\Controllers\Public\Controller;
use App\Models\Category;
use App\Models\Product;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use RealRashid\SweetAlert\Facades\Alert;

class CategoryDestoryController extends Controller
{
    public function DeleteCategory($slug)
    {

        try {

            $category = Category::where('slug', $slug)->firstOrFail();

            if ($category->image && file_exists(public_path($category->image))) {
                unlink(public_path($category->image));
            }


            $category->delete();


            Alert::toast('دسته بندی با حذف شد ✅', 'success')->position('top-end');

        } catch (\Exception $e) {
            // 5️⃣ پیام خطا
            Alert::toast('مشکلی پیش آمد، لطفاً دوباره تلاش کنید ❌', 'error')->position('bottom-end');
        }

        return redirect()->back();

    }
}
