<?php

namespace App\Http\Controllers\Public;

use App\Http\Controllers\Public\Controller;
use App\Models\Address;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class AddressController extends Controller
{


    public function store(Request $request)
    {
        $data = $request->validate([
            'address' => 'required|string|max:255',
            'pelak' => 'nullable|string|max:20',
            'vahed' => 'nullable|string|max:20',
            'address_name' => 'nullable|string|max:100',
            'recipient' => 'required|in:self,other',
            'other_name' => 'nullable|string|max:100',
            'other_phone' => 'nullable|string|max:20',
        ]);



        $address = Address::create([
            'user_id' => Auth::id(),
            'address' => $data['address'],
            'pelak' => $data['pelak'],
            'vahed' => $data['vahed'],
            'address_name' => $data['address_name'],
            'recipient' => $data['recipient'],
            'other_name' => $data['recipient'] === 'other' ? $data['other_name'] : null,
            'other_phone' => $data['recipient'] === 'other' ? $data['other_phone'] : null,
        ]);


        return response()->json([
            'status' => 'success',
            'message' => 'آدرس با موفقیت ذخیره شد.',
            'address_id' => $address->id,
        ]);
    }
}
