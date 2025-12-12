<?php

namespace App\Http\Controllers\Public;

use App\Http\Controllers\Public\Controller;
use App\Models\Setting;
use Illuminate\Http\Request;

class AboutUsController extends Controller
{
    public function indexAboutUs()
    {
        $setting = Setting::first();
        $this->seo()
            ->setTitle('درباره ما | ' . $setting->site_name)
            ->setDescription("{$setting->site_name}؛ فروشگاه اینترنتی لباس با جدیدترین مدل‌های مردانه و زنانه، تضمین کیفیت، ارسال سریع و پشتیبانی ۲۴ ساعته. درباره تیم و اهداف ما بیشتر بدانید.")
            ->setCanonical(url()->current())
            ->addImages(url('images/AA.png'));

        $this->seo()->metatags()->setKeywords('درباره ما, فروشگاه لباس, تیم فروشگاه, اهداف فروشگاه, خرید لباس آنلاین');

        $this->seo()->opengraph()
            ->setTitle('درباره ما | ' . $setting->site_name)
            ->setDescription("{$setting->site_name}؛ فروشگاه لباس با کیفیت، ارسال سریع و پشتیبانی ۲۴ ساعته. درباره تیم و اهداف ما بیشتر بدانید.")
            ->setUrl(url()->current())
            ->addImage(url('images/AA.png'))
            ->setType('website');


        return view('front-shop.About-Us' , compact('setting'));
    }
}
