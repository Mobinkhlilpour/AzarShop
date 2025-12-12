<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Public\Controller;
use App\Http\Requests\Auth\VrefyCodeLoginRequst;
use App\Models\ActiveCode;
use App\Models\Setting;
use App\Models\User;
use Illuminate\Support\Facades\RateLimiter;
use Ipe\Sdk\Facades\SmsIr;

class VerifyCodeController extends Controller
{
    public function showVerifyForm()
    {
        $setting = Setting::first();
        $this->seo()
            ->setTitle('تأیید کد ورود | ' . $setting->site_name)
            ->setDescription('ورود به حساب کاربری با تأیید کد یکبار مصرف در ' . $setting->site_name)
            ->setCanonical(url()->current());

        $this->seo()->metatags()->addMeta('robots', 'noindex, nofollow');


        if (!session('verify_user_id')) {
            return redirect()->route('login');
        }
        return view('auth.Login-Verify');
    }

    public function verifyOTP(VrefyCodeLoginRequst $vrefyCodeLoginRequst)
    {
        $userId = session('verify_user_id');
        if (!$userId) return redirect()->route('login');

        $user = User::findOrFail($userId);
        $enteredCode = implode('', $vrefyCodeLoginRequst->code);

        if (!ActiveCode::verifyCode($user, $enteredCode)) {
            return back()->withErrors(['code' => 'کد وارد شده اشتباه یا منقضی شده است.']);
        }

        auth()->login($user);
        session()->forget('verify_user_id');
        return redirect()->route('index')->with('success', 'ورود با موفقیت انجام شد.');
    }


    public function resendOTP()
    {
        $userId = session('verify_user_id');
        if (!$userId) return redirect()->route('login');

        $user = User::findOrFail($userId);

        // محدودیت RateLimiter
        $key = 'login-otp:' . $user->id;
        if (RateLimiter::tooManyAttempts($key, 3)) {
            $seconds = RateLimiter::availableIn($key);
            return redirect()->route('login.verify.show')
                ->withErrors(['code' => "لطفاً $seconds ثانیه صبر کنید."]);
        }
        RateLimiter::hit($key, 60);

        $code = ActiveCode::generateCode($user);
        $templateId = env('TEMPLATEID');
        $parameters = [["name"=>"Code","value"=>$code]];
        SmsIr::verifySend($user->phone_number, $templateId, $parameters);

        return redirect()->route('login.verify.show')->with('success', 'کد مجدداً ارسال شد.');


    }
}
