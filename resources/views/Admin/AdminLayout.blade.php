<!DOCTYPE html>
<html lang="fa" dir="rtl">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'پنل مدیریت')</title>
    @vite('resources/css/app.css')
    <script src="//unpkg.com/alpinejs" defer></script>
</head>
<body>

<div x-data="{ sidebarOpen: false }" class="flex  bg-gray-50">

    {{-- Overlay موبایل --}}
    <div x-show="sidebarOpen" @click="sidebarOpen = false"
         class="fixed inset-0 bg-black/40 z-20 md:hidden transition-opacity"
         x-transition:enter="transition ease-out duration-300"
         x-transition:enter-start="opacity-0"
         x-transition:enter-end="opacity-40"
         x-transition:leave="transition ease-in duration-300"
         x-transition:leave-start="opacity-40"
         x-transition:leave-end="opacity-0">
    </div>

    {{-- Sidebar --}}
    <aside class="fixed top-0 right-0 h-screen w-64 bg-white shadow-2xl border-l border-gray-100 flex flex-col z-50
               transform transition-all duration-400 ease-out"
           :class="sidebarOpen ? 'translate-x-0' : 'translate-x-full md:translate-x-0'">

        <!-- هدر کوچک و شیک -->
        <div class="bg-gradient-to-r from-indigo-600 to-purple-600 text-white p-5 flex items-center justify-between shadow-lg">
            <div class="flex items-center gap-3">
                <div class="w-10 h-10 backdrop-blur-sm rounded-xl flex items-center justify-center text-xl font-bold">
                    فروشگاه
                </div>
                <h2 class="text-lg mx-2 font-black">پنل مدیریت</h2>
            </div>
            <button @click="sidebarOpen = false" class="md:hidden">
                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="3" d="M6 18L18 6M6 6l12 12"/>
                </svg>
            </button>
        </div>

        @php
            $newTickets = \App\Models\Ticket::where('status', 'new')->count();
            $newReviews = \App\Models\Review::where('approved', false)->count();
            $newOrdersCount = \App\Models\Order::where('status','paid')->where('ready_to_ship','0')->count();
        @endphp

            <!-- منوی جمع‌وجور و زیبا -->
        <nav class="flex-1 overflow-y-auto py-4 px-3">
            <ul class="space-y-1">

                {{-- 1. صفحه اصلی --}}
                <li>
                    <a href="{{ route('index') }}"
                       class="flex items-center gap-4 py-3.5 px-5 rounded-xl transition-all group
                  {{ request()->routeIs('index') ? 'bg-indigo-50 text-indigo-700 font-bold shadow-sm' : 'hover:bg-gray-50 text-gray-700' }}">
                        <svg class="w-5 h-5 group-hover:scale-110 transition" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6"/>
                        </svg>
                        <span class="text-sm font-medium">صفحه اصلی</span>
                    </a>
                </li>

                {{-- 2. داشبورد --}}
                <li>
                    <a href="{{ route('admin') }}"
                       class="flex items-center gap-4 py-3.5 px-5 rounded-xl transition-all group
                    {{ request()->is('admin') && !request()->route()->getName() ? 'bg-purple-50 text-purple-700 font-bold shadow-sm' : 'hover:bg-gray-50 text-gray-700' }}">
                        <svg class="w-5 h-5 group-hover:scale-110 transition" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6a2 2 0 012-2h12a2 2 0 012 2v12a2 2 0 01-2 2H6a2 2 0 01-2-2V6z"/>
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 10h16M10 4v16"/>
                        </svg>
                        <span class="text-sm font-medium">داشبورد</span>
                    </a>
                </li>


                <li>
                    <a href="{{ route('categories') }}"
                       class="flex items-center gap-4 py-3.5 px-6 rounded-2xl transition-all duration-300 group relative overflow-hidden
                        {{ request()->routeIs('categories*') ? 'bg-emerald-50 text-emerald-700 font-bold shadow-md ring-2 ring-emerald-200' : 'hover:bg-gray-100 text-gray-700 hover:shadow-sm' }}">

                        <svg class="w-5 h-5 ..." fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                  d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0H5m14 0l-4-4m4 4l4-4"/>
                        </svg>

                        <span class="text-sm font-medium tracking-wide">دسته‌بندی‌ها</span>


                    </a>
                </li>


                {{-- 3. محصولات --}}
                <li>
                    <a href="{{ route('admin.products.showall') }}"
                       class="flex items-center gap-4 py-3.5 px-5 rounded-xl transition-all group relative
                        {{ request()->routeIs('admin.products.*') ? 'bg-emerald-50 text-emerald-700 font-bold shadow-sm' : 'hover:bg-gray-50 text-gray-700' }}">
                        <svg class="w-5 h-5 group-hover:scale-110 transition" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-10L4 7m8 4v10M4 7v10l8 4"/>
                        </svg>
                        <span class="text-sm font-medium">محصولات</span>
                    </a>
                </li>

                {{-- 4. سفارشات --}}
                <li>
                    <a href="{{ route('admin.orders.index') }}"
                       class="flex items-center justify-between py-3.5 px-5 rounded-xl transition-all group relative
                        {{ request()->routeIs('admin.orders.*') ? 'bg-green-50 text-green-700 font-bold shadow-sm' : 'hover:bg-gray-50 text-gray-700' }}">
                        <div class="flex items-center gap-4">
                            <svg class="w-5 h-5 group-hover:scale-110 transition" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 11V7a4 4 0 00-8 0v4M5 9h14l1 12H4L5 9z"/>
                            </svg>
                            <span class="text-sm font-medium">سفارشات</span>
                        </div>
                        @if($newOrdersCount > 0)

                            <div class="relative">
                                    <span class="bg-gradient-to-r from-amber-500 to-orange-600 text-white text-xs font-bold px-2.5 py-1 rounded-full shadow-lg animate-pulse">
                                        {{ $newOrdersCount > 99 ? '99+' : $newOrdersCount }}
                                    </span>
                                <!-- افکت درخشش -->
                                <span class="absolute inset-0 rounded-full bg-amber-400 opacity-40 blur-md animate-pulse"></span>
                            </div>
                        @endif
                    </a>
                </li>


                {{-- 5. تیکت‌ها --}}
                <li>
                    <a href="{{ route('admin.tickets.index') }}"
                       class="flex items-center justify-between py-3.5 px-5 rounded-xl transition-all group relative
                        {{ request()->routeIs('admin.tickets.*') ? 'bg-rose-50 text-rose-700 font-bold shadow-sm' : 'hover:bg-gray-50 text-gray-700' }}">
                        <div class="flex items-center gap-4">
                            <svg class="w-5 h-5 group-hover:scale-110 transition " fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 12h.01M12 12h.01M16 12h.01M21 12c0 4.418-4.03 8-9 8a9.863 9.863 0 01-4.255-.949L3 20l1.395-3.72C3.512 15.042 3 13.574 3 12c0-4.418 4.03-8 9-8s9 3.582 9 8z"/>
                            </svg>

                            <span class="text-sm font-medium">تیکت‌ها</span>
                        </div>
                        @if($newTickets > 0)
                            <div class="relative">
                                    <span class="bg-gradient-to-r from-amber-500 to-orange-600 text-white text-xs font-bold px-2.5 py-1 rounded-full shadow-lg animate-pulse">
                                        {{ $newTickets > 99 ? '99+' : $newTickets }}
                                    </span>
                                <!-- افکت درخشش -->
                                <span class="absolute inset-0 rounded-full bg-amber-400 opacity-40 blur-md animate-pulse"></span>
                            </div>
                        @endif
                    </a>
                </li>

                {{-- 6. نظرات محصولات --}}
                {{-- 6. نظرات محصولات --}}
                <li>
                    <a href="{{ route('admin.reviews.index') }}"
                       class="flex items-center justify-between py-3.5 px-5 rounded-xl transition-all group relative overflow-hidden
                          {{ request()->routeIs('admin.reviews.*')
                              ? 'bg-rose-50 text-rose-700 font-bold shadow-sm' : 'hover:bg-gray-50 text-gray-700'  }}">

                        <!-- آیکون و متن -->
                        <div class="flex items-center gap-4">
                            <div class="relative">
                                <svg class="w-5 h-5 transition-all duration-300 group-hover:scale-110 {{ request()->routeIs('admin.reviews.*') ? 'text-amber-700' : '' }}"
                                     fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.3"
                                          d="M8 12h.01M12 12h.01M16 12h.01M21 12c0 4.418-4.03 8-9 8a9.863 9.863 0 01-4.255-.949L3 20l1.395-3.72C3.512 15.042 3 13.574 3 12c0-4.418 4.03-8 9-8s9 3.582 9 8z"/>
                                </svg>

                            </div>
                            <span class="text-sm font-medium">نظرات محصولات</span>
                        </div>

                        <!-- بج تعداد نظرات جدید (در انتظار تأیید) -->
                        @if($newReviews > 0)
                            <div class="relative">
                                    <span class="bg-gradient-to-r from-amber-500 to-orange-600 text-white text-xs font-bold px-2.5 py-1 rounded-full shadow-lg animate-pulse">
                                        {{ $newReviews > 99 ? '99+' : $newReviews }}
                                    </span>
                                <!-- افکت درخشش -->
                                <span class="absolute inset-0 rounded-full bg-amber-400 opacity-40 blur-md animate-pulse"></span>
                            </div>
                        @endif
                    </a>
                </li>


                {{-- 6. کاربران --}}
                <li>
                    <a href="{{ route('admin.users') }}"
                       class="flex items-center gap-4 py-3.5 px-5 rounded-xl hover:bg-gray-50 text-gray-700 transition-all group">
                        <svg class="w-5 h-5 group-hover:scale-110 transition" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197M13 7a4 4 0 11-8 0 4 4 0 018 0z"/>
                        </svg>
                        <span class="text-sm font-medium">کاربران</span>
                    </a>
                </li>

                {{-- 6. رنگ و سایز --}}
                <li>
                    <a href="{{ route('admin.colors-sizes') }}"
                       class="flex items-center gap-4 py-3.5 px-5 rounded-xl hover:bg-gray-50 text-gray-700 transition-all group">
                        <svg role="img" aria-labelledby="colorsSizesIconTitle" class="w-5 h-5 group-hover:scale-110 transition" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg">
                            <title id="colorsSizesIconTitle">رنگ و سایز</title>

                            <!-- Palette (left) -->
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.6"
                                  d="M7.5 15.5c-2.5 0-4.5-2-4.5-4.5S5 6.5 7.5 6.5 12 8.5 12 11s-1.5 4.5-4.5 4.5z"/>

                            <!-- small color dots on palette -->
                            <circle cx="6.4" cy="8.3" r="0.7" fill="currentColor" stroke="none"/>
                            <circle cx="8.6" cy="7.6" r="0.7" fill="currentColor" stroke="none"/>
                            <circle cx="9.4" cy="9.6" r="0.7" fill="currentColor" stroke="none"/>

                            <!-- Ruler (right) -->
                            <rect x="13.5" y="6.5" width="6" height="11" rx="1.2" stroke-linecap="round" stroke-linejoin="round" stroke-width="1.6"/>
                            <!-- ruler ticks -->
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.6" d="M15 8.5h1M15 11h1M15 13.5h1M17 10h1M17 14h1" />

                        </svg>

                        <span class="text-sm font-medium">رنگ و سایز</span>
                    </a>
                </li>

                {{-- 7. وبلاگ --}}
                <li>
                    <a href="{{ route('admin.blog.index') }}"
                       class="flex items-center gap-4 py-3.5 px-5 rounded-xl hover:bg-gray-50 text-gray-700 transition-all group">
                        <svg class="w-5 h-5 group-hover:scale-110 transition" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 20H5a2 2 0 01-2-2V6a2 2 0 012-2h10a2 2 0 012 2v1m2 13a2 2 0 01-2-2V9m-4 9h4"/>
                        </svg>
                        <span class="text-sm font-medium">وبلاگ</span>
                    </a>
                </li>

                {{-- 8. چارت‌ها و آمار --}}
                <li>
                    <a href="{{ route('chartShow') }}"
                       class="flex items-center gap-4 py-3.5 px-5 rounded-xl hover:bg-gray-50 text-gray-700 transition-all group">
                        <svg class="w-5 h-5 group-hover:scale-110 transition" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 19v-6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2a2 2 0 002-2zm0 0V9a2 2 0 012-2h2a2 2 0 012 2v10m-6 0a2 2 0 002 2h2a2 2 0 002-2m0 0V5a2 2 0 012-2h2a2 2 0 012 2v14a2 2 0 01-2 2h-2a2 2 0 01-2-2z"/>
                        </svg>
                        <span class="text-sm font-medium">آمار و گزارش</span>
                    </a>
                </li>

                {{-- 9. فرم‌ها --}}
                <li>
                    <a href="{{ route('formShow') }}"
                       class="flex items-center gap-4 py-3.5 px-5 rounded-xl hover:bg-gray-50 text-gray-700 transition-all group">
                        <svg class="w-5 h-5 group-hover:scale-110 transition" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/>
                        </svg>
                        <span class="text-sm font-medium">فرم‌ها</span>
                    </a>
                </li>

                <li>
                    <a href="{{ route('admin.Settings') }}"
                       class="flex items-center gap-4 py-3.5 px-5 rounded-xl hover:bg-gray-50 text-gray-700 transition-all group">
                        <svg class="w-5 h-5 group-hover:scale-110 transition-transform" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                  d="M10.325 4.317c.426-1.756 2.924-1.756 3.35 0a1.724 1.724 0 002.573 1.066c1.543-.94 3.31.826 2.37 2.37a1.724 1.724 0 001.065 2.572c1.756.426 1.756 2.924 0 3.35a1.724 1.724 0 00-1.066 2.573c.94 1.543-.826 3.31-2.37 2.37a1.724 1.724 0 00-2.572 1.065c-.426 1.756-2.924 1.756-3.35 0a1.724 1.724 0 00-2.573-1.066c-1.543.94-3.31-.826-2.37-2.37a1.724 1.724 0 00-1.065-2.572c-1.756-.426-1.756-2.924 0-3.35a1.724 1.724 0 001.066-2.573c-.94-1.543.826-3.31 2.37-2.37.996.608 2.296.07 2.572-1.065z"/>
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/>
                        </svg>
                        <span class="text-sm font-medium">تنظیمات</span>
                    </a>
                </li>

            </ul>
        </nav>

        <!-- فوتر خیلی کوچک و شیک -->
        <div class="p-4 border-t border-gray-200 text-center text-xs text-gray-500 bg-gray-50">
            © {{ now()->year }} — همه حقوق محفوظ
        </div>
    </aside>
    {{-- Main content --}}
    <div class="flex-1 flex flex-col">

        {{-- Header موبایل --}}
        <header class="bg-stone-50 shadow-md p-4 flex items-center justify-center md:hidden sticky top-0 border-b border-stone-200 relative">
            <h1 class="text-lg font-bold text-stone-800">@yield('header', 'پنل مدیریت')</h1>

            <!-- دکمه همبرگر سمت راست -->
            <button @click="sidebarOpen = !sidebarOpen" class="absolute right-4 text-stone-800 focus:outline-none">
                <svg xmlns="http://www.w3.org/2000/svg" class="w-7 h-7" fill="none" viewBox="0 0 24 24"
                     stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                          d="M4 6h16M4 12h16M4 18h16" />
                </svg>
            </button>
        </header>

        {{-- Main --}}

    </div>

</div>
<main class="flex-1 p-4 md:mr-64 overflow-auto bg-stone-50 bg-[#f5f1e4]">
    @yield('content')
</main>

<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
@include('sweetalert::alert')


</body>
</html>
