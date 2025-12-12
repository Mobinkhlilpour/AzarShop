<?php

namespace App\Http\Controllers\Admin\Panel;

use App\Http\Controllers\Public\Controller;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class ChartController extends Controller
{
    public function ShowChart()
    {
        $daysFa = ['یک‌شنبه','دوشنبه','سه‌شنبه','چهارشنبه','پنج‌شنبه','جمعه','شنبه'];

        // فروش هفت روز اخیر
        $sales = DB::table('orders')
            ->select(DB::raw('DATE(created_at) as date'), DB::raw('SUM(price) as total'))
            ->where('created_at', '>=', Carbon::now()->subDays(7))
            ->where('status', 'paid')
            ->groupBy('date')
            ->orderBy('date', 'asc')
            ->get();

        $salesLabels = [];
        $salesData = [];
        foreach (range(6,0) as $i) {
            $day = Carbon::now()->subDays($i);
            $salesLabels[] = $daysFa[$day->dayOfWeek];
            $salesData[] = $sales->firstWhere('date', $day->toDateString())->total ?? 0;
        }

        // کاربران هفت روز اخیر
        $users = DB::table('users')
            ->select(DB::raw('DATE(created_at) as date'), DB::raw('COUNT(*) as count'))
            ->where('created_at', '>=', Carbon::now()->subDays(7))
            ->groupBy('date')
            ->orderBy('date', 'asc')
            ->get();

        $userLabels = [];
        $userData = [];
        foreach (range(6,0) as $i) {
            $day = Carbon::now()->subDays($i);
            $userLabels[] = $daysFa[$day->dayOfWeek];
            $userData[] = $users->firstWhere('date', $day->toDateString())->count ?? 0;
        }

        return view('Admin.Panel.Chart', compact('salesLabels', 'salesData', 'userLabels', 'userData'));


    }
}
