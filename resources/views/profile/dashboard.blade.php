





@extends('layouts.app')



@section('content')

    <nav class="max-w-7xl mx-auto px-4 py-5 " aria-label="Breadcrumb">
        <ol class="flex items-center space-x-3 rtl:space-x-reverse text-sm">
            <li>
                <a href="{{ route('index') }}"
                   class="text-gray-500 hover:text-amber-600 font-medium transition flex items-center gap-2">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                              d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6"/>
                    </svg>
                    خانه
                </a>
            </li>

            <li class="flex items-center">
                <svg class="w-4 h-4 text-gray-400 mx-2" fill="currentColor" viewBox="0 0 24 24">
                    <path d="M9 5l7 7-7 7"/>
                </svg>
                <span
                    class="text-gray-600 font-medium transition">
                    پروفایل من
                </span>
            </li>



        </ol>
    </nav>


    <div class="p-4 sm:p-6 lg:p-8 max-w-5xl mx-auto">

        <!-- هدر لوکس -->
        <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4 mb-10">
            <div class="flex items-center gap-4">
                <div class="w-14 h-14 bg-gradient-to-br from-indigo-500 to-purple-600 rounded-2xl flex-center shadow-xl">
                    <svg class="w-8 h-8 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M16 11V7a4 4 0 00-8 0v4M5 9h14l1 12H4L5 9z"/>
                    </svg>
                </div>
                <div>
                    <h2 class="text-2xl sm:text-3xl font-black text-gray-900">سفارش‌های من</h2>
                    <p class="text-gray-500 mt-1">مدیریت و پیگیری تمام خریدهای شما</p>
                </div>
            </div>

            <div class="bg-gradient-to-r from-indigo-100 to-purple-100 text-indigo-700 px-5 py-3 rounded-2xl font-bold text-sm shadow-md">
                {{ $orders->count() }} سفارش فعال
            </div>
        </div>

        @if($orders->count() > 0)

            <div class="space-y-5">
                @foreach($orders as $order)
                    <div class="bg-white rounded-3xl shadow-lg border border-gray-100 overflow-hidden hover:shadow-2xl transition-all duration-300">
                        <div class="p-6">

                            <!-- ردیف بالا: کد + تاریخ + وضعیت -->
                            <div class="flex flex-wrap items-center justify-between gap-4 mb-6">
                                <div class="flex items-center gap-4">
                                    <div>
                                        <p class="text-xs text-gray-500">کد سفارش</p>
                                        <p class="text-2xl font-black text-indigo-600">#{{ $order->id }}</p>
                                    </div>
                                </div>

                                <div class="text-left">
                                    <p class="text-xs text-gray-500">تاریخ ثبت</p>
                                    <p class="font-bold text-gray-800">
                                        {{ \Morilog\Jalali\Jalalian::forge($order->created_at)->format('d F Y') }}
                                    </p>
                                </div>

                                <!-- وضعیت پرداخت با رنگ و آیکون -->
                                <div>
                                    @if($order->status == 'paid')
                                        <span class="inline-flex items-center gap-2 px-4 py-2.5 rounded-2xl bg-emerald-100 text-emerald-700 font-bold text-sm shadow-sm">
                                        <svg class="w-5 h-5" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd"/></svg>
                                        پرداخت موفق
                                    </span>
                                    @elseif($order->status == 'pending')
                                        <span class="inline-flex items-center gap-2 px-4 py-2.5 rounded-2xl bg-amber-100 text-amber-700 font-bold text-sm shadow-sm">
                                        <svg class="w-5 h-5 animate-pulse" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3"/></svg>
                                        در انتظار پرداخت
                                    </span>
                                    @else
                                        <span class="inline-flex items-center gap-2 px-4 py-2.5 rounded-2xl bg-gray-100 text-gray-600 font-bold text-sm">
                                        لغو شده
                                    </span>
                                    @endif
                                </div>
                            </div>

                            <!-- مبلغ کل — بزرگ و برجسته -->
                            <div class="bg-gradient-to-r from-indigo-50 to-purple-50 rounded-2xl p-5 mb-6">
                                <p class="text-sm text-gray-600 mb-1">مبلغ قابل پرداخت</p>
                                <p class="text-3xl font-black text-gray-900">
                                    {{ number_format($order->price) }}
                                    <span class="text-xl font-normal text-gray-600">تومان</span>
                                </p>
                            </div>

                            <!-- دکمه‌های عملیات -->
                            <div class="flex gap-3">
                                <a href="{{ route('user.order.show', $order->id) }}"
                                   class="flex-1 text-center py-4 bg-gradient-to-r from-indigo-600 to-purple-600 hover:from-indigo-700 hover:to-purple-700 text-white font-bold rounded-2xl shadow-lg hover:shadow-2xl transition-all transform hover:scale-[1.02] duration-200">
                                    مشاهده جزئیات
                                </a>

                                @if($order->status == 'pending')
                                    <a href="{{ route('payment.verify', $order->id) }}"
                                       class="px-6 py-4 bg-amber-500 hover:bg-amber-600 text-white font-bold rounded-2xl rounded-2xl shadow-lg transition">
                                        پرداخت
                                    </a>
                                @endif
                            </div>
                        </div>
                    </div>
                @endforeach
            </div>



        @else

            <div class="text-center py-24 bg-gradient-to-b from-gray-50 via-white to-gray-50 rounded-3xl">
                <div class="relative inline-block">
                    <!-- پس‌زمینهٔ بلور پشت دایره: باید پشت باشه -->
                    <div class="w-40 h-40 bg-gradient-to-br from-indigo-100 to-purple-100 rounded-full blur-3xl absolute -inset-4 opacity-70 -z-10"></div>

                    <!-- دایرهٔ سفید (مرکز) -->
                    <div class="relative w-40 h-40 bg-white rounded-full shadow-2xl flex items-center justify-center border-8 border-gray-100 z-10">
                        <!-- آی‌کون داخل دایره کاملاً وسط قرار می‌گیره -->
                        <svg class="w-20 h-20 text-indigo-400" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg" aria-hidden="true">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M16 11V7a4 4 0 00-8 0v4M5 9h14l1 12H4L5 9z"/>
                        </svg>
                    </div>
                </div>

                <h3 class="text-3xl font-black text-gray-800 mt-10 mb-4">هنوز خریدی نکردید</h3>
                <p class="text-gray-600 text-lg mb-10 max-w-md mx-auto px-6">
                    منتظر چی هستی؟ بهترین لباس‌ها و برندها رو همین الان ببین!
                </p>

                <a href="{{ route('products.showAll') }}"
                   class="inline-flex items-center gap-3 px-10 py-5 bg-gradient-to-r from-indigo-600 to-purple-600 hover:from-indigo-700 hover:to-purple-700 text-white font-bold text-lg rounded-2xl shadow-2xl hover:shadow-3xl transition-all transform hover:scale-105">
                    شروع خرید
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg" aria-hidden="true">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 7l5 5m0 0l-5 5m5-5H6"/>
                    </svg>
                </a>
            </div>


        @endif
    </div>
@endsection

@section('scripts')

@endsection

