<?php

namespace App\Http\Controllers\Admin\Panel;

use App\Http\Controllers\Public\Controller;
use App\Models\Category;
use App\Models\Setting;
use App\Models\User;
use Illuminate\Http\Request;

class FormController extends Controller
{
    public function ShowForms()
    {
        $categorys = Category::all();
        $users = User::all();
        $settings = Setting::first();
        return view('Admin.Panel.Forms' , compact('categorys', 'users', 'settings'));
    }
}
