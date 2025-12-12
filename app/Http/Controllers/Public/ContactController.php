<?php

namespace App\Http\Controllers\Public;

use App\Http\Controllers\Public\Controller;
use App\Models\Setting;
use Illuminate\Http\Request;

class ContactController extends Controller
{
    public function indexContact()
    {
        $setting = Setting::first();
        $this->seo()
            ->setTitle('تماس با ما | ' . $setting->site_name)
            ->setDescription("با تیم پشتیبانی {$setting->site_name} در ارتباط باشید. پاسخگویی سریع، پشتیبانی حرفه‌ای و اطلاعات تماس کامل برای رفع نیازهای شما.")
            ->setCanonical(url()->current())
            ->addImages(url('images/AA.png'));

        $this->seo()->metatags()->setKeywords('تماس با ما, پشتیبانی, فروشگاه لباس, شماره تماس, ایمیل فروشگاه');

        $this->seo()->opengraph()
            ->setTitle('تماس با ما | ' . $setting->site_name)
            ->setDescription("با تیم پشتیبانی {$setting->site_name} در ارتباط باشید. پاسخگویی سریع و حرفه‌ای.")
            ->setUrl(url()->current())
            ->addImage(url('images/AA.png'))
            ->setType('website');


        return view('front-shop.Contact-Us' , compact('setting'));
    }
}
