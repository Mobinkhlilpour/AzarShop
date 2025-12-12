<?php

namespace App\Http\Controllers\Public;

use App\Http\Controllers\Public\Controller;
use Illuminate\Http\Request;

class FaqController extends Controller
{
    public function indexFaq()
    {
        return view('front-shop.Faq');
    }
}
