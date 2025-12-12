<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Public\Controller;
use App\Http\Requests\Auth\VrefyCodeRegisterRequest;
use App\Models\ActiveCode;
use App\Models\Setting;
use App\Models\User;
use Illuminate\Support\Facades\RateLimiter;
use Ipe\Sdk\Facades\SmsIr;

class VerifyCodeRegisterController extends Controller
{
    public function showVerifyForm()
    {
        $setting = Setting::first();
        $this->seo()
            ->setTitle('تأیید شماره تلفن | ' . $setting->site_name)
            ->setDescription('تأیید شماره موبایل و تکمیل ثبت‌نام در ' . $setting->site_name)
            ->setCanonical(url()->current());

        $this->seo()->metatags()->addMeta('robots', 'noindex, nofollow');


        if (!session('verify_user_id')) {
            return redirect()->route('register');
        }

        return view('auth.Register-Verify');
    }

    public function verifyOTP(VrefyCodeRegisterRequest $vrefyCodeRegisterRequest)
    {


        $userId = session('verify_user_id');
        if (!$userId) return redirect()->route('register');

        $user = User::findOrFail($userId);
        auth()->login($user);
        $enteredCode = implode('', $vrefyCodeRegisterRequest->code);

        if (!ActiveCode::verifyCode($user, $enteredCode)) {
            return back()->withErrors(['code' => 'کد وارد شده اشتباه یا منقضی شده است.']);
        }

        // ست کردن رمز واقعی یا تکمیل اطلاعات کاربر
        $user->update([
            'phone_verified_at' => now(),
        ]);

        auth()->login($user);
        session()->forget('verify_user_id');


        return redirect()->route('index');
    }


    public function resendOTP()
    {
        $userId = session('verify_user_id');
        if (!$userId) {
            return redirect()->route('register');
        }

        $user = User::findOrFail($userId);

        // کلید rate limiter بر اساس user_id
        $key = 'resend-otp:' . $user->id;

        // حداکثر 3 درخواست در هر 1 دقیقه
        if (RateLimiter::tooManyAttempts($key, 3)) {
            $seconds = RateLimiter::availableIn($key);
            return redirect()->route('verify.show')
                ->withErrors(['code' => "شما بیش از حد درخواست داده‌اید. لطفاً $seconds ثانیه صبر کنید."]);
        }

        // ثبت تلاش
        RateLimiter::hit($key, 60); // مدت اعتبار: 60 ثانیه

        // تولید کد جدید
        $code = ActiveCode::generateCode($user);

        // ارسال پیامک
        $templateId = env('TEMPLATEID');
        $parameters = [
            ["name" => "Code", "value" => $code]
        ];
        SmsIr::verifySend($user->phone_number, $templateId, $parameters);

        return redirect()->route('verify.show')
            ->with('phone_number', $user->phone_number)
            ->with('success', 'کد مجدداً ارسال شد.');
    }
}
