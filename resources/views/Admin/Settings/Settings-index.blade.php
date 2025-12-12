@extends('Admin.AdminLayout')

@section('title', 'تنظیمات سایت')
@section('header', 'تنظیمات سایت')

@section('content')
    <div class="max-w-5xl mx-auto">
        <div class="bg-white shadow-xl rounded-3xl overflow-hidden">
            <!-- هدر -->
            <div class="bg-gradient-to-r from-blue-600 to-purple-600 px-8 py-10 text-white">
                <h2 class="text-3xl font-bold flex items-center gap-3">
                    <span class="inline-block p-3 bg-white/20 rounded-2xl">Settings</span>
                    تنظیمات کلی سایت
                </h2>
                <p class="mt-2 opacity-90">همه تنظیمات اصلی وبسایت خود را از اینجا مدیریت کنید</p>
            </div>

            <div class="p-8 lg:p-10">
                <form action="{{ route('admin.Settings.update') }}" method="POST" enctype="multipart/form-data" class="space-y-8">
                    @csrf

                    <!-- ردیف اول -->
                    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
                        <div class="group">
                            <div class="flex items-center justify-between mb-2">
                                <label class="text-sm font-semibold text-gray-700">نام سایت</label>
                                <span class="text-xs text-gray-500 bg-gray-100 px-2 py-1 rounded-full">اختیاری</span>
                            </div>
                            <input type="text" name="site_name"
                                   value="{{ old('site_name', $setting->site_name ?? '') }}"
                                   class="w-full px-4 py-3 border border-gray-300 rounded-xl focus:ring-4 focus:ring-blue-500/20 focus:border-blue-500 transition-all duration-200 outline-none">
                        </div>

                        <div class="group">
                            <div class="flex items-center justify-between mb-2">
                                <label class="text-sm font-semibold text-gray-700">شماره تماس</label>
                                <span class="text-xs text-gray-500 bg-gray-100 px-2 py-1 rounded-full">اختیاری</span>
                            </div>
                            <input type="text" name="phone"
                                   value="{{ old('phone', $setting->phone ?? '') }}"
                                   class="w-full px-4 py-3 border border-gray-300 rounded-xl focus:ring-4 focus:ring-blue-500/20 focus:border-blue-500 transition-all duration-200 outline-none">
                        </div>

                        <div class="group">
                            <div class="flex items-center justify-between mb-2">
                                <label class="text-sm font-semibold text-gray-700">ایمیل</label>
                                <span class="text-xs text-gray-500 bg-gray-100 px-2 py-1 rounded-full">اختیاری</span>
                            </div>
                            <input type="email" name="email"
                                   value="{{ old('email', $setting->email ?? '') }}"
                                   class="w-full px-4 py-3 border border-gray-300 rounded-xl focus:ring-4 focus:ring-blue-500/20 focus:border-blue-500 transition-all duration-200 outline-none">
                        </div>
                    </div>

                    <!-- لوگو -->
                    <div class="bg-gray-50 border-2 border-dashed border-gray-300 rounded-2xl p-8">
                        <div class="flex items-center justify-between mb-6">
                            <label class="text-sm font-semibold text-gray-700">لوگو سایت</label>
                            <span class="text-xs text-gray-500 bg-gray-100 px-2 py-1 rounded-full">اختیاری</span>
                        </div>

                        <div class="flex flex-col items-center">
                            <!-- پیش‌نمایش لوگو (فعلی یا انتخاب‌شده جدید) -->
                            <div class="mb-6 relative">
                                @if(!empty($setting->logo))
                                    <img id="logo-preview"
                                         src="{{ asset($setting->logo) }}"
                                         alt="لوگو فعلی"
                                         class="w-40 h-40 object-contain rounded-2xl shadow-xl border-4 border-white">
                                @else
                                    <div id="logo-preview" class="w-40 h-40 bg-gray-200 border-2 border-dashed border-gray-400 rounded-2xl flex items-center justify-center">
                                        <svg class="w-16 h-16 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5"
                                                  d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z"/>
                                        </svg>
                                    </div>
                                @endif
                            </div>

                            <!-- دکمه انتخاب فایل -->
                            <label for="logo_upload"
                                   class="cursor-pointer inline-flex items-center gap-3 px-8 py-4 bg-blue-600 hover:bg-blue-700 text-white font-medium rounded-xl shadow-lg hover:shadow-xl transition-all duration-300 transform hover:-translate-y-1">
                                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 16h10"></path>
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 2v14"></path>
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z"/>
                                </svg>
                                انتخاب لوگو جدید
                            </label>

                            <!-- اینپوت اصلی -->
                            <input type="file" id="logo_upload" name="logo" accept="image/*" class="hidden">

                            <!-- نمایش نام فایل -->
                            <p class="mt-4 text-sm text-gray-600" id="file-name"></p>
                        </div>
                    </div>

                    <!-- بخش آدرس و هزینه ارسال -->
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">

                        <!-- آدرس -->
                        <div>
                            <div class="flex items-center justify-between mb-2">
                                <label class="text-sm font-semibold text-gray-700">آدرس</label>
                                <span class="text-xs text-gray-500 bg-gray-100 px-2 py-1 rounded-full">اختیاری</span>
                            </div>
                            <input type="text" name="address"
                                   value="{{ old('address', $setting->address ?? '') }}"
                                   class="w-full px-4 py-3 border border-gray-300 rounded-xl focus:ring-4 focus:ring-blue-500/20 focus:border-blue-500 transition-all duration-200 outline-none">
                        </div>

                        <!-- هزینه ارسال -->
                        <div>
                            <div class="flex items-center justify-between mb-2">
                                <label class="text-sm font-semibold text-gray-700">هزینه ارسال</label>
                                <span class="text-xs text-gray-500 bg-gray-100 px-2 py-1 rounded-full">اختیاری</span>
                            </div>

                            <input type="text" name="shipping_price"
                                   value="{{ old('shipping_price', $setting->shipping_price ?? '') }}"
                                   class="w-full px-4 py-3 border border-gray-300 rounded-xl focus:ring-4 focus:ring-blue-500/20 focus:border-blue-500 transition-all duration-200 outline-none"
                                   placeholder="مثلاً 30,000">


                        </div>

                    </div>


                    <!-- شبکه‌های اجتماعی -->
                    <div>
                        <h3 class="text-lg font-bold text-gray-800 mb-5 flex items-center justify-between">
                            <span class="flex items-center gap-2 text-purple-600">شبکه‌های اجتماعی</span>
                            <span class="text-xs text-gray-500 bg-gray-100 px-2 py-1 rounded-full">همه اختیاری</span>
                        </h3>
                        <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
                            <div class="relative">
                                <div class="absolute inset-y-0 left-3 flex items-center pointer-events-none">
                                    <svg class="w-6 h-6 text-pink-500" fill="currentColor" viewBox="0 0 24 24">
                                        <path d="M12 2.04c-5.5 0-9.96 4.47-9.96 9.96 0 4.41 2.86 8.16 6.83 9.49-.09-.81-.17-2.05.04-2.93..."/>
                                    </svg>
                                </div>
                                <input type="text" name="instagram" placeholder="اینستاگرام"
                                       value="{{ old('instagram', $setting->instagram ?? '') }}"
                                       class="w-full pl-12 pr-4 py-3 border border-gray-300 rounded-xl focus:ring-4 focus:ring-pink-500/20 focus:border-pink-500 transition-all">
                            </div>

                            <div class="relative">
                                <div class="absolute inset-y-0 left-3 flex items-center pointer-events-none">
                                    <svg class="w-6 h-6 text-blue-400" fill="currentColor" viewBox="0 0 24 24">
                                        <path d="M12 2C6.48 2 2 6.48 2 12s4.48 10 10 10 10-4.48 10-10S17.52 2 12 2zm3.78..."/>
                                    </svg>
                                </div>
                                <input type="text" name="telegram" placeholder="تلگرام"
                                       value="{{ old('telegram', $setting->telegram ?? '') }}"
                                       class="w-full pl-12 pr-4 py-3 border border-gray-300 rounded-xl focus:ring-4 focus:ring-blue-500/20 focus:border-blue-500 transition-all">
                            </div>

                            <div class="relative">
                                <div class="absolute inset-y-0 left-3 flex items-center pointer-events-none">
                                    <svg class="w-6 h-6 text-green-500" fill="currentColor" viewBox="0 0 24 24">
                                        <path d="M12 2C6.48 2 2 6.48 2 12s4.48 10 10 10 10-4.48 10-10S17.52 2 12 2zm3.25..."/>
                                    </svg>
                                </div>
                                <input type="text" name="whatsapp" placeholder="واتساپ"
                                       value="{{ old('whatsapp', $setting->whatsapp ?? '') }}"
                                       class="w-full pl-12 pr-4 py-3 border border-gray-300 rounded-xl focus:ring-4 focus:ring-green-500/20 focus:border-green-500 transition-all">
                            </div>
                        </div>
                    </div>

                    <!-- دکمه ذخیره -->
                    <div class="flex justify-end pt-6">
                        <button type="submit"
                                class="px-10 py-4 bg-gradient-to-r from-blue-600 to-purple-600 hover:from-blue-700 hover:to-purple-700 text-white font-semibold rounded-xl shadow-lg transform hover:scale-105 transition-all duration-300 flex items-center gap-3">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/>
                            </svg>
                            ذخیره تنظیمات
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <script>
        document.getElementById('logo_upload').addEventListener('change', function(e) {
            const file = e.target.files[0];
            const preview = document.getElementById('logo-preview');
            const fileName = document.getElementById('file-name');

            if (file) {
                const reader = new FileReader();
                reader.onload = function(e) {
                    // جایگزینی کامل پیش‌نمایش با عکس جدید
                    preview.outerHTML = `
                    <img id="logo-preview" src="${e.target.result}"
                         alt="پیش‌نمایش لوگو"
                         class="w-40 h-40 object-contain rounded-2xl shadow-xl border-4 border-white">
                `;
                }
                reader.readAsDataURL(file);
                fileName.textContent = `فایل انتخاب شده: ${file.name}`;
            } else {
                fileName.textContent = '';
            }
        });

        function formatNumber(value) {
            value = value.replace(/[^0-9]/g, "");
            return value.replace(/\B(?=(\d{3})+(?!\d))/g, ",");
        }

        function attachFormatter(selector) {
            const input = document.querySelector(selector);
            if (!input) return;

            // فرمت مقدار اولیه
            input.value = formatNumber(input.value);

            input.addEventListener("input", function (e) {
                const raw = e.target.value.replace(/,/g, "");
                e.target.value = formatNumber(raw);
            });

            // موقع ارسال فرم، مقدار بدون کاما ارسال بشه
            const form = input.closest("form");
            if (form) {
                form.addEventListener("submit", function () {
                    input.value = input.value.replace(/,/g, "");
                });
            }
        }

        window.onload = function () {
            attachFormatter("input[name='shipping_price']");
        };
    </script>


@endsection
