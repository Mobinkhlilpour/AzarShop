<?php

namespace App\Http\Controllers\Admin\Order;

use App\Http\Controllers\Public\Controller;
use App\Models\Order;
use Illuminate\Http\Request;
use Morilog\Jalali\CalendarUtils;
use RealRashid\SweetAlert\Facades\Alert;
use Barryvdh\DomPDF\Facade\Pdf;
use Symfony\Component\HttpFoundation\StreamedResponse;

class OrderController extends Controller
{
    // لیست سفارش‌ها
    public function orderindex(Request $request)
    {
        $query = Order::with(['user', 'products', 'payments']);
        $status = $request->has('status') ? $request->status : 'paid';
        // جستجوی متن آزاد
        if ($request->filled('q')) {
            $search = $request->q;
            $query->where(function($q) use ($search) {
                $q->where('id', $search) // شماره سفارش
                ->orWhereHas('user', function($qu) use ($search) { // نام یا موبایل کاربر
                    $qu->where('name', 'like', "%$search%")
                        ->orWhere('phone_number', 'like', "%$search%");
                });
            });
        }

        if ($status) {
            $query->where('status', $status);
        }
        if ($request->filled('payment_method')) {
            $query->where('payment_method', $request->payment_method);
        }

        if ($request->filled('from_date') && $request->filled('to_date')) {
            try {
                $from = CalendarUtils::createCarbonFromFormat('Y/m/d', $request->from_date)->startOfDay();
                $to = CalendarUtils::createCarbonFromFormat('Y/m/d', $request->to_date)->endOfDay();
                $query->whereBetween('created_at', [$from, $to]);
            } catch (\Exception $e) {
                // اگر تاریخ معتبر نبود، نادیده بگیر
            }
        }

        $orders = $query->latest()->paginate(10);

        return view('Admin.Order.Orders', compact('orders' , 'status'));
    }


    public function updateTracking(Request $request, Order $order) {


        $request->validate([
            'tracking_serial' => 'nullable|string|max:255',
        ]);

        // ساختن ارور تستی
        if(!$request->tracking_serial) {

            $order->update([
                'tracking_serial' => null,
            ]);
            return redirect()->back();
        }
        $order->update([
            'tracking_serial' => $request->tracking_serial,
        ]);

        return back()->with('success', 'کد رهگیری با موفقیت ذخیره شد.');
    }

    // نمایش جزئیات سفارش
    public function show(Order $order)
    {
        $order->load(['user', 'products', 'payments']);

        return view('Admin.Order.OrderUpdate', compact('order'));
    }


    // تغییر وضعیت سفارش
    public function updateStatus(Request $request, Order $order)
    {
        $request->validate(['status' => 'required|string']);
        $order->update(['status' => $request->status]);

        return back()->with('success', '✅ وضعیت سفارش با موفقیت به‌روزرسانی شد.');
    }

    // حذف سفارش
    public function destroy(Order $order)
    {
        $order->delete();
        return back()->with('success', '🗑 سفارش با موفقیت حذف شد.');
    }

    // صدور CSV
    public function exportCsv()
    {
        $response = new StreamedResponse(function () {
            $handle = fopen('php://output', 'w');
            fputcsv($handle, ['ID', 'کاربر', 'مبلغ', 'وضعیت', 'تعداد پرداخت‌ها', 'تاریخ']);

            Order::with('user', 'payments')->chunk(100, function ($orders) use ($handle) {
                foreach ($orders as $order) {
                    fputcsv($handle, [
                        $order->id,
                        optional($order->user)->name,
                        $order->price,
                        $order->status,
                        $order->payments->count(),
                        $order->created_at->format('Y-m-d H:i'),
                    ]);
                }
            });

            fclose($handle);
        });

        $response->headers->set('Content-Type', 'text/csv');
        $response->headers->set('Content-Disposition', 'attachment; filename="orders.csv"');

        return $response;
    }




    public function toggleReady(Request $request, Order $order)
    {
        $order->ready_to_ship = $request->ready;
        $order->save();

        return response()->json(['status' => 'success']);
    }



    public function exportPdf()
    {
        $orders = Order::with('user')->latest()->get();

        $pdf = Pdf::loadView('Admin.Order.Pdf', compact('orders'))
            ->setPaper('a4', 'portrait');

        return $pdf->download('orders.pdf');
    }
}
