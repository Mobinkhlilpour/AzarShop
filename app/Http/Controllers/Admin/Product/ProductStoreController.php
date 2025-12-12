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

class ProductStoreController extends Controller
{
    public function CraetProductShow(Request $request)
    {
        $category_id = $request->query('category_id');

        $categories = Category::whereNull('parent_id')->with('children')->get();
        $colors     = Color::all();
        $sizes      = Size::all();
        return view('Admin.Product.ProductCreat' ,  compact('category_id' , 'categories' , 'sizes' , 'colors'));
    }
    public function CraetProduct(Request $request)
    {
        $validated = $request->validate([
            'title' => 'required|string|max:255',
            'category_id' => 'nullable|exists:categories,id',
            'description' => 'nullable|string',
            'brand' => 'nullable|string|max:255',
            'gender' => 'required|in:مردانه,زنانه,مردانه و زنانه,بچگانه',
            'price' => 'required|numeric|min:0',
            'discount_price' => 'nullable|numeric|min:0',
            'status' => 'required|boolean',
            'main_image' => 'required|nullable|image|mimes:jpeg,png,jpg,gif|max:5120',
            'stock' => 'required|integer|min:0',
            'attributes' => 'nullable|json',
            'images' => 'nullable|array', // بررسی آرایه تصاویر اضافی
            'images.*.image' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:10240', // ولیدیشن تصاویر اضافی
        ]);

        $product = new Product();

        $product->title = $request->input('title');
        $product->slug = CreateSlug::persian($validated['title']);
        $product->category_id = $request->input('category_id');
        $product->description = $request->input('description');
        $product->brand = $request->input('brand');
        $product->gender = $request->input('gender');
        $product->price = $request->input('price');
        $product->discount_price = $request->input('discount_price');
        $product->status = $request->input('status');
        $product->stock = $request->input('stock');
        $product->attributes = $request->input('attributes');

        $product->save();


        // ذخیره رنگ‌ها
        if (!empty($request['colors'])) {
            $product->colors()->sync($request['colors']); // این خودش اضافه و حذف‌ها را مدیریت می‌کند
        }

        // ذخیره سایزها
        if (!empty($request['sizes'])) {
            $product->sizes()->sync($request['sizes']);
        }


        if ($request->hasFile('main_image')) {
            // دریافت تصویر
            $image = $request->file('main_image');
            // تولید نام یکتا برای تصویر
            $imageName = time() . '.' . $image->extension();
            // ذخیره‌سازی تصویر در پوشه public/product
            $image->move(public_path('product'), $imageName);
            $product->main_image = 'product/' . $imageName;

            // ذخیره تصویر اصلی در جدول product_images با پوزیشن 0
            $productImage = new ProductImages();
            $productImage->product_id = $product->id;
            $productImage->image = 'product/' . $imageName;
            $productImage->alt =  $request->input('title');
            $productImage->position = 0; // تصویر اصلی با پوزیشن 0
            $productImage->save();
        }


        if ($request->hasFile('product_images') && is_array($request->file('product_images'))) {
            $position = 1; // شروع از پوزیشن 1 برای تصاویر اضافی
            foreach ($request->file('product_images') as $image) {
                if ($image) {
                    $productImage = new ProductImages();
                    $productImage->product_id = $product->id;

                    // ذخیره تصویر اضافی
                    $imageName = time() . '-' . uniqid() . '.' . $image->extension();
                    $image->move(public_path('product'), $imageName);
                    $productImage->image = 'product/' . $imageName;

                    // سایر اطلاعات (alt و position)
                    $productImage->alt =  $request->input('title');;
                    $productImage->position = $position++;  // پوزیشن را برای هر تصویر اضافی افزایش می‌دهیم

                    $productImage->save();
                }
            }
        }



        Alert::toast('محصول با موفقیت ایجاد شد ✅', 'success')->position('top-end');

        return redirect()->route('admin.products.showall');
    }
}
