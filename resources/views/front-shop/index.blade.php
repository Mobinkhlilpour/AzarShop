
@extends('layouts.app')


@section('content')

    <section class="px-4 py-16">
        <div class="container mx-auto max-w-screen-xl relative pt-5 pl-5 lg:pt-10 lg:pl-10">
            <div class="bg-stone-900 absolute top-0 left-0 h-36 lg:h-[28.4rem] w-52 lg:w-96 rounded-b-3xl"></div>
            <div class="grid grid-cols-12 gap-8">

                <div class="col-span-12 lg:col-span-4 order-2 lg:order-1">
                    <div class="leading-8 mt-8">

                    <span class="font-YekanBakh-Bold bg-orange-200 rounded-full py-1 px-4">
                        فروشگاه لباس {{$setting->site_name }}
                    </span>

                        <h2 class="font-YekanBakh-ExtraBlack text-4xl my-6">
                            جدیدترین استایل‌ها برای
                            <span class="text-orange-400">بهترینِ تو</span>
                        </h2>

                        <p>
                            کلکسیونی از لباس‌های ترند، باکیفیت و اورجینال.
                            از تیشرت و شلوار تا سویشرت، کاپشن و کفش؛
                            همه‌چیز اینجاست تا استایل روزتو بسازی.
                        </p>

                        <div class="flex justify-end">
                            <a href="/about-us"
                               class="mt-4 py-1 px-7 rounded-full bg-orange-200 hover:duration-300 font-YekanBakh-SemiBold">
                                درباره فروشگاه...
                            </a>

                            <div class="absolute bottom-0 lg:bottom-2 right-0">
                                <!-- همان SVG قبلی -->
                                <svg xmlns="http://www.w3.org/2000/svg" width="74" height="68" viewBox="0 0 109 78" fill="none">
                                    <path d="M36.0266 66.768C40.3387 75.6038 51.9952 81.3138 60.8919 75.5938C67.5514 71.2493 70.4477 62.336 68.0942 54.8302C65.2375 46.0433 56.4003 40.4115 47.4782 39.5612C44.3548 39.2999 41.2098 39.53 38.1576 40.243L38.2775 39.8231C38.6511 38.4786 39.1418 36.8393 39.6446 35.5246C40.6743 32.6897 41.9597 29.9547 43.4849 27.3534C50.7521 14.6662 63.6009 5.64893 78.0733 3.41599C87.7236 1.80126 97.6351 3.0113 106.616 6.90071C106.898 7.02838 107.219 7.03886 107.508 6.92976C107.797 6.82066 108.031 6.60095 108.159 6.31899C108.286 6.03703 108.297 5.71589 108.188 5.42623C108.079 5.13658 107.859 4.90212 107.577 4.77445C102.919 2.66878 97.9808 1.24812 92.9165 0.556455C91.0181 0.30588 89.108 0.155134 87.1939 0.10487C76.3232 -0.231216 65.3439 2.82574 56.2945 8.90015C45.21 16.4576 37.1356 28.3169 34.1714 41.4154C30.8272 42.6224 27.6508 44.2519 24.719 46.2645C17.2668 51.3381 11.5767 58.3123 6.25754 65.3874L4.32513 55.5442C4.21348 54.9687 4.04118 54.5036 3.58733 54.1174C3.1603 53.7631 2.61237 53.589 2.0595 53.632C1.03476 53.7667 -0.0751006 54.7492 0.152237 55.9018L3.4667 72.7802C3.59858 73.4554 3.83724 73.9674 4.42905 74.3496C4.93432 74.6769 5.70826 74.866 6.28082 74.5693C8.28406 73.5306 10.3861 72.6951 12.5555 72.0754C13.0841 71.9248 13.616 71.7895 14.1505 71.6618C14.16 71.6602 14.1697 71.6594 14.1795 71.6593L14.1949 71.658L14.6197 71.5689C14.8744 71.5178 15.1293 71.4687 15.3866 71.4252C16.5252 71.2236 17.6736 71.0816 18.8271 70.9997C19.9208 70.9196 20.8808 69.8485 20.7345 68.7318C20.6774 68.1816 20.4094 67.6749 19.9868 67.3183C19.5643 66.9617 19.0202 66.783 18.4689 66.8197C16.059 66.9973 13.6732 67.418 11.3479 68.0755C17.3553 59.8941 24.1387 51.7672 33.1518 47.4745C32.4431 54.0238 32.9999 60.8392 36.0266 66.768ZM37.0777 45.8938C38.14 45.5436 39.2203 45.2505 40.3139 45.0158C44.7557 44.091 49.3392 44.3652 53.5171 46.1349C57.5542 47.7841 61.2045 50.8297 63.0637 54.7952C66.8271 62.3421 61.7607 73.8441 52.6583 73.6178C48.3381 73.5745 44.0947 71.0869 41.3971 67.7257C39.2731 65.0564 37.9645 61.7653 37.2881 58.4181C36.4777 54.3256 36.5125 50.0496 37.0777 45.8938Z" fill="#1E1E1E"/>
                                </svg>
                            </div>
                        </div>

                    </div>
                </div>

                <div class="col-span-12 lg:col-span-8 order-1 lg:order-2">
                    <div class="swiper mySwiper rounded-xl overflow-hidden shadow-lg">

                        <div class="swiper-wrapper">
                            <div class="swiper-slide">
                                <img class="object-cover w-full h-72 lg:h-[28rem]" src="images/AA.jpeg" alt="">
                            </div>

                            <div class="swiper-slide">
                                <img class="object-cover w-full h-72 lg:h-[28rem]" src="images/BB.jpeg" alt="">
                            </div>

                            <div class="swiper-slide">
                                <img class="object-cover w-full h-72 lg:h-[28rem]" src="images/CC.jpeg" alt="">
                            </div>
                        </div>


                    </div>
                </div>


            </div>
        </div>
    </section>

    <div class="my-13">
        <div class="flex items-center justify-center gap-12 md:gap-20">
            <div class="flex-1 h-px bg-gradient-to-r from-transparent via-amber-600/40 to-transparent"></div>
            <div class="w-2 h-2 rounded-full bg-amber-600 ring-4 ring-amber-100"></div>
            <div class="flex-1 h-px bg-gradient-to-l from-transparent via-amber-600/40 to-transparent"></div>
        </div>
    </div>


    <section class="py-16 px-4 sm:px-6 lg:px-8 max-w-7xl mx-auto">

        <div class="flex justify-center relative mb-16">
            <h2 class="relative font-YekanBakh-ExtraBlack text-3xl md:text-4xl text-gray-900 z-10">
                دسته بندی ها
            </h2>
            <div class="absolute -top-8 left-1/2 -translate-x-1/2">
                <span class="font-YekanBakh-ExtraBold text-6xl md:text-8xl text-gray-900/5 select-none">
                    CATEGORY
                </span>
            </div>
            <div class="absolute top-12 left-1/2 -translate-x-1/2 w-24 h-1.5 bg-gradient-to-r from-orange-400 to-pink-400 rounded-full shadow-md"></div>
        </div>

        <div class="relative">

            <div class="swiper category-Swiper">
                <div class="swiper-wrapper">

                    @foreach ($parentCategories as $category)

                        @php
                            $imgPath = $category->image && file_exists(public_path($category->image))
                                       ? asset($category->image)
                                       : asset('images/default.jpg');
                        @endphp
                        <div class="swiper-slide flex justify-center">
                            <a href="{{route('product.category' , $category->id)}}" class="block text-center">

                                <div class="relative inline-block p-2">

                                    <div class="w-32 h-32 md:w-36 md:h-36
                                        rounded-full overflow-hidden
                                        bg-white border-2 border-gray-200
                                        shadow-md transition-transform duration-300
                                        hover:scale-105">

                                        <img src="{{$imgPath}}"
                                             class="w-full h-full object-cover" />


                                    </div>

                                </div>

                                <h3 class="mt-4 text-lg font-semibold text-gray-800">
                                    {{$category->name}}
                                </h3>

                            </a>
                        </div>
                    @endforeach

                </div>
            </div>

            <!-- دکمه‌ها -->
            <div class="category-prev absolute top-1/2 -translate-y-1/2 left-2 md:left-4
                    z-50 w-10 h-10 md:w-12 md:h-12 bg-white shadow-xl rounded-full
                    flex items-center justify-center text-orange-600 cursor-pointer
                    hover:bg-orange-50 hover:scale-110 transition-all duration-300">
                <svg class="w-6 h-6 md:w-7 md:h-7 rotate-180" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="3" d="M9 5l7 7-7 7" />
                </svg>
            </div>

            <div class="category-next absolute top-1/2 -translate-y-1/2 right-2 md:right-4
                    z-50 w-10 h-10 md:w-12 md:h-12 bg-white shadow-xl rounded-full
                    flex items-center justify-center text-orange-600 cursor-pointer
                    hover:bg-orange-50 hover:scale-110 transition-all duration-300">
                <svg class="w-6 h-6 md:w-7 md:h-7" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="3" d="M9 5l7 7-7 7" />
                </svg>
            </div>

        </div>

    </section>

    <div class="my-13">
        <div class="flex items-center justify-center gap-12 md:gap-20">
            <div class="flex-1 h-px bg-gradient-to-r from-transparent via-amber-600/40 to-transparent"></div>
            <div class="w-2 h-2 rounded-full bg-amber-600 ring-4 ring-amber-100"></div>
            <div class="flex-1 h-px bg-gradient-to-l from-transparent via-amber-600/40 to-transparent"></div>
        </div>
    </div>


    <section class="py-16">

        <!-- عنوان وسط + دکمه مشاهده همه سمت چپ → کاملاً ریسپانسیو و بدون به‌هم‌ریختگی -->
        <div class="relative mb-12 lg:mb-16">

            <!-- عنوان کاملاً وسط -->
            <div class="flex justify-center">
                <div class="relative text-center px-4"> <!-- px-4 برای موبایل فاصله امن می‌ده -->
                    <h2 class="relative font-YekanBakh-ExtraBlack text-2xl md:text-3xl text-gray-900 z-10 inline-block">
                        محصولات جدید
                    </h2>
                    <div class="absolute -top-7 left-1/2 -translate-x-1/2 whitespace-nowrap">
                <span class="font-YekanBakh-ExtraBold text-5xl md:text-7xl text-gray-900/5 select-none">
                    NEW ARRIVALS
                </span>
                    </div>
                    <div class="absolute -bottom-2 left-1/2 -translate-x-1/2 w-20 h-1 bg-gradient-to-r from-orange-400 to-pink-400 rounded-full"></div>
                </div>
            </div>

            <!-- دکمه مشاهده همه - فقط وقتی جا باشه سمت چپ، وگرنه می‌ره زیر عنوان -->
            <div class="absolute top-1/2 -translate-y-1/2 left-4 md:left-6 lg:left-8 hidden sm:block">
                <a href="{{ route('products.showAll') }}"
                   class="flex items-center gap-2 text-orange-600 hover:text-orange-700
                  font-YekanBakh-Bold text-sm md:text-base
                  transition-all duration-300 group whitespace-nowrap">
                    مشاهده همه
                    <svg class="w-5 h-5 transition-transform duration-300 group-hover:-translate-x-1"
                         fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5"
                              d="M15 19l-7-7 7-7" />
                    </svg>
                </a>
            </div>

            <!-- نسخه موبایل: دکمه زیر عنوان (وقتی صفحه خیلی کوچیک باشه) -->
            <div class="flex justify-center sm:hidden mt-4">
                <a href="{{ route('products.showAll') }}"
                   class="flex items-center gap-2 text-orange-600 hover:text-orange-700
                  font-YekanBakh-Bold text-sm
                  transition-all duration-300 group">
                    مشاهده همه
                    <svg class="w-5 h-5 transition-transform duration-300 group-hover:-translate-x-1"
                         fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5"
                              d="M15 19l-7-7 7-7" />
                    </svg>
                </a>
            </div>

        </div>

            <!-- اسلایدر -->
            <div class="relative group">
                <div class="swiper productsSwiper">
                    <div class="swiper-wrapper">
                        @foreach ($featuredProducts as $product)
                            @php
                                $img = $product->images->where('position', 0)->first();
                                $imgSrc = $img ? asset($img->image) : asset('images/default.jpg');
                                $hasDiscount = $product->discount_price && $product->discount_price < $product->price;
                                $discountPercent = $hasDiscount ? round((($product->price - $product->discount_price) / $product->price) * 100) : 0;
                            @endphp

                            <a href="{{route('product.show', $product->slug ?? $product->id) }}" class="swiper-slide">
                                <div class="bg-white overflow-hidden shadow hover:shadow-lg transition-all duration-300 border border-gray-100 rounded-lg group/card">
                                    <div class="h-48 flex items-center justify-center p-4 bg-white relative">
                                        <img src="{{$imgSrc}}"
                                             class="max-h-full max-w-full object-contain transition-transform duration-300 group-hover/card:scale-105"
                                             alt="{{ $product->title }}">

                                        <!-- تخفیف - اصلاح شده! -->
                                        @if($hasDiscount)
                                            <div class="absolute top-2 left-0 w-24 h-9 bg-red-600 text-white text-xs font-bold flex items-center justify-center shadow-lg -rotate-12 z-20 pointer-events-none">
                                                <span class="drop-shadow-md">{{ $discountPercent }}% تخفیف</span>
                                            </div>
                                        @endif
                                    </div>

                                    <div class="p-4 text-center">
                                        <h4 class="text-gray-700 text-sm line-clamp-2 leading-5 h-10">
                                            {{ $product->title }}
                                        </h4>
                                        <div class="mt-3">
                                            @if($hasDiscount)
                                                <div class="text-xs text-gray-400 line-through">{{ number_format($product->price) }}</div>
                                                <div class="text-red-600 font-bold text-lg">
                                                    {{ number_format($product->discount_price) }} تومان
                                                </div>
                                            @else
                                                <div class="h-4"></div>
                                                <div class="text-gray-900 font-bold text-lg">
                                                    {{ number_format($product->price) }} تومان
                                                </div>
                                            @endif
                                        </div>
                                    </div>
                                </div>
                            </a>
                        @endforeach
                    </div>
                </div>

                <!-- دکمه‌های ناوبری - 100% کار می‌کنن -->
                <div class="products-prev absolute top-1/2 -translate-y-1/2 left-4 z-50 w-12 h-12 bg-white shadow-2xl rounded-full flex items-center justify-center text-orange-600 cursor-pointer opacity-0 group-hover:opacity-100 transition-all duration-300 hover:bg-orange-50 hover:scale-110">
                    <svg class="w-7 h-7 rotate-180" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="3" d="M9 5l7 7-7 7" />
                    </svg>
                </div>

                <div class="products-next absolute top-1/2 -translate-y-1/2 right-4 z-50 w-12 h-12 bg-white shadow-2xl rounded-full flex items-center justify-center text-orange-600 cursor-pointer opacity-0 group-hover:opacity-100 transition-all duration-300 hover:bg-orange-50 hover:scale-110">
                    <svg class="w-7 h-7" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="3" d="M9 5l7 7-7 7" />
                    </svg>
                </div>
            </div>



    </section>


    <div class="my-13">
        <div class="flex items-center justify-center gap-12 md:gap-20">
            <div class="flex-1 h-px bg-gradient-to-r from-transparent via-amber-600/40 to-transparent"></div>
            <div class="w-2 h-2 rounded-full bg-amber-600 ring-4 ring-amber-100"></div>
            <div class="flex-1 h-px bg-gradient-to-l from-transparent via-amber-600/40 to-transparent"></div>
        </div>
    </div>

    <section class="py-16 ">
        <div class="max-w-screen-xl mx-auto px-4 text-white bg-gradient-to-b from-red-600 to-red-700 py-12 rounded-2xl ">

            <!-- بخش ویژه - کاملاً مشابه محصولات جدید + ریسپانسیو و بدون به‌هم‌ریختگی -->
            <div class="relative mb-12 lg:mb-16">

                <!-- عنوان وسط صفحه -->
                <div class="flex justify-center">
                    <div class="relative text-center px-4">
                        <h2 class="relative font-YekanBakh-ExtraBlack text-3xl md:text-4xl text-white z-10 inline-block">
                            بخش ویژه
                        </h2>

                        <!-- متن کم‌رنگ پشت عنوان -->
                        <div class="absolute -top-8 left-1/2 -translate-x-1/2 whitespace-nowrap">
                <span class="font-YekanBakh-ExtraBold text-6xl md:text-8xl text-white/20 select-none">
                    SPECIAL
                </span>
                        </div>

                        <!-- خط گرادیانتی زیر عنوان -->
                        <div class="absolute -bottom-3 left-1/2 -translate-x-1/2 w-32 h-1.5
            bg-gradient-to-r from-orange-400 to-pink-400
            rounded-full shadow-lg"></div>
                    </div>
                </div>

                <!-- دکمه مشاهده همه - دسکتاپ و تبلت: سمت چپ | موبایل: زیر عنوان -->
                <div class="absolute top-1/2 -translate-y-1/2 left-4 md:left-6 lg:left-8 hidden sm:block">
                    <a href="{{ route('products.showAll') }}"
                       class="flex items-center gap-2 text-white hover:text-white/80
          font-YekanBakh-Bold text-sm md:text-base
          transition-all duration-300 group whitespace-nowrap">
                        مشاهده همه
                        <svg class="w-5 h-5 transition-transform duration-300 group-hover:-translate-x-1"
                             fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5"
                                  d="M15 19l-7-7 7-7" />
                        </svg>
                    </a>
                </div>

                <!-- نسخه موبایل: دکمه زیر عنوان -->
                <div class="flex justify-center sm:hidden mt-4">
                    <a href="{{ route('products.showAll') }}"
                       class="flex items-center gap-2 text-white hover:text-white/80
          font-YekanBakh-Bold text-sm
          transition-all duration-300 group">
                        مشاهده همه
                        <svg class="w-5 h-5 transition-transform duration-300 group-hover:-translate-x-1"
                             fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5"
                                  d="M15 19l-7-7 7-7" />
                        </svg>
                    </a>
                </div>

            </div>


            <!-- اسلایدر ویژه -->
            <div class="relative group">
                <div class="swiper productsSwiper-2">
                    <div class="swiper-wrapper">
                        @foreach ($discountedProducts as $product)
                            @php
                                $img = $product->images->where('position', 0)->first();
                                $imgSrc = $img ? asset($img->image) : asset('images/default.jpg');
                                $hasDiscount = $product->discount_price && $product->discount_price < $product->price;
                                $discountPercent = $hasDiscount ? round((($product->price - $product->discount_price) / $product->price) * 100) : 0;
                            @endphp

                            <a href="{{route('product.show', $product->slug ?? $product->id) }}" class="swiper-slide">
                                <div class="bg-white overflow-hidden shadow hover:shadow-lg transition-all duration-300 border border-gray-100 rounded-lg group/card">
                                    <div class="h-48 flex items-center justify-center p-4 bg-white relative">
                                        <img src="{{$imgSrc}}"
                                             class="max-h-full max-w-full object-contain transition-transform duration-300 group-hover/card:scale-105"
                                             alt="{{ $product->title }}">

                                        <!-- تخفیف - اصلاح شده! -->
                                        @if($hasDiscount)
                                            <div class="absolute top-2 left-0 w-24 h-9 bg-red-600 text-white text-xs font-bold flex items-center justify-center shadow-lg -rotate-12 z-20 pointer-events-none">
                                                <span class="drop-shadow-md">{{ $discountPercent }}% تخفیف</span>
                                            </div>
                                        @endif
                                    </div>

                                    <div class="p-4 text-center">
                                        <h4 class="text-gray-700 text-sm line-clamp-2 leading-5 h-10">
                                            {{ $product->title }}
                                        </h4>
                                        <div class="mt-3">
                                            @if($hasDiscount)
                                                <div class="text-xs text-gray-400 line-through">{{ number_format($product->price) }}</div>
                                                <div class="text-red-600 font-bold text-lg">
                                                    {{ number_format($product->discount_price) }} تومان
                                                </div>
                                            @else
                                                <div class="h-4"></div>
                                                <div class="text-gray-900 font-bold text-lg">
                                                    {{ number_format($product->price) }} تومان
                                                </div>
                                            @endif
                                        </div>
                                    </div>
                                </div>
                            </a>
                        @endforeach
                    </div>
                </div>

                <!-- دکمه‌های ناوبری - 100% کار می‌کنن -->
                <div class="products-special-prev absolute top-1/2 -translate-y-1/2 left-4 z-50 w-12 h-12 bg-white shadow-2xl rounded-full flex items-center justify-center text-orange-600 cursor-pointer opacity-0 group-hover:opacity-100 transition-all duration-300 hover:bg-orange-50 hover:scale-110">
                    <svg class="w-7 h-7 rotate-180" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="3" d="M9 5l7 7-7 7" />
                    </svg>
                </div>

                <div class="products-special-next absolute top-1/2 -translate-y-1/2 right-4 z-50 w-12 h-12 bg-white shadow-2xl rounded-full flex items-center justify-center text-orange-600 cursor-pointer opacity-0 group-hover:opacity-100 transition-all duration-300 hover:bg-orange-50 hover:scale-110">
                    <svg class="w-7 h-7" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="3" d="M9 5l7 7-7 7" />
                    </svg>
                </div>
            </div>
        </div>
    </section>


    <div class="my-13">
        <div class="flex items-center justify-center gap-12 md:gap-20">
            <div class="flex-1 h-px bg-gradient-to-r from-transparent via-amber-600/40 to-transparent"></div>
            <div class="w-2 h-2 rounded-full bg-amber-600 ring-4 ring-amber-100"></div>
            <div class="flex-1 h-px bg-gradient-to-l from-transparent via-amber-600/40 to-transparent"></div>
        </div>
    </div>


    <section class="py-16 ">
        <div class="container mx-auto max-w-screen-xl px-6">

            <!-- عنوان شیک و حرفه‌ای -->
            <div class="text-center relative mb-16">
                <h2 class="font-YekanBakh-ExtraBlack text-3xl md:text-4xl text-gray-900">
                    نظرات مشتریان ما
                </h2>
                <div class="mt-4 flex justify-center items-center gap-4">
                    <div class="w-16 h-0.5 bg-gray-300"></div>
                    <div class="w-3 h-3 rounded-full bg-black"></div>
                    <div class="w-16 h-0.5 bg-gray-300"></div>
                </div>
            </div>

            <div class="grid grid-cols-1 lg:grid-cols-3 gap-8">

                <!-- کارت نظر ۱ -->
                <div class="bg-white rounded-2xl p-8 shadow-sm hover:shadow-xl transition-shadow duration-300 border border-gray-100">
                    <div class="flex items-start gap-4 mb-6">
                        <img src="https://randomuser.me/api/portraits/women/44.jpg"
                             alt="سارا احمدی" class="w-16 h-16 rounded-full object-cover border-2 border-gray-100">
                        <div>
                            <h3 class="font-YekanBakh-Bold text-lg text-gray-900">سارا احمدی</h3>
                            <p class="text-sm text-gray-500">خرید مانتو و شال</p>
                            <div class="flex text-yellow-400 mt-1">
                                ★★★★★
                            </div>
                        </div>
                    </div>
                    <p class="text-gray-700 leading-relaxed">
                        کیفیت لباس‌ها فوق‌العاده بود! دقیقاً همون چیزی که تو عکس بود به دستم رسید. بسته‌بندی هم خیلی شیک و مرتب بود. حتماً دوباره خرید می‌کنم
                    </p>
                </div>

                <!-- کارت نظر ۲ -->
                <div class="bg-white rounded-2xl p-8 shadow-sm hover:shadow-xl transition-shadow duration-300 border border-gray-100">
                    <div class="flex items-start gap-4 mb-6">
                        <img src="https://randomuser.me/api/portraits/men/32.jpg"
                             alt="امیرحسین رضایی" class="w-16 h-16 rounded-full object-cover border-2 border-gray-100">
                        <div>
                            <h3 class="font-YekanBakh-Bold text-lg text-gray-900">امیرحسین رضایی</h3>
                            <p class="text-sm text-gray-500">خرید شلوار جین و پیراهن</p>
                            <div class="flex text-yellow-400 mt-1">
                                ★★★★★
                            </div>
                        </div>
                    </div>
                    <p class="text-gray-700 leading-relaxed">
                        سایزبندی کاملاً دقیق بود و جنس پارچه خیلی خوب. ارسال هم فقط دو روز طول کشید. از پشتیبانی هم تشکر می‌کنم که راهنمایی کردن.
                    </p>
                </div>

                <!-- کارت نظر ۳ -->
                <div class="bg-white rounded-2xl p-8 shadow-sm hover:shadow-xl transition-shadow duration-300 border border-gray-100">
                    <div class="flex items-start gap-4 mb-6">
                        <img src="https://randomuser.me/api/portraits/women/68.jpg"
                             alt="نازنین محمدی" class="w-16 h-16 rounded-full object-cover border-2 border-gray-100">
                        <div>
                            <h3 class="font-YekanBakh-Bold text-lg text-gray-900">نازنین محمدی</h3>
                            <p class="text-sm text-gray-500">خرید ست مجلسی</p>
                            <div class="flex text-yellow-400 mt-1">
                                ★★★★★
                            </div>
                        </div>
                    </div>
                    <p class="text-gray-700 leading-relaxed">
                        واقعاً عاشق استایل‌هاتون شدم! مدل‌ها خیلی به‌روز و شیک هستن. مرسی که امکان مرجوعی راحت دارین، خیالم راحته.
                    </p>
                </div>

            </div>

            <!-- دکمه بیشتر (اختیاری) -->
            <div class="text-center mt-12">
                <a href="#" class="inline-flex items-center gap-2 text-gray-700 hover:text-black font-medium transition">
                    مشاهده همه نظرات
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/>
                    </svg>
                </a>
            </div>
        </div>
    </section>



    {{--    <div class="my-13">--}}
    {{--        <div class="flex items-center justify-center gap-12 md:gap-20">--}}
    {{--            <div class="flex-1 h-px bg-gradient-to-r from-transparent via-amber-600/40 to-transparent"></div>--}}
    {{--            <div class="w-2 h-2 rounded-full bg-amber-600 ring-4 ring-amber-100"></div>--}}
    {{--            <div class="flex-1 h-px bg-gradient-to-l from-transparent via-amber-600/40 to-transparent"></div>--}}
    {{--        </div>--}}
    {{--    </div>--}}

    {{--    <section class="px-4 sm:px-0 py-16 bg-gray-50">--}}
    {{--        <div class="relative pt-20">--}}
    {{--            <!-- Background decoration -->--}}
    {{--            <div aria-hidden="true" class="hidden sm:block">--}}
    {{--                <div class="absolute inset-y-0 left-0 w-1/2 bg-white rounded-r-3xl shadow-lg"></div>--}}
    {{--                <svg class="absolute top-8 left-1/2 -ml-8" width="404" height="392" fill="none" viewBox="0 0 404 392">--}}
    {{--                    <defs>--}}
    {{--                        <pattern id="dots-pattern" x="0" y="0" width="20" height="20" patternUnits="userSpaceOnUse">--}}
    {{--                            <rect x="0" y="0" width="4" height="4" class="text-gray-200" fill="currentColor"></rect>--}}
    {{--                        </pattern>--}}
    {{--                    </defs>--}}
    {{--                    <rect width="404" height="392" fill="url(#dots-pattern)"></rect>--}}
    {{--                </svg>--}}
    {{--            </div>--}}

    {{--            <!-- Content -->--}}
    {{--            <div class="mx-auto px-4 lg:px-0 max-w-md sm:max-w-3xl lg:max-w-7xl">--}}
    {{--                <div class="relative rounded-3xl px-6 py-12 bg-white overflow-hidden shadow-2xl sm:px-12 sm:py-16">--}}

    {{--                    <!-- Overlay SVG decorative shapes -->--}}
    {{--                    <div aria-hidden="true" class="absolute inset-0 -mt-72 sm:-mt-32 md:mt-0">--}}
    {{--                        <svg class="absolute inset-0 h-full w-full" preserveAspectRatio="xMidYMid slice"--}}
    {{--                             xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 1463 360">--}}
    {{--                            <path class="text-gray-200 text-opacity-30" fill="currentColor" d="M-82.673 72l1761.849 472.086-134.327 501.315-1761.85-472.086z"></path>--}}
    {{--                            <path class="text-gray-300 text-opacity-30" fill="currentColor" d="M-217.088 544.086L1544.761 72l134.327 501.316-1761.849 472.086z"></path>--}}
    {{--                        </svg>--}}
    {{--                    </div>--}}

    {{--                    <!-- Text and button -->--}}
    {{--                    <div class="relative flex flex-col items-center text-center">--}}
    {{--                        <h2 class="font-YekanBakh-ExtraBlack text-4xl sm:text-5xl text-gray-900 leading-tight">--}}
    {{--                            با مشـــاوران مــا درباره لباس و استایل خود در ارتبـــاط باشیــــد...--}}
    {{--                        </h2>--}}
    {{--                        <p class="mt-6 mx-auto max-w-2xl text-lg sm:text-xl text-gray-700 leading-relaxed">--}}
    {{--                            اگر درباره سبک، سایز یا نحوه خرید لباس سوالی دارید، کارشناسان ما آماده پاسخگویی به شما هستند.--}}
    {{--                        </p>--}}
    {{--                        <div class="mt-12">--}}
    {{--                            <a href="{{ route('contact.show') }}"--}}
    {{--                               class="group inline-flex items-center gap-4 px-12 py-5--}}
    {{--                                  bg-gradient-to-r from-amber-600 via-amber-500 to-amber-600--}}
    {{--                                  text-white text-lg font-medium rounded-full--}}
    {{--                                  shadow-xl hover:shadow-2xl hover:scale-105--}}
    {{--                                  transition-all duration-500">--}}
    {{--                                ارتباط فوری با مشاوران--}}
    {{--                                <svg class="w-6 h-6 group-hover:translate-x-2 transition-transform" fill="none" stroke="currentColor" viewBox="0 0 24 24">--}}
    {{--                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/>--}}
    {{--                                </svg>--}}
    {{--                            </a>--}}
    {{--                        </div>--}}
    {{--                    </div>--}}
    {{--                </div>--}}
    {{--            </div>--}}
    {{--        </div>--}}
    {{--    </section>--}}


    <div class="my-13">
        <div class="flex items-center justify-center gap-12 md:gap-20">
            <div class="flex-1 h-px bg-gradient-to-r from-transparent via-amber-600/40 to-transparent"></div>
            <div class="w-2 h-2 rounded-full bg-amber-600 ring-4 ring-amber-100"></div>
            <div class="flex-1 h-px bg-gradient-to-l from-transparent via-amber-600/40 to-transparent"></div>
        </div>
    </div>


    <section class="px-4 py-16 ">
        <div class="container mx-auto max-w-screen-xl">
            <div class="flex justify-center relative mb-16">
                <h2 class="relative font-YekanBakh-ExtraBlack text-3xl md:text-4xl z-10">
                    وبـــــــــلاگ
                </h2>

                <div class="absolute -top-8 left-1/2 -translate-x-1/2 opacity-20">
                <span class="font-YekanBakh-ExtraBold text-6xl md:text-8xl select-none">
                    BLOG
                </span>
                </div>

                <div class="absolute top-12 left-1/2 -translate-x-1/2 w-32 h-1.5 bg-white rounded-full shadow-lg"></div>
            </div>


            <div class="py-20">
                <div class="grid sm:grid-cols-2 lg:grid-cols-4 gap-7 w-full max-w-7xl mx-auto px-6">

                    @foreach($posts as $post)
                        <article class="group  bg-gradient-to-b from-gray-200 to-white rounded-2xl overflow-hidden border border-gray-100
                            hover:border-indigo-200 hover:shadow-xl transition-all duration-400">

                            <!-- تصویر -->
                            <a href="{{ route('blog.show', $post->title) }}" class="block overflow-hidden">
                                <div class="relative h-56 bg-gray-100">
                                    <img src="{{ asset($post->image)}}"
                                         alt="{{ $post->title }}"
                                         class="w-full h-full object-cover transition-transform duration-500 group-hover:scale-105" />


                                </div>
                            </a>

                            <!-- محتوا -->
                            <div class="p-4">
                                <h3 class="text-lg font-extrabold text-gray-800 line-clamp-2 mb-3
                                group-hover:text-indigo-600 transition-colors duration-300">
                                    <a href="{{ route('blog.show', $post->title) }}">
                                        {{ $post->title }}
                                    </a>
                                </h3>

                                <p class="text-gray-500 text-sm clamp-2 my-4">
                                    {{ strip_tags($post->excerpt) }}
                                </p>


                                <!-- پایین کارت -->
                                <div class="flex items-center justify-between text-xs text-gray-500">

                                    <div class="flex items-center gap-3">
                                        <time>{{ jdate($post->created_at)->format('j F Y') }}</time>

                                        @if($post->read_time)
                                            <span class="flex items-center gap-1">
                                                <svg class="w-3.5 h-3.5" fill="currentColor" viewBox="0 0 20 20">
                                                    <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm1-12a1 1 0 10-2 0v4a1 1 0 00.293.707l2.828 2.829a1 1 0 101.414-1.414L11 9.586V6z" clip-rule="evenodd"/>
                                                </svg>
                                                {{ $post->read_time }} دقیقه
                                            </span>
                                        @endif
                                    </div>

                                    <!-- دکمه مطالعه بیشتر — خیلی شیک و آرام -->
                                    <a href="{{ route('blog.show', $post->title) }}"
                                       class="flex items-center gap-1.5 text-indigo-600 font-medium hover:gap-2.5 transition-all duration-300">
                                        مطالعه بیشتر
                                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M9 5l7 7-7 7"/>
                                        </svg>
                                    </a>
                                </div>
                            </div>
                        </article>
                    @endforeach
                </div>
            </div>
        </div>
    </section>


    <div class="my-13">
            <div class="flex items-center justify-center gap-12 md:gap-20">
                <div class="flex-1 h-px bg-gradient-to-r from-transparent via-amber-600/40 to-transparent"></div>
                <div class="w-2 h-2 rounded-full bg-amber-600 ring-4 ring-amber-100"></div>
                <div class="flex-1 h-px bg-gradient-to-l from-transparent via-amber-600/40 to-transparent"></div>
            </div>
        </div>


    <section class="px-4 py-16 ">
            <div class="container mx-auto max-w-screen-xl">
                <div class="grid grid-cols-12 gap-4">
                    <div class="col-span-12 lg:col-span-5">
                        <div class="flex flex-col md:flex-row items-center gap-x-16">
                            <div class="leading-8">
                                <h2 class="font-YekanBakh-ExtraBlack text-3xl my-4">تجربـــه هـــای همکــاری</h2>
                                <p class="font-YekanBakh-Bold text-2xl my-4">افتخــــار همکـــــاری داشتـــــه ایـــــم</p>
                            </div>
                            <div class="rotate-0 md:rotate-45 ">
                                <svg xmlns="http://www.w3.org/2000/svg" width="74" height="68" viewBox="0 0 109 78" fill="none">
                                    <path d="M36.0266 66.768C40.3387 75.6038 51.9952 81.3138 60.8919 75.5938C67.5514 71.2493 70.4477 62.336 68.0942 54.8302C65.2375 46.0433 56.4003 40.4115 47.4782 39.5612C44.3548 39.2999 41.2098 39.53 38.1576 40.243L38.2775 39.8231C38.6511 38.4786 39.1418 36.8393 39.6446 35.5246C40.6743 32.6897 41.9597 29.9547 43.4849 27.3534C50.7521 14.6662 63.6009 5.64893 78.0733 3.41599C87.7236 1.80126 97.6351 3.0113 106.616 6.90071C106.898 7.02838 107.219 7.03886 107.508 6.92976C107.797 6.82066 108.031 6.60095 108.159 6.31899C108.286 6.03703 108.297 5.71589 108.188 5.42623C108.079 5.13658 107.859 4.90212 107.577 4.77445C102.919 2.66878 97.9808 1.24812 92.9165 0.556455C91.0181 0.30588 89.108 0.155134 87.1939 0.10487C76.3232 -0.231216 65.3439 2.82574 56.2945 8.90015C45.21 16.4576 37.1356 28.3169 34.1714 41.4154C30.8272 42.6224 27.6508 44.2519 24.719 46.2645C17.2668 51.3381 11.5767 58.3123 6.25754 65.3874L4.32513 55.5442C4.21348 54.9687 4.04118 54.5036 3.58733 54.1174C3.1603 53.7631 2.61237 53.589 2.0595 53.632C1.03476 53.7667 -0.0751006 54.7492 0.152237 55.9018L3.4667 72.7802C3.59858 73.4554 3.83724 73.9674 4.42905 74.3496C4.93432 74.6769 5.70826 74.866 6.28082 74.5693C8.28406 73.5306 10.3861 72.6951 12.5555 72.0754C13.0841 71.9248 13.616 71.7895 14.1505 71.6618C14.16 71.6602 14.1697 71.6594 14.1795 71.6593L14.1949 71.658L14.6197 71.5689C14.8744 71.5178 15.1293 71.4687 15.3866 71.4252C16.5252 71.2236 17.6736 71.0816 18.8271 70.9997C19.9208 70.9196 20.8808 69.8485 20.7345 68.7318C20.6774 68.1816 20.4094 67.6749 19.9868 67.3183C19.5643 66.9617 19.0202 66.783 18.4689 66.8197C16.059 66.9973 13.6732 67.418 11.3479 68.0755C17.3553 59.8941 24.1387 51.7672 33.1518 47.4745C32.4431 54.0238 32.9999 60.8392 36.0266 66.768ZM37.0777 45.8938C38.14 45.5436 39.2203 45.2505 40.3139 45.0158C44.7557 44.091 49.3392 44.3652 53.5171 46.1349C57.5542 47.7841 61.2045 50.8297 63.0637 54.7952C66.8271 62.3421 61.7607 73.8441 52.6583 73.6178C48.3381 73.5745 44.0947 71.0869 41.3971 67.7257C39.2731 65.0564 37.9645 61.7653 37.2881 58.4181C36.4777 54.3256 36.5125 50.0496 37.0777 45.8938Z" fill="#1E1E1E"/>
                                </svg>
                            </div>
                        </div>
                    </div>
                    <div class="col-span-12 lg:col-span-7">

                    </div>
                </div>
            </div>
        </section>


@endsection




