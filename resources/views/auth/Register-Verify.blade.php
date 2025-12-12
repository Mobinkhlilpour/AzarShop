<!DOCTYPE html>
<html lang="fa" dir="rtl">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>تأیید کد ورود</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <link href="https://fonts.googleapis.com/css2?family=Yekan+Bakh:wght@400;500;700;800;900&display=swap" rel="stylesheet">
    <style>
        body { font-family: 'Yekan Bakh', sans-serif; }
    </style>
</head>

<body class="bg-gradient-to-br from-slate-50 via-blue-50 to-indigo-50 min-h-screen flex items-center justify-center px-4">

<!-- پس‌زمینه حرفه‌ای و آرام -->
<div class="absolute inset-0 bg-[url('https://www.transparenttextures.com/patterns/concrete-wall.png')] opacity-20"></div>

<!-- کارت اصلی — کلاسیک، تمیز و قابل اعتماد -->
<div class="relative z-10 w-full max-w-lg">
    <div class="bg-white rounded-2xl shadow-2xl border border-blue-100 overflow-hidden">

        <!-- هدر آبی تیره (مثل همراه بانک‌ها) -->
        <div class="bg-gradient-to-r from-indigo-600 to-blue-700 text-white px-8 py-10 text-center">
            <div class="w-24 h-24 bg-white/30 backdrop-blur-sm rounded-3xl mx-auto mb-5 flex items-center justify-center shadow-2xl">
                <svg class="w-14 h-14" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5"
                          d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z"/>
                </svg>
            </div>
            <h1 class="text-3xl font-black mt-4">تأیید هویت</h1>
            <p class="text-white/90 mt-2 text-lg font-medium">کد ۶ رقمی ارسال شده را وارد کنید</p>
        </div>

        <!-- بدنه فرم -->
        <div class="p-8 bg-gradient-to-b from-white to-slate-50">

            <!-- نمایش شماره موبایل -->
            @if(session('phone_number'))
                <div class="text-center mb-8 bg-blue-50 rounded-xl py-4 px-6 border border-blue-100">
                    <p class="text-sm text-blue-700">کد تأیید به شماره زیر ارسال شد:</p>
                    <p class="text-2xl font-black text-indigo-700 mt-2 tracking-wider">
                        {{ session('phone_number') }}
                    </p>
                </div>
            @endif

            <!-- پیام خطا یا موفقیت -->
            @if($errors->any())
                <div class="bg-red-50 border border-red-200 text-red-700 px-5 py-3 rounded-lg text-sm font-bold text-center mb-6">
                    {{ $errors->first() }}
                </div>
            @endif
            @if(session('success'))
                <div class="bg-green-50 border border-green-200 text-green-700 px-5 py-3 rounded-lg text-sm font-bold text-center mb-6">
                    {{ session('success') }}
                </div>
            @endif

            <!-- فرم تأیید کد -->
            <form method="POST" action="{{ route('verify.OTP') }}" class="space-y-10">
                @csrf

                <!-- فیلدهای OTP — بزرگ، حرفه‌ای و راحت -->
                <div class="flex justify-center gap-4" dir="ltr">
                    @for ($i = 1; $i <= 6; $i++)
                        <input
                            type="text"
                            name="code[]"
                            maxlength="1"
                            inputmode="numeric"
                            class="w-14 h-16 text-center text-3xl font-black text-indigo-700 bg-white border-2 border-slate-300 rounded-xl focus:border-indigo-600 focus:ring-4 focus:ring-indigo-100 outline-none transition-all shadow-inner"
                            required
                        >
                    @endfor
                </div>

                <!-- دکمه تأیید — آبی تیره و برجسته -->
                <button
                    type="submit"
                    class="w-full py-5 rounded-xl bg-gradient-to-r from-indigo-600 to-blue-700 hover:from-indigo-700 hover:to-blue-800 text-white font-black text-xl shadow-2xl hover:shadow-3xl transform hover:-translate-y-1 transition-all duration-300">
                    تأیید کد و ورود
                </button>

                <!-- ارسال مجدد کد -->
                <div class="text-center pt-4">
                    <p class="text-sm text-slate-600">
                        کد را دریافت نکردید؟
                        <button
                            type="button"
                            id="resendBtn"
                            class="font-bold text-indigo-700 hover:text-indigo-900 border-b-2 border-dotted border-indigo-500 hover:border-indigo-700 transition disabled:opacity-50 disabled:cursor-not-allowed"
                            disabled
                        >
                            ارسال مجدد کد (<span id="countdown" class="font-black">60</span>)
                        </button>
                    </p>
                </div>
            </form>
        </div>

        <!-- فوتر حرفه‌ای و اعتمادساز -->
        <div class="bg-slate-100 px-8 py-6 text-center border-t border-slate-200">
            <p class="text-xs text-slate-600 font-medium">
                امنیت حساب شما اولویت ماست
            </p>
        </div>
    </div>
</div>

<!-- جاوااسکریپت اصلی — بدون هیچ تغییری (کاملاً کار می‌کنه) -->
<script>
    const inputs = document.querySelectorAll('input[name="code[]"]');
    inputs.forEach((input, idx) => {
        input.addEventListener('input', e => {
            if (e.target.value.length === 1 && idx < inputs.length - 1) {
                inputs[idx + 1].focus();
            }
            if ([...inputs].every(i => i.value.length === 1)) {
                input.form.submit();
            }
        });
        input.addEventListener('keydown', e => {
            if (e.key === 'Backspace' && !e.target.value && idx > 0) {
                inputs[idx - 1].focus();
            }
        });
    });

    let countdown = 60;
    const resendBtn = document.getElementById('resendBtn');
    const countdownEl = document.getElementById('countdown');

    const timer = setInterval(() => {
        if (countdown <= 0) {
            resendBtn.disabled = false;
            resendBtn.innerHTML = "ارسال مجدد کد";
            clearInterval(timer);
        } else {
            countdownEl.textContent = countdown;
            countdown--;
        }
    }, 1000);

    resendBtn.addEventListener('click', () => {
        window.location.href = "{{ route('resend.OTP') }}";
    });
</script>
</body>
</html>
