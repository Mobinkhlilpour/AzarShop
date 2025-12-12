<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Public\Controller;
use App\Models\ActiveCode;
use App\Models\Setting;
use App\Models\User;
use Illuminate\Http\Request;
use Ipe\Sdk\Facades\SmsIr;

class RigesterUserController extends Controller
{
    public function showForm()
    {
        $setting = Setting::first();
        $this->seo()
            ->setTitle('ثبت نام در ' . $setting->site_name)
            ->setDescription('ایجاد حساب کاربری در ' . $setting->site_name)
            ->setCanonical(url()->current())
            ->metatags()
            ->addMeta('robots', 'noindex, nofollow');

        return view('auth.Register');
    }

    public function Rigester(Request $request)
    {
        $request->validate([
            'name' => ['required', 'string', 'min:2', 'max:255'],
            'phone_number' => [
                'required',
                'regex:/^09(1[0-9]|9[0-4]|3[0|3|5-9]|0[0-5]|2[0-2])-?[0-9]{3}-?[0-9]{4}$/'
            ],
        ], [
            'name.required' => 'نام الزامی است.',
            'name.string' => 'نام باید متن باشد.',
            'name.min' => 'نام باید حداقل ۲ کاراکتر باشد.',
            'name.max' => 'نام باید حداکثر ۲۵۵ کاراکتر باشد.',

            'phone_number.required' => 'شماره موبایل الزامی است.',
            'phone_number.regex' => 'شماره موبایل وارد شده معتبر نیست.',
        ]);


        $user = User::firstOrCreate(
            ['phone_number' => $request->phone_number],
            ['name' => $request->name]
        );


        // تولید و ارسال کد OTP
        $code = ActiveCode::generateCode($user);

        $templateId = env('TEMPLATEID');
        $mobile = $user->phone_number;
        $parameters = [
            ["name" => "Code", "value" => $code]
        ];

        SmsIr::verifySend($mobile, $templateId, $parameters);

        // ذخیره user_id در session برای تایید کد
        session(['verify_user_id' => $user->id]);

        return redirect()->route('verify.show')->with('phone_number', $mobile);
    }
}
