<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Public\Controller;
use App\Models\Setting;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use RealRashid\SweetAlert\Facades\Alert;

class SettingController extends Controller
{
    public function index()
    {
        $setting = Setting::first(); // همیشه فقط یکی داریم
        return view('Admin.Settings.Settings-index', compact('setting'));
    }

    public function update(Request $request)
    {
        $setting = Setting::firstOrCreate([]);

        $imgUrl = $setting->logo;
        if ($request->hasFile('logo')) {

                // حذف لوگوی قبلی
                if ($imgUrl && file_exists(public_path($imgUrl))) {
                    unlink(public_path($imgUrl));
                }

                // ذخیره لوگوی جدید
                $file = $request->file('logo');
                $newFilename = time() . '.' . $file->getClientOriginalExtension();
                $file->move(public_path('logos/'), $newFilename);

                $imgUrl = 'logos/' . $newFilename; // مسیر نسبی برای دیتابیس



        }

        $setting->update([
            'site_name' => $request->site_name,
            'phone' => $request->phone,
            'logo' => $imgUrl,
            'email' => $request->email,
            'address' => $request->address,
            'instagram' => $request->instagram,
            'telegram' => $request->telegram,
            'whatsapp' => $request->whatsapp,
            'shipping_price' => $request->shipping_price,

        ]);

        Alert::toast('تنظیمات با موفقیت ذخیره شد ✅', 'success')->position('top-end');
        return redirect()->back();
    }
}
