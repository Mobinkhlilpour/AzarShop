<?php

namespace App\Http\Controllers\Public;

use App\Http\Controllers\Public\Controller;
use App\Models\Category;
use App\Models\Post;
use App\Models\Product;
use App\Models\Setting;
use Illuminate\Http\Request;

class IndexController extends Controller
{
    public function index()
    {
        $setting = Setting::first();

        $this->seo()
            ->setTitle($setting->site_name . ' | خرید آنلاین لباس مردانه و زنانه با بهترین قیمت')
            ->setDescription("{$setting->site_name}؛ فروشگاه اینترنتی تخصصی لباس با جدیدترین مدل‌های مردانه و زنانه، تضمین کیفیت، قیمت مناسب و ارسال سریع. تجربه‌ای شیک و راحت از خرید پوشاک آنلاین.")
            ->setCanonical(url()->current())
            ->addImages(url('images/AA.png'));

        $this->seo()->metatags()->setKeywords('خرید لباس, فروشگاه لباس, لباس مردانه, لباس زنانه, خرید اینترنتی پوشاک, لباس اسپرت, استایل مردانه, استایل زنانه');

        $this->seo()->opengraph()
            ->setTitle($setting->site_name . ' | فروشگاه اینترنتی لباس')
            ->setDescription("خرید جدیدترین لباس‌های مردانه و زنانه با بهترین قیمت و ارسال سریع از {$setting->site_name}. تجربه یک خرید لباس آنلاین مطمئن.")
            ->setUrl(url()->current())
            ->addImage(url('images/AA.png'))
            ->setType('website');



        $featuredProducts = Product::where('status', true)
            ->orderBy('created_at', 'desc')
            ->take(10)
            ->get();

        $discountedProducts = Product::where('status', true)
            ->where('discount_price', '>', 0) // یا whereColumn('special_price', '<', 'price')
            ->orderBy('created_at', 'desc')
            ->take(10)
            ->get();


        $parentCategories = Category::whereNull('parent_id')->with('children')->get();

        $posts = Post::latest()->take(4)->get();
        return view('front-shop.index', compact( 'parentCategories' , 'setting' , 'posts' , 'featuredProducts' , 'discountedProducts'));
    }

}
