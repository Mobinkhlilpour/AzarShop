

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
                <span class="text-gray-600 hover:text-amber-600 font-medium transition">
                    سبد خرید
                </span>
            </li>


        </ol>
    </nav>
    <main class="max-w-7xl mx-auto py-8 px-4 sm:px-6 lg:px-8">

        <!-- مودال آدرس (همون قبلی — کاملاً سازگار) -->
        <div id="address-modal" class="hidden fixed inset-0 bg-black/40 flex items-center justify-center z-50 p-4">
            <div class="bg-white rounded-2xl shadow-2xl w-full max-w-lg border border-gray-200">
                <div class="bg-gradient-to-r from-slate-800 to-slate-900 text-white px-6 py-5 sm:px-8 border-b border-gray-200 flex items-center justify-between">
                    <h2 class="text-xl sm:text-2xl font-black">آدرس تحویل سفارش</h2>
                    <button id="close-modal" class="text-white/70 hover:text-white transition">
                        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/>
                        </svg>
                    </button>
                </div>
                <div class="p-6 sm:p-8 space-y-8">
                    <!-- مراحل مودال (همون قبلی، بدون تغییر) -->
                    <div id="step-address" class="space-y-6">
                        <div>
                            <label class="block text-base font-bold text-gray-800 mb-2">آدرس کامل</label>
                            <textarea id="address" rows="4" placeholder="تهران، خیابان انقلاب، کوچه بهار، پلاک ۱۲۳، طبقه ۴"
                                      class="w-full rounded-xl border border-gray-300 px-5 py-4 focus:border-slate-700 focus:outline-none transition resize-none"></textarea>
                        </div>
                        <div class="grid grid-cols-2 gap-4">
                            <div>
                                <label class="block text-sm font-bold text-gray-700 mb-2">پلاک</label>
                                <input id="pelak" type="text" placeholder="۱۲۳" class="w-full rounded-xl border border-gray-300 px-5 py-4 focus:border-slate-700 focus:outline-none transition">
                            </div>
                            <div>
                                <label class="block text-sm font-bold text-gray-700 mb-2">واحد</label>
                                <input id="vahed" type="text" placeholder="۴۰۲" class="w-full rounded-xl border border-gray-300 px-5 py-4 focus:border-slate-700 focus:outline-none transition">
                            </div>
                        </div>
                        <button id="next-step" class="w-full py-4 bg-slate-800 hover:bg-slate-900 text-white font-bold rounded-xl transition">
                            ادامه
                        </button>
                    </div>

                    <div id="step-recipient" class="hidden space-y-6">
                        <h3 class="text-xl font-bold text-center text-slate-800">مشخصات گیرنده</h3>
                        <div>
                            <label class="block text-sm font-bold text-gray-700 mb-2">عنوان آدرس</label>
                            <input id="address_name" type="text" placeholder="مثلاً: خانه" class="w-full rounded-xl border border-gray-300 px-5 py-4 focus:border-slate-700 focus:outline-none transition">
                        </div>
                        <div>
                            <label class="block text-sm font-bold text-gray-700 mb-3">تحویل به:</label>
                            <div class="flex justify-center gap-10">
                                <label class="flex items-center gap-3 cursor-pointer">
                                    <input type="radio" name="recipient" value="self" checked class="w-5 h-5 text-slate-700">
                                    <span class="font-bold text-gray-800">خودم</span>
                                </label>
                                <label class="flex items-center gap-3 cursor-pointer">
                                    <input type="radio" name="recipient" value="other" class="w-5 h-5 text-slate-700">
                                    <span class="font-bold text-gray-800">شخص دیگر</span>
                                </label>
                            </div>
                        </div>
                        <div id="other-fields" class="hidden space-y-5">
                            <input id="other_name" type="text" placeholder="نام و نام خانوادگی" class="w-full rounded-xl border border-gray-300 px-5 py-4 focus:border-slate-700 focus:outline-none transition">
                            <input id="other_phone" type="tel" placeholder="شماره موبایل" class="w-full rounded-xl border border-gray-300 px-5 py-4 focus:border-slate-700 focus:outline-none transition">
                        </div>
                        <div class="flex gap-4 pt-4">
                            <button id="back-step" class="flex-1 py-4 border border-slate-700 text-slate-700 hover:bg-slate-50 font-bold rounded-xl transition">
                                بازگشت
                            </button>
                            <button id="final-submit" class="flex-1 py-4 bg-slate-800 hover:bg-slate-900 text-white font-bold rounded-xl transition">
                                تأیید و پرداخت
                            </button>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="grid grid-cols-1 lg:grid-cols-3 gap-8">

            <!-- لیست محصولات — کاملاً رسپانسیو و فوق‌العاده شیک -->
            <section class="lg:col-span-2">
                <div class="bg-white rounded-2xl shadow-lg border border-gray-200 overflow-hidden">
                    <div class="px-6 py-5 sm:px-8 border-b border-gray-200">
                        <h1 class="text-2xl font-black text-gray-900 flex flex-wrap items-center gap-x-3">
                            سبد خرید شما
                            <span class="text-lg font-bold text-slate-600">
                    ({{ \App\Helpers\Cart\Cart::count() }} کالا)
                </span>
                        </h1>
                    </div>

                    @if(\App\Helpers\Cart\Cart::count() == 0)
                        <div class="text-center py-20 px-6">
                            <div class="w-28 h-28 mx-auto mb-6 bg-gray-100 rounded-full flex items-center justify-center">
                                <svg class="w-14 h-14 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5"
                                          d="M3 3h2l.4 2M7 13h10l4-8H5.4m0 0L7 13m0 0l-1.5 6m1.5-6h10m-10 6h10"/>
                                </svg>
                            </div>
                            <h3 class="text-xl font-bold text-gray-700">سبد خرید شما خالی است</h3>
                            <p class="text-gray-500 mt-2">محصولات مورد علاقه خود را اضافه کنید</p>
                        </div>
                    @else
                        <ul id="cart-list" class="divide-y divide-gray-200">

                            @foreach(\App\Helpers\Cart\Cart::all() as $cartItem)
                                @if(isset($cartItem['product_id']))
                                    @php
                                        $product = \App\Models\Product::find($cartItem['product_id']);
                                        if (!$product) continue; // اگر محصول حذف شده بود

                                        $qty       = intval($cartItem['quantity']);
                                        $price = $product->price;
                                        $finalPrice = $product->discount_price ?: $product->price;
                                        $discountAmount = $product->price - $finalPrice;
                                        $total = $finalPrice * $qty;
                                        $mainImage = $product->images->where('position', 0)->first();
                                        $imageUrl  = $mainImage ? asset($mainImage->image) : asset('default.jpg');

                                        // رنگ و سایز
                                        $color = isset($cartItem['color_id']) && $cartItem['color_id'] ? \App\Models\Color::find($cartItem['color_id']) : null;
                                        $size  = isset($cartItem['size_id']) && $cartItem['size_id'] ? \App\Models\Size::find($cartItem['size_id']) : null;

                                    @endphp

                                    <li class="flex items-start sm:items-center gap-5 py-6 px-4 sm:px-6 border-b border-gray-100 last:border-b-0 hover:bg-gray-50 transition-all duration-200 relative"
                                        data-id="{{ $cartItem['id'] }}"
                                        data-product-id="{{ $cartItem['product_id'] }}"
                                        data-price="{{ $finalPrice }}"
                                        data-stock="{{ $product->stock }}"
                                        data-original-price="{{$price}}"
                                    >


                                        <div class="flex-1 min-w-0 relative">
                                            <div class="flex">
                                                <div class="w-20 h-20 sm:w-24 sm:h-24 lg:w-28 lg:h-28 rounded-xl border border-gray-200 overflow-hidden flex-shrink-0 shadow-sm">

                                                    <img src="{{ $imageUrl }}" alt="{{ $product->title }}" class="w-full h-full object-cover object-center">
                                                </div>
                                                <div class="mx-6">
                                                    <!-- عنوان -->
                                                    <h3 class="text-base sm:text-lg lg:text-xl font-bold text-gray-900 line-clamp-2 leading-snug mx-5">
                                                        {{ $product->title }}
                                                    </h3>
                                                    <!-- رنگ و سایز -->
                                                    <!-- رنگ و سایز -->
                                                    <div class="flex items-center gap-3 mt-2 text-sm text-gray-600">
                                                        @if($color)
                                                            <div class="flex items-center gap-2">
                                                                <span class="font-medium text-gray-700">رنگ:</span>
                                                                <div class="relative inline-block">
                                                                    <!-- دایره اصلی رنگ -->
                                                                    <div
                                                                        class="w-8 h-8 rounded-full border-2 border-gray-300 shadow-md ring-2 ring-gray-300/60 flex items-center justify-center overflow-hidden"
                                                                        style="background-color: {{ $color->hex }};">


                                                                    </div>
                                                                </div>
                                                            </div>
                                                        @endif

                                                        @if($size)
                                                            <div class="flex items-center gap-1">
                                                                <span class="font-medium">سایز:</span>
                                                                <span class="font-bold text-gray-800">{{ $size->name }}</span>
                                                            </div>
                                                        @endif
                                                    </div>
                                                </div>

                                            </div>

                                            <!-- دکمه حذف -->
                                            <!-- دکمه حذف – همیشه یه کم معلومه + پس‌زمینه نرم -->
                                            <button
                                                onclick="event.preventDefault(); document.getElementById('delete-{{ $cartItem['id'] }}').submit();"
                                                class="absolute top-2 left-2 z-20 w-9 h-9 sm:w-10 sm:h-10 rounded-xl
                                               bg-white/90 backdrop-blur-sm shadow-md border border-gray-200
                                               flex items-center justify-center
                                               text-red-600 hover:text-red-700
                                               hover:bg-red-50 hover:border-red-300
                                               transition-all duration-200
                                               group">
                                                <svg class="w-5 h-5 transition-transform group-hover:scale-110"
                                                     fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5"
                                                          d="M6 18L18 6M6 6l12 12"/>
                                                </svg>
                                            </button>



                                            <!-- تعداد و قیمت -->
                                            <div class="flex items-center justify-between mt-6 gap-4">

                                                <!-- Quantity -->
                                                <div class="flex items-center bg-gray-50 rounded-full border border-gray-200 overflow-hidden max-w-fit">
                                                    <button data-action="dec" class="w-9 h-9 flex items-center justify-center text-gray-500 hover:text-gray-700 hover:bg-gray-200 transition text-lg font-medium">−</button>

                                                    <span class="qty w-12 text-center text-base font-bold text-gray-800">{{ $qty }}</span>

                                                    <button data-action="inc"
                                                            class="inc-btn w-9 h-9 flex items-center justify-center bg-gray-900 text-white hover:bg-gray-700 transition text-lg font-medium"
                                                            data-stock="{{ $product->stock }}"
                                                            data-variant="{{ $cartItem['color_id'] ?? '' }}-{{ $cartItem['size_id'] ?? '' }}">
                                                        +
                                                    </button>
                                                </div>

                                                <div class="text-right">

                                                    <!-- درصد و مقدار تخفیف (فقط اگه تخفیف داشت) -->
                                                    @if($product->discount_price)
                                                        @php
                                                            $discountAmount = $product->price - $finalPrice;
                                                            $discountPercent = round((($product->price - $finalPrice) / $product->price) * 100);
                                                        @endphp

                                                        <div class="mb-2 flex items-center gap-2">
                                                            <!-- درصد تخفیف -->
                                                            <span class="discount-amount inline-block bg-red-600 text-white text-xs font-bold px-3 py-1 rounded-full shadow-sm">
                                                            تخفیف : {{ fa_number(number_format($discountAmount)) }}
                                                        </span>

                                                        </div>
                                                    @endif

                                                    <!-- قیمت نهایی -->
                                                    <div class="text-2xl lg:text-3xl font-black text-gray-900 leading-tight total">
                                                        {{ fa_number(number_format($finalPrice)) }}
                                                        <span class="text-lg font-medium text-gray-600 mr-1">تومان</span>
                                                    </div>

                                                    <!-- قیمت خط‌خورده -->
                                                    @if($product->discount_price)
                                                        <div class="text-sm text-gray-400 line-through mt-1">
                                                            {{ fa_number(number_format($product->price)) }} تومان
                                                        </div>
                                                    @endif



                                                </div>

                                            </div>

                                            <!-- فرم حذف -->
                                            <form id="delete-{{ $cartItem['id'] }}" action="{{ route('cart.destroy', $cartItem['id']) }}" method="POST" class="hidden">
                                                @csrf @method('DELETE')
                                            </form>

                                        </div>
                                    </li>

                                @endif
                            @endforeach

                        </ul>
                    @endif
                </div>
            </section>

            <!-- خلاصه سفارش — دسکتاپ -->
            <aside class="block lg:block">
                <div class="bg-white rounded-2xl shadow-lg border border-gray-200 p-8 sticky top-6">
                    <h2 class="text-xl font-black text-gray-900 mb-6">خلاصه سفارش</h2>
                    <div class="space-y-4 text-base">
                        <div class="flex justify-between">
                            <span class="text-gray-600">هزینه محصولات:</span>
                            <div>
                                <span id="subtotal" class="font-bold text-gray-900">0</span>
                                <svg id="toman" xmlns="http://www.w3.org/2000/svg"
                                     viewBox="0 0 14 14"
                                     class="w-4 h-4 text-gray-600 inline-block"
                                     fill="currentColor">
                                    <path fill-rule="evenodd" d="M3.057 1.742L3.821 1l.78.75-.776.741-.768-.749zm3.23 2.48c0 .622-.16 1.111-.478 1.467-.201.221-.462.39-.783.505a3.251 3.251 0 01-1.083.163h-.555c-.421 0-.801-.074-1.139-.223a2.045 2.045 0 01-.9-.738A2.238 2.238 0 011 4.148c0-.059.001-.117.004-.176.03-.55.204-1.158.525-1.827l1.095.484c-.257.532-.397 1-.419 1.403-.002.04-.004.08-.004.12 0 .252.055.458.166.618a.887.887 0 00.5.354c.085.028.178.048.278.06.079.01.16.014.243.014h.555c.458 0 .769-.081.933-.244.14-.139.21-.383.21-.731V2.02h1.2v2.202zm5.433 3.184l-.72-.7.709-.706.735.707-.724.7zm-2.856.308c.542 0 .973.19 1.293.569.297.346.445.777.445 1.293v.364h.18v-.004h.41c.221 0 .377-.028.467-.084.093-.055.14-.14.14-.258v-.069c.004-.243.017-1.044 0-1.115L13 8.05v1.574a1.4 1.4 0 01-.287.863c-.306.405-.804.607-1.495.607h-.627c-.061.733-.434 1.257-1.117 1.573-.267.122-.58.21-.937.265a5.845 5.845 0 01-.914.067v-1.159c.612 0 1.072-.082 1.38-.247.25-.132.376-.298.376-.499h-.515c-.436 0-.807-.113-1.113-.339-.367-.273-.55-.667-.55-1.18 0-.488.122-.901.367-1.24.296-.415.728-.622 1.296-.622zm.533 2.226v-.364c0-.217-.048-.389-.143-.516a.464.464 0 00-.39-.187.478.478 0 00-.396.187.705.705 0 00-.136.449.65.65 0 00.003.067c.008.125.066.22.177.283.093.054.21.08.352.08h.533zM9.5 6.707l.72.7.724-.7L10.209 6l-.709.707zm-6.694 4.888h.03c.433-.01.745-.106.937-.29.024.012.065.035.12.068l.074.039.081.042c.135.073.261.133.379.18.345.146.67.22.977.22a1.216 1.216 0 00.87-.34c.3-.285.449-.714.449-1.286a2.19 2.19 0 00-.335-1.145c-.299-.457-.732-.685-1.3-.685-.502 0-.916.192-1.242.575-.113.132-.21.284-.294.456-.032.062-.06.125-.084.191a.504.504 0 00-.03.078 1.67 1.67 0 00-.022.06c-.103.309-.171.485-.205.53-.072.09-.214.14-.427.147-.123-.005-.209-.03-.256-.076-.057-.054-.085-.153-.085-.297V7l-1.201-.5v3.562c0 .261.048.496.143.703.071.158.168.296.29.413.123.118.266.211.43.28.198.084.42.13.665.136v.001h.036zm2.752-1.014a.778.778 0 00.044-.353.868.868 0 00-.165-.47c-.1-.134-.217-.201-.35-.201-.18 0-.33.103-.447.31-.042.071-.08.158-.114.262a2.434 2.434 0 00-.04.12l-.015.053-.015.046c.142.118.323.216.544.293.18.062.325.092.433.092.044 0 .086-.05.125-.152z" clip-rule="evenodd"></path>
                                </svg>
                            </div>
                        </div>
                        <div class="flex justify-between">
                            <span class="text-gray-600">تخفیف کالا ها:</span>
                            <div>
                                <span id="discount_total" class="font-bold text-gray-900">0</span>
                                <svg id="toman" xmlns="http://www.w3.org/2000/svg"
                                     viewBox="0 0 14 14"
                                     class="w-4 h-4 text-gray-600 inline-block"
                                     fill="currentColor">
                                    <path fill-rule="evenodd" d="M3.057 1.742L3.821 1l.78.75-.776.741-.768-.749zm3.23 2.48c0 .622-.16 1.111-.478 1.467-.201.221-.462.39-.783.505a3.251 3.251 0 01-1.083.163h-.555c-.421 0-.801-.074-1.139-.223a2.045 2.045 0 01-.9-.738A2.238 2.238 0 011 4.148c0-.059.001-.117.004-.176.03-.55.204-1.158.525-1.827l1.095.484c-.257.532-.397 1-.419 1.403-.002.04-.004.08-.004.12 0 .252.055.458.166.618a.887.887 0 00.5.354c.085.028.178.048.278.06.079.01.16.014.243.014h.555c.458 0 .769-.081.933-.244.14-.139.21-.383.21-.731V2.02h1.2v2.202zm5.433 3.184l-.72-.7.709-.706.735.707-.724.7zm-2.856.308c.542 0 .973.19 1.293.569.297.346.445.777.445 1.293v.364h.18v-.004h.41c.221 0 .377-.028.467-.084.093-.055.14-.14.14-.258v-.069c.004-.243.017-1.044 0-1.115L13 8.05v1.574a1.4 1.4 0 01-.287.863c-.306.405-.804.607-1.495.607h-.627c-.061.733-.434 1.257-1.117 1.573-.267.122-.58.21-.937.265a5.845 5.845 0 01-.914.067v-1.159c.612 0 1.072-.082 1.38-.247.25-.132.376-.298.376-.499h-.515c-.436 0-.807-.113-1.113-.339-.367-.273-.55-.667-.55-1.18 0-.488.122-.901.367-1.24.296-.415.728-.622 1.296-.622zm.533 2.226v-.364c0-.217-.048-.389-.143-.516a.464.464 0 00-.39-.187.478.478 0 00-.396.187.705.705 0 00-.136.449.65.65 0 00.003.067c.008.125.066.22.177.283.093.054.21.08.352.08h.533zM9.5 6.707l.72.7.724-.7L10.209 6l-.709.707zm-6.694 4.888h.03c.433-.01.745-.106.937-.29.024.012.065.035.12.068l.074.039.081.042c.135.073.261.133.379.18.345.146.67.22.977.22a1.216 1.216 0 00.87-.34c.3-.285.449-.714.449-1.286a2.19 2.19 0 00-.335-1.145c-.299-.457-.732-.685-1.3-.685-.502 0-.916.192-1.242.575-.113.132-.21.284-.294.456-.032.062-.06.125-.084.191a.504.504 0 00-.03.078 1.67 1.67 0 00-.022.06c-.103.309-.171.485-.205.53-.072.09-.214.14-.427.147-.123-.005-.209-.03-.256-.076-.057-.054-.085-.153-.085-.297V7l-1.201-.5v3.562c0 .261.048.496.143.703.071.158.168.296.29.413.123.118.266.211.43.28.198.084.42.13.665.136v.001h.036zm2.752-1.014a.778.778 0 00.044-.353.868.868 0 00-.165-.47c-.1-.134-.217-.201-.35-.201-.18 0-.33.103-.447.31-.042.071-.08.158-.114.262a2.434 2.434 0 00-.04.12l-.015.053-.015.046c.142.118.323.216.544.293.18.062.325.092.433.092.044 0 .086-.05.125-.152z" clip-rule="evenodd"></path>
                                </svg>
                            </div>

                        </div>
                        <div class="flex justify-between">
                            <span class="text-gray-600">هزینه ارسال:</span>
                            <div>
                                <span id="shipping" class="font-bold text-gray-900">0</span>
                                <svg id="toman" xmlns="http://www.w3.org/2000/svg"
                                     viewBox="0 0 14 14"
                                     class="w-4 h-4 text-gray-600 inline-block"
                                     fill="currentColor">
                                    <path fill-rule="evenodd" d="M3.057 1.742L3.821 1l.78.75-.776.741-.768-.749zm3.23 2.48c0 .622-.16 1.111-.478 1.467-.201.221-.462.39-.783.505a3.251 3.251 0 01-1.083.163h-.555c-.421 0-.801-.074-1.139-.223a2.045 2.045 0 01-.9-.738A2.238 2.238 0 011 4.148c0-.059.001-.117.004-.176.03-.55.204-1.158.525-1.827l1.095.484c-.257.532-.397 1-.419 1.403-.002.04-.004.08-.004.12 0 .252.055.458.166.618a.887.887 0 00.5.354c.085.028.178.048.278.06.079.01.16.014.243.014h.555c.458 0 .769-.081.933-.244.14-.139.21-.383.21-.731V2.02h1.2v2.202zm5.433 3.184l-.72-.7.709-.706.735.707-.724.7zm-2.856.308c.542 0 .973.19 1.293.569.297.346.445.777.445 1.293v.364h.18v-.004h.41c.221 0 .377-.028.467-.084.093-.055.14-.14.14-.258v-.069c.004-.243.017-1.044 0-1.115L13 8.05v1.574a1.4 1.4 0 01-.287.863c-.306.405-.804.607-1.495.607h-.627c-.061.733-.434 1.257-1.117 1.573-.267.122-.58.21-.937.265a5.845 5.845 0 01-.914.067v-1.159c.612 0 1.072-.082 1.38-.247.25-.132.376-.298.376-.499h-.515c-.436 0-.807-.113-1.113-.339-.367-.273-.55-.667-.55-1.18 0-.488.122-.901.367-1.24.296-.415.728-.622 1.296-.622zm.533 2.226v-.364c0-.217-.048-.389-.143-.516a.464.464 0 00-.39-.187.478.478 0 00-.396.187.705.705 0 00-.136.449.65.65 0 00.003.067c.008.125.066.22.177.283.093.054.21.08.352.08h.533zM9.5 6.707l.72.7.724-.7L10.209 6l-.709.707zm-6.694 4.888h.03c.433-.01.745-.106.937-.29.024.012.065.035.12.068l.074.039.081.042c.135.073.261.133.379.18.345.146.67.22.977.22a1.216 1.216 0 00.87-.34c.3-.285.449-.714.449-1.286a2.19 2.19 0 00-.335-1.145c-.299-.457-.732-.685-1.3-.685-.502 0-.916.192-1.242.575-.113.132-.21.284-.294.456-.032.062-.06.125-.084.191a.504.504 0 00-.03.078 1.67 1.67 0 00-.022.06c-.103.309-.171.485-.205.53-.072.09-.214.14-.427.147-.123-.005-.209-.03-.256-.076-.057-.054-.085-.153-.085-.297V7l-1.201-.5v3.562c0 .261.048.496.143.703.071.158.168.296.29.413.123.118.266.211.43.28.198.084.42.13.665.136v.001h.036zm2.752-1.014a.778.778 0 00.044-.353.868.868 0 00-.165-.47c-.1-.134-.217-.201-.35-.201-.18 0-.33.103-.447.31-.042.071-.08.158-.114.262a2.434 2.434 0 00-.04.12l-.015.053-.015.046c.142.118.323.216.544.293.18.062.325.092.433.092.044 0 .086-.05.125-.152z" clip-rule="evenodd"></path>
                                </svg>
                            </div>
                        </div>
                        <hr class="border-gray-200">
                        <div class="flex justify-between text-xl font-black text-gray-900 pt-2">
                            <span>مبلغ قابل پرداخت:</span>
                            <span id="total">0</span>
                        </div>
                    </div>

                    <form action="{{ route('cart.payment') }}" method="post" id="cart-payment-form">@csrf</form>

                    <button id="open-address-modal" class="hidden lg:block final-pay-btn mt-8 w-full py-5 bg-slate-800 hover:bg-slate-900 text-white font-bold text-lg rounded-xl transition">
                        نهایی کردن سفارش
                    </button>
                </div>
            </aside>
        </div>
    </main>

    <!-- خلاصه سفارش — موبایل (فیکس پایین) -->
    <div class="lg:hidden fixed bottom-0 left-0 right-0 bg-white border-t border-gray-200 shadow-lg z-20">
        <div class="p-4">
            <div class="bg-white rounded-xl p-5 shadow-md border border-gray-200 flex justify-between items-center gap-4">

                <!-- سمت چپ: مبلغ -->
                <div class="text-left">
                    <p class="text-xs text-gray-500 font-medium">مبلغ قابل پرداخت</p>
                    <div class="flex items-baseline gap-1 mt-1">
                        <span id="m-total" class="text-2xl font-bold text-gray-900">0</span>
                        <span class="text-sm font-semibold text-gray-500">تومان</span>
                    </div>
                </div>

                <!-- دکمه پرداخت -->
                <button id="open-address-modal-mobile"
                        class="px-6 py-3 bg-gray-900 hover:bg-gray-800 text-white font-bold rounded-xl transition-all duration-200 flex items-center gap-2">
                    پرداخت
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5"
                              d="M13 7l5 5m0 0l-5 5m5-5H6"/>
                    </svg>
                </button>

            </div>
        </div>
    </div>
    <style>
        .swal2-confirm {
            background-color: #f97316 !important; /* رنگ اصلی دکمه */
            color: white !important;              /* رنگ متن */
            border: none !important;
        }

        .swal2-confirm:hover {
            background-color: #ea580c !important; /* رنگ در حالت hover */
        }


        .swal2-cancel {
            background-color: #6b7280 !important; /* رنگ اصلی دکمه */
            color: white !important;              /* رنگ متن */
            border: none !important;
        }

        .swal2-cancel:hover {
            background-color: #5a5f69 !important; /* رنگ در حالت hover */
        }
    </style>



@endsection


@section('scripts')
    <script>
        document.addEventListener("DOMContentLoaded", function () {
            const cartList = document.getElementById('cart-list');
            const modal = document.getElementById("address-modal");
            const modalContent = modal?.querySelector('.bg-white');
            const stepAddress = document.getElementById("step-address");
            const stepRecipient = document.getElementById("step-recipient");
            const otherFields = document.getElementById("other-fields");

            // --- helper: فارسی کردن اعداد ---
            function format(n) {
                if (isNaN(n)) return n;
                return Number(n).toLocaleString('fa-IR');
            }

            // --- helper: ارسال آپدیت تعداد به سرور ---
            function sendQuantityUpdate(id, qty) {
                fetch("{{ route('cart.updateQuantity') }}", {
                    method: "POST",
                    headers: {
                        "Content-Type": "application/json",
                        "X-CSRF-TOKEN": "{{ csrf_token() }}"
                    },
                    body: JSON.stringify({ id: id, quantity: qty })
                }).catch(err => console.error("خطا در بروزرسانی تعداد:", err));
            }

            // محاسبه تخفیف یک ردیف
            function computeDiscount(li) {
                const originalPrice = parseFloat(li.dataset.originalPrice) || 0; // قیمت اصلی (قبل از تخفیف)
                const finalPrice = parseFloat(li.dataset.price) || 0;            // قیمت نهایی
                const qty = parseInt(li.querySelector('.qty').textContent) || 0; // تعداد

                if (!originalPrice || !finalPrice) return 0; // اگر قیمت اصلی یا نهایی نبود، تخفیف صفر است
                return (originalPrice - finalPrice) * qty;
            }



            // --- محاسبه جمع تعداد هر محصول (بر اساس data-product-id) در کل سبد ---
            function computeTotalsMap() {
                const totals = {};
                cartList?.querySelectorAll('li').forEach(li => {
                    const productId = li.dataset.productId || li.dataset.id || 'p-' + (li.dataset.sku || li.dataset.price || Math.random());
                    const qty = parseInt(li.querySelector('.qty').textContent) || 0;
                    totals[productId] = (totals[productId] || 0) + qty;
                });
                return totals;
            }

            function computeDiscount(li) {
                const price = parseFloat(li.dataset.originalPrice) || 0; // قیمت اصلی
                const final = parseFloat(li.dataset.price) || 0;         // قیمت نهایی
                const qty = parseInt(li.querySelector('.qty').textContent) || 0;

                if (!price || !final) return 0;

                return (price - final) * qty;
            }


            // --- بروزرسانی خلاصه سبد و قیمت‌ها با در نظر گرفتن بستنای موجودی از بقیه ردیف‌ها (حالت A) ---
            function updateSummary() {
                if (!cartList) return;
                const totalsMap = computeTotalsMap();
                let subtotal = 0;
                let discountTotal = 0;

                cartList.querySelectorAll('li').forEach(li => {
                    let qty = parseInt(li.querySelector('.qty').textContent) || 0;
                    const stock = parseInt(li.dataset.stock) || 0;

                    const productId = li.dataset.productId || li.dataset.id || 'p-' + (li.dataset.sku || li.dataset.price || Math.random());
                    const totalForProduct = totalsMap[productId] || 0;
                    const otherQty = Math.max(0, totalForProduct - qty);
                    const availableStock = Math.max(0, stock - otherQty);

                    if (qty > availableStock) {
                        qty = availableStock;
                        li.querySelector('.qty').textContent = qty;
                        li.dataset.qty = qty;
                        sendQuantityUpdate(li.dataset.id, qty);
                    }

                    const price = parseFloat(li.dataset.price) || 0;
                    const oldPrice = parseFloat(li.dataset.originalPrice) || price;

                    const totalItem = price * qty;
                    subtotal += totalItem;
                    discountTotal += (oldPrice - price) * qty;

                    // نمایش قیمت هر آیتم (فارسی)
                    const totalEl = li.querySelector('.total');
                    if (totalEl) totalEl.textContent = format(totalItem);

                    // --- اضافه کردن موبایل و دسکتاپ ---
                    const desktopPriceEl = li.querySelector('.desktop-price');
                    const desktopOldEl = li.querySelector('.desktop-old-price');
                    const mobilePriceEl = li.querySelector('.mobile-price');
                    const mobileOldEl = li.querySelector('.mobile-old-price');
                    const discountBox = li.querySelector('.discount-amount');

                    if (desktopPriceEl) desktopPriceEl.textContent = format(price * qty);
                    if (desktopOldEl) desktopOldEl.textContent = format(oldPrice * qty);

                    if (mobilePriceEl) mobilePriceEl.textContent = format(price * qty);
                    if (mobileOldEl) mobileOldEl.textContent = format(oldPrice * qty);

                    if (discountBox) discountBox.textContent = 'تخفیف : ' + format((oldPrice - price) * qty);
                });

                const shipping = {{ $setting->shipping_price ?? 0 }};
                const total = subtotal > 0 ? subtotal + shipping : 0;

                document.getElementById('subtotal') && (document.getElementById('subtotal').textContent = format(subtotal));
                document.getElementById('discount_total') && (document.getElementById('discount_total').textContent = format(discountTotal));
                document.getElementById('shipping') && (document.getElementById('shipping').textContent = format(shipping));
                document.getElementById('total') && (document.getElementById('total').textContent = format(total));

                document.getElementById('m-subtotal') && (document.getElementById('m-subtotal').textContent = format(subtotal));
                document.getElementById('m-shipping') && (document.getElementById('m-shipping').textContent = format(shipping));
                document.getElementById('m-total') && (document.getElementById('m-total').textContent = format(total));
            }


            // --- فراخوانی اولیه ---
            updateSummary();

            function updateProductTotal(li) {
                const qty = parseInt(li.querySelector('.qty').textContent) || 1;
                const price = parseInt(li.dataset.price) || 0;
                const total = qty * price;

                const totalEl = li.querySelector('.total');
                if (totalEl) {
                    totalEl.textContent = total.toLocaleString('fa-IR') + ' تومان';
                }
            }

            // --- مدیریت کلیک روی دکمه‌های + و - و همچنین ورودی‌های عددی دستی ---
            if (cartList) {
                // کلیک روی + / -
                cartList.addEventListener('click', e => {
                    const btn = e.target.closest('button[data-action]');
                    if (!btn) return;

                    const li = btn.closest('li');
                    const qtySpan = li.querySelector('.qty');
                    if (!qtySpan) return;

                    let qty = parseInt(qtySpan.textContent) || 0;
                    const stock = parseInt(li.querySelector('[data-action="inc"]')?.dataset.stock) || 0;

                    if (btn.dataset.action === 'inc') {
                        // محاسبه مجموع بقیه ردیف‌ها برای همین محصول
                        const productId = li.dataset.productId || li.dataset.id;
                        const totals = computeTotalsMap();
                        const totalForProduct = totals[productId] || 0;
                        const otherQty = Math.max(0, totalForProduct - qty);
                        const availableStock = Math.max(0, stock - otherQty);

                        if (qty < availableStock) qty++;
                        else {
                            // اطلاع به کاربر (اختیاری): می‌توانی Swal یا small toast اینجا نمایش دهی
                            return;
                        }
                    }

                    if (btn.dataset.action === 'dec') {
                        qty = Math.max(1, qty - 1);
                    }

                    qtySpan.textContent = qty;
                    li.dataset.qty = qty;

                    updateProductTotal(li);
                    updateSummary();
                    sendQuantityUpdate(li.dataset.id, qty);
                });

                // اگر تعداد را به صورت مستقیم (مثلاً input) قرار دادی — گوش بدهیم به تغییر input
                // (پیش‌نیاز: اگر در HTML تعداد یک <input class="qty-input"> است، این بخش کار می‌کند)
                cartList.querySelectorAll('input.qty-input').forEach(inp => {
                    // روی blur و روی enter (keydown) واکنش می‌دهیم
                    function handleInputChange() {
                        const li = inp.closest('li');
                        const qtySpan = li.querySelector('.qty');
                        let raw = parseInt(inp.value) || 0;
                        if (raw < 1) raw = 1;

                        // محاسبه محدودیت مشابه بالا
                        const stock = parseInt(li.querySelector('[data-action="inc"]')?.dataset.stock) || 0;
                        const productId = li.dataset.productId || li.dataset.id;
                        const totals = computeTotalsMap();
                        const totalForProduct = totals[productId] || 0;
                        // توجه: totals شامل مقدار فعلی این ردیف قبل از تغییر است؛ برای محاسبه otherQty باید مقدار فعلی این ردیف را از total کم کنیم
                        const currentQty = parseInt(li.querySelector('.qty').textContent) || 0;
                        const otherQty = Math.max(0, totalForProduct - currentQty);
                        const availableStock = Math.max(0, stock - otherQty);

                        if (raw > availableStock) raw = availableStock;

                        qtySpan.textContent = raw;
                        li.dataset.qty = raw;
                        inp.value = raw;

                        updateSummary();
                        sendQuantityUpdate(li.dataset.id, raw);
                    }

                    inp.addEventListener('blur', handleInputChange);
                    inp.addEventListener('keydown', function (e) {
                        if (e.key === 'Enter') {
                            e.preventDefault();
                            handleInputChange();
                        }
                    });
                });
            }

            // --- باز کردن مودال (همان منطق قبلی، بدون تغییرات خاص) ---
            function openModal() {
                const isLoggedIn = {{ Auth::check() ? 'true' : 'false' }};
                const cartCount = {{ \App\Helpers\Cart\Cart::count() }};

                if (cartCount === 0) {
                    Swal.fire({
                        icon: 'warning',
                        title: 'سبد خرید شما خالی است!',
                        toast: true,
                        position: 'top-end',
                        timer: 3000,
                        showConfirmButton: false
                    });
                    return;
                }

                if (!isLoggedIn) {
                    Swal.fire({
                        title: 'برای ادامه باید وارد حساب شوید',
                        icon: 'warning',
                        showCancelButton: true,
                        confirmButtonText: 'ورود به حساب',
                        cancelButtonText: 'بعداً',
                        confirmButtonColor: '#4f46e5',
                        cancelButtonColor: '#6b7280',
                    }).then((result) => {
                        if (result.isConfirmed) {
                            window.location.href = "{{ route('login.Show') }}";
                        }
                    });
                    return;
                }

                modal.classList.remove("hidden");
                setTimeout(() => {
                    modalContent.classList.remove("opacity-0", "scale-95");
                    modalContent.classList.add("opacity-100", "scale-100");
                }, 10);
            }

            document.getElementById("open-address-modal")?.addEventListener("click", e => { e.preventDefault(); openModal(); });
            document.getElementById("open-address-modal-mobile")?.addEventListener("click", e => { e.preventDefault(); openModal(); });

            // --- بستن مودال ---
            document.getElementById("close-modal")?.addEventListener("click", () => {
                modalContent.classList.add("opacity-0", "scale-95");
                setTimeout(() => modal.classList.add("hidden"), 300);
            });

            modal?.addEventListener("click", e => {
                if (e.target === modal) {
                    modalContent.classList.add("opacity-0", "scale-95");
                    setTimeout(() => modal.classList.add("hidden"), 300);
                }
            });

            // --- مراحل مودال ---
            document.getElementById("next-step")?.addEventListener("click", () => {
                if (!document.getElementById("address").value.trim()) {
                    Swal.fire({ icon: 'error', title: 'آدرس را وارد کنید', toast: true, position: 'top-end', timer: 2000 });
                    return;
                }
                stepAddress.classList.add("hidden");
                stepRecipient.classList.remove("hidden");
            });

            document.getElementById("back-step")?.addEventListener("click", () => {
                stepRecipient.classList.add("hidden");
                stepAddress.classList.remove("hidden");
            });

            // --- نمایش فیلدهای شخص دیگر ---
            document.querySelectorAll("input[name='recipient']").forEach(radio => {
                radio.addEventListener("change", () => {
                    otherFields.classList.toggle("hidden", radio.value !== "other");
                });
            });

            // --- ارسال نهایی آدرس و پرداخت ---
            document.getElementById("final-submit")?.addEventListener("click", () => {
                const payload = {
                    address: document.getElementById("address").value.trim(),
                    pelak: document.getElementById("pelak").value.trim(),
                    vahed: document.getElementById("vahed").value.trim(),
                    address_name: document.getElementById("address_name").value.trim() || "آدرس اصلی",
                    recipient: document.querySelector("input[name='recipient']:checked").value,
                    other_name: document.getElementById("other_name").value.trim(),
                    other_phone: document.getElementById("other_phone").value.trim(),
                };

                if (!payload.address) {
                    Swal.fire({ icon: 'error', title: 'آدرس را وارد کنید', toast: true, position: 'top-end', timer: 2500 });
                    return;
                }

                fetch("{{ route('address.store') }}", {
                    method: "POST",
                    headers: {
                        "Content-Type": "application/json",
                        "X-CSRF-TOKEN": "{{ csrf_token() }}",
                    },
                    body: JSON.stringify(payload)
                })
                    .then(res => res.json())
                    .then(data => {
                        if (data.status === 'success') {
                            const form = document.getElementById("cart-payment-form");
                            const input = document.createElement("input");
                            input.type = "hidden";
                            input.name = "address_id";
                            input.value = data.address_id;
                            form.appendChild(input);
                            form.submit();
                        } else {
                            Swal.fire({ icon: 'error', title: data.message || 'خطا در ذخیره آدرس', toast: true, position: 'top-end', timer: 3000 });
                        }
                    })
                    .catch(() => {
                        Swal.fire({ icon: 'error', title: 'خطای ارتباط با سرور', toast: true, position: 'top-end', timer: 3000 });
                    });
            });
        });




    </script>
@endsection
