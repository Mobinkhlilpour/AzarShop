<?php

namespace App\Http\Controllers\Cart;

use App\Helpers\Cart\Cart;
use App\Http\Controllers\Public\Controller;
use App\Models\Product;
use App\Models\Setting;
use Illuminate\Http\Request;
use Psr\Container\ContainerExceptionInterface;
use Psr\Container\NotFoundExceptionInterface;

class CartController extends Controller
{
    public function Cart()
    {
        $setting = Setting::first();
        $this->seo()
            ->setTitle('سبد خرید | ' . $setting->site_name)
            ->setDescription('مشاهده و مدیریت محصولات انتخابی شما در سبد خرید ' . $setting->site_name)
            ->setCanonical(url()->current());

        $this->seo()->metatags()->addMeta('robots', 'noindex, nofollow');

//        $cart = json_decode(request()->cookie('cart'), true);
//        return response()->json($cart);
        $setting = Setting::first();
        return view('front-shop.Cart.Cart' , compact('setting'));
    }

    /**
     * @throws ContainerExceptionInterface
     * @throws NotFoundExceptionInterface
     */
    public function addToCart(Product $product, Request $request)
    {
        $colorId = $request->input('color_id');
        $sizeId  = $request->input('size_id');
        $qty     = (int) ($request->quantity ?? 1);

        // مجموع تعداد محصول در سبد (تمام رنگ‌ها و سایزها)
        $allItemsOfProduct = Cart::all()->filter(fn($item) => $item['product_id'] == $product->id);
        $currentTotalQty = $allItemsOfProduct->sum('quantity');

        // حداکثر تعداد قابل اضافه شدن
        $availableQty = $product->stock - $currentTotalQty;
        if ($availableQty <= 0) {
            // موجودی کافی نیست، اضافه نشود
            return redirect('/cart')->with('warning', 'موجودی محصول کافی نیست.');
        }

        // محدود کردن تعداد درخواستی به موجودی باقیمانده
        $qtyToAdd = min($qty, $availableQty);

        // بررسی آیتم تکراری با همان رنگ و سایز
        $existingItemId = Cart::findDuplicate($product->id, $colorId, $sizeId);

        if ($existingItemId) {
            $existingItem = Cart::get($existingItemId);
            $newQty = $existingItem['quantity'] + $qtyToAdd;
            Cart::update($existingItemId, ['quantity' => $newQty]);
        } else {
            // فقط اگر چیزی برای اضافه کردن باقی مانده
            if ($qtyToAdd > 0) {
                Cart::put([
                    'product_id' => $product->id,
                    'color_id'   => $colorId,
                    'size_id'    => $sizeId,
                    'quantity'   => $qtyToAdd,
                ]);
            }
        }

        return redirect('/cart');
    }

    public function updateQuantity(Request $request)
    {
        $data = $request->validate([
            'quantity' => 'required|integer|min:1',
            'id'       => 'required',
        ]);

        if (Cart::has($data['id'])) {
            $item = Cart::get($data['id']);
            $product = Product::find($item['product_id']);

            if ($product) {
                // اگر تعداد جدید بیشتر از موجودی شد، محدودش کن
                $qty = min($data['quantity'], $product->stock);

                Cart::update($data['id'], ['quantity' => $qty]);

                return response(['status' => 'success', 'quantity' => $qty]);
            }
        }

        return response(['status' => 'error'], 404);
    }


    public function cartDelete($id)
    {
        Cart::delete($id);
        return back();
    }




    public function saveAddress(Request $request)
    {
        // اعتبارسنجی
        $data = $request->validate([
            'address' => 'required|string',
            'pelak' => 'required|string',
            'vahed' => 'nullable|string',
            'address_name' => 'required|string',
            'recipient' => 'required|string|in:self,other',
            'other_name' => 'nullable|string',
            'other_phone' => 'nullable|string',
        ]);

        // ذخیره در دیتابیس (اختیاری)
        // Address::create([...]);

        return response()->json(['status' => 'ok']);
    }

}
