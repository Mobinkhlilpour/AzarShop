<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Public\Controller;
use Illuminate\Http\Request;


class LogoutController extends Controller
{

    public function logout(Request $request)
    {

        auth()->logout();            // خارج کردن کاربر از سیستم
        $request->session()->invalidate(); // پاک کردن session
        $request->session()->regenerateToken(); // تولید CSRF token جدید

        return redirect(route('index'))->with('success', 'شما با موفقیت خارج شدید.');
    }
}
