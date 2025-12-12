{{-- resources/views/about.blade.php --}}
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
                    درباره ما
                </span>
            </li>

        </ol>
    </nav>
    <div class="bg-white">
        <div class="max-w-7xl mx-auto px-4">

            <!-- عنوان بزرگ و قدرتمند -->
            <div class="text-center ">
                <h1 class="font-YekanBakh-ExtraBlack text-4xl md:text-6xl tracking-tight text-black">
                    {{ $setting->site_name}}
                </h1>
                <p class="text-xl md:text-2xl text-gray-600 mt-6 tracking-widest uppercase">
                    Fashion Without Limits
                </p>
                <div class="mt-10 h-px bg-black w-32 mx-auto"></div>
            </div>

            <!-- هدر تصویر تمام‌عرض با ارتفاع کاملاً ثابت -->
            <div class="relative -mx-6 mb-20 overflow-hidden">
                <img src="{{ asset('images/AA.jpeg') }}"
                     alt="درباره ما"
                     class="w-full h-96 md:h-96 lg:h-96 object-cover object-center"
                     style="height: 420px !important;">

                <!-- لایه تیره -->
                <div class="absolute inset-0 bg-black/50"></div>

                <!-- متن روی عکس -->
                <div class="absolute inset-0 flex flex-col justify-end items-center pb-16 px-6 text-center text-white">
                    <h2 class="font-YekanBakh-ExtraBold text-4xl md:text-6xl mb-4 leading-tight">
                        استایل برای همه
                    </h2>
                    <p class="text-lg md:text-2xl opacity-95 max-w-3xl mx-auto leading-relaxed">
                        از سال ۱۳۹۸ تا امروز، همراه زن و مرد ایرانی در هر لحظه از زندگی
                    </p>
                </div>
            </div>

            <!-- متن + تصویر کنار هم -->
            <div class="grid lg:grid-cols-2 gap-16 items-center py-20">
                <div class="space-y-8">
                    <h3 class="font-YekanBakh-ExtraBold text-4xl text-black leading-tight">
                        ما فقط لباس نمی‌فروشیم<br>
                        <span class="text-gray-700">سبک زندگی می‌فروشیم</span>
                    </h3>
                    <div class="space-y-6 text-gray-700 text-lg leading-9">
                        <p>
                            از روز اول هدفمون ساده بود: لباس‌های باکیفیت، شیک و به‌روز با قیمت واقعی برای همه — چه زن، چه مرد، چه جوان، چه میانسال.
                        </p>
                        <p>
                            امروز با بیش از ۳۵۰۰ مدل فعال در بخش زنانه و مردانه، یکی از کامل‌ترین فروشگاه‌های آنلاین پوشاک ایران هستیم.
                        </p>
                        <p>
                            هر فصل، بهترین پارچه‌ها رو از ترکیه، چین و کره وارد می‌کنیم، با طراحان ایرانی همکاری می‌کنیم و محصولاتی تولید می‌کنیم که هم در ایران و هم در دنیا بشه باهاشون افتخار کرد.
                        </p>
                    </div>
                </div>

                <div>
                    <img src="{{ asset('images/AA.png') }}"
                         alt="استایل مردانه و زنانه"
                         class="rounded-xl shadow-2xl w-full object-cover hover:scale-[1.02] transition-transform duration-700">
                </div>
            </div>

            <!-- آمار قدرتمند -->
            <div class="grid grid-cols-2 md:grid-cols-4 gap-12 py-20 text-center">
                <div>
                    <div class="text-5xl font-YekanBakh-ExtraBold text-black">+180,000</div>
                    <p class="text-gray-600 mt-3">مشتری فعال</p>
                </div>
                <div>
                    <div class="text-5xl font-YekanBakh-ExtraBold text-black">3500+</div>
                    <p class="text-gray-600 mt-3">مدل زنانه و مردانه</p>
                </div>
                <div>
                    <div class="text-5xl font-YekanBakh-ExtraBold text-black">۴۸ ساعت</div>
                    <p class="text-gray-600 mt-3">ارسال به سراسر ایران</p>
                </div>
                <div>
                    <div class="text-5xl font-YekanBakh-ExtraBold text-black">۷ روز</div>
                    <p class="text-gray-600 mt-3">مرجوعی رایگان</p>
                </div>
            </div>

            <!-- شبکه‌های اجتماعی با SVG خالص — فوق‌العاده شیک و حرفه‌ای -->
            <div class="bg-neutral-900 text-white py-24 rounded-3xl -mx-6 md:mx-0 overflow-hidden">
                <div class="max-w-6xl mx-auto px-8 text-center">
                    <h3 class="font-YekanBakh-ExtraBold text-4xl md:text-5xl mb-16">ما رو دنبال کنید</h3>

                    <div class="grid grid-cols-1 md:grid-cols-3 gap-12">

                        <!-- اینستاگرام -->
                        <a href="https://instagram.com/{{ ltrim($setting->instagram ?? '', '@') }}" target="_blank"
                           class="group flex flex-col items-center transition-all duration-500 hover:-translate-y-3">
                            <div class="w-28 h-28 rounded-full bg-white/10 backdrop-blur-md flex items-center justify-center mb-6 group-hover:bg-white/20 group-hover:scale-110 transition-all shadow-2xl">
                                <svg class="w-14 h-14 text-white" viewBox="0 0 24 24" fill="currentColor">
                                    <path d="M12 2.163c3.204 0 3.584.012 4.85.07 3.252.148 4.771 1.691 4.919 4.919.058 1.265.069 1.645.069 4.849 0 3.205-.012 3.584-.069 4.849-.149 3.225-1.664 4.771-4.919 4.919-1.266.058-1.644.07-4.85.07-3.204 0-3.584-.012-4.849-.07-3.26-.149-4.771-1.699-4.919-4.92-.058-1.265-.07-1.644-.07-4.849 0-3.204.013-3.583.07-4.849.149-3.227 1.664-4.771 4.919-4.919 1.266-.057 1.645-.069 4.849-.069zm0-2.163c-3.259 0-3.667.014-4.947.072-4.358.2-6.78 2.618-6.98 6.98-.059 1.281-.073 1.689-.073 4.948 0 3.259.014 3.668.072 4.948.2 4.358 2.618 6.78 6.98 6.98 1.281.058 1.689.072 4.948.072 3.259 0 3.668-.014 4.948-.072 4.354-.2 6.782-2.618 6.979-6.98.059-1.28.073-1.689.073-4.948 0-3.259-.014-3.667-.072-4.947-.196-4.354-2.617-6.78-6.979-6.98-1.281-.059-1.69-.073-4.949-.073zm0 5.838c-3.403 0-6.162 2.759-6.162 6.162s2.759 6.163 6.162 6.163 6.162-2.759 6.162-6.163c0-3.403-2.759-6.162-6.162-6.162zm0 10.162c-2.209 0-4-1.79-4-4 0-2.209 1.791-4 4-4s4 1.791 4 4c0 2.21-1.791 4-4 4zm6.406-11.845c-.796 0-1.441.645-1.441 1.44s.645 1.44 1.441 1.44c.795 0 1.439-.645 1.439-1.44s-.644-1.44-1.439-1.44z"/>
                                </svg>
                            </div>
                            <p class="font-YekanBakh-Bold text-2xl">{{ $setting->instagram ?? '@yourbrand' }}</p>
                            <p class="text-sm text-gray-400 mt-2">استایل روزانه زنانه و مردانه</p>
                        </a>

                        <!-- تلگرام -->
                        <a href="https://t.me/{{ ltrim($setting->telegram ?? '', '@') }}" target="_blank"
                           class="group flex flex-col items-center transition-all duration-500 hover:-translate-y-3">
                            <div class="w-28 h-28 rounded-full bg-white/10 backdrop-blur-md flex items-center justify-center mb-6 group-hover:bg-white/20 group-hover:scale-110 transition-all shadow-2xl">
                                <svg class="w-14 h-14 text-white" viewBox="0 0 24 24" fill="currentColor">
                                    <path d="M11.944 0A12 12 0 0 0 0 12a12 12 0 0 0 12 12 12 12 0 0 0 12-12A12 12 0 0 0 12 0a12 12 0 0 0-.056 0zm4.962 7.224c.1-.002.321.023.465.14a.506.506 0 0 1 .171.325c.016.093.036.306.02.472-.18 1.898-.962 6.502-1.36 8.627-.168.9-.499 1.201-.82 1.23-.696.065-1.225-.46-1.9-.902-1.056-.693-1.653-1.124-2.678-1.8-1.185-.78-.417-1.21.258-1.91.475-.475 3.47-3.156 4.446-4.42.267-.346.052-.519-.236-.519-.375 0-1.906.96-3.368 1.857-.783.523-1.452.952-1.503 1.007-.051.054-.199.136-.298.174-.097.04-.225.054-.353.054-.15 0-.43-.09-.676-.305-.346-.305-.54-.688-.54-1.11 0-.416.18-.833.528-1.176 1.653-1.623 3.997-2.573 4.32-2.722.054-.025.154-.04.279-.04z"/>
                                </svg>
                            </div>
                            <p class="font-YekanBakh-Bold text-2xl">{{ $setting->telegram ?? '@yourbrand' }}</p>
                            <p class="text-sm text-gray-400 mt-2">اطلاع‌رسانی و پشتیبانی</p>
                        </a>

                        <!-- واتساپ -->
                        <a href="https://wa.me/{{ preg_replace('/\D/', '', $setting->whatsapp ?? $setting->phone ?? '') }}" target="_blank"
                           class="group flex flex-col items-center transition-all duration-500 hover:-translate-y-3">
                            <div class="w-28 h-28 rounded-full bg-white/10 backdrop-blur-md flex items-center justify-center mb-6 group-hover:bg-white/20 group-hover:scale-110 transition-all shadow-2xl">
                                <svg class="w-14 h-14 text-white" viewBox="0 0 24 24" fill="currentColor">
                                    <path d="M17.472 14.382c-.297-.149-1.758-.867-2.03-.967-.273-.099-.471-.148-.67.15-.197.297-.767.966-.94 1.164-.173.199-.347.223-.644.075-.297-.15-1.255-.463-2.39-1.475-.883-.788-1.48-1.761-1.653-2.059-.173-.297-.018-.458.13-.606.134-.133.298-.347.446-.52.149-.174.198-.298.297-.497.1-.198.05-.371-.025-.52-.075-.149-.669-1.612-.916-2.207-.242-.579-.487-.5-.669-.51-.173-.008-.371-.01-.57-.01-.198 0-.52.074-.792.372-.272.297-1.04 1.016-1.04 2.479 0 1.462 1.065 2.875 1.213 3.074.149.198 2.096 3.2 5.077 4.487.709.306 1.262.489 1.694.626.712.227 1.36.195 1.871.118.571-.085 1.758-.719 2.006-1.413.248-.694.248-1.289.173-1.413-.074-.124-.272-.198-.57-.347m-5.421 7.403h-.004a9.87 9.87 0 01-5.031-1.378l-.361-.214-3.741.982.998-3.648-.235-.374a9.86 9.86 0 01-1.51-5.26c.001-5.45 4.436-9.884 9.888-9.884 2.64 0 5.122 1.03 6.988 2.898a9.825 9.825 0 012.893 6.994c-.003 5.45-4.437 9.884-9.885 9.884m8.413-18.297A11.815 11.815 0 0012.05 0C5.495 0 .16 5.335.157 11.892c0 2.096.547 4.142 1.588 5.945L.057 24l6.305-1.654a11.882 11.882 0 005.683 1.448h.005c6.554 0 11.89-5.335 11.893-11.893A11.821 11.821 0 0020.885 3.488z"/>
                                </svg>
                            </div>
                            <p class="font-YekanBakh-Bold text-2xl dir-ltr">{{ $setting->phone ?? '۰۹۱۲۳۴۵۶۷۸۹' }}</p>
                            <p class="text-sm text-gray-400 mt-2">مشاوره خرید و سفارش</p>
                        </a>

                    </div>
                </div>
            </div>
            <!-- کال تو اکشن نهایی -->
            <div class="text-center py-24">
                <a href="{{ route('tickets.index') }}"
                   class="inline-block bg-black hover:bg-gray-900 text-white font-YekanBakh-Bold px-12 py-6 rounded-full text-xl tracking-wider transition-all hover:scale-105 shadow-2xl">
                    با ما در ارتباط باشید
                </a>
            </div>

        </div>
    </div>

@endsection
