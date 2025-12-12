<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Public\Controller;
use App\Models\Category;
use App\Models\Order;
use App\Models\Product;
use App\Models\User;
use App\Models\Visitor;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Morilog\Jalali\Jalalian;
use Ipe\Sdk\Facades\SmsIr;

class AdminIndexController extends Controller
{
    public function index()
    {

        $todayVisitors = DB::table('visitors')
            ->whereDate('created_at', today())
            ->count();

        // کل بازدیدها

        $todayVisitors = DB::table('visitors')
            ->whereDate('created_at', today())
            ->count();

        // کل بازدیدها
        $totalVisitors = DB::table('visitors')->count();


        // فروش این هفته (۷ روز اخیر)
        $thisWeekSales = Order::where('status', 'paid')
            ->whereBetween('created_at', [now()->startOfWeek(), now()->endOfWeek()])
            ->sum('price'); // یا 'price' یا هر فیلدی که مبلغ پرداختی هست

        // فروش هفته قبل
        $lastWeekSales = Order::where('status', 'paid')
            ->whereBetween('created_at', [
                now()->startOfWeek()->subWeek(),
                now()->endOfWeek()->subWeek()
            ])
            ->sum('price');

        // محاسبه درصد تغییر
        if ($lastWeekSales > 0) {
            $growthPercentage = round((($thisWeekSales - $lastWeekSales) / $lastWeekSales) * 100, 1);
        } else {
            $growthPercentage = $thisWeekSales > 0 ? 100 : 0; // اگه هفته قبل صفر بود و الان فروش داشت → 100%
        }

        // اگر منفی بود (کاهش داشت)
        $growthText = $growthPercentage >= 0
            ? "+{$growthPercentage}%"
            : "{$growthPercentage}%";


        $userCount = User::count();
        $smsIrCount =   SmsIr::getCredit();
        $salesData = $this->getWeeklySales();
        $latestOrders = Order::with('user')->latest()->limit(8)->get();
        $latestUsers = User::latest()->limit(8)->get();


        $todayOrderCount = Order::whereDate('created_at', today())->count();
        $userCount = User::count();
        $smsIrCount =   SmsIr::getCredit();
        $salesData = $this->getWeeklySales();
        $latestOrders = Order::with('user')->latest()->limit(8)->get();
        $latestUsers = User::latest()->limit(8)->get();
        $newOrdersCount = \App\Models\Order::where('status','paid')->where('ready_to_ship','0')->count();
        return view('Admin.AdminIndex', [

            'userCount' => $userCount,
            'salesData' => $salesData,
            'totalVisitors' => $totalVisitors,
            'todayVisitors' => $todayVisitors,
            'smsIrCount' => $smsIrCount,
            'salesGrowth' => $growthPercentage,
            'salesGrowthText' => $growthText,
            'salesGrowthClass' => $growthPercentage >= 0 ? 'text-green-600 bg-green-100' : 'text-red-600 bg-red-100',
            'salesGrowthIcon' => $growthPercentage >= 0 ? '↑' : '↓',
            'todayOrderCount' =>$todayOrderCount,
            'latestOrders' => $latestOrders,
            'latestUsers' => $latestUsers,
            'newOrdersCount' => $newOrdersCount
        ]);



    }

    private function getTodayVisitors()
    {
        return DB::table('visitors')
            ->whereDate('created_at', today())
            ->count();
    }

    private function getTotalVisitors()
    {
        return DB::table('visitors')->count();
    }



    private function getWeeklySales()
    {
        $days = 7;
        $labels = [];
        $data   = [];

        for ($i = $days - 1; $i >= 0; $i--) {
            $date = Carbon::today()->subDays($i);
            $labels[] = jdate($date)->format('l'); // چهارشنبه، پنج‌شنبه و...

            $total = Order::whereDate('created_at', $date)
                ->where('status', 'paid') // فقط پرداخت‌شده‌ها
                ->sum('price');

            $data[] = (int) $total;
        }

        return [
            'labels' => $labels, // ['شنبه', 'یکشنبه', ...]
            'data'   => $data    // [1200000, 3400000, ...]
        ];
    }
}
