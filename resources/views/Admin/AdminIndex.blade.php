@extends('Admin.AdminLayout')

@section('title', 'داشبورد مدیریت')
@section('header', 'داشبورد')

@section('content')
    <main class="flex-1 overflow-y-auto p-6 lg:p-8 bg-gradient-to-br from-gray-50 to-gray-100">

        <!-- کارت‌های آماری — حرفه‌ای، جذاب و کمی ملایم -->
        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 xl:grid-cols-5 gap-6 mb-10">
            @php
                $stats = [
                    ['label' => 'بازدید امروز',     'value' => $todayVisitors,   'grad' => 'from-cyan-400 to-blue-500',     'icon' => 'Chart'],
                    ['label' => 'کل بازدیدها',       'value' => $totalVisitors,   'grad' => 'from-indigo-400 to-purple-500', 'icon' => 'Visitors'],
                    ['label' => 'سفارشات امروز',     'value' => $todayOrderCount, 'grad' => 'from-violet-400 to-pink-500',   'icon' => 'Cart'],
                    ['label' => 'کاربران',           'value' => $userCount,       'grad' => 'from-emerald-400 to-teal-500',   'icon' => 'Users'],
                    ['label' => 'اعتبار پیامک',      'value' => $smsIrCount->data ?? '—', 'grad' => 'from-orange-400 to-red-500',    'icon' => 'SMS'],
                ];
            @endphp

            @foreach($stats as $stat)
                <div class="group relative bg-white rounded-2xl shadow-md border border-gray-200 p-5 hover:shadow-xl hover:border-gray-300 transition-all duration-300">
                    <!-- پس‌زمینه ملایم رنگی -->
                    <div class="absolute inset-0 bg-gradient-to-br {{ $stat['grad'] }} opacity-5 rounded-2xl"></div>

                    <!-- نوار بالایی رنگی -->
                    <div class="absolute top-0 left-0 w-full h-1 bg-gradient-to-r {{ $stat['grad'] }} rounded-t-2xl"></div>

                    <div class="relative">
                        <div class="flex items-center justify-between mb-4">
                            <!-- آیکن اختصاصی و رنگی -->
                            <div class="text-4xl bg-gradient-to-br {{ $stat['grad'] }} bg-clip-text text-transparent font-bold">
                                {{ $stat['icon'] }}
                            </div>
                            <div class="w-2.5 h-2.5 rounded-full bg-gradient-to-r {{ $stat['grad'] }} shadow-lg"></div>
                        </div>

                        <p class="text-gray-600 text-xs font-medium tracking-wide">{{ $stat['label'] }}</p>
                        <p class="text-2xl font-bold text-gray-900 mt-1.5">
                            {{ is_numeric($stat['value']) ? number_format($stat['value']) : $stat['value'] }}
                        </p>
                    </div>

                    <!-- خط پایینی متحرک -->
                    <div class="absolute bottom-0 left-0 w-full h-0.5 bg-gradient-to-r {{ $stat['grad'] }} transform scale-x-0 group-hover:scale-x-100 transition-transform duration-500"></div>
                </div>
            @endforeach
        </div>

        <!-- نمودارها — حرفه‌ای و جذاب -->
        <div class="grid grid-cols-1 lg:grid-cols-3 gap-7 mb-10">

            <!-- فروش هفتگی -->
            <div class="lg:col-span-2 bg-white rounded-2xl shadow-lg border border-gray-200 p-7">
                <div class="flex items-center justify-between mb-6">
                    <div>
                        <h3 class="text-xl font-bold text-gray-900">فروش هفتگی</h3>
                        <p class="text-xs text-gray-500 mt-1">مقایسه با هفته گذشته</p>
                    </div>

                    <!-- درصد رشد / کاهش -->
                    <div class="flex items-center gap-2">
                        <span class="text-2xl font-bold {{ $salesGrowth >= 0 ? 'text-green-600' : 'text-red-600' }}">
                            {{ $salesGrowth >= 0 ? '↑' : '↓' }} {{ abs($salesGrowth) }}%
                        </span>
                                    <span class="text-sm font-medium px-3 py-1.5 rounded-full {{ $salesGrowth >= 0 ? 'bg-green-100 text-green-700' : 'bg-red-100 text-red-700' }}">
                            {{ $salesGrowth >= 0 ? 'رشد' : 'کاهش' }}
                        </span>
                    </div>
                </div>

                <div class="h-96">
                    <canvas id="weeklySalesChart"></canvas>
                </div>
            </div>

            <!-- وضعیت کاربران -->
            <div class="bg-white rounded-2xl shadow-lg border border-gray-200 p-7">
                <h3 class="text-xl font-bold text-gray-900 mb-6">وضعیت کاربران</h3>
                <div class="h-80">
                    <canvas id="usersDoughnutChart"></canvas>
                </div>
                <div class="mt-8 space-y-5 text-sm font-medium">
                    <div class="flex items-center justify-between">
                        <div class="flex items-center gap-3">
                            <div class="w-5 h-5 bg-blue-600 rounded-full shadow-md"></div>
                            <span class="text-gray-700">کاربران امروز</span>
                        </div>
                        <span class="font-bold text-gray-900 text-lg">{{ \App\Models\User::whereDate('created_at', today())->count() }}</span>
                    </div>
                    <div class="flex items-center justify-between">
                        <div class="flex items-center gap-3">
                            <div class="w-5 h-5 bg-purple-600 rounded-full shadow-md"></div>
                            <span class="text-gray-700">کاربران قدیمی</span>
                        </div>
                        <span class="font-bold text-gray-900 text-lg">{{ \App\Models\User::where('created_at', '<', today())->where('is_manager', '!=', 1)->count() }}</span>
                    </div>
                    <div class="flex items-center justify-between">
                        <div class="flex items-center gap-3">
                            <div class="w-5 h-5 bg-emerald-600 rounded-full shadow-md"></div>
                            <span class="text-gray-700">ادمین‌ها</span>
                        </div>
                        <span class="font-bold text-gray-900 text-lg">{{ \App\Models\User::where('is_manager', 1)->count() }}</span>
                    </div>
                </div>
            </div>
        </div>

        <!-- آخرین سفارشات و کاربران جدید -->
        <!-- آخرین سفارشات و کاربران -->
        <div class="grid grid-cols-1 lg:grid-cols-2 gap-8 mb-10">
            <div class="bg-white rounded-xl shadow-sm border border-gray-200">
                <div class="px-6 py-4 border-b border-gray-200">
                    <h3 class="text-lg font-semibold text-gray-900">آخرین سفارشات</h3>
                </div>
                <div class="divide-y divide-gray-200">
                    @forelse($latestOrders as $order)
                        <div class="px-6 py-4 hover:bg-gray-50">
                            <div class="flex items-center justify-between">
                                <div class="flex items-center gap-4">
                                    <div class="text-sm font-medium text-gray-900">#{{ $order->id }}</div>
                                    <div>
                                        <p class="text-sm font-medium text-gray-900">{{ $order->user?->name ?? 'مهمان' }}</p>
                                        <p class="text-xs text-gray-500">{{ jdate($order->created_at)->ago() }}</p>
                                    </div>
                                </div>
                                <div class="text-right">
                                    <p class="text-sm font-semibold text-gray-900">{{ number_format($order->price ?? $order->total ?? 0) }} ₺</p>
                                    <span class="text-xs px-2 py-1 rounded {{ $order->status == 'paid' ? 'bg-green-100 text-green-700' : 'bg-yellow-100 text-yellow-700' }}">
                                        {{ $order->status == 'paid' ? 'پرداخت شده' : 'لغو شده' }}
                                    </span>
                                </div>
                                <a href="{{ route('admin.orders.show', $order->id) }}"
                                   class="px-3 py-1 bg-green-500 text-white rounded">
                                    جزئیات
                                </a>
                            </div>
                        </div>
                    @empty
                        <div class="px-6 py-12 text-center text-gray-500">سفارشی ثبت نشده</div>
                    @endforelse
                </div>
            </div>

            <div class="bg-white rounded-xl shadow-sm border border-gray-200">
                <div class="px-6 py-4 border-b border-gray-200">
                    <h3 class="text-lg font-semibold text-gray-900">کاربران جدید</h3>
                </div>
                <div class="divide-y divide-gray-200">
                    @forelse($latestUsers as $user)
                        <div class="px-6 py-4 hover:bg-gray-50">
                            <div class="flex items-center gap-4">
                                <div class="w-10 h-10 bg-gray-300 rounded-full flex items-center justify-center text-sm font-bold text-gray-700">
                                    {{ strtoupper(substr($user->name, 0, 2)) }}
                                </div>
                                <div class="flex-1">
                                    <p class="text-sm font-medium text-gray-900">{{ $user->name }}</p>
                                    <p class="text-xs text-gray-500">{{ $user->email }}</p>
                                </div>
                                <p class="text-xs text-gray-500">{{ jdate($user->created_at)->ago() }}</p>
                                <a href="{{ route('admin.users.info', $user) }}" class="px-3 py-1 bg-green-500 text-white rounded">جزییات</a>
                            </div>
                        </div>
                    @empty
                        <div class="px-6 py-12 text-center text-gray-500">کاربری ثبت نشده</div>
                    @endforelse
                </div>
            </div>
        </div>

        <!-- دکمه‌های سریع -->
        <div class="grid grid-cols-1 sm:grid-cols-2 md:grid-cols-4 gap-6">
            <!-- افزودن محصول -->
            <a href="{{ route('products.create.show') }}"
               class="group relative bg-white rounded-2xl p-8 text-center shadow-lg border border-gray-200 hover:border-gray-300 hover:shadow-2xl hover:shadow-blue-500/10 transition-all duration-400">
                <div class="w-20 h-20 mx-auto mb-6 rounded-2xl bg-gradient-to-br from-blue-500 to-blue-600 flex items-center justify-center text-white shadow-xl shadow-blue-500/30 group-hover:scale-110 transition-all duration-300">
                    <span class="text-xl font-black tracking-tight">Package</span>
                </div>
                <p class="font-bold text-gray-800 text-lg">افزودن محصول</p>
                <p class="text-xs text-gray-500 mt-1.5">ثبت محصول جدید</p>
            </a>

            <!-- سفارشات -->
            <a href="{{ route('admin.orders.index') }}"
               class="group relative bg-white rounded-2xl p-8 text-center shadow-lg border border-gray-200 hover:border-gray-300 hover:shadow-2xl hover:shadow-emerald-500/10 transition-all duration-400">
                <div class="relative">
                    <div class="w-20 h-20 mx-auto mb-6 rounded-2xl bg-gradient-to-br from-emerald-500 to-emerald-600 flex items-center justify-center text-white shadow-xl shadow-emerald-500/30 group-hover:scale-110 transition-all duration-300">
                        <span class="text-xl font-black tracking-tight">List</span>
                    </div>
                    @if($newOrdersCount > 0)
                        <span class="absolute -top-3 -right-3 bg-gradient-to-r from-red-500 to-rose-600 text-white text-xs font-bold px-3 py-1.5 rounded-full shadow-lg ring-4 ring-white animate-pulse">
                                {{ $newOrdersCount }}
                        </span>
                    @endif
                </div>
                <p class="font-bold text-gray-800 text-lg">سفارشات</p>
                <p class="text-xs text-gray-500 mt-1.5">مدیریت سفارش‌ها</p>
            </a>

            <!-- کاربران -->
            <a href="{{ route('admin.users') }}"
               class="group relative bg-white rounded-2xl p-8 text-center shadow-lg border border-gray-200 hover:border-gray-300 hover:shadow-2xl hover:shadow-purple-500/10 transition-all duration-400">
                <div class="w-20 h-20 mx-auto mb-6 rounded-2xl bg-gradient-to-br from-violet-500 to-purple-600 flex items-center justify-center text-white shadow-xl shadow-purple-500/30 group-hover:scale-110 transition-all duration-300">
                    <span class="text-xl font-black tracking-tight">Users</span>
                </div>
                <p class="font-bold text-gray-800 text-lg">کاربران</p>
                <p class="text-xs text-gray-500 mt-1.5">لیست کاربران</p>
            </a>

            <!-- تنظیمات -->
            <a href="{{ route('admin.Settings') }}"
               class="group relative bg-white rounded-2xl p-8 text-center shadow-lg border border-gray-200 hover:border-gray-300 hover:shadow-2xl hover:shadow-orange-500/10 transition-all duration-400">
                <div class="w-20 h-20 mx-auto mb-6 rounded-2xl bg-gradient-to-br from-orange-500 to-red-600 flex items-center justify-center text-white shadow-xl shadow-orange-500/30 group-hover:scale-110 transition-all duration-300">
                    <span class="text-xl font-black tracking-tight">Settings</span>
                </div>
                <p class="font-bold text-gray-800 text-lg">تنظیمات</p>
                <p class="text-xs text-gray-500 mt-1.5">تنظیمات سایت</p>
            </a>
        </div>
    </main>

    <!-- Chart.js + اسکریپت حرفه‌ای -->
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    <script>
        document.addEventListener('DOMContentLoaded', () => {
            // فروش هفتگی
            new Chart(document.getElementById('weeklySalesChart'), {
                type: 'line',
                data: {
                    labels: @json($salesData['labels']),
                    datasets: [{
                        label: 'فروش هفتگی',
                        data: @json($salesData['data']),
                        borderColor: '#8b5cf6',
                        backgroundColor: 'rgba(139, 92, 246, 0.14)',
                        tension: 0.45,
                        fill: true,
                        pointRadius: 7,
                        pointHoverRadius: 11,
                        pointBackgroundColor: '#8b5cf6',
                        pointBorderColor: '#ffffff',
                        pointBorderWidth: 3,
                        pointHoverBackgroundColor: '#ffffff',
                        pointHoverBorderColor: '#8b5cf6',
                        borderWidth: 4.5,
                        shadowOffsetX: 0,
                        shadowOffsetY: 8,
                        shadowBlur: 20,
                        shadowColor: 'rgba(139, 92, 246, 0.25)'
                    }]
                },
                options: {
                    responsive: true,
                    maintainAspectRatio: false,
                    interaction: {
                        mode: 'index',
                        intersect: false,
                    },
                    plugins: {
                        legend: { display: false },
                        tooltip: {
                            backgroundColor: 'rgba(0, 0, 0, 0.85)',
                            titleColor: '#fff',
                            bodyColor: '#fff',
                            cornerRadius: 12,
                            displayColors: false,
                            callbacks: {
                                label: context => {
                                    let value = context.parsed.y;
                                    return ` فروش: ${value.toLocaleString()} ₺ `;
                                }
                            }
                        }
                    },
                    scales: {
                        y: {
                            beginAtZero: true,
                            grid: { color: 'rgba(0, 0, 0, 0.05)', drawBorder: false },
                            ticks: {
                                callback: value => value.toLocaleString() + ' ₺',
                                font: { size: 12 },
                                color: '#6b7280'
                            }
                        },
                        x: {
                            grid: { display: false },
                            ticks: { color: '#6b7280', font: { size: 12 } }
                        }
                    },
                    elements: {
                        point: {
                            hoverBorderWidth: 4
                        }
                    }
                }
            });

            // دونات کاربران
            new Chart(document.getElementById('usersDoughnutChart'), {
                type: 'doughnut',
                data: {
                    datasets: [{
                        data: [
                            {{ \App\Models\User::whereDate('created_at', today())->count() }},
                            {{ \App\Models\User::where('created_at', '<', today())->where('is_manager', '!=', 1)->count() }},
                            {{ \App\Models\User::where('is_manager', 1)->count() }}
                        ],
                        backgroundColor: ['#3b82f6', '#a78bfa', '#10b981'],
                        borderColor: '#ffffff',
                        borderWidth: 6,
                        hoverOffset: 20,
                        cutout: '68%'
                    }]
                },
                options: {
                    responsive: true,
                    maintainAspectRatio: false,
                    plugins: { legend: { display: false } }
                }
            });
        });
    </script>
@endsection
