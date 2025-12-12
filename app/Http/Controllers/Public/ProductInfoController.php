<?php

namespace App\Http\Controllers\Public;

use App\Models\Category;
use App\Models\Product;
use App\Http\Controllers\Public\Controller;
use App\Models\Setting;

class ProductInfoController extends Controller
{

    public function ShowProductInfo($slug)
    {

        $product = Product::with(['images', ])->where('slug', $slug)->firstOrFail();

        $setting = Setting::first();
        $category = Category::findOrFail($product->category_id);

        $relatedProducts = $category->products()
            ->where('slug', '!=', $slug)
            ->orderByRaw('(CASE WHEN stock > 0 THEN 0 ELSE 1 END)') // اول موجودها
            ->latest()
            ->take(12) // اختیاری: فقط ۱۲ تا نشون بده
            ->get();



        $this->seo()
            ->setTitle("{$product->title} | {$product->brand} | {$setting->site_name}")
            ->setDescription("{$product->title} از برند {$product->brand} با بهترین کیفیت و قیمت مناسب. ارسال سریع و خرید آسان از {$setting->site_name}.")
            ->setCanonical(url()->current())
            ->addImages(
                url(
                    optional($product->images()->first())->image ?? 'images/AA.png'
                    )
            );

        $this->seo()->metatags()->setKeywords("{$product->title}, {$product->brand}, خرید آنلاین, فروشگاه لباس, {$setting->site_name}");

        $this->seo()->opengraph()
            ->setTitle("{$product->title} | {$product->brand} | {$setting->site_name}")
            ->setDescription("{$product->title} با کیفیت عالی و ارسال سریع از {$setting->site_name}")
            ->setUrl(url()->current())
            ->addImage(
                url(
                    optional($product->images()->first())->image ?? 'images/AA.png'
                )
            )
            ->setType('product');

        return view('front-shop.About-Product' , [
            'product' => $product,
            'relatedProducts' => $relatedProducts
        ]);
    }
}
