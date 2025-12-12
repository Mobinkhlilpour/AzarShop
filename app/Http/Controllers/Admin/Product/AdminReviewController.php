<?php

namespace App\Http\Controllers\Admin\Product;

use App\Http\Controllers\Public\Controller;
use App\Models\Review;
use Illuminate\Http\Request;


class AdminReviewController extends Controller
{

    public function indexReview(Request $request)
    {
        $query = Review::with(['user', 'product'])->latest();

        // جستجو
        if ($search = $request->get('search')) {
            $query->where(function($q) use ($search) {
                $q->whereHas('user', fn($qu) => $qu->where('name', 'like', "%{$search}%"))
                    ->orWhereHas('product', fn($qu) => $qu->where('name', 'like', "%{$search}%"))
                    ->orWhere('comment', 'like', "%{$search}%");
            });
        }


        if ($status = $request->get('status')) {
            if ($status === 'pending') {
                $query->where('approved', false);
            } elseif ($status === 'approved') {
                $query->where('approved', true);
            } elseif ($status === 'rejected') {
                $query->whereNull('approved'); // یا فیلد rejected داشته باشی
            }
        } else {
            // به صورت پیش‌فرض فقط نظرات در انتظار و تأیید شده رو نشون بده
            $query->whereNotNull('approved')->orWhere('approved', false);
        }

        $reviews = $query->paginate(20)->withQueryString(); // مهم: withQueryString()
        return view('Admin.Product.ProductReviews', [
            'reviews' => $reviews,
            'pendingCount'   => Review::where('approved', false)->count(),
            'approvedCount'  => Review::where('approved', true)->count(),
            'rejectedCount'  => Review::where('approved', null)->count(), // یا فیلد جداگانه
            'totalCount'     => Review::count(),
        ]);
    }

    public function approve(Review $review)
    {
        $review->update(['approved' => true]);
        return back()->with('success', 'نظر با موفقیت تأیید شد.');
    }

    public function destroy(Review $review)
    {
        $review->delete();
        return back()->with('success', 'نظر حذف شد.');
    }
}
