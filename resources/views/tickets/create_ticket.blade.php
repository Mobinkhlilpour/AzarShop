

@extends('layouts.app')



@section('content')

    <nav class="max-w-7xl mx-auto px-4 py-5 " aria-label="Breadcrumb">
        <ol class="flex items-center space-x-3 rtl:space-x-reverse text-sm">
            <li>
                <a href="{{ route('index') }}"
                   class="text-gray-500 hover:text-amber-600 font-medium transition flex items-center gap-2">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                              d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6"/>
                    </svg>
                    خانه
                </a>
            </li>

            <li class="flex items-center">
                <svg class="w-4 h-4 text-gray-400 mx-2" fill="currentColor" viewBox="0 0 24 24">
                    <path d="M9 5l7 7-7 7"/>
                </svg>
                <span
                    class="text-gray-600 font-medium transition">
                    ایجاد تیکت
                </span>
            </li>



        </ol>
    </nav>

    <main class="flex-1 py-10 ">

        <div class="max-w-2xl mx-auto">
            <!-- کارت اصلی با طراحی لوکس -->
            <div class="bg-white rounded-3xl shadow-2xl border border-gray-100 overflow-hidden">

                <!-- هدر فرم — گرادیانت زیبا -->
                <div class="bg-gradient-to-r from-indigo-600 via-purple-600 to-pink-600 py-10 text-white text-center">
                    <div class="w-20 h-20 bg-white/20 backdrop-blur-md rounded-full mx-auto mb-5 flex items-center justify-center">
                        <svg class="w-12 h-12" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                  d="M8 12h.01M12 12h.01M16 12h.01M21 12c0 4.418-4.03 8-9 8a9.863 9.863 0 01-4.255-.949L3 20l1.395-3.72C3.512 15.042 3 13.574 3 12c0-4.418 4.03-8 9-8s9 3.582 9 8z"/>
                        </svg>
                    </div>
                    <h1 class="text-3xl font-black tracking-tight">ارسال تیکت جدید</h1>
                    <p class="mt-3 text-white/90 text-lg">ما در سریع‌ترین زمان ممکن پاسخگوی شما هستیم</p>
                </div>

                <!-- بدنه فرم -->
                <div class="p-4 sm:p-10">
                    <form method="POST" action="{{ route('tickets.store') }}" class="space-y-7">
                        @csrf

                        <!-- نام -->
                        <div>
                            <label for="name" class="block text-sm font-bold text-gray-700 mb-3 flex items-center gap-2">
                                <svg class="w-5 h-5 text-indigo-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"/>
                                </svg>
                                نام و نام خانوادگی
                            </label>
                            <input type="text" name="name" id="name" value="{{ old('name') }}" required
                                   class="w-full px-5 py-4 border-2 border-gray-200 rounded-2xl focus:border-indigo-500 focus:ring-4 focus:ring-indigo-100 transition-all text-lg font-medium outline-none shadow-sm"
                                   placeholder="مثال: علی محمدی">
                            @error('name')
                            <p class="mt-2 text-sm text-red-600 font-medium">{{ $message }}</p>
                            @enderror
                        </div>

                        <!-- موضوع -->
                        <div>
                            <label for="subject" class="block text-sm font-bold text-gray-700 mb-3 flex items-center gap-2">
                                <svg class="w-5 h-5 text-purple-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 8h10M7 12h4m1 8l-4-4H5a2 2 0 01-2-2V6a2 2 0 012-2h14a2 2 0 012 2v8a2 2 0 01-2 2h-3l-4 4z"/>
                                </svg>
                                موضوع تیکت
                            </label>
                            <input type="text" name="subject" id="subject" value="{{ old('subject') }}" required
                                   class="w-full px-5 py-4 border-2 border-gray-200 rounded-2xl focus:border-purple-500 focus:ring-4 focus:ring-purple-100 transition-all text-lg font-medium outline-none shadow-sm"
                                   placeholder="مثال: مشکل در پرداخت سفارش">
                            @error('subject')
                            <p class="mt-2 text-sm text-red-600 font-medium">{{ $message }}</p>
                            @enderror
                        </div>

                        <!-- پیام -->
                        <div>
                            <label for="message" class="block text-sm font-bold text-gray-700 mb-3 flex items-center gap-2">
                                <svg class="w-5 h-5 text-emerald-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 12h.01M12 12h.01M16 12h.01M21 12c0 4.418-4.03 8-9 8a9.863 9.863 0 01-4.255-.949L3 20l1.395-3.72C3.512 15.042 3 13.574 3 12c0-4.418 4.03-8 9-8s9 3.582 9 8z"/>
                                </svg>
                                پیام شما
                            </label>
                            <textarea name="message" id="message" rows="6" required
                                      class="w-full px-5 py-4 border-2 border-gray-200 rounded-2xl focus:border-emerald-500 focus:ring-4 focus:ring-emerald-100 transition-all text-lg font-medium outline-none shadow-sm resize-none"
                                      placeholder="لطفاً مشکل خود را با جزئیات توضیح دهید...">{{ old('message') }}</textarea>
                            @error('message')
                            <p class="mt-2 text-sm text-red-600 font-medium">{{ $message }}</p>
                            @enderror
                        </div>

                        <!-- دکمه ارسال -->
                        <div class="pt-6">
                            <button type="submit"
                                    class="w-full bg-gradient-to-r from-indigo-600 to-purple-600 hover:from-indigo-700 hover:to-purple-700 text-white font-black text-xl py-5 rounded-2xl shadow-xl transition-all transform hover:scale-105 hover:shadow-2xl flex items-center justify-center gap-3">
                                <svg class="w-7 h-7" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M12 4v16m8-8H4"/>
                                </svg>
                                ارسال تیکت
                            </button>
                        </div>
                    </form>
                </div>
            </div>


        </div>
    </main>


@endsection

@section('scripts')

@endsection

