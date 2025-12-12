<?php

namespace App\Http\Controllers\Admin\Panel;

use App\Http\Controllers\Public\Controller;
use App\Models\User;
use Illuminate\Http\Request;

class UserAdminController extends Controller
{
    public function index()
    {
        $query = User::query();


        if (request('search')) {
            $search = request('search');
            $query->where('name', 'LIKE', "%{$search}%")
                ->orWhere('phone_number', 'LIKE', "%{$search}%");
        }


        $users = $query->orderBy('id', 'DESC')->paginate(15);
        return view('Admin.Users.UserIndex', compact('users'));
    }

    public function userinfo(User $user)
    {
        $plusprice = $user->orders
            ->where('status', 'paid')   // فقط سفارش‌های پرداخت‌شده
            ->sum(function ($order) {
                $final = $order->price;
                return $final;
            });


        return view('Admin.Users.UserInfo', compact('user' , 'plusprice'));
    }


    public function edit($id)
    {
        $user = User::findOrFail($id);
        return view('Admin.Users.UserEdit', compact('user'));
    }




    public function update(Request $request, $id)
    {
        $user = User::findOrFail($id);


        $request->validate([
            'name' => 'required',
            'phone_number' => [
                'required',
                'regex:/^09(1[0-9]|9[0-4]|3[0|3|5-9]|0[0-5]|2[0-2])-?[0-9]{3}-?[0-9]{4}$/',
                'unique:users,phone_number,' . $user->id,
            ],
            'is_manager' => 'required|boolean',
        ]);




        $is_manager = $request->is_manager;


        if (auth()->id() == $user->id) {
            $is_manager = $user->is_manager;
        }

        $user->update([
            'name' => $request->name,
            'phone_number' => $request->phone_number,
            'is_manager' => (int) $is_manager,
        ]);

        return redirect()->route('admin.users')->with('success', 'کاربر با موفقیت آپدیت شد');
    }


    public function destroy($id)
    {
        $user = User::findOrFail($id);
        $user->delete();


        Alert::toast('کاربر حذف شد ❌', 'success')->position('top-end');
        return redirect()->back();
    }
}
