<?php

namespace App\Http\Controllers\Payment;

use App\Helpers\Cart\Cart;
use App\Http\Controllers\Public\Controller;

use App\Models\Payment;
use App\Models\Product;
use App\Models\Setting;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Ipe\Sdk\Facades\SmsIr;
use RealRashid\SweetAlert\Facades\Alert;

class
PaymentController extends Controller
{
    public function Payment(Request $request)
    {

        $cart = Cart::all();

        if ($cart->count()){



            // 1) محاسبه قیمت کل محصولات بر اساس قیمت محصول از DB
            $price = $cart->sum(function ($item) {
                $product = Product::find($item['product_id']);

                if (!$product) return 0; // اگر محصول حذف شده بود

                $finalPrice = $product->discount_price ?? $product->price;

                return $finalPrice * $item['quantity'];
            });


            // 2) هزینه ارسال
            $shipping_price = Setting::first()->shipping_price ?? 0;

            if ($price <= 0) {
                $shipping_price = 0;
            }

            // 3) قیمت نهایی
            $final_price = $price + $shipping_price;


            // 4) ساخت ساختار items برای attach
            $orderItems = [];

            foreach ($cart as $item) {
                $orderItems[$item['product_id']] = [
                    'quantity' => $item['quantity'],
                    'color_id' => $item['color_id'] ?? null,
                    'size_id'  => $item['size_id'] ?? null,
                ];
            }


            // 5) ساخت سفارش
            $order = auth()->user()->orders()->create([
                'status'         => 'unpaid',
                'price'          => $final_price,
                'product_price'  => $price,
                'shipping_price' => $shipping_price
            ]);

            // 6) attach محصولات
            $order->products()->attach($orderItems);

//            $token =config('service.payping.token');
            $token = '82F1CB98CCFEB63F1C9A86C73C33C049857E9FC3D2263FD1A27B1BBE9FD8FEAC-1';
            $res_number = Str::random();










//            $args = [
//                "amount" => $final_price,
//
//                "payerName" => auth()->user()->name,
//
//                "returnUrl" => route('payment.callback'),
//                "clientRefId" => $res_number
//            ];
//
//            $payment = new \PayPing\Payment($token);
//
//
//            try {
//                $payment->pay($args);
//            } catch (\Exception $e) {
//                throw $e;
//            }





            $data = $request->validate([
                'address_id' => 'required|exists:addresses,id',
            ]);

            $order->payments()->create([
                'resnumber' => $res_number,
                'address_id'  => $data['address_id'],
                'price' => $final_price,
            ]);

            Cart::flush();

            return redirect($payment->getPayUrl());
        }

        return back();
    }

    public function CallBack(Request $request)
    {
        $token =config('service.payping.token');

        $payment = Payment::where('resnumber' , $request->clientrefid)-> firstOrFail;
        $payping = new \PayPing\Payment($token);

        try {


            if($payping->verify($request->refid, 1000)){
                $payment->update([
                    'status' => 1
                ]);

                $payment->order()->update([
                   'status' => 'paid'
                ]);

                $setting = \App\Models\Setting::first();
                $adminPhone = $setting->phone ?? '09146645452';



                $templateId = env('ADMIN_TEMPLATEID');
                $parameters = [
                    ["name" => "OrderId", "value" => $payment->order->id],
                    ["name" => "Price", "value" => number_format($payment->order->price)]
                ];
                SmsIr::verifySend($adminPhone, $templateId, $parameters);


                Alert::toast(' پرداخت با موفقیت انجام شد ✅', 'success')
                    ->position('top-end')
                    ->timerProgressBar()
                    ->autoClose(3000);

            }else{

                Alert::toast('پرداخت تایید نشد ❌', 'error')
                    ->position('top-end')
                    ->timerProgressBar()
                    ->autoClose(3000);

            }
        }
        catch (\Exception $e) {
            $errors = collect(json_decode($e->getMessage(), true));

            Alert::toast('❌' . $errors->join(', ') , 'error')
                ->position('top-end')
                ->timerProgressBar()
                ->autoClose(3000);

        }
    }
}
