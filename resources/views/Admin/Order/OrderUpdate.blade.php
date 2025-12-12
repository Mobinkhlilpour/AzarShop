@extends('Admin.AdminLayout')

@section('title', 'جزئیات سفارش #' . ($order->id ?? '---'))
@section('header', 'سفارش #' . ($order->id ?? '---'))

@section('content')
    <div class="min-h-screen bg-gray-50 py-8 px-4">
        <div class="max-w-7xl mx-auto space-y-8">

            <!-- هدر با عنوان و دکمه بازگشت -->
            <div class="flex flex-col sm:flex-row justify-between items-start sm:items-center gap-4">
                <div>
                    <h1 class="text-4xl font-bold text-gray-800">سفارش #{{ $order->id }}</h1>
                    <p class="text-gray-500 mt-1">
                        ثبت شده در {{ \Morilog\Jalali\Jalalian::fromDateTime($order->created_at)->format('d F Y - H:i') }}
                    </p>
                </div>
                <a href="{{ route('admin.orders.index') }}"
                   class="bg-gray-800 hover:bg-gray-900 text-white px-6 py-3 rounded-xl shadow-lg transition-all flex items-center gap-2">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"/>
                    </svg>
                    بازگشت به لیست
                </a>
            </div>

            <!-- ردیف وضعیت سفارش و مبلغ کل -->
            <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
                <!-- وضعیت سفارش -->
                <div class="bg-white rounded-2xl shadow-sm border border-gray-200 p-6">
                    <div class="flex items-center justify-between">
                        <div>
                            <p class="text-sm text-gray-600">وضعیت سفارش</p>
                            <p class="text-2xl font-bold mt-2">
                                @php
                                    $status = [
                                        'unpaid' => ['پرداخت نشده', 'bg-red-100 text-red-700'],
                                        'paid' => ['پرداخت شده', 'bg-green-100 text-green-700'],
                                        'shipped' => ['ارسال شده', 'bg-blue-100 text-blue-700'],
                                        'cancelled' => ['لغو شده', 'bg-gray-100 text-gray-700'],
                                    ];
                                @endphp
                                <span class="inline-flex px-4 py-2 rounded-full text-sm font-medium {{ $status[$order->status][1] ?? 'bg-gray-100 text-gray-700' }}">
                                {{ $status[$order->status][0] ?? 'نامشخص' }}
                            </span>
                            </p>
                        </div>
                        <div class="w-12 h-12 bg-gray-100 rounded-full flex items-center justify-center">
                            <svg class="w-7 h-7 text-gray-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2"/>
                            </svg>
                        </div>
                    </div>
                </div>

                <!-- مبلغ کل -->
                <div class="bg-white rounded-2xl shadow-sm border border-gray-200 p-6">
                    <div class="flex items-center justify-between">
                        <div>
                            <p class="text-sm text-gray-600">مبلغ کل</p>
                            <p class="text-3xl font-bold text-orange-600 mt-2">
                                {{ number_format($order->price) }} <span class="text-lg">تومان</span>
                            </p>
                        </div>
                        <div class="w-12 h-12 bg-orange-100 rounded-full flex items-center justify-center">
                            <svg class="w-7 h-7 text-orange-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1"/>
                            </svg>
                        </div>
                    </div>
                </div>

                <!-- کد رهگیری -->
                <div class="bg-white rounded-2xl shadow-sm border border-gray-200 p-6 max-w-md mx-auto text-center">
                    <p class="text-sm text-gray-600">کد رهگیری پستی</p>

                    @if($order->tracking_serial)
                        <p class="text-2xl font-bold text-green-600 mt-2 break-all ltr">{{ $order->tracking_serial }}</p>

                    @else
                        <p class="text-gray-400 mt-2">ثبت نشده</p>
                    @endif
                </div>

            </div>

            <!-- اطلاعات کاربر و آدرس -->
            <div class="grid grid-cols-1 lg:grid-cols-2 gap-8">
                <!-- کارت کاربر -->
                <div class="bg-white rounded-2xl shadow-sm border border-gray-200 p-6">
                    <h3 class="text-xl font-bold text-gray-800 mb-5 flex items-center gap-3">
                        <svg class="w-6 h-6 text-blue-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"/>
                        </svg>
                        اطلاعات خریدار
                    </h3>
                    <div class="space-y-4 text-gray-700">
                        <div class="flex justify-between">
                            <span class="text-gray-600">نام:</span>
                            <span class="font-medium">{{ $order->user->name ?? 'مهمان' }}</span>
                        </div>
                        <div class="flex justify-between">
                            <span class="text-gray-600">تلفن:</span>
                            <span class="font-medium ltr">{{ $order->user->phone_number ?? '-' }}</span>
                        </div>
                    </div>
                </div>

                <!-- کارت آدرس -->
                <div class="bg-white rounded-2xl shadow-sm border border-gray-200 p-6">

                    <h3 class="text-xl font-bold text-gray-800 mb-5 flex items-center gap-3">
                        <svg class="w-6 h-6 text-green-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"/>
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z"/>
                        </svg>
                        آدرس تحویل
                    </h3>
                    @if($order->address)
                        <div class="space-y-3 text-gray-700 text-sm">
                            <p><strong>گیرنده:</strong> {{ $order->address->recipient }}</p>
                            <p><strong>آدرس:</strong> {{ $order->address->address }}</p>
                            <p><strong>پلاک:</strong> {{ $order->address->pelak ?? '-' }} | <strong>واحد:</strong> {{ $order->address->vahed ?? '-' }}</p>
                            @if($order->address->other_phone)
                                <p><strong>تلفن دیگر:</strong> {{ $order->address->other_phone }}</p>
                            @endif
                        </div>
                    @else
                        <p class="text-gray-400">آدرس ثبت نشده است</p>
                    @endif
                </div>
            </div>

            <!-- محصولات -->
            <div class="bg-white rounded-2xl shadow-sm border border-gray-200 overflow-hidden">



                <div class="p-6 border-b border-gray-200 flex justify-between items-center">
                    <h3 class="text-xl font-bold text-gray-800">محصولات سفارش</h3>

                    <div class="p-6 border-b border-gray-200 flex justify-between items-center">

                        <button onclick="printOrderReceipt()"
                                class="bg-emerald-600 hover:bg-emerald-700 text-white font-bold px-6 py-3 rounded-xl shadow-lg transition flex items-center gap-3">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                      d="M17 17h2a2 2 0 002-2v-4a2 2 0 00-2-2H5a2 2 0 00-2 2v4a2 2 0 002 2h2m2 4h6a2 2 0 002-2v-4a2 2 0 00-2-2H9a2 2 0 00-2 2v4a2 2 0 002 2zm8-12V5a2 2 0 00-2-2H9a2 2 0 00-2 2v4h10z"></path>
                            </svg>
                            چاپ فیش سفارش
                        </button>
                    </div>
                </div>
                <div class="overflow-x-auto">
                    <table class="w-full">
                        <thead class="bg-gray-50">
                        <tr class="text-right text-gray-600 text-sm">
                            <th class="px-6 py-4">#</th>
                            <th class="px-6 py-4">محصول</th>
                            <th class="px-6 py-4">رنگ</th>
                            <th class="px-6 py-4">سایز</th>
                            <th class="px-6 py-4">تعداد</th>
                            <th class="px-6 py-4">قیمت واحد</th>
                            <th class="px-6 py-4">جمع</th>
                        </tr>
                        </thead>

                        <tbody class="divide-y divide-gray-100">
                        @forelse($order->products as $product)
                            <tr class="hover:bg-gray-50 transition">
                                <td class="px-6 py-4 text-center">{{ $loop->iteration }}</td>
                                <td class="px-6 py-4 font-medium">{{ $product->title }}</td>
                                <td class="px-6 py-4">
                                    {{ $product->pivot->color_id ? \App\Models\Color::find($product->pivot->color_id)->name : '-' }}
                                </td>
                                <td class="px-6 py-4">
                                    {{ $product->pivot->size_id ? \App\Models\Size::find($product->pivot->size_id)->name : '-' }}
                                </td>
                                <td class="px-6 py-4 text-center">{{ $product->pivot->quantity }}</td>
                                <!-- قیمت واحد (با احتساب تخفیف اگر وجود داشت) -->
                                <td class="px-6 py-4 text-gray-700">
                                    @php
                                        $unitPrice = $product->discount_price ?? $product->price;
                                    @endphp
                                    {{ number_format($unitPrice) }} تومان

                                    @if($product->discount_price)
                                        <del class="text-xs text-gray-400 block">{{ number_format($product->price) }}</del>
                                    @endif
                                </td>

                                <!-- قیمت کل (همیشه بر اساس قیمت نهایی محاسبه‌شده با تخفیف) -->
                                <td class="px-6 py-4 font-semibold text-orange-600">
                                    @php
                                        $finalPrice = ($product->discount_price ?? $product->price) * $product->pivot->quantity;
                                    @endphp
                                    {{ number_format($finalPrice) }} تومان
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="7" class="text-center py-12 text-gray-400">
                                    هیچ محصولی در این سفارش وجود ندارد
                                </td>
                            </tr>
                        @endforelse

                        </tbody>
                    </table>
                </div>
            </div>

            <!-- فرم کد رهگیری و آماده ارسال -->
            <div class="bg-white rounded-2xl shadow-sm border border-gray-200 p-6">
                <h3 class="text-xl font-bold text-gray-800 mb-6">مدیریت ارسال</h3>
                <div class="grid grid-cols-1 md:grid-cols-2 gap-8">
                    <!-- آماده ارسال -->
                    <div class="flex items-center gap-4">
                        <label class="text-lg font-medium text-gray-700">آماده ارسال:</label>
                        <input type="checkbox" class="w-8 h-8 accent-green-600 rounded ready-checkbox"
                               data-id="{{ $order->id }}" {{ $order->ready_to_ship ? 'checked' : '' }}>
                    </div>

                    <!-- ثبت کد رهگیری -->
                    <form action="{{ route('admin.orders.updateTracking', $order->id) }}" method="POST" class="flex gap-3">
                        @csrf
                        <input type="text" name="tracking_serial" value="{{ $order->tracking_serial ?? '' }}"
                               placeholder="کد رهگیری پستی را وارد کنید"
                               class="flex-1 px-5 py-3 border border-gray-300 rounded-xl focus:outline-none focus:ring-2 focus:ring-blue-500">
                        <button type="submit"
                                class="bg-blue-600 hover:bg-blue-700 text-white px-8 py-3 rounded-xl shadow-lg transition-all">
                            {{ $order->tracking_serial ? 'به‌روزرسانی' : 'ثبت کد' }}
                        </button>
                    </form>
                </div>
            </div>

        </div>
    </div>

    @php

        $setting = \App\Models\Setting::first();
        $phone = ($order->address->recipient == 'self')
            ? $order->user->phone_number
            : $order->address->other_phone;
     @endphp


    <script>
        document.querySelectorAll('.ready-checkbox').forEach(checkbox => {
            checkbox.addEventListener('change', function () {
                const orderId = this.dataset.id;
                fetch(`/admin/orders/${orderId}/ready`, {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                        'X-CSRF-TOKEN': '{{ csrf_token() }}'
                    },
                    body: JSON.stringify({ ready: this.checked ? 1 : 0 })
                })
                    .then(res => res.json())
                    .then(data => {
                        if (data.status !== 'success') {
                            alert('خطا در بروزرسانی!');
                            this.checked = !this.checked;
                        }
                    });
            });
        });


        function printOrderReceipt() {
            const order = {
                id: "{{ $order->id }}",
                date: "{{ jdate($order->created_at)->format('Y/m/d - H:i') }}",
                total: "{{ number_format($order->price) }} تومان",
                status: "{{ $order->status_text ?? 'نامشخص' }}",
                payment: "{{ $order->payment_method == 'online' ? 'پرداخت آنلاین' : 'پرداخت هنگام تحویل' }}"
            };

            const address = {
                recipient: "{{ $order->address->recipient ?? '-' }}",
                phone: "{{ $order->address->phone ?? $order->user->phone ?? '-' }}",
                fullAddress: "{{ $order->address->address ?? '-' }}",
                pelak: "{{ $order->address->pelak ?? '-' }}",
                vahed: "{{ $order->address->vahed ?? '-' }}",
                otherPhone: "{{ $order->address->other_phone ?? '' }}"
            };

            // ساخت ردیف‌های محصولات
            let productsHtml = '';
            @forelse($order->products as $product)
                @php

                    $finalUnitPrice = $product->discount_price ?? $product->price;
                    $rowTotal = $finalUnitPrice * $product->pivot->quantity;
                @endphp
                productsHtml += `
            <tr>
                <td style="padding:8px 4px; border-bottom:1px dashed #ccc; text-align:center;">{{ $loop->iteration }}</td>
                <td style="padding:8px 4px; border-bottom:1px dashed #ccc;"><strong>{{ $product->title }}</strong></td>
                <td style="padding:8px 4px; border-bottom:1px dashed #ccc; text-align:center;">
                    {{ $product->pivot->color_id ? \App\Models\Color::find($product->pivot->color_id)->name : '-' }}
            </td>
            <td style="padding:8px 4px; border-bottom:1px dashed #ccc; text-align:center;">
                {{ $product->pivot->size_id ? \App\Models\Size::find($product->pivot->size_id)->name : '-' }}
            </td>
            <td style="padding:8px 4px; border-bottom:1px dashed #ccc; text-align:center;">{{ $product->pivot->quantity }}</td>
                <td style="padding:8px 4px; border-bottom:1px dashed #ccc; text-align:left;">{{ number_format($rowTotal)}} تومان</td>
            </tr>`;
            @empty
                productsHtml += `<tr><td colspan="6" style="text-align:center; padding:20px; color:#999;">محصولی یافت نشد</td></tr>`;
            @endforelse

            const receipt = `
        <!DOCTYPE html>
        <html dir="rtl" lang="fa">
        <head>
            <meta charset="utf-8">
            <title>فیش سفارش #${order.id}</title>
            <style>
                body { font-family: Tahoma, 'B Nazanin', sans-serif; margin: 25px; line-height: 1.8; font-size: 15px; }
                .header { text-align: center; margin-bottom: 25px; border-bottom: 3px double #000; padding-bottom: 15px; }
                .header h1 { margin: 0; font-size: 24px; }
                .info { margin: 20px 0; background: #f8f8f8; padding: 15px; border-radius: 12px; }
                table { width: 100%; border-collapse: collapse; margin: 20px 0; }
                th { background: #000; color: white; padding: 12px 8px; font-size: 14px; }
                td { padding: 10px 6px; }
                .total { font-size: 20px; font-weight: bold; text-align: left; margin-top: 25px; padding-top: 15px; background: #000; color: white; border-radius: 10px; }
                .footer { text-align: center; margin-top: 40px; font-size: 13px; color: #555; }
                hr { border: none; border-top: 2px dashed #000; margin: 20px 0; }
            </style>
        </head>
        <body>
            <div class="header">
                <h1>فیش سفارش</h1>
                <p style="margin:5px 0;"><strong>شماره سفارش:</strong> #${order.id} | <strong>تاریخ:</strong> ${order.date}</p>
            </div>

            <div class="info">
                <p><strong>گیرنده:</strong> ${address.recipient}</p>
                <p><strong>نام:</strong>{{$order->user->name}}</p>
                <p><strong>تلفن:</strong> {{$phone}}</p>
                <p><strong>آدرس:</strong> ${address.fullAddress}</p>
                <p><strong>پلاک:</strong> ${address.pelak} | <strong>واحد:</strong> ${address.vahed}</p>

            </div>

            <hr>

            <table>
                <thead>
                    <tr>
                        <th>#</th>
                        <th>محصول</th>
                        <th>رنگ</th>
                        <th>سایز</th>
                        <th>تعداد</th>
                        <th>قیمت کل</th>
                    </tr>
                </thead>
                <tbody>
                    ${productsHtml}
                </tbody>
            </table>



            <div style="display: flex; justify-content: space-between; font-size: 18px; font-weight: bold; color: #000;">
                <span>هزینه ارسال</span>
                <span>
                    <small style="color:#000;">{{ number_format($setting->shipping_price) }}</small>
                </span>
            </div>


            <div class="total">
                مبلغ قابل پرداخت: ${order.total}
            </div>


        </body>
        </html>
    `;

            const win = window.open('', '_blank', 'width=500,height=800');
            win.document.write(receipt);
            win.document.close();
            win.focus();
            win.onload = () => {
                win.print();
                // win.close(); // اگه خواستی بعد از چاپ بسته بشه، اینو فعال کن
            };
        }
    </script>
@endsection
