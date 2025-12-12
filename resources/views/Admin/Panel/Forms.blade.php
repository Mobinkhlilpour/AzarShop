


@extends('Admin.AdminLayout')

@section('title', 'نمایش فرم ها')
@section('header', 'نمایش فرم ها')

@section('content')
    <div class="min-h-screen flex flex-col md:flex-row">


        <!-- Main Content -->
        <main class="flex-1 p-6 space-y-8">

            <h1 class="text-2xl font-bold mb-6">📌 داشبورد مدیریت</h1>
            <p class="text-stone-600 mb-4">از دکمه‌های زیر برای رفتن به فرم‌های مختلف استفاده کنید:</p>

            <div class="grid grid-cols-1 sm:grid-cols-2 md:grid-cols-3 gap-6">

                <!-- دکمه مدیریت محتوا -->
                <a href="{{route('admin.products.showall')}}"
                   class="bg-orange-500 text-white p-6 rounded-2xl shadow-lg hover:bg-orange-600 transition flex flex-col items-center justify-center">
                    <span class="text-4xl mb-2">🛒</span>
                    <span class="font-bold text-lg">مدیریت محتوا</span>
                </a>

                <!-- دکمه مدیریت کاربران -->
                <a href="{{route('admin.users')}}"
                   class="bg-blue-500 text-white p-6 rounded-2xl shadow-lg hover:bg-blue-600 transition flex flex-col items-center justify-center">
                    <span class="text-4xl mb-2">👥</span>
                    <span class="font-bold text-lg">مدیریت کاربران</span>
                </a>

                <!-- دکمه تنظیمات سایت -->
                <a href="{{route('admin.Settings')}}"
                   class="bg-green-500 text-white p-6 rounded-2xl shadow-lg hover:bg-green-600 transition flex flex-col items-center justify-center">
                    <span class="text-4xl mb-2">⚙️</span>
                    <span class="font-bold text-lg">تنظیمات سایت</span>
                </a>


                <a href="{{route('admin.blog.index')}}"
                   class="bg-yellow-500 text-white p-6 rounded-2xl shadow-lg hover:bg-green-600 transition flex flex-col items-center justify-center">
                    <span class="text-4xl mb-2">⚙️</span>
                    <span class="font-bold text-lg">ایجاد وبلاگ</span>
                </a>

            </div>

        </main>

    </div>

@endsection
