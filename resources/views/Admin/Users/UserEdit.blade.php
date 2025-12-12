





@extends('Admin.AdminLayout')

@section('title', ' ویرایش کاربر ها')
@section('header', 'ویرایش کاربر ها')

@section('content')
    <div class="p-6 bg-white rounded-xl shadow max-w-lg mx-auto">
        <h2 class="text-xl font-bold mb-4">ویرایش کاربر</h2>


        @if($errors->any())
            <div class="bg-red-100 text-red-700 p-3 rounded mb-3">
                <ul class="list-disc pl-5">
                    @foreach($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif


        <form action="{{ route('admin.users.update', $user->id) }}" method="POST" class="space-y-4">
            @csrf


            <div>
                <label class="block mb-1 font-medium">نام</label>
                <input type="text" name="name" value="{{ old('name', $user->name) }}"
                       class="w-full border p-2 rounded">
            </div>


            <div>
                <label class="block mb-1 font-medium">شماره تلفن</label>
                <input type="text" name="phone_number" value="{{ old('phone_number', $user->phone_number) }}"
                       class="w-full border p-2 rounded">
            </div>


            <div>
                <label class="block mb-1 font-medium">وضعیت ادمین</label>
                <select name="is_manager" class="w-full border p-2 rounded"
                        @if(auth()->id() == $user->id) disabled @endif>
                    <option value="0" {{ old('is_manager', $user->is_manager) == 0 ? 'selected' : '' }}>کاربر معمولی</option>
                    <option value="1" {{ old('is_manager', $user->is_manager) == 1 ? 'selected' : '' }}>ادمین</option>
                </select>
                @if(auth()->id() == $user->id)
                    <p class="text-gray-500 text-sm mt-1">شما نمی‌توانید وضعیت ادمینی خود را تغییر دهید.</p>
                @endif
            </div>



            <div class="flex justify-between items-center">
                <a href="{{ route('admin.users') }}" class="px-4 py-2 bg-gray-500 text-white rounded hover:bg-gray-600 transition">بازگشت</a>
                <button type="submit" class="px-4 py-2 bg-green-500 text-white rounded hover:bg-green-600 transition">ذخیره تغییرات</button>
            </div>


        </form>
    </div>
@endsection
