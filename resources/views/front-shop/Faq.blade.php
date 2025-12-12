<!DOCTYPE html>
<html lang="fa" dir="rtl">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>وبلاگ زنبورداری</title>
    <link href="https://cdnjs.cloudflare.com/ajax/libs/flowbite/2.3.0/flowbite.min.css" rel="stylesheet" />

    <link rel="stylesheet" href="/swiper-bundle.min.css">
    <link rel="stylesheet" href="/style.css">

    @vite('resources/css/app.css')


</head>
<body class="bg-amber-50 text-stone-800 font-sans">

{{-- هدر --}}
@include('layouts.header')


{{-- لیست مقالات --}}
<section class="px-4 mb-24 font-YekanBakh-Regular">
    <div class="container mx-auto max-w-screen-xl">
        <!-- مسیر ناوبری -->
        <nav class="flex mb-5 border-y border-orange-200 py-3" aria-label="Breadcrumb">
            <ol class="inline-flex items-center space-x-1 md:space-x-2">
                <li class="inline-flex items-center">
                    <a href="{{ route('index') }}" class="inline-flex items-center text-orange-600 hover:text-orange-700 font-medium">
                        <svg xmlns="http://www.w3.org/2000/svg" class="w-5 h-5 ml-1 rtl:ml-0 rtl:mr-1 text-orange-400" fill="currentColor" viewBox="0 0 20 20">
                            <path d="M10 2L2 9h2v7h4V12h4v4h4V9h2L10 2z"/>
                        </svg>
                        خانه
                    </a>
                </li>

                <li>
                    <div class="flex items-center">
                        <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24"
                             stroke-width="1.5" stroke="currentColor" class="w-4 h-4 text-stone-500 mx-1">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M15.75 19.5L8.25 12l7.5-7.5" />
                        </svg>
                        <span class="text-gray-700 font-medium">سؤالات متداول</span>
                    </div>
                </li>
            </ol>
        </nav>

        <!-- عنوان صفحه -->
        <div class="flex justify-center relative my-16 text-center">
            <h2 class="font-YekanBakh-ExtraBlack text-3xl">ســــــــوالات مــــتـــــداول</h2>
            <div class="absolute -top-6 left-1/2 -translate-x-1/2">
                <span class="font-YekanBakh-ExtraBlack text-6xl text-opacity-10 text-stone-900 select-none">questions</span>
            </div>
            <div class="bg-orange-300 w-24 h-1.5 rounded-full absolute top-10 left-1/2 -translate-x-1/2"></div>
        </div>

        <!-- لیست سوالات -->
        <div class="max-w-3xl mx-auto space-y-4">

            <!-- سوال ۱ -->
            <div class="bg-white border border-stone-200 rounded-2xl shadow-sm">
                <button class="faq-toggle w-full flex justify-between items-center p-4 text-right text-base font-YekanBakh-Bold">
                    <span>چگونه بفهمم عسل طبیعی است؟</span>
                    <svg class="w-5 h-5 text-stone-500 transition-transform duration-300"
                         xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24"
                         stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round"
                                                     stroke-width="2" d="M19 9l-7 7-7-7" /></svg>
                </button>
                <div class="faq-content hidden p-4 pt-0 text-gray-600 leading-8">
                    عسل طبیعی معمولاً بوی گل و گیاه خاصی دارد، به سرعت در دهان آب می‌شود و طعم شیرینی آن تند و زننده نیست.
                    همچنین عسل طبیعی در یخچال شکرک نمی‌زند.
                </div>
            </div>

            <!-- سوال ۲ -->
            <div class="bg-white border border-stone-200 rounded-2xl shadow-sm">
                <button class="faq-toggle w-full flex justify-between items-center p-4 text-right text-base font-YekanBakh-Bold">
                    <span>آیا بره موم برای تقویت سیستم ایمنی مفید است؟</span>
                    <svg class="w-5 h-5 text-stone-500 transition-transform duration-300"
                         xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24"
                         stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round"
                                                     stroke-width="2" d="M19 9l-7 7-7-7" /></svg>
                </button>
                <div class="faq-content hidden p-4 pt-0 text-gray-600 leading-8">
                    بله، بره موم سرشار از آنتی‌اکسیدان‌ها و ترکیبات ضدباکتری است و به تقویت سیستم ایمنی، بهبود زخم‌ها و کاهش التهاب کمک می‌کند.
                </div>
            </div>

            <!-- سوال ۳ -->
            <div class="bg-white border border-stone-200 rounded-2xl shadow-sm">
                <button class="faq-toggle w-full flex justify-between items-center p-4 text-right text-base font-YekanBakh-Bold">
                    <span>ژل رویال را چگونه مصرف کنیم؟</span>
                    <svg class="w-5 h-5 text-stone-500 transition-transform duration-300"
                         xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24"
                         stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round"
                                                     stroke-width="2" d="M19 9l-7 7-7-7" /></svg>
                </button>
                <div class="faq-content hidden p-4 pt-0 text-gray-600 leading-8">
                    ژل رویال بهتر است صبح‌ها ناشتا مصرف شود (حدود نیم گرم زیر زبان قرار گیرد تا جذب شود).
                    در یخچال و دور از نور نگهداری شود.
                </div>
            </div>

            <!-- سوال ۴ -->
            <div class="bg-white border border-stone-200 rounded-2xl shadow-sm">
                <button class="faq-toggle w-full flex justify-between items-center p-4 text-right text-base font-YekanBakh-Bold">
                    <span>آیا موم عسل قابل خوردن است؟</span>
                    <svg class="w-5 h-5 text-stone-500 transition-transform duration-300"
                         xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24"
                         stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round"
                                                     stroke-width="2" d="M19 9l-7 7-7-7" /></svg>
                </button>
                <div class="faq-content hidden p-4 pt-0 text-gray-600 leading-8">
                    بله، موم عسل کاملاً طبیعی و بی‌ضرر است. معمولاً جویده می‌شود و پس از جذب عسل، باقی‌مانده موم دور انداخته می‌شود.
                </div>
            </div>

            <!-- سوال ۵ -->
            <div class="bg-white border border-stone-200 rounded-2xl shadow-sm">
                <button class="faq-toggle w-full flex justify-between items-center p-4 text-right text-base font-YekanBakh-Bold">
                    <span>تفاوت عسل چندگیاه و تک‌گیاه چیست؟</span>
                    <svg class="w-5 h-5 text-stone-500 transition-transform duration-300"
                         xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24"
                         stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round"
                                                     stroke-width="2" d="M19 9l-7 7-7-7" /></svg>
                </button>
                <div class="faq-content hidden p-4 pt-0 text-gray-600 leading-8">
                    عسل تک‌گیاه از شهد غالب یک نوع گل تولید می‌شود (مثل عسل گون یا کنار)،
                    در حالی که عسل چندگیاه از ترکیب گل‌های مختلف به‌دست می‌آید و خواص متنوع‌تری دارد.
                </div>
            </div>
        </div>
    </div>
</section>

<!-- اسکریپت باز و بسته شدن آکاردئون -->
<script>
    document.querySelectorAll('.faq-toggle').forEach(button => {
        button.addEventListener('click', () => {
            const content = button.nextElementSibling;
            const icon = button.querySelector('svg');

            // بستن سایر آیتم‌ها
            document.querySelectorAll('.faq-content').forEach(c => {
                if (c !== content) c.classList.add('hidden');
            });
            document.querySelectorAll('.faq-toggle svg').forEach(i => {
                if (i !== icon) i.classList.remove('rotate-180');
            });

            // باز و بسته کردن فعلی
            content.classList.toggle('hidden');
            icon.classList.toggle('rotate-180');
        });
    });
</script>


@include('layouts.footer')
</body>
</html>
