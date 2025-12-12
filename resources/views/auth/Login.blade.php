<!DOCTYPE html>
<html lang="fa" dir="rtl">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>ورود | حساب کاربری</title>

    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <link href="https://fonts.googleapis.com/css2?family=Vazirmatn:wght@300;400;500;600;700;900&display=swap" rel="stylesheet">

    <style>
        body { font-family: 'Vazirmatn', sans-serif; }
        .glass { backdrop-filter: blur(18px); -webkit-backdrop-filter: blur(18px); }
    </style>
</head>

<body class="bg-gradient-to-br from-gray-50 via-gray-100 to-gray-200 min-h-screen flex items-center justify-center relative overflow-hidden">

<!-- دکور پس‌زمینه بسیار تمیز -->
<div class="absolute inset-0 overflow-hidden pointer-events-none">
    <div class="absolute -top-32 -left-20 w-72 h-72 bg-indigo-300/30 rounded-full blur-3xl animate-pulse"></div>
    <div class="absolute -bottom-32 -right-20 w-80 h-80 bg-purple-300/40 rounded-full blur-3xl animate-pulse delay-700"></div>
</div>

<!-- کارت -->
<div class="relative z-10 w-full max-w-md mx-4">
    <div class="bg-white/80 glass border border-white/60 shadow-xl rounded-3xl p-10 sm:p-12">

        <!-- لوگو -->
        <div class="text-center mb-10">
            <div class="w-20 h-20 bg-gradient-to-br from-indigo-500 to-purple-600 rounded-2xl mx-auto flex items-center justify-center shadow-lg">
                <svg class="w-10 h-10 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                          d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"/>
                </svg>
            </div>

            <h1 class="text-3xl font-extrabold text-gray-800 mt-6">ورود به حساب</h1>
            <p class="text-gray-600 mt-2 text-base">لطفاً اطلاعات خود را وارد کنید</p>
        </div>

        <!-- فرم -->
        <form method="POST" action="{{ route('login.store') }}" class="space-y-6">
            @csrf

            <!-- شماره موبایل -->
            <div>
                <label for="phone_number" class="block text-sm font-semibold text-gray-700 mb-2">
                    شماره موبایل
                </label>
                <div class="relative">
                    <span class="absolute inset-y-0 right-4 flex items-center text-gray-400">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                  d="M12 18h.01M11 21h2a2 2 0 002-2v-1a2 2 0 00-2-2h-2a2 2 0 00-2 2v1a2 2 0 002 2zM12 6a4 4 0 100-8 4 4 0 000 8z"/>
                        </svg>
                    </span>

                    <input
                        type="tel"
                        name="phone_number"
                        id="phone_number"
                        value="{{ old('phone_number') }}"
                        placeholder="0912 345 6789"
                        class="w-full pr-12 pl-5 py-4 rounded-xl border border-gray-300 bg-white/80
                               focus:border-indigo-600 focus:ring-4 focus:ring-indigo-100 transition text-lg"
                        required
                    >
                </div>
                <x-input-error :messages="$errors->get('phone_number')" class="mt-2 text-sm text-red-500" />
            </div>

            <!-- دکمه -->
            <button
                type="submit"
                class="w-full py-4 rounded-xl bg-gradient-to-r from-indigo-600 to-purple-600 text-white
                       font-bold text-lg shadow-lg hover:shadow-2xl transform hover:-translate-y-1
                       transition-all duration-300 flex items-center justify-center gap-2">
                ورود
                <svg class="w-6 h-6 transform group-hover:translate-x-2 transition" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M9 5l7 7-7 7"/>
                </svg>
            </button>

            <!-- جداکننده -->
            <div class="flex items-center gap-4 my-6">
                <div class="flex-1 h-px bg-gray-300"></div>
                <span class="text-gray-500 text-sm">یا</span>
                <div class="flex-1 h-px bg-gray-300"></div>
            </div>

            <!-- لینک‌ها -->
            <div class="text-center space-y-3">
                @if (Route::has('password.request'))
                    <a href="{{ route('password.request') }}"
                       class="text-indigo-600 hover:text-indigo-800 text-sm font-semibold underline">
                        رمز عبور را فراموش کرده‌اید؟
                    </a>
                @endif

                <p class="text-gray-700 text-sm">
                    حساب کاربری ندارید؟
                    <a href="{{ route('register') }}"
                       class="text-purple-600 hover:text-purple-800 font-semibold underline">
                        ثبت‌نام کنید
                    </a>
                </p>
            </div>
        </form>

        <!-- فوتر -->
        <div class="text-center mt-8 text-xs text-gray-500">
            با ورود، قوانین و شرایط استفاده را می‌پذیرید.
        </div>
    </div>
</div>

</body>
</html>
