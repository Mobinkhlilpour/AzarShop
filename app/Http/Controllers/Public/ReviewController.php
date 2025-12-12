<?php

namespace App\Http\Controllers\Public;

use App\Http\Controllers\Public\Controller;
use App\Models\Product;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class ReviewController extends Controller
{
    public function store(Request $request, Product $product)
    {
        $request->validate([
            'rating'   => 'required|integer|min:1|max:5',
            'comment'  => 'nullable|string|max:1000',
        ]);

        // جلوگیری از نظر تکراری
        if ($product->reviews()->where('user_id', Auth::id())->exists()) {
            return back()->with('error', 'شما قبلاً برای این محصول نظر داده‌اید.');
        }

        $product->reviews()->create([
            'user_id'  => Auth::id(),
            'rating'   => $request->rating,
            'comment'  => $request->comment,
            'approved' => false, // مدیر باید تأیید کنه
        ]);

        return back()->with('success', 'نظر شما با موفقیت ثبت شد و پس از بررسی نمایش داده خواهد شد.');
    }
}
