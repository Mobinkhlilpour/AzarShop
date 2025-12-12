<!DOCTYPE html>
<html lang="fa" dir="rtl">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>ثبت‌نام | حساب کاربری</title>

    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <link href="https://fonts.googleapis.com/css2?family=Vazirmatn:wght@300;400;500;600;700;900&display=swap" rel="stylesheet">

    <style>
        body { font-family: 'Vazirmatn', sans-serif; }
        .glass { backdrop-filter: blur(18px); -webkit-backdrop-filter: blur(18px); }
    </style>
</head>

<body class="bg-gradient-to-br from-gray-50 via-gray-100 to-gray-200 min-h-screen flex items-center justify-center relative overflow-hidden">

<!-- دکور پس‌زمینه -->
<div class="absolute -top-32 -left-28 w-80 h-80 bg-indigo-300/30 rounded-full blur-3xl opacity-50 animate-pulse"></div>
<div class="absolute -bottom-32 -right-28 w-80 h-80 bg-purple-300/40 rounded-full blur-3xl opacity-40 animate-pulse delay-700"></div>

<!-- کارت فرم -->
<div class="relative z-10 w-full max-w-md mx-4">
    <div class="bg-white/80 glass border border-white/60 shadow-xl rounded-3xl p-10 sm:p-12 transition-transform duration-300 hover:scale-[1.015]">

        <!-- عنوان -->
        <div class="text-center mb-10">
            <h1 class="text-3xl font-extrabold text-gray-800">ثبت‌نام حساب کاربری</h1>
            <p class="text-gray-600 mt-2 text-sm">لطفاً اطلاعات خود را وارد کنید</p>
        </div>

        <!-- فرم -->
        <form method="POST" action="{{ route('register.store') }}" class="space-y-6">
            @csrf

            <!-- نام کامل -->
            <div>
                <label for="name" class="block text-gray-700 font-medium text-sm mb-2">نام کامل</label>
                <input
                    id="name"
                    name="name"
                    type="text"
                    placeholder="مثلاً: امیر محمد رضایی"
                    value="{{ old('name') }}"
                    class="w-full rounded-xl border border-gray-300 bg-white/80 px-4 py-3 text-sm
                           focus:border-indigo-600 focus:ring-4 focus:ring-indigo-100 transition placeholder:text-gray-400"
                >
                <x-input-error :messages="$errors->get('name')" class="mt-2 text-xs text-red-500"/>
            </div>

            <!-- شماره موبایل -->
            <div>
                <label for="phone_number" class="block text-gray-700 font-medium text-sm mb-2">شماره موبایل</label>
                <input
                    type="tel"
                    name="phone_number"
                    placeholder="0912 345 6789"
                    value="{{ old('phone_number') }}"
                    class="w-full rounded-xl border border-gray-300 bg-white/80 px-4 py-3 text-sm
                           focus:border-indigo-600 focus:ring-4 focus:ring-indigo-100 transition placeholder:text-gray-400"
                >
                <x-input-error :messages="$errors->get('phone_number')" class="mt-2 text-xs text-red-500"/>
            </div>

            <!-- دکمه ثبت‌نام -->
            <button
                type="submit"
                class="w-full py-4 rounded-xl bg-gradient-to-r from-indigo-600 to-purple-600 text-white font-bold text-lg
                       shadow-lg hover:shadow-2xl transform hover:-translate-y-1 active:translate-y-0 transition-all duration-300"
            >
                ثبت‌نام و دریافت کد تایید
            </button>

            <!-- لینک ورود -->
            <p class="text-center text-sm text-gray-700 mt-4">
                حساب کاربری دارید؟
                <a href="{{ route('login.Show') }}"
                   class="text-indigo-600 hover:text-indigo-800 font-semibold underline underline-offset-4">
                    وارد شوید
                </a>
            </p>
        </form>
    </div>
</div>

</body>
</html>
