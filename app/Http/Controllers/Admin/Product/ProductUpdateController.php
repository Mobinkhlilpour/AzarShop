<?php

namespace App\Http\Controllers\Admin\Product;

use App\Helpers\CreateSlug;
use App\Http\Controllers\Public\Controller;
use App\Models\Category;
use App\Models\Color;
use App\Models\Product;
use App\Models\ProductImages;
use App\Models\Size;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use RealRashid\SweetAlert\Facades\Alert;

class ProductUpdateController extends Controller
{
    public function EditProductShow($slug)
    {
        $product = Product::with('images')->where('slug', $slug)->firstOrFail();

        $categories = Category::with('children')->whereNull('parent_id')->get();
        $colors     = Color::all();
        $sizes      = Size::all();
        return view('Admin.Product.ProductEdite', compact('product' , 'categories' , 'sizes' , 'colors' ));
    }


    public function EditProduct(Request $request, $slug)
    {
        $product = Product::with(['colors', 'sizes'])->where('slug', $slug)->firstOrFail();


        $validated = $request->validate([
            'title' => 'required|string|max:255',
            'category_id' => 'nullable|exists:categories,id',
            'description' => 'nullable|string',
            'brand' => 'nullable|string|max:255',
            'gender' => 'required|in:مردانه,زنانه,مردانه و زنانه,بچگانه',
            'price' => 'required|numeric|min:0',
            'discount_price' => 'nullable|numeric|min:0|lt:price',
            'status' => 'required|boolean',
            'main_image' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:5120',
            'stock' => 'required|integer|min:0',
            'attributes' => 'nullable|json',
            'product_images' => 'nullable|array',
            'product_images.*' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:10240',
            'existing_images' => 'nullable|array', // تصاویر قبلی که کاربر نگه می‌دارد
        ]);

        try {



            $product->update([
                'title'          => $request->title,
                'slug'           => CreateSlug::persian($request->title),
                'category_id'    => $request->category_id,
                'brand'          => $request->brand,
                'description'    => $request->description,
                'gender'         => $request->gender,
                'status'         => $request->status,
                'price'          => $request->price,
                'discount_price' => $request->discount_price,
                'attributes'     => $validated['attributes'],
                'stock'          => $request->stock,
            ]);


            if ($request->hasFile('main_image')) {

                // پیدا کردن رکورد قبلی تصویر اصلی
                $oldMain = ProductImages::where('product_id', $product->id)
                    ->where('position', 0)
                    ->first();

                // حذف فایل قبلی از پوشه
                if ($oldMain && file_exists(public_path($oldMain->image))) {
                    unlink(public_path($oldMain->image));
                }

                // حذف رکورد قبلی از دیتابیس
                ProductImages::where('product_id', $product->id)
                    ->where('position', 0)
                    ->delete();

                // آپلود تصویر جدید
                $file = $request->file('main_image');
                $filename = time() . '_' . uniqid() . '.' . $file->getClientOriginalExtension();
                $file->move(public_path('product'), $filename);

                // مسیر نهایی
                $path = 'product/' . $filename;

                // درج تصویر جدید با position = 0
                ProductImages::create([
                    'product_id' => $product->id,
                    'image'      => $path,
                    'alt'        => $product->title,
                    'position'   => 0,
                ]);
            }




            if ($request->hasFile('product_images')) {

                // آخرین پوزیشن را بگیر
                $lastPos = ProductImages::where('product_id', $product->id)->max('position') ?? 0;

                foreach ($request->file('product_images') as $index => $image) {

                    $filename = time() . '_' . uniqid() . '.' . $image->getClientOriginalExtension();
                    $image->move(public_path('product'), $filename);

                    $path = 'product/' . $filename;

                    ProductImages::create([
                        'product_id' => $product->id,
                        'image'      => $path,
                        'alt'        => $product->title,
                        'position'   => $lastPos + $index + 1,
                    ]);
                }
            }


            $product->colors()->sync($request->colors ?? []);
            $product->sizes()->sync($request->sizes ?? []);


            Alert::toast('محصول با موفقیت بروزرسانی شد ✅', 'success')->position('top-end');




        } catch (\Exception $e) {
            // 5️⃣ پیام خطا
            return $e;
            Alert::toast('مشکلی پیش آمد، لطفاً دوباره تلاش کنید ❌', 'error')->position('bottom-end');
        }



        return redirect()->route('admin.products.showall');

    }






    public function deleteMainImage(ProductImages $image)
    {
        if ($image->image && file_exists(public_path($image->image))) {
            unlink(public_path($image->image));
        }

        $image->delete();
        return back()->with('success', 'تصویر اصلی حذف شد.');
    }

    public function deleteImage(ProductImages $image)
    {
        if ($image->image && file_exists(public_path($image->image))) {
            unlink(public_path($image->image));
        }

        $image->delete();

        return back()->with('success', 'تصویر گالری حذف شد.');
    }
}
