<?php

namespace App\Http\Controllers\Public;

use App\Http\Controllers\Public\Controller;
use App\Models\Product;
use App\Models\Wishlists;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class WishlistController extends Controller
{
    public function toggle(Request $request)
    {
        $request->validate([
            'product_id' => 'required|exists:products,id'
        ]);

        $wishlist = Wishlists::where('user_id', auth()->id())
            ->where('product_id', $request->product_id)
            ->first();

        if ($wishlist) {
            $wishlist->delete();
            return response()->json(['status' => 'removed']);
        } else {
            Wishlists::create([
                'user_id' => auth()->id(),
                'product_id' => $request->product_id
            ]);
            return response()->json(['status' => 'added']);
        }
    }

    public function index()
    {
        // دریافت ویشرلیست کاربر با محصولات و صفحه‌بندی
        $wishlists = Wishlists::where('user_id', auth()->id())
            ->with('product')
            ->paginate(10); // ۱۰ محصول در هر صفحه

        // فقط محصولات را استخراج می‌کنیم
        $products = $wishlists->map(fn($w) => $w->product)->filter();

        return view('wishlist.WishlistIndex', [
            'products' => $products,
            'wishlists' => $wishlists, // برای استفاده از صفحه‌بندی
        ]);
    }
}
