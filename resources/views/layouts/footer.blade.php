@php
    $setting = \App\Models\Setting::first();
@endphp

<footer class="bg-white border-t border-gray-100 pt-12 pb-8 mt-6">
    <div class="container mx-auto max-w-screen-xl px-6">
        <div class="grid grid-cols-2 md:grid-cols-3 lg:grid-cols-5 gap-8 lg:gap-12">

            <!-- ۱. لوگو + شعار -->
            <div class="col-span-2 md:col-span-1 lg:col-span-2">
                @if($setting && $setting->logo)
                    <img src="{{ $setting->logo }}" alt="لوگو" class="h-12 mb-5">
                @endif
                <p class="text-gray-600 text-sm leading-relaxed max-w-xs">
                    جدیدترین و باکیفیت‌ترین لباس‌های زنانه، مردانه و بچگانه با بهترین قیمت و ارسال سریع به سراسر ایران.
                </p>
                <div class="flex gap-3 mt-6">
                    @if($setting?->instagram)
                        <a href="https://instagram.com/{{$setting->instagram}}" target="_blank"
                           class="w-10 h-10 rounded-full bg-gradient-to-tr from-purple-500 via-pink-500 to-orange-400 flex items-center justify-center text-white hover:scale-110 transition">
                            <svg class="w-5 h-5" fill="currentColor" viewBox="0 0 24 24">
                                <path d="M12 2.04c3.24 0 3.63.01 4.91.07 1.18.06 1.98.24 2.68.51.73.27 1.35.63 1.97 1.25.62.62.98 1.24 1.25 1.97.27.7.45 1.5.51 2.68.06 1.28.07 1.67.07 4.91s-.01 3.63-.07 4.91c-.06 1.18-.24 1.98-.51 2.68-.27.73-.63 1.35-1.25 1.97-.62.62-1.24.98-1.97 1.25-.7.27-1.5.45-2.68.51-1.28.06-1.67.07-4.91.07s-3.63-.01-4.91-.07c-1.18-.06-1.98-.24-2.68-.51a5.45 5.45 0 01-1.97-1.25 5.45 5.45 0 01-1.25-1.97c-.27-.7-.45-1.5-.51-2.68-.06-1.28-.07-1.67-.07-4.91s.01-3.63.07-4.91c.06-1.18.24-1.98.51-2.68.27-.73.63-1.35 1.25-1.97.62-.62 1.24-.98 1.97-1.25.7-.27 1.5-.45 2.68-.51 1.28-.06 1.67-.07 4.91-.07zm0-2.04C8.74 0 8.33.01 7.03.07c-1.3.06-2.19.27-2.96.56a7.47 7.47 0 00-2.7 1.76 7.47 7.47 0 00-1.76 2.7c-.29.77-.5 1.66-.56 2.96C.01 8.33 0 8.74 0 12c0 3.26.01 3.67.07 4.97.06 1.3.27 2.19.56 2.96.35.92.92 1.74 1.76 2.58a7.47 7.47 0 002.7 1.76c.77.29 1.66.5 2.96.56 1.3.06 1.71.07 4.97.07s3.67-.01 4.97-.07c1.3-.06 2.19-.27 2.96-.56a7.47 7.47 0 002.7-1.76 7.47 7.47 0 001.76-2.7c.29-.77.5-1.66.56-2.96.06-1.3.07-1.71.07-4.97s-.01-3.67-.07-4.97c-.06-1.3-.27-2.19-.56-2.96a7.47 7.47 0 00-1.76-2.7 7.47 7.47 0 00-2.7-1.76c-.77-.29-1.66-.5-2.96-.56C15.67.01 15.26 0 12 0z"/>
                                <circle cx="12.25" cy="12" r="3.25"/>
                                <circle cx="17.25" cy="6.75" r="1.25"/>
                            </svg>
                        </a>
                    @endif
                    @if($setting?->telegram)
                        <a href="https://t.me/{{$setting->telegram}}" target="_blank"
                           class="w-10 h-10 rounded-full bg-sky-500 flex items-center justify-center text-white hover:scale-110 transition">
                            <svg class="w-5 h-5" fill="currentColor" viewBox="0 0 24 24">
                                <path d="M23.61 3.18l-3.8 17.91c-.28 1.26-1.02 1.57-2.08.98l-5.8-4.27-2.8 2.7c-.31.31-.57.14-.66-.36l.99-5.94 7.66-6.92c.33-.3-.07-.47-.5-.19l-9.45 5.95-4.07-1.27c-.88-.28-.9-.88.18-1.3l18.99-7.32c.74-.29 1.39.18 1.54 1.03z"/>
                            </svg>
                        </a>
                    @endif
                </div>
            </div>

            <!-- ۲. دسته‌بندی‌ها -->
            <div>
                <h4 class="font-bold text-gray-900 mb-5">دسته‌بندی‌ها</h4>
                <ul class="space-y-3 text-sm text-gray-600">
                    <li><a href="{{ route('products.showAll') }}" class="hover:text-black transition">همه محصولات</a></li>
                    <li><a href="#" class="hover:text-black transition">لباس زنانه</a></li>
                    <li><a href="#" class="hover:text-black transition">لباس مردانه</a></li>
                    <li><a href="#" class="hover:text-black transition">لباس بچگانه</a></li>
                    <li><a href="#" class="hover:text-black transition">اکسسوری</a></li>
                </ul>
            </div>

            <!-- ۳. سرویس‌ها -->
            <div>
                <h4 class="font-bold text-gray-900 mb-5">سرویس‌ها</h4>
                <ul class="space-y-3 text-sm text-gray-600">
                    <li><a href="{{ route('faq.show') }}" class="hover:text-black transition">سوالات متداول</a></li>
                    <li><a href="{{ route('contact.show') }}" class="hover:text-black transition">تماس با ما</a></li>
                    <li><a href="#" class="hover:text-black transition">شرایط مرجوعی</a></li>
                    <li><a href="#" class="hover:text-black transition">حریم خصوصی</a></li>
                    <li><a href="#" class="hover:text-black transition">قوانین سایت</a></li>
                </ul>
            </div>

            <!-- ۴. خبرنامه -->
            <div class="lg:col-span-1">
                <h4 class="font-bold text-gray-900 mb-4">خبرنامه</h4>
                <p class="text-sm text-gray-600 mb-4">تخفیف‌ها و جدیدترین استایل‌ها را دریافت کنید</p>
                <form action="#" class="flex flex-col sm:flex-row gap-2">
                    <input type="email" placeholder="ایمیل شما"
                           class="flex-1 px-4 py-3 rounded-lg border border-gray-200 focus:outline-none focus:border-black text-sm">
                    <button type="submit"
                            class="px-6 py-3 bg-black text-white rounded-lg hover:bg-gray-800 transition text-sm font-medium">
                        اشتراک
                    </button>
                </form>
            </div>
        </div>

        <!-- خط جداکننده + کپی‌رایت -->
        <div class="mt-12 pt-8 border-t border-gray-200 text-center text-sm text-gray-500">
            <p>© {{ date('Y') }} تمام حقوق برای فروشگاه لباس محفوظ است.</p>
            <p class="mt-2">طراحی و توسعه با عشق در ایران</p>
        </div>
    </div>
</footer>
