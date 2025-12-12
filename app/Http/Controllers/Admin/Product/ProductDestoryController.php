<?php

namespace App\Http\Controllers\Admin\Product;

use App\Http\Controllers\Public\Controller;
use App\Models\Product;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use RealRashid\SweetAlert\Facades\Alert;

class ProductDestoryController extends Controller
{
    public function DeleteProduct(Product $product)
    {

        try {
            if ($product->main_image && file_exists(public_path($product->main_image))) {
                unlink(public_path($product->main_image));
            }

            // حذف تصاویر گالری
            foreach ($product->images as $img) {
                if (file_exists(public_path($img->image))) {
                    unlink(public_path($img->image));
                }
                $img->delete();
            }

            $product->colors()->detach();
            $product->sizes()->detach();
            $product->delete();



            Alert::toast('محصول با موفقیت حذف شد ✅', 'success')->position('top-end');

        } catch (\Exception $e) {
            // 5️⃣ پیام خطا
            Alert::toast('مشکلی پیش آمد، لطفاً دوباره تلاش کنید ❌', 'error')->position('bottom-end');
        }

        return redirect()->back();

    }
}
