<?php

namespace App\Http\Controllers\Public;

use App\Http\Controllers\Public\Controller;
use App\Models\Product;
use App\Models\Setting;
use Illuminate\Http\Request;

class ProductShowAllcontroller extends Controller
{
    public function ShowAll()
    {
        $products = Product::where('status', 1)
            ->orderByRaw('stock = 0') // اول موجودها، آخر ناموجودها
            ->paginate(20); // 20 محصول در هر صفحه
        $setting = Setting::first();

        $this->seo()
            ->setTitle("تمام محصولات | {$setting->site_name}")
            ->setDescription("خرید آنلاین انواع محصولات لباس مردانه و زنانه با بهترین قیمت، تخفیف‌های ویژه و ارسال سریع از {$setting->site_name}. جدیدترین مدل‌ها و بهترین کیفیت در انتظار شماست.")
            ->setCanonical(url()->current())
            ->addImages(url('images/AA.png')); // تصویر پیش‌فرض فروشگاه

        $this->seo()->metatags()->setKeywords('فروشگاه لباس, خرید آنلاین, لباس مردانه, لباس زنانه, خرید اینترنتی پوشاک, محصولات جدید');

        $this->seo()->opengraph()
            ->setTitle("تمام محصولات | {$setting->site_name}")
            ->setDescription("جدیدترین لباس‌های مردانه و زنانه با بهترین کیفیت و قیمت از {$setting->site_name}")
            ->setUrl(url()->current())
            ->addImage(url('images/AA.png'))
            ->setType('website');



        return view('front-shop.ProductAll', [
            'products' => $products,
        ]);
    }
}
