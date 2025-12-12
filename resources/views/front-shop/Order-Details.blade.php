





@extends('layouts.app')



@section('content')


    <div class="container mx-auto  max-w-4xl">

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
                    جزئیات سفارش
                </span>
                </li>

            </ol>
        </nav>


        <!-- کارت -->
        <div class="p-3 sm:p-8 bg-white/70 backdrop-blur shadow-lg rounded-3xl border border-gray-200">

            <!-- عنوان -->
            <div class="text-center mb-8">
                <h1 class="text-3xl font-bold text-amber-600">سفارش #{{ $order->id }}</h1>
                <p class="text-gray-500 mt-2">{{ jdate($order->created_at)->format('d F Y - H:i') }}</p>
            </div>

            <!-- وضعیت‌ها -->
            <div class="grid grid-cols-1 sm:grid-cols-2 gap-6 mb-8">
                <div class="bg-white/90 backdrop-blur border border-gray-200 rounded-2xl p-5 text-center shadow-sm">
                    <p class="text-sm text-gray-500">وضعیت پرداخت</p>
                    <p class="text-xl font-semibold mt-1
                    @if($order->status == 'paid') text-emerald-600
                    @elseif($order->status == 'pending') text-amber-600
                    @else text-red-600 @endif">
                        @if($order->status == 'paid') پرداخت شده
                        @elseif($order->status == 'pending') در انتظار پرداخت
                        @else لغو شده @endif
                    </p>
                </div>

                <div class="bg-white/90 backdrop-blur border border-gray-200 rounded-2xl p-5 text-center shadow-sm">
                    <p class="text-sm text-gray-500">وضعیت سفارش</p>
                    <p class="text-xl font-semibold text-amber-600 mt-1">{{ $orderStatus ?? 'در حال پردازش' }}</p>
                </div>
            </div>

            <!-- مبلغ کل -->
            <div class="bg-amber-100 text-amber-700 rounded-3xl p-6 text-center mb-8 border border-amber-200 shadow-sm">
                <p class="text-lg opacity-90">مبلغ کل سفارش</p>
                <p class="text-3xl font-bold mt-2">{{ number_format($order->price) }} تومان</p>
            </div>

            <!-- گیرنده و آدرس -->
            <div class="grid grid-cols-1 md:grid-cols-2 gap-8 mb-8">

                <div class="bg-white/70 backdrop-blur border border-gray-200 rounded-2xl p-6 shadow-sm">
                    <h3 class="font-bold text-lg mb-4 text-stone-800">گیرنده</h3>
                    @if($address)
                        <p class="mb-2"><strong>نام:</strong> {{ $address->recipient == 'self' ? $user->name : $address->other_name }}</p>
                        <p><strong>تلفن:</strong> <span class="ltr">{{ $address->recipient == 'self' ? $user->phone_number : $address->other_phone }}</span></p>
                    @endif
                </div>

                <div class="bg-white/70 backdrop-blur border border-gray-200 rounded-2xl p-6 shadow-sm">
                    <h3 class="font-bold text-lg mb-4 text-stone-800">آدرس تحویل</h3>
                    <p class="text-sm leading-relaxed">{{ $address->address ?? 'آدرس ثبت نشده' }}</p>
                </div>

            </div>

            <!-- کد رهگیری -->
            @if($order->tracking_serial)
                <div class="bg-white border border-emerald-200 rounded-2xl p-6 text-center mb-8 shadow-sm max-w-md mx-auto">
                    <p class="text-emerald-600 font-medium">کد رهگیری پستی</p>
                    <p class="text-xl font-bold text-emerald-600 mt-2 ltr break-all">{{ $order->tracking_serial }}</p>

                    <button onclick="copyToClipboard('{{ $order->tracking_serial }}')"
                            class="mt-4 bg-emerald-500 hover:bg-emerald-600 text-white px-6 py-2 rounded-xl text-sm font-medium transition shadow-sm">
                        کپی کد
                    </button>
                </div>
            @endif

            <!-- محصولات -->
            <div class="space-y-6">
                <h3 class="text-xl font-bold text-stone-800">محصولات</h3>

                <div class="grid grid-cols-1 sm:grid-cols-2 gap-6">

                    @foreach($order->products as $product)

                        @php
                            $mainImage = $product->images->where('position', 0)->first();
                            $imageUrl  = $mainImage ? asset($mainImage->image) : asset('images/default.jpg');

                            // رنگ و سایز
                            $color = $product->pivot->color_id ? \App\Models\Color::find($product->pivot->color_id) : null;
                            $size  = $product->pivot->size_id ? \App\Models\Size::find($product->pivot->size_id) : null;
                        @endphp

                        <div class="bg-white/80 backdrop-blur border border-gray-200 rounded-3xl shadow-sm hover:shadow-md transition overflow-hidden">

                            <img src="{{ $imageUrl }}" class="w-full h-48 object-cover">

                            <div class="p-5">
                                <h4 class="font-bold text-lg mb-2 line-clamp-2 text-stone-800">{{ $product->title }}</h4>

                                <!-- رنگ و سایز -->
                                <div class="flex gap-4 text-sm text-gray-600 mb-2">
                                    @if($color)
                                        <span>رنگ: {{ $color->name }}</span>
                                    @endif
                                    @if($size)
                                        <span>سایز: {{ $size->name }}</span>
                                    @endif
                                </div>

                                <div class="flex justify-between items-center mt-4">
                                    <span class="text-amber-600 font-bold text-xl">{{ number_format($product->price) }} تومان</span>

                                    <span class="bg-gray-100 px-4 py-1 rounded-full text-sm shadow-sm">
                                    تعداد: {{ $product->pivot->quantity }}
                                </span>
                                </div>
                            </div>

                            <div class="px-6 pb-6">
                                <a href="{{ route('product.show', $product->slug) }}"
                                   class="block w-full text-center bg-amber-500 hover:bg-amber-600 text-white font-bold py-3 rounded-xl shadow-sm transition flex items-center justify-center gap-2">
                                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                              d="M10 6H6a2 2 0 00-2 2v10a2 2 0 002 2h10a2 2 0 002-2v-4M14 4h6m0 0v6m0-6l-10 10"/>
                                    </svg>
                                    مشاهده محصول
                                </a>
                            </div>

                        </div>

                    @endforeach


                </div>
            </div>

            <!-- بازگشت -->
            <div class="text-center mt-10">
                <a href="{{ route('dashboard') }}"
                   class="inline-block bg-amber-500 hover:bg-amber-600 text-white font-semibold px-8 py-4 rounded-xl shadow-sm transition">
                    بازگشت به داشبورد
                </a>
            </div>

        </div>
    </div>

    <!-- آلارم کپی -->
    <div id="copyAlert" class="fixed bottom-6 left-1/2 -translate-x-1/2 hidden z-50">
        <div class="bg-emerald-600 text-white px-6 py-3 rounded-full shadow-xl font-medium animate-pulse">
            کد کپی شد!
        </div>
    </div>





@endsection

@section('scripts')
    <script>
        function copyToClipboard(text) {
            navigator.clipboard.writeText(text);
            const alertBox = document.getElementById('copyAlert');
            alertBox.classList.remove('hidden');
            setTimeout(() => alertBox.classList.add('hidden'), 1800);
        }
    </script>
@endsection

