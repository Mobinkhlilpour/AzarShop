<?php

namespace App\Http\Controllers\Public;

use App\Http\Controllers\Public\Controller;
use App\Models\Product;
use App\Models\Setting;
use Illuminate\Http\Request;

class SearchController extends Controller
{
    /**
     * نمایش نتایج جستجو
     */
    public function indexSearch(Request $request)
    {
        $query = request('q');
        $setting = Setting::first();
        if ($query) {
            $products = Product::query()
                ->where(function($q) use ($query) {
                    $q->where('title', 'LIKE', "%{$query}%")
                        ->orWhere('brand', 'LIKE', "%{$query}%")
                        ->orWhere('description', 'LIKE', "%{$query}%");
                })
                ->orderByRaw("CASE WHEN title LIKE ? THEN 0 ELSE 1 END", ["%{$query}%"])
                ->paginate(20);
        } else {
            $products = Product::query()->paginate(20);
        }


        $this->seo()
            ->setTitle("جستجو برای '{$query}' | {$setting->site_name}")
            ->setDescription("نتایج جستجو برای '{$query}' در {$setting->site_name}. مشاهده جدیدترین محصولات، قیمت‌ها و ارسال سریع.")
            ->setCanonical(url()->current())
            ->addImages(url('images/AA.png'));

        $this->seo()->metatags()->setKeywords("جستجو {$query}, خرید آنلاین, {$setting->site_name}, فروشگاه لباس");

        $this->seo()->opengraph()
            ->setTitle("نتایج جستجو برای '{$query}' | {$setting->site_name}")
            ->setDescription("مشاهده نتایج جستجو برای '{$query}' در {$setting->site_name}")
            ->setUrl(url()->current())
            ->addImage(url('images/AA.png'))
            ->setType('website');


        // بازگرداندن به ویو و ارسال نتایج و متن جستجو
        return view('front-shop.ProductSherch', [
            'products' => $products,
            'query' => $query,
        ]);
    }
}
