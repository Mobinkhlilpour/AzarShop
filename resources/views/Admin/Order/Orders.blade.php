@extends('Admin.AdminLayout')

@section('title', 'مدیریت سفارش‌ها')
@section('header', 'سفارش‌ها')

@section('content')
    <div class="bg-gray-100 font-YekanBakh-Regular min-h-screen">

        <div class="max-w-screen-2xl mx-auto px-3 sm:px-4 py-6 md:py-10">
            <h1 class="text-2xl md:text-3xl font-bold mb-6 text-gray-800 text-center md:text-right">سفارش‌ها</h1>
            <div class="flex flex-wrap gap-3 mb-4">

                <!-- دکمه PDF -->
                <a href="{{ route('admin.orders.export.pdf') }}"
                   class="px-4 py-2 bg-red-600 text-white text-sm font-semibold rounded-lg hover:bg-red-700 transition">
                    📄 دانلود PDF همه سفارش‌ها
                </a>

                <!-- دکمه پرینت -->
                <button onclick="window.print()"
                        class="px-4 py-2 bg-gray-700 text-white text-sm font-semibold rounded-lg hover:bg-gray-800 transition">
                    🖨️ پرینت همه سفارش‌ها
                </button>



            </div>

            {{-- 🔍 فیلترها --}}
            <form id="filter-form" method="GET"
                  class="flex flex-col sm:flex-row flex-wrap gap-3 mb-6 items-stretch sm:items-end bg-white p-4 rounded-2xl shadow-sm border border-gray-200">

                <input type="text" name="q" value="{{ request('q') }}"
                       placeholder="شماره سفارش، نام یا موبایل..."
                       class="flex-1 min-w-[200px] px-3 py-2 rounded-lg border border-gray-200 shadow-sm text-sm focus:border-orange-400 focus:ring-1 focus:ring-orange-300">

                <select name="status"
                        class="px-3 py-2 rounded-lg border border-gray-200 text-sm focus:border-orange-400 focus:ring-1 focus:ring-orange-300">
                    <option value="">همه وضعیت‌ها</option>
                    <option value="unpaid" {{ $status=='unpaid' ? 'selected':'' }}>پرداخت نشده</option>
                    <option value="paid" {{ $status=='paid' ? 'selected':'' }}>پرداخت شده</option>
                    <option value="shipped" {{ $status=='shipped' ? 'selected':'' }}>ارسال شده</option>
                    <option value="cancelled" {{ $status=='cancelled' ? 'selected':'' }}>لغو شده</option>
                </select>

                <div class="flex gap-2 w-full sm:w-auto">
                    <button type="submit"
                            class="flex-1 sm:flex-none px-4 py-2 bg-orange-600 text-white rounded-lg text-sm font-semibold hover:bg-orange-700 transition">
                        اعمال فیلتر
                    </button>
                    <a href="{{ route('admin.orders.index') }}"
                       class="flex-1 sm:flex-none px-4 py-2 bg-gray-200 text-gray-800 rounded-lg text-sm font-semibold hover:bg-gray-300 transition text-center">
                        پاکسازی
                    </a>
                </div>
            </form>

            {{-- 📋 جدول سفارش‌ها --}}
            <div id="orders-table" class="bg-white rounded-2xl shadow border border-gray-100 overflow-hidden">
                <div class="overflow-x-auto">
                    <table class="min-w-full text-sm text-right border-collapse">
                        <thead class="bg-gray-50 text-gray-700 text-xs md:text-sm">
                        <tr>
                            <th class="p-3 text-center">#</th>
                            <th class="p-3">مشتری</th>
                            <th class="p-3 text-center whitespace-nowrap">مبلغ</th>
                            <th class="p-3 text-center">وضعیت</th>
                            <th class="p-3 text-center">تاریخ</th>
                            <th class="p-3 text-center">عملیات</th>
                            <th class="p-3 text-center">آماده ارسال</th>
                        </tr>
                        </thead>

                        <tbody class="divide-y divide-gray-200 text-gray-700">
                        @php
                            $statusLabels = [
                                'unpaid' => 'پرداخت نشده',
                                'paid' => 'پرداخت شده',
                                'shipped' => 'ارسال شده',
                                'cancelled' => 'لغو شده',
                            ];
                        @endphp

                        @forelse($orders as $order)
                            <tr id="order-{{ $order->id }}" class="hover:bg-gray-50 transition-colors">
                                <td class="p-3 text-center font-semibold">{{ $order->id }}</td>
                                <td class="p-3">
                                    <div class="font-semibold text-gray-800">{{ $order->user->name ?? 'مهمان' }}</div>
                                    <div class="text-xs text-gray-500">{{ $order->user->phone_number ?? '-' }}</div>
                                </td>
                                <td class="p-3 text-orange-600 font-bold text-center whitespace-nowrap">
                                    {{ number_format($order->price) }} تومان
                                </td>
                                <td class="p-3 text-center">
                                    {{ $statusLabels[$order->status] ?? $order->status }}
                                </td>
                                <td class="p-3 text-center text-xs md:text-sm">
                                    {{ \Morilog\Jalali\Jalalian::fromDateTime($order->created_at->setTimezone('Asia/Tehran'))->format('Y/m/d H:i') }}
                                </td>
                                <td class="p-3 text-center">
                                    <a href="{{ route('admin.orders.show', $order->id) }}"
                                       class="px-3 py-1.5 bg-blue-500 text-white text-xs rounded-lg hover:bg-blue-600 transition">
                                        جزئیات
                                    </a>
                                </td>
                                <td class="p-3 text-center">
                                    <input type="checkbox" class="w-5 h-5 accent-green-600 rounded ready-checkbox"
                                           data-id="{{ $order->id }}"
                                        {{ $order->ready_to_ship ? 'checked' : '' }}>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="7" class="p-6 text-center text-gray-500 text-sm">سفارشی وجود ندارد.</td>
                            </tr>
                        @endforelse
                        </tbody>
                    </table>
                </div>

                {{-- 🔢 صفحه‌بندی --}}
                <div id="pagination-links" class="p-4 flex justify-center flex-wrap gap-2 text-sm">
                    @if ($orders->onFirstPage() === false)
                        <a href="{{ $orders->previousPageUrl() }}"
                           class="px-3 py-1 bg-gray-200 rounded-lg hover:bg-gray-300 text-gray-700">« قبلی</a>
                    @endif

                    @foreach ($orders->getUrlRange(1, $orders->lastPage()) as $page => $url)
                        <a href="{{ $url }}"
                           class="px-3 py-1 rounded-lg
                       {{ $orders->currentPage() == $page ? 'bg-orange-600 text-white font-semibold' : 'bg-gray-100 text-gray-700 hover:bg-gray-200' }}">
                            {{ $page }}
                        </a>
                    @endforeach

                    @if ($orders->hasMorePages())
                        <a href="{{ $orders->nextPageUrl() }}"
                           class="px-3 py-1 bg-gray-200 rounded-lg hover:bg-gray-300 text-gray-700">بعدی »</a>
                    @endif
                </div>
            </div>
        </div>
    </div>
    <style>
        /* همه المان‌ها به جز جدول سفارش‌ها در چاپ پنهان شوند */
        @media print {
            body * {
                visibility: hidden;
            }

            /* فقط جدول سفارش‌ها نمایش داده شود */
            #orders-table, #orders-table * {
                visibility: visible;
            }

            #orders-table {
                position: absolute;
                left: 0;
                top: 0;
                width: 100%;
            }
        }
    </style>
    {{-- 📡 اسکریپت آژاکس --}}
    <script>
        document.addEventListener("DOMContentLoaded", function () {
            const form = document.getElementById('filter-form');
            const tbody = document.querySelector('tbody');
            const pagination = document.querySelector('#pagination-links');

            setInterval(fetchOrders, 10000);

            function fetchOrders(page = 1) {
                const query = new URLSearchParams(new FormData(form)).toString();
                fetch("{{ route('admin.orders.index') }}?ajax=1&page=" + page + "&" + query)
                    .then(res => res.text())
                    .then(data => {
                        const parser = new DOMParser();
                        const doc = parser.parseFromString(data, "text/html");
                        tbody.innerHTML = doc.querySelector('tbody').innerHTML;
                        pagination.innerHTML = doc.querySelector('#pagination-links').innerHTML;
                        attachReadyCheckboxEvents();
                        attachPaginationEvents();
                    });
            }

            function attachReadyCheckboxEvents() {
                document.querySelectorAll('.ready-checkbox').forEach(checkbox => {
                    checkbox.addEventListener('change', function () {
                        const orderId = this.dataset.id;
                        const ready = this.checked ? 1 : 0;
                        fetch("/admin/orders/" + orderId + "/ready", {
                            method: "POST",
                            headers: {
                                "Content-Type": "application/json",
                                "X-CSRF-TOKEN": "{{ csrf_token() }}"
                            },
                            body: JSON.stringify({ ready })
                        })
                            .then(res => res.json())
                            .then(data => {
                                if (data.status !== 'success') {
                                    alert("خطا در بروزرسانی وضعیت!");
                                    this.checked = !this.checked;
                                }
                            })
                            .catch(() => {
                                alert("خطا در ارتباط با سرور!");
                                this.checked = !this.checked;
                            });
                    });
                });
            }

            function attachPaginationEvents() {
                pagination.querySelectorAll('a').forEach(link => {
                    link.addEventListener('click', function (e) {
                        e.preventDefault();
                        const url = new URL(this.href);
                        const page = url.searchParams.get('page') || 1;
                        fetchOrders(page);
                    });
                });
            }

            fetchOrders();
        });
    </script>
@endsection
