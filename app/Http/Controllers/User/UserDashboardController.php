<?php

namespace App\Http\Controllers\User;

use App\Http\Controllers\Public\Controller;
use App\Models\Address;
use App\Models\Order;
use App\Models\Payment;
use App\Models\Setting;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class UserDashboardController extends Controller
{
    public function index()
    {
        $setting = Setting::first();
        $this->seo()
            ->setTitle('پروفایل من | ' . $setting->site_name)
            ->setDescription("مشاهده و ویرایش اطلاعات پروفایل کاربری شما در {$setting->site_name}")
            ->setCanonical(url()->current())
            ->addImages(url('images/AA.png')); // تصویر پیش‌فرض

        $this->seo()->metatags()->addMeta('robots', 'noindex, nofollow');

        $user = Auth::user();
        $orders = Order::where('user_id', $user->id)->where('status', 'paid')->latest()->get();

        return view('profile.dashboard', compact('user', 'orders'));
    }

    public function showOrder($id)
    {


        $order = Order::with('products')
            ->where('id', $id)
            ->where('user_id', auth()->id())
            ->where('status', 'paid')
            ->firstOrFail();
        $setting = Setting::first();
        $payment = Payment::where('order_id', $order->id)->first();
        $user = User::find($order->user_id);

        $address = null;
        if ($payment && $payment->address_id) {
            $address = Address::find($payment->address_id);
        }

        // وضعیت آماده ارسال
        if ($order->ready_to_ship && $order->tracking_serial) {
            $orderStatus = 'ارسال شده';
        } elseif ($order->ready_to_ship) {
            $orderStatus = 'بسته آماده ارسال است';
        } else {
            $orderStatus = 'در حال پردازش';
        }


        $this->seo()
            ->setTitle('جزئیات سفارش #' . $order->id . ' | ' . $setting->site_name)
            ->setDescription('مشاهده جزییات سفارش شما در ' . $setting->site_name)
            ->setCanonical(url()->current())
            ->addImages(url('images/AA.png')); // تصویر پیش‌فرض

        $this->seo()->metatags()->addMeta('robots', 'noindex, nofollow');

        return view('front-shop.Order-Details', compact('order', 'payment', 'address', 'user', 'orderStatus'));
    }

}
