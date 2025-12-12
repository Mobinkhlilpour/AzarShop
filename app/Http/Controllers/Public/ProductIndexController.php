<?php

namespace App\Http\Controllers\Public;

use App\Http\Controllers\Public\Controller;
use App\Models\Category;
use App\Models\Product;
use App\Models\Setting;
use Illuminate\Http\Request;

class ProductIndexController extends Controller
{
    public function ProductShow($category_id)
    {
        $category = Category::with('children')->findOrFail($category_id);
        $setting = Setting::first();
        // جمع کردن تمام ID های دسته + زیر دسته‌ها
        $allCategoryIds = $category->getAllCategoryIds();

        // گرفتن محصولات همه دسته‌ها
        $products = Product::whereIn('category_id', $allCategoryIds)
            ->orderByRaw('CASE WHEN stock > 0 THEN 0 ELSE 1 END')
            ->latest()
            ->get();


        $this->seo()
            ->setTitle("محصولات {$category->name} | {$setting->site_name}")
            ->setDescription("خرید آنلاین {$category->name} با بهترین قیمت، تخفیف‌های ویژه و ارسال سریع از {$setting->site_name}. جدیدترین مدل‌ها و بهترین کیفیت در انتظار شماست.")
            ->setCanonical(url()->current())
            ->addImages(url($category->image ?? 'images/AA.png'));

        $this->seo()->metatags()->setKeywords("خرید {$category->name}, {$category->name}, فروشگاه لباس, {$setting->site_name}");

        $this->seo()->opengraph()
            ->setTitle("محصولات {$category->name} | {$setting->site_name}")
            ->setDescription("جدیدترین {$category->name} با بهترین کیفیت و قیمت از {$setting->site_name}")
            ->setUrl(url()->current())
            ->addImage(url($category->image ?? 'images/AA.png'))
            ->setType('website');


        return view('front-shop.Product', [
            'products' => $products,
            'category' => $category
        ]);
    }
}
