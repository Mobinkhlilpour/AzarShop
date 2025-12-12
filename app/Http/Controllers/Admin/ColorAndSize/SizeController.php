<?php

namespace App\Http\Controllers\Admin\ColorAndSize;

use App\Http\Controllers\Public\Controller;
use App\Models\Size;
use Illuminate\Http\Request;

class SizeController extends Controller
{
    public function store(Request $request)
    {
        $request->validate(['name' => 'required|string|max:50']);
        Size::create($request->only(['name', 'type']));
        return back()->with('success', 'سایز با موفقیت اضافه شد');
    }

    public function seed()
    {
        $sizes = [
            // سایز لباس
            ['name' => 'XXS', 'type' => 'clothes'],
            ['name' => 'XS',  'type' => 'clothes'],
            ['name' => 'S',   'type' => 'clothes'],
            ['name' => 'M',   'type' => 'clothes'],
            ['name' => 'L',   'type' => 'clothes'],
            ['name' => 'XL',  'type' => 'clothes'],
            ['name' => 'XXL', 'type' => 'clothes'],
            ['name' => 'XXXL','type' => 'clothes'],
            ['name' => 'Free Size', 'type' => 'clothes'],

            // سایز کفش (۳۵ تا ۴۵)
            ...array_map(fn($i) => ['name' => $i, 'type' => 'shoes'], range(35, 45)),

            // سایر
            ['name' => 'One Size', 'type' => 'other'],
            ['name' => 'Standard', 'type' => 'other'],
        ];

        foreach ($sizes as $size) {
            Size::firstOrCreate(
                ['name' => $size['name'], 'type' => $size['type']],
                $size
            );
        }

        return back()->with('success', '۵۵ سایز معروف با موفقیت اضافه شد!');
    }

    public function destroy(Size $size)
    {
        $size->delete();
        return back()->with('success', 'سایز حذف شد');
    }
}
