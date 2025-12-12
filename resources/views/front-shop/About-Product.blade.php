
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
                <a href="{{ route('product.category' , $product->category_id)  }}"
                      class="text-gray-600 hover:text-amber-600 font-medium transition">
                    محصولات
                </a>

            </li>
            <li class="flex items-center">
                <svg class="w-4 h-4 text-gray-400 mx-2" fill="currentColor" viewBox="0 0 24 24">
                    <path d="M9 5l7 7-7 7"/>
                </svg>
                <span href="{{ route('product.category' , $product->category_id)  }}"
                      class="text-gray-600 font-medium transition">
                    مشخصات محصولات
                </span>

            </li>


        </ol>
    </nav>




    <section class="pb-10 lg:pb-16 ">
        <div class="container mx-auto max-w-7xl px-4">
            <div class="grid grid-cols-1 lg:grid-cols-2 gap-8 lg:gap-12">

                <!-- گالری عکس -->
                @php
                    // اگر position = 0 بود، همون میشه main image
                    $firstImage = $product->images->where('position', 0)->first();
                    $mainImageSrc = $firstImage
                        ? asset($firstImage->image)
                        : ($product->main_image ? asset('storage/'.$product->main_image) : asset('images/no-image.jpg'));
                @endphp

                <div class="sticky top-4">
                    <div class="relative bg-white rounded-2xl shadow-xl border border-gray-200 overflow-hidden">

                        {{-- درصد تخفیف --}}
                        @if($product->discount_price && $product->discount_price < $product->price)
                            @php $off = round((($product->price - $product->discount_price) / $product->price) * 100); @endphp
                            <div class="absolute top-3 left-3 z-10 bg-red-600 text-white px-3 py-1.5 rounded-lg text-sm font-bold">
                                {{ $off }}٪
                            </div>
                        @endif

                        {{-- عکس اصلی --}}
                        <img id="mainImage"
                             src="{{ $mainImageSrc }}"
                             alt="{{ $product->title }}"
                             class="w-full h-96 lg:h-[560px] object-contain transition-all duration-300">

                        {{-- گالری کوچک: نمایش همه تصاویر --}}
                        <div class="flex gap-3 p-4 bg-gray-50 overflow-x-auto scrollbar-hide">

                            @foreach($product->images->sortBy('position') as $img)

                                <button onclick="setMainImage('{{ asset($img->image) }}')"
                                        class="gallery-thumb border-2
                               {{ $firstImage && $img->id == $firstImage->id ? 'border-blue-500' : 'border-gray-300' }}
                               rounded-xl overflow-hidden w-20 h-20 flex-none hover:border-blue-500 transition">

                                    <img src="{{ asset($img->image) }}" class="w-full h-full object-cover">
                                </button>

                            @endforeach

                        </div>
                    </div>
                </div>








                <!-- اطلاعات محصول -->
                <div class="space-y-6">

                    <!-- عنوان و برند -->

                    <div class="space-y-3 relative">
                        <h1 class="text-4xl lg:text-5xl font-black text-gray-900 leading-tight tracking-tight">
                            {{ $product->title }}
                        </h1>

                        <!-- دکمه علاقه‌مندی -->
                        <button class="wishlist-checkbox absolute top-0 left-0 -translate-y-2 text-2xl lg:text-3xl transition transform hover:scale-110"
                                data-product="{{ $product->id }}">
                            {{ auth()->check() && \App\Models\Wishlists::where('user_id', auth()->id())
                                ->where('product_id', $product->id)->exists() ? '❤️' : '🤍' }}
                        </button>

                        @if($product->brand)
                            <div class="flex items-center gap-4 mt-6">
                                <span class="text-lg text-gray-500 font-medium">برند:</span>
                                <p class="text-2xl lg:text-3xl font-bold text-transparent bg-clip-text bg-gradient-to-r from-blue-600 to-indigo-600">
                                    {{ $product->brand }}
                                </p>
                            </div>
                        @endif
                    </div>


                    <!-- دسته‌بندی + وضعیت موجودی — مینیمال و جذاب -->
                    <div class="flex flex-wrap items-center gap-x-6 gap-y-3 mt-6 text-base">
                        <!-- دسته‌بندی -->
                        <div class="flex items-center gap-3">
                            <svg class="w-5 h-5 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 7h18M3 12h18M3 17h18"/>
                            </svg>
                            <span class="text-gray-600">دسته‌بندی:</span>
                            <a href="{{route('product.category' , $product->category->id)}}" class="font-semibold text-blue-600 hover:text-blue-700 hover:underline transition">
                                {{ $product->category?->name }}
                            </a>
                        </div>

                        @if($product->stock < 5)
                            <!-- جداکننده عمودی -->
                            <div class="w-px h-7 bg-gray-300 hidden sm:block"></div>
                            <!-- وضعیت موجودی با آیکون و رنگ زنده -->
                            <div class="flex items-center gap-3">

                                <span class="font-bold text-red-600">
                                     <span class="text-lg">{{ $product->stock }} </span>
                                     عدد باقی مانده
                                </span>
                            </div>
                        @endif
                    </div>

                    <!-- مشخصات کامل -->
                    <div class="bg-white rounded-3xl shadow-xl border border-gray-200 overflow-hidden">
                        <!-- Header -->
                        <div class="px-6 py-5 bg-gradient-to-r from-slate-100 to-slate-50 border-b border-gray-200">
                            <h3 class="text-xl font-bold text-slate-800 flex items-center gap-2">
                                <svg class="w-5 h-5 text-blue-600" fill="none" stroke="currentColor" stroke-width="2"
                                     viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round"
                                                               d="M3 7h18M3 12h18M3 17h18"/></svg>
                                مشخصات کامل محصول
                            </h3>
                        </div>

                        <div class="p-6 space-y-8 text-sm">

                            <!-- اطلاعات پایه -->
                            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4 pb-6 border-b border-gray-100">
                                <div class="flex justify-between text-gray-600">
                                    کد کالا:
                                    <span class="font-semibold text-gray-900">#{{ $product->id }}</span>
                                </div>
                                <div class="flex justify-between text-gray-600">
                                    جنسیت:
                                    <span class="font-semibold text-gray-900">{{ $product->gender }}</span>
                                </div>
                                <div class="flex justify-between text-gray-600">
                                    وضعیت:
                                    <span class="font-semibold {{ $product->status ? 'text-green-600' : 'text-red-600' }}">
                                    {{ $product->status ? 'فعال' : 'غیرفعال' }}
                                </span>
                                </div>
                                <div class="flex justify-between text-gray-600">
                                    تاریخ ثبت:
                                    <span class="font-semibold text-gray-900">{{ jdate($product->created_at)->format('Y/m/d') }}</span>
                                </div>
                            </div>

                            @if($product->attributes)
                                @php $attrs = json_decode($product->attributes, true); @endphp
                                @if(is_array($attrs) && count($attrs) > 0)

                                    <div class="my-10">
                                        <h4 class="text-xl font-extrabold text-gray-800 mb-6 flex items-center gap-3">
                                            <svg class="w-6 h-6 text-amber-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                                      d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                                            </svg>
                                            ویژگی‌های محصول
                                        </h4>

                                        <div class="space-y-3">
                                            @foreach($attrs as $key => $value)
                                                <div class="flex items-center justify-between p-4 rounded-2xl bg-gradient-to-r from-white to-gray-50
                                                border border-gray-200 shadow-sm hover:shadow-md
                                                transition-all duration-200">

                                                <span class="text-gray-700 font-semibold text-sm tracking-wide">
                                                    {{ $key }}
                                                </span>

                                                    <span class="text-amber-700 font-bold text-base">
                                                    {{ $value }}
                                                </span>

                                                </div>
                                            @endforeach
                                        </div>

                                    </div>
                                @endif
                            @endif

                            <!-- رنگ‌ها -->
                            @if($product->colors->count() > 0)
                                <div class="space-y-4 pb-6 border-b border-gray-200">
                                    <h4 class="font-bold text-slate-800 flex items-center gap-2">
                                        رنگ محصول <span class="text-red-500">*</span>
                                    </h4>

                                    <div class="flex flex-wrap gap-4">
                                        @foreach($product->colors as $color)
                                            <label class="cursor-pointer block text-center relative group">
                                                <input type="radio" name="color_id" value="{{ $color->id }}"
                                                       class="sr-only peer" {{ $loop->first ? 'checked' : '' }}>

                                                <!-- رنگ‌ها کوچک‌تر -->
                                                <div class="w-10 h-10 rounded-xl shadow-md border-2 border-white transition-all duration-300
                                 peer-checked:shadow-2xl peer-checked:scale-110 group-hover:scale-105"
                                                     style="background-color: {{ $color->hex ?? '#e5e7eb' }};">
                                                </div>

                                                <!-- تیک -->
                                                <svg class="absolute inset-0 m-auto w-5 h-5 text-white opacity-0 scale-50
                                 peer-checked:opacity-100 peer-checked:scale-100 transition-all duration-300 drop-shadow-md"
                                                     fill="none" stroke="currentColor" stroke-width="4" viewBox="0 0 24 24">
                                                    <path stroke-linecap="round" stroke-linejoin="round" d="M5 13l4 4L19 7"/>
                                                </svg>

                                                <p class="mt-2 text-xs font-bold text-gray-600 peer-checked:text-blue-600 transition">
                                                    {{ $color->name }}
                                                </p>
                                            </label>
                                        @endforeach
                                    </div>

                                    <div class="text-sm text-gray-700 mt-3 bg-blue-50 p-3 rounded-xl shadow-sm">
                                        رنگ انتخاب‌شده:
                                        <span id="selectedColorText" class="font-bold text-blue-700">
                        {{ $product->colors->first()->name }}
                    </span>
                                    </div>
                                </div>
                            @endif

                            <!-- سایزها -->
                            @if($product->sizes->count() > 0)
                                <div class="space-y-4 pb-4 border-b border-gray-100">
                                    <h4 class="font-bold text-slate-800 text-sm">سایز <span class="text-red-600">*</span></h4>

                                    <div class="flex flex-wrap gap-3">
                                        @foreach($product->sizes as $size)
                                            <label class="cursor-pointer">
                                                <input type="radio" name="size_id" value="{{ $size->id }}"
                                                       class="sr-only peer" {{ $loop->first ? 'checked' : '' }} required>

                                                <span class="block px-5 py-2 text-sm font-bold rounded-lg border border-gray-300
                                 transition-all peer-checked:border-blue-500 peer-checked:bg-blue-50
                                 peer-checked:text-blue-700 hover:border-gray-400 hover:scale-105 shadow-sm">
                                {{ $size->name }}
                            </span>
                                            </label>
                                        @endforeach
                                    </div>
                                </div>
                            @endif

                        </div>
                    </div>


                    <!-- قیمت و خرید -->
                    <div class="hidden lg:block">
                        <!-- نسخه دسکتاپ (استیکی) -->
                        <div class="bg-white rounded-2xl shadow-lg border border-gray-200 p-6 sticky top-24">
                            @if($product->stock > 0)
                                <div class="space-y-6">

                                    <!-- قیمت -->
                                    <div>
                                        @if($product->discount_price && $product->discount_price < $product->price)
                                            <div class="flex items-center gap-3">
                                            <span class="text-4xl font-black text-red-600 desktop-price">
                                                {{ number_format($product->discount_price) }}
                                            </span>
                                                <span class="text-xl text-gray-600">تومان</span>
                                            </div>

                                            <!-- اینجا کلاس را اضافه کردم -->
                                            <del class="text-lg text-gray-500 block mt-1 desktop-old-price">
                                                {{ number_format($product->price) }} تومان
                                            </del>

                                        @else
                                            <div class="flex items-center gap-2">
                                            <span class="text-4xl font-black text-gray-900 desktop-price">
                                                {{ number_format($product->price) }}
                                            </span>
                                                <span class="text-xl text-gray-600">تومان</span>
                                            </div>
                                        @endif
                                    </div>


                                    <!-- فرم -->
                                    <form action="{{ route('cart.add', $product->id) }}" method="POST">
                                        @csrf
                                        <input type="hidden" name="color_id" id="color_id" value="{{ $product->colors->first()->id ?? '' }}">
                                        <input type="hidden" name="size_id" id="size_id" value="{{ $product->sizes->first()->id ?? '' }}">

                                        <!-- تعداد -->
                                        <div class="flex items-center gap-4 mb-6">
                                            <span class="text-gray-700 font-medium">تعداد:</span>
                                            <div class="flex items-center border border-gray-300 rounded-lg">
                                                <button type="button" onclick="decreaseQty()" class="w-12 h-12 hover:bg-gray-100 text-xl">−</button>
                                                <input id="quantity" name="quantity" type="number" value="1" min="1" max="{{ $product->stock }}" class="w-20 text-center py-2 border-x border-gray-300">
                                                <button type="button" onclick="increaseQty()" class="w-12 h-12 hover:bg-gray-100 text-xl">+</button>
                                            </div>
                                        </div>

                                        <button type="submit" class="w-full py-4 bg-red-600 hover:bg-red-700 text-white font-bold text-lg rounded-xl transition transform hover:scale-105">
                                            افزودن به سبد خرید
                                        </button>
                                    </form>
                                </div>
                            @else
                                <div class="text-center py-12 bg-gray-50 rounded-xl">
                                    <p class="text-2xl font-bold text-red-600">ناموجود</p>
                                    <p class="text-gray-500 mt-2">به زودی موجود می‌شود</p>
                                </div>
                            @endif

                        </div>
                    </div>


                    <!-- نسخه موبایل (چسبیده پایین صفحه) -->
                    <div class="lg:hidden fixed bottom-0 left-0 right-0 bg-white/95 backdrop-blur-xl border-t border-gray-300 shadow-2xl p-4 z-50">
                        @if($product->stock > 0)


                            <form action="{{ route('cart.add', $product->id) }}" method="POST"
                                  class="flex items-center justify-between gap-4">

                                @csrf
                                <input type="hidden" name="color_id" id="color_id" value="{{ $product->colors->first()->id ?? '' }}">
                                <input type="hidden" name="size_id" id="size_id" value="{{ $product->sizes->first()->id ?? '' }}">

                                <!-- تعداد -->
                                <div class="flex items-center border border-gray-300 rounded-lg overflow-hidden">
                                    <button type="button"
                                            onclick="document.getElementById('quantity_mobile').stepDown(); updateMobilePrice();"
                                            class="w-10 h-10 flex items-center justify-center text-xl hover:bg-gray-100">−</button>

                                    <input id="quantity_mobile" name="quantity" type="number" value="1" min="1"
                                           max="{{ $product->stock }}"
                                           class="w-12 text-center border-x border-gray-300 bg-white">

                                    <button type="button"
                                            onclick="document.getElementById('quantity_mobile').stepUp(); updateMobilePrice();"
                                            class="w-10 h-10 flex items-center justify-center text-xl hover:bg-gray-100">+</button>
                                </div>


                                <!-- موبایل -->
                                <div>
                                    @if($product->discount_price && $product->discount_price < $product->price)
                                        <div class="flex items-center gap-2">
                                            <span class="mobile-price">{{ number_format($product->discount_price) }}</span>
                                            <span>تومان</span>
                                        </div>
                                        <div class="flex items-center gap-2">
                                            <del class="mobile-old-price">{{ number_format($product->price) }}</del>
                                            <span>تومان</span>
                                        </div>
                                    @else
                                        <div class="flex items-center gap-2">
                                            <span class="mobile-price">{{ number_format($product->price) }}</span>
                                            <span>تومان</span>
                                        </div>
                                    @endif
                                </div>


                                <!-- دکمه خرید -->
                                <button class="px-6 py-3 bg-red-600 text-white font-bold text-lg rounded-xl hover:bg-red-700 transition">
                                    خرید
                                </button>

                            </form>
                        @else
                            <p class="text-center text-red-600 font-bold">ناموجود</p>
                        @endif



                    </div>

                </div>
            </div>
        </div>
    </section>

    <div class="max-w-7xl mx-auto px-4 py-8">
        <!-- بخش نمایش نظرات -->
        <div class="bg-white rounded-2xl shadow-sm border border-gray-100 p-6 md:p-8 mb-8">
            <h2 class="text-2xl font-bold text-gray-900 mb-6 flex items-center gap-3">
                <svg class="w-8 h-8 text-amber-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                          d="M11.049 2.927c.3-.921 1.603-.921 1.902 0l1.519 4.674a1 1 0 00.95.69h4.915c.969 0 1.371 1.24.588 1.81l-3.976 2.888a1 1 0 00-.363 1.118l1.518 4.674c.3.922-.755 1.688-1.538 1.118l-3.976-2.888a1 1 0 00-1.176 0l-3.976 2.888c-.783.57-1.838-.197-1.538-1.118l1.518-4.674a1 1 0 00-.363-1.118l-3.976-2.888c-.784-.57-.38-1.81.588-1.81h4.914a1 1 0 00.951-.69l1.519-4.674z"/>
                </svg>
                نظرات کاربران
                <span class="text-lg font-normal text-gray-500">({{ $product->reviews()->where('approved', true)->count() }})</span>
            </h2>

            <!-- میانگین امتیاز -->
            @if($product->reviews()->where('approved', true)->exists())
                <div class="flex items-center gap-4 mb-8 p-5 bg-gray-50 rounded-xl">
                    <div class="text-5xl font-bold text-amber-600">
                        {{ number_format($product->reviews()->where('approved', true)->avg('rating'), 1) }}
                    </div>
                    <div>
                        <div class="flex gap-1">
                            @for($i = 1; $i <= 5; $i++)
                                <svg class="w-6 h-6 {{ $i <= $product->reviews()->where('approved', true)->avg('rating') ? 'text-amber-500' : 'text-gray-300' }}"
                                     fill="currentColor" viewBox="0 0 20 20">
                                    <path d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.286 3.953a1 1 0 00.95.69h4.163c.969 0 1.371 1.24.588 1.81l-3.37 2.448a1 1 0 00-.364 1.118l1.287 3.953c.3.921-.755 1.688-1.538 1.118l-3.37-2.448a1 1 0 00-1.176 0l-3.37 2.448c-.783.57-1.838-.197-1.538-1.118l1.287-3.953a1 1 0 00-.364-1.118L2.35 9.38c-.784-.57-.38-1.81.588-1.81h4.163a1 1 0 00.95-.69l1.286-3.953z"/>
                                </svg>
                            @endfor
                        </div>
                        <p class="text-sm text-gray-600 mt-1">بر اساس {{ $product->reviews()->where('approved', true)->count() }} نظر</p>
                    </div>
                </div>
            @endif

            <!-- لیست نظرات -->
            <div class="space-y-6">
                @forelse($product->reviews()->where('approved', true)->latest()->take(10)->get() as $review)
                    <div class="border-b border-gray-100 pb-6 last:border-0">
                        <div class="flex items-start gap-4">
                            <div class="w-12 h-12 rounded-full bg-gradient-to-br from-amber-400 to-orange-500 flex items-center justify-center text-white font-bold text-lg shadow-md">
                                {{ Str::substr($review->user?->name ?? 'ناشناس', 0, 1) }}
                            </div>
                            <div class="flex-1">
                                <div class="flex items-center justify-between mb-2">
                                    <h4 class="font-semibold text-gray-900">
                                        {{ $review->user?->name ?? 'کاربر مهمان' }}
                                    </h4>
                                    <span class="text-xs text-gray-500">
                                    {{ $review->created_at->diffForHumans() }}
                                </span>
                                </div>

                                <!-- ستاره‌ها -->
                                <div class="flex gap-1 mb-3">
                                    @for($i = 1; $i <= 5; $i++)
                                        <svg class="w-5 h-5 {{ $i <= $review->rating ? 'text-amber-500' : 'text-gray-300' }}"
                                             fill="currentColor" viewBox="0 0 20 20">
                                            <path d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.286 3.953a1 1 0 00.95.69h4.163c.969 0 1.371 1.24.588 1.81l-3.37 2.448a1 1 0 00-.364 1.118l1.287 3.953c.3.921-.755 1.688-1.538 1.118l-3.37-2.448a1 1 0 00-1.176 0l-3.37 2.448c-.783.57-1.838-.197-1.538-1.118l1.287-3.953a1 1 0 00-.364-1.118L2.35 9.38c-.784-.57-.38-1.81.588-1.81h4.163a1 1 0 00.95-.69l1.286-3.953z"/>
                                        </svg>
                                    @endfor
                                </div>

                                @if($review->comment)
                                    <p class="text-gray-700 leading-relaxed">{{ $review->comment }}</p>
                                @endif
                            </div>
                        </div>
                    </div>
                @empty
                    <p class="text-center text-gray-500 py-8">هنوز نظری برای این محصول ثبت نشده است.</p>
                @endforelse
            </div>
        </div>

        <!-- فرم ثبت نظر (فقط برای کاربران لاگین کرده) -->
        @auth
            @if(!$product->reviews()->where('user_id', Auth::id())->exists())
                <div class="bg-white rounded-2xl shadow-sm border border-gray-100 p-6 md:p-8">
                    <h3 class="text-xl font-bold text-gray-900 mb-6">نظر شما درباره این محصول چیست؟</h3>

                    <form action="{{ route('reviews.store', $product) }}" method="POST" class="space-y-6">
                        @csrf

                        <!-- امتیازدهی ستاره‌ای -->
                        <div class="text-center" x-data="{ rating: 0, hover: 0 }">

                            <!-- ستاره‌ها -->
                            <div class="flex justify-center gap-4">
                                @for($i = 5; $i >= 1; $i--)
                                    <button
                                        type="button"
                                        @click="rating = {{ $i }}"
                                        @mouseenter="hover = {{ $i }}"
                                        @mouseleave="hover = rating"
                                        class="focus:outline-none transform transition-all duration-300 hover:scale-125"
                                    >
                                        <svg
                                            class="w-14 h-14 drop-shadow-md"
                                            :class="(hover >= {{ $i }} || rating >= {{ $i }}) ? 'text-amber-500' : 'text-gray-300'"
                                            fill="currentColor"
                                            viewBox="0 0 20 20"
                                        >
                                            <path d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.286 3.953a1 1 0 00.95.69h4.163c.969 0 1.371 1.24.588 1.81l-3.37 2.448a1 1 0 00-.364 1.118l1.287 3.953c.3.921-.755 1.688-1.538 1.118l-3.37-2.448a1 1 0 00-1.176 0l-3.37 2.448c-.783.57-1.838-.197-1.538-1.118l1.287-3.953a1 1 0 00-.364-1.118L2.35 9.38c-.784-.57-.38-1.81.588-1.81h4.163a1 1 0 00.95-.69l1.286-3.953z"/>
                                        </svg>

                                        <!-- این input مخفی هست ولی مقدار رو می‌فرسته -->
                                        <input type="radio" name="rating" value="{{ $i }}" :checked="rating === {{ $i }}" class="hidden" required>
                                    </button>
                                @endfor
                            </div>

                            <!-- نمایش متن زنده -->
                            <div class="mt-6 text-2xl font-bold text-gray-800" x-show="rating > 0" x-transition>
                            <span class="text-amber-600"
                                  x-text="
                                      rating === 5 ? 'عالیه!' :
                                      rating === 4 ? 'خیلی خوبه' :
                                      rating === 3 ? 'خوبه' :
                                      rating === 2 ? 'معمولیه' :
                                      'ضعیفه'
                                  "></span>
                                <span class="mx-2" x-text="rating"></span>
                                <span class="text-gray-600">از ۵</span>
                            </div>
                        </div>
                        <!-- متن نظر -->
                        <div>
                            <label for="comment" class="block text-sm font-medium text-gray-700 mb-2">نظر شما (اختیاری)</label>
                            <textarea name="comment" id="comment" rows="4"
                                      class="w-full px-4 py-3 border border-gray-300 rounded-xl focus:outline-none focus:border-amber-500 focus:ring-4 focus:ring-amber-50 transition"
                                      placeholder="تجربه خود را با دیگران به اشتراک بگذارید..."></textarea>
                        </div>

                        <div class="text-center md:text-left">
                            <button type="submit"
                                    class="px-8 py-3 bg-gradient-to-r from-amber-500 to-orange-600 text-white font-medium rounded-xl hover:shadow-xl transform hover:scale-105 transition-all duration-300">
                                ارسال نظر
                            </button>
                        </div>
                    </form>
                </div>
            @else
                <div class="bg-green-50 border border-green-200 text-green-800 px-6 py-4 rounded-xl text-center font-medium">
                    نظر شما قبلاً ثبت شده است. ممنون از همراهی شما
                </div>
            @endif
        @else
            <div class="bg-gray-50 border border-gray-200 rounded-xl p-8 text-center">
                <p class="text-lg text-gray-700 mb-4">برای ثبت نظر باید وارد حساب کاربری خود شوید</p>
                <a href="{{ route('login.Show') }}"
                   class="inline-block px-8 py-3 bg-amber-500 text-white font-medium rounded-xl hover:bg-amber-600 transition">
                    ورود به حساب کاربری
                </a>
            </div>
        @endauth
    </div>

    <style>
        .scrollbar-hide::-webkit-scrollbar { display: none; }
        .scrollbar-hide { -ms-overflow-style: none; scrollbar-width: none; }
    </style>


@endsection

@section('scripts')
    <script>
        document.addEventListener('DOMContentLoaded', function () {
            // رنگ‌ها
            const colorRadios = document.querySelectorAll('input[name="color_id"]');
            const selectedColorText = document.getElementById('selectedColorText');
            const colorInput = document.getElementById('color_id');

            colorRadios.forEach(radio => {
                radio.addEventListener('change', function() {
                    const name = this.closest('label').querySelector('p').textContent.trim();
                    selectedColorText.textContent = name;
                    colorInput.value = this.value;
                });
            });

            // سایز‌ها
            const sizeRadios = document.querySelectorAll('input[name="size_id"]');
            const sizeInput = document.getElementById('size_id');
            sizeRadios.forEach(radio => {
                radio.addEventListener('change', function() {
                    sizeInput.value = this.value;
                });
            });

            // دسکتاپ تعداد
            const desktopInput = document.getElementById('quantity');
            if(desktopInput){
                desktopInput.addEventListener('input', updateDesktopPrice);
            }

            // موبایل تعداد
            const mobileInput = document.getElementById('quantity_mobile');
            if(mobileInput){
                mobileInput.addEventListener('input', updateMobilePrice);
            }

            // آپدیت اولیه
            updateDesktopPrice();
            updateMobilePrice();
        });

        // تغییر تصویر اصلی
        function setMainImage(src) {
            document.getElementById('mainImage').src = src;

            document.querySelectorAll('.gallery-thumb').forEach(el => {
                el.classList.remove('border-blue-500');
                el.classList.add('border-gray-300');
            });

            event.currentTarget.classList.remove('border-gray-300');
            event.currentTarget.classList.add('border-blue-500');
        }

        // قیمت واحد با تخفیف یا بدون تخفیف
        const unitPrice = {{ $product->discount_price && $product->discount_price < $product->price ? $product->discount_price : $product->price }};
        const unitOldPrice = {{ $product->price }};

        // ================== دسکتاپ ==================
        function increaseQty() {
            const q = document.getElementById('quantity');
            if(+q.value < +q.max) q.value++;
            updateDesktopPrice();
        }
        function decreaseQty() {
            const q = document.getElementById('quantity');
            if(+q.value > 1) q.value--;
            updateDesktopPrice();
        }
        function updateDesktopPrice() {
            const qtyInput = document.getElementById("quantity");
            if(!qtyInput) return;
            const qty = parseInt(qtyInput.value) || 1;

            const priceBox = document.querySelector('.desktop-price');
            const oldPriceBox = document.querySelector('.desktop-old-price');

            if(priceBox) priceBox.textContent = new Intl.NumberFormat("fa-IR").format(unitPrice * qty);
            if(oldPriceBox) oldPriceBox.textContent = new Intl.NumberFormat("fa-IR").format(unitOldPrice * qty);
        }

        // ================== موبایل ==================
        function increaseQtyMobile() {
            const q = document.getElementById('quantity_mobile');
            if(+q.value < +q.max) q.value++;
            updateMobilePrice();
        }
        function decreaseQtyMobile() {
            const q = document.getElementById('quantity_mobile');
            if(+q.value > 1) q.value--;
            updateMobilePrice();
        }
        function changeQtyMobile(delta) {
            const input = document.getElementById('quantity_mobile');
            let value = parseInt(input.value);
            const min = parseInt(input.min);
            const max = parseInt(input.max);

            value += delta;

            if(value < min) value = min;
            if(value > max) value = max;

            input.value = value;

            updateMobilePrice();
        }
        function updateMobilePrice() {
            const input = document.getElementById('quantity_mobile');
            if(!input) return;
            const qty = parseInt(input.value) || 1;

            const priceBox = document.querySelector('.mobile-price');
            const oldPriceBox = document.querySelector('.mobile-old-price');

            if(priceBox) priceBox.textContent = new Intl.NumberFormat("fa-IR").format(unitPrice * qty);
            if(oldPriceBox) oldPriceBox.textContent = new Intl.NumberFormat("fa-IR").format(unitOldPrice * qty);
        }




        document.querySelectorAll('.wishlist-checkbox').forEach(button => {
            button.addEventListener('click', function () {

                // اگر کاربر لاگین نیست
                @guest
                alert('برای اضافه کردن به علاقه‌مندی ابتدا وارد شوید');
                return;
                @endguest

                const productId = this.dataset.product;
                const isLiked = this.innerHTML === '❤️'; // وضعیت فعلی

                fetch(`/wishlist/toggle`, {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                        'X-CSRF-TOKEN': '{{ csrf_token() }}',
                        'Accept': 'application/json'
                    },
                    body: JSON.stringify({ product_id: productId })
                })
                    .then(res => res.json())
                    .then(data => {
                        if (data.status === 'added') {
                            this.innerHTML = '❤️';
                        } else if (data.status === 'removed') {
                            this.innerHTML = '🤍';
                        } else {
                            alert('خطا در بروزرسانی علاقه‌مندی!');
                            // برگردوندن وضعیت قبلی
                            this.innerHTML = isLiked ? '❤️' : '🤍';
                        }
                    })
                    .catch(err => {
                        console.error(err);
                        alert('خطا در ارتباط با سرور!');
                    });

            });
        });


    </script>





@endsection
