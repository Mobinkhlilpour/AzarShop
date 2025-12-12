@extends('Admin.AdminLayout')

@section('title', 'جزئیات کاربر')
@section('header', 'جزئیات کاربر')

@section('content')
    <div class="bg-white min-h-screen py-8 px-4 sm:px-6 lg:px-8">
        <div class="max-w-7xl mx-auto">
            <!-- Header صفحه -->
            <div class="mb-8 flex justify-between items-center">
                <div>
                    <h1 class="text-3xl font-bold text-gray-900">{{ $user->name }}</h1>
                    <p class="text-sm text-gray-500 mt-1">ID: {{ $user->id }} | ثبت‌نام: {{ $user->created_at->format('Y/m/d') }}</p>
                </div>
                <div class="flex gap-3">
                    <a href="{{ route('admin.users.edit', $user->id) }}" class="bg-blue-600 hover:bg-blue-700 text-white px-6 py-2 rounded-xl shadow-md transition-all">
                        ویرایش
                    </a>

                </div>
            </div>

            <div class="grid grid-cols-1 lg:grid-cols-3 gap-8">
                <!-- کارت جزئیات کاربر -->
                <div class="lg:col-span-1">
                    <div class="bg-white rounded-2xl shadow-sm border border-gray-200 p-6">
                        <h2 class="text-lg font-semibold text-gray-900 mb-6 flex items-center gap-2">
                            <svg class="w-5 h-5 text-blue-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"/>
                            </svg>
                            اطلاعات شخصی
                        </h2>
                        <div class="space-y-4">
                            <div class="flex justify-between">
                                <span class="text-sm text-gray-600">نام کامل:</span>
                                <span class="font-medium text-gray-900">{{ $user->name }}</span>
                            </div>
                            <div class="flex justify-between">
                                <span class="text-sm text-gray-600">ایمیل:</span>
                                <span class="font-medium text-gray-900">{{ $user->email }}</span>
                            </div>
                            <div class="flex justify-between">
                                <span class="text-sm text-gray-600">تلفن:</span>
                                <span class="font-medium text-gray-900">{{ $user->phone_number }}</span>
                            </div>
                            <div class="flex justify-between">
                                <span class="text-sm text-gray-600">نقش:</span>
                                <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-green-100 text-green-800">
                                @if(! $user->is_manager)
                                        کاربر عادی
                                @else
                                        ادمین
                                @endif
                            </span>
                            </div>
                            <div class="flex justify-between">
                                <span class="text-sm text-gray-600">تعداد سفارشات:</span>
                                <span class="font-semibold text-blue-600">{{ $user->orders->count() }}</span>
                            </div>
                        </div>
                    </div>

                    <!-- کارت آمار سریع -->
                    <div class="bg-white rounded-2xl shadow-sm border border-gray-200 p-6 mt-6">
                        <h3 class="text-lg font-semibold text-gray-900 mb-4">آمار سریع</h3>
                        <div class="grid grid-cols-2 gap-4 text-center">
                            <div class="bg-blue-50 rounded-xl p-3">
                                <p class="text-2xl font-bold text-blue-600">{{ $user->orders->where('status', 'paid')->count() }}</p>
                                <p class="text-xs text-blue-700">سفارشات تکمیل‌شده</p>
                            </div>
                            <div class="bg-purple-50 rounded-xl p-3">
                                <p class="text-2xl font-bold text-purple-600">{{ number_format($plusprice) }} تومان
                                </p>
                                <p class="text-xs text-purple-700">مجموع خرید</p>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- جدول سفارشات -->
                <div class="lg:col-span-2">
                    <div class="bg-white rounded-2xl shadow-sm border border-gray-200 overflow-hidden">
                        <div class="px-6 py-4 border-b border-gray-200">
                            <h2 class="text-lg font-semibold text-gray-900 flex items-center gap-2">
                                <svg class="w-5 h-5 text-green-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 3h2l.4 2M7 13h10l4-8H5.4m0 0L7 13m0 0l-2.293 2.293c-.63.63-.184 1.707.707 1.707H17m0 0a2 2 0 100 4 2 2 0 000-4zm-8 2a2 2 0 11-4 0 2 2 0 014 0z"/>
                                </svg>
                                سفارشات کاربر
                            </h2>
                            @if($user->orders->count() == 0)
                                <p class="text-gray-500 text-sm mt-2">این کاربر هنوز سفارشی ثبت نکرده است.</p>
                            @endif
                        </div>

                        <div class="overflow-x-auto">
                            <table class="min-w-full divide-y divide-gray-200">
                                <thead class="bg-gray-50">
                                <tr>
                                    <th class="px-6 py-3 text-right text-xs font-medium text-gray-500 uppercase tracking-wider">شماره سفارش</th>
                                    <th class="px-6 py-3 text-right text-xs font-medium text-gray-500 uppercase tracking-wider">تاریخ</th>
                                    <th class="px-6 py-3 text-right text-xs font-medium text-gray-500 uppercase tracking-wider">وضعیت</th>
                                    <th class="px-6 py-3 text-right text-xs font-medium text-gray-500 uppercase tracking-wider">مجموع</th>
                                    <th class="px-6 py-3 text-right text-xs font-medium text-gray-500 uppercase tracking-wider">عملیات</th>
                                </tr>
                                </thead>
                                <tbody class="bg-white divide-y divide-gray-200">
                                @forelse($user->orders as $order)
                                    <tr class="hover:bg-gray-50 transition-colors">
                                        <td class="px-6 py-4 whitespace-nowrap text-sm font-medium text-gray-900">#{{ $order->id }}</td>
                                        <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">{{ $order->created_at->format('Y/m/d H:i') }}</td>
                                        <td class="px-6 py-4 whitespace-nowrap">
                                            <span class="inline-flex px-2 py-1 text-xs font-semibold rounded-full
                                                {{ $order->status == 'completed' ? 'bg-green-100 text-green-800' :
                                                   ($order->status == 'pending' ? 'bg-yellow-100 text-yellow-800' : 'bg-red-100 text-red-800') }}">
                                                {{ $order->status == 'paid' ? 'تکمیل‌شده' :
                                                   ($order->status == 'pending' ? 'در انتظار' : 'لغو‌شده') }}
                                            </span>
                                        </td>
                                        <td class="px-6 py-4 whitespace-nowrap text-sm font-medium text-gray-900">
                                            {{ number_format($order->price, 0, '.', ',') }} تومان

                                        </td>
                                        <td class="px-6 py-4 whitespace-nowrap text-sm font-medium">
                                            <a href="{{ route('admin.orders.show', $order->id) }}"
                                               class="text-blue-600 hover:text-blue-900 font-medium transition-colors">
                                                مشاهده جزئیات
                                            </a>
                                        </td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="5" class="px-6 py-12 text-center text-gray-500">
                                            <svg class="w-12 h-12 mx-auto mb-4 opacity-50" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/>
                                            </svg>
                                            <p>هیچ سفارشی یافت نشد</p>
                                        </td>
                                    </tr>
                                @endforelse
                                </tbody>
                            </table>
                        </div>

                        <!-- Pagination (اگر تعداد سفارشات زیاده) -->
                        @if($user->orders->count() > 10)
                            <div class="px-6 py-4 bg-gray-50 border-t border-gray-200">
                                {{ $user->orders->links() }}
                            </div>
                        @endif
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection
