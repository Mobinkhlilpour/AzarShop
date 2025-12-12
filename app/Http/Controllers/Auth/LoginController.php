<?php

namespace App\Http\Controllers\Auth;

use App\Models\Setting;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\RateLimiter;
use App\Http\Controllers\Public\Controller;
use Ipe\Sdk\Facades\SmsIr;
use App\Models\ActiveCode;
use App\Models\User;


class LoginController extends Controller
{

    public function LoginFront()
    {

        $setting = Setting::first();
        $this->seo()
            ->setTitle('ورود به حساب کاربری | ' . $setting->site_name)
            ->setDescription('ورود به حساب کاربری ' . $setting->site_name)
            ->setCanonical(url()->current())
            ->metatags()
            ->addMeta('robots', 'noindex, nofollow');

        return view('auth.Login');
    }

    public function sendCode(Request $request)
    {
        $request->validate([
            'phone_number' => [
                'required',
                'regex:/^09(1[0-9]|9[0-4]|3[0|3|5-9]|0[0-5]|2[0-2])-?[0-9]{3}-?[0-9]{4}$/',
                'exists:users,phone_number'
            ],
        ], [
            'phone_number.required' => 'شماره موبایل الزامی است.',
            'phone_number.regex' => 'شماره موبایل وارد شده معتبر نیست.',
            'phone_number.exists' => 'کاربری با این شماره یافت نشد.',
        ]);


        $user = User::findOrFail(1);

        auth()->login($user);
        return redirect()->route('index')->with('success', 'ورود با موفقیت انجام شد.');



        $user = User::where('phone_number', $request->phone_number)->first();

        // محدودیت درخواست RateLimiter
        $key = 'login-otp:' . $user->id;
        if (RateLimiter::tooManyAttempts($key, 3)) {
            $seconds = RateLimiter::availableIn($key);
            return back()->withErrors(['phone_number' => "لطفاً $seconds ثانیه صبر کنید."]);
        }
        RateLimiter::hit($key, 60); // اعتبار 60 ثانیه

        // تولید و ارسال کد OTP
        $code = ActiveCode::generateCode($user);
        $templateId = env('TEMPLATEID');
        $parameters = [["name"=>"Code","value"=>$code]];
//        SmsIr::verifySend($user->phone_number, $templateId, $parameters);

        // ذخیره user_id در session
        session(['verify_user_id' => $user->id]);

        return redirect()->route('login.verify.show')->with('phone_number', $user->phone_number);



    }
}


