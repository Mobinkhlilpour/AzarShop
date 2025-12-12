<?php

namespace App\Http\Controllers\Admin\ColorAndSize;

use App\Http\Controllers\Public\Controller;
use App\Models\Color;
use App\Models\Size;
use Illuminate\Http\Request;

class ColorController extends Controller
{
    public function index()
    {
        return view('Admin.ColorAndSize.ProductColortAndSize', [
            'colors' => Color::orderBy('id', 'desc')->get(),
            'sizes' => Size::all()
        ]);
    }

    public function seed()
    {
        $predefinedColors = [
            ['name' => 'مشکی', 'hex' => '#000000'],
            ['name' => 'سفید', 'hex' => '#FFFFFF'],
            ['name' => 'خاکستری تیره', 'hex' => '#333333'],
            ['name' => 'خاکستری', 'hex' => '#808080'],
            ['name' => 'خاکستری روشن', 'hex' => '#D3D3D3'],
            ['name' => 'سرمه‌ای', 'hex' => '#1B263B'],
            ['name' => 'آبی کاربنی', 'hex' => '#0D1B2A'],
            ['name' => 'آبی آسمانی', 'hex' => '#87CEEB'],
            ['name' => 'آبی فیروزه‌ای', 'hex' => '#40E0D0'],
            ['name' => 'آبی نفتی', 'hex' => '#2A4F66'],
            ['name' => 'قرمز', 'hex' => '#FF0000'],
            ['name' => 'قرمز تیره', 'hex' => '#C1121F'],
            ['name' => 'قرمز اناری', 'hex' => '#951E2C'],
            ['name' => 'زرشکی', 'hex' => '#800000'],
            ['name' => 'بژ', 'hex' => '#F5F5DC'],
            ['name' => 'کرم', 'hex' => '#FDFD96'],
            ['name' => 'شتری', 'hex' => '#C19A6B'],
            ['name' => 'قهوه‌ای تیره', 'hex' => '#5C4033'],
            ['name' => 'قهوه‌ای روشن', 'hex' => '#D2B48C'],
            ['name' => 'سبز یشمی', 'hex' => '#2E8B57'],
            ['name' => 'سبز زیتونی', 'hex' => '#808000'],
            ['name' => 'سبز ارتشی', 'hex' => '#4B5320'],
            ['name' => 'سبز فسفری', 'hex' => '#39FF14'],
            ['name' => 'بنفش تیره', 'hex' => '#4B0082'],
            ['name' => 'بنفش یاسی', 'hex' => '#C8A2C8'],
            ['name' => 'صورتی', 'hex' => '#FFC1CC'],
            ['name' => 'صورتی پاستیلی', 'hex' => '#F4C2C2'],
            ['name' => 'طلایی', 'hex' => '#FFD700'],
            ['name' => 'نقره‌ای', 'hex' => '#C0C0C0'],
            ['name' => 'رزگلد', 'hex' => '#B76E79'],
        ];

        foreach ($predefinedColors as $color) {
            Color::updateOrCreate(
                ['name' => $color['name']],
                ['hex' => $color['hex']]
            );
        }

        return back()->with('success', '۳۰ رنگ پیشنهادی با موفقیت اضافه شدند!');
    }

    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255|unique:colors,name',
            'hex' => 'required|regex:/^#[0-9A-Fa-f]{6}$/',
        ]);

        Color::create([
            'name' => $request->name,
            'hex'  => $request->hex,
        ]);

        return back()->with('success', 'رنگ با موفقیت اضافه شد!');
    }

    public function destroy(Color $color)
    {
        $color->delete();
        return back()->with('success', 'رنگ حذف شد!');
    }
}
