





@extends('Admin.AdminLayout')

@section('title', 'نمایش کاربر ها')
@section('header', 'نمایش کاربر ها')

@section('content')
    <div class="p-6 bg-white rounded-xl shadow">
        <h2 class="text-xl font-bold mb-4">مدیریت کاربران</h2>


        <form method="GET" action="{{ route('admin.users') }}"
              class="mb-4 flex flex-col sm:flex-row items-center gap-3">

            <input type="text"
                   name="search"
                   value="{{ request('search') }}"
                   placeholder="جستجو بر اساس نام یا شماره"
                   class="border p-2 rounded w-full sm:w-1/2">

            <button class="bg-orange-500 text-white px-4 py-2 rounded w-full sm:w-auto text-center flex-none">
                جستجو
            </button>

            @if(request('search'))
                <a href="{{ route('admin.users') }}"
                   class="bg-gray-500 text-white px-4 py-2 rounded w-full sm:w-auto text-center flex-none hover:bg-gray-600 transition">
                    نمایش همه
                </a>
            @endif

        </form>






        @if(session('success'))
            <div class="bg-green-100 text-green-700 p-3 rounded mb-3">{{ session('success') }}</div>
        @endif


        <div class="overflow-x-auto">
            <table class="w-full border-collapse">
                <thead>
                <tr class="bg-gray-100 text-gray-700">
                    <th class="p-3 border">#</th>
                    <th class="p-3 border">نام</th>
                    <th class="p-3 border">ایمیل</th>
                    <th class="p-3 border">نقش</th>

                    <th class="p-3 border">عملیات</th>
                </tr>
                </thead>
                <tbody>
                @foreach($users as $user)
                    <tr class="text-center border-b">
                        <td class="p-3 border">{{ $user->id }}</td>
                        <td class="p-3 border">{{ $user->name }}</td>
                        <td class="p-3 border">{{ $user->phone_number }}</td>
                        <td class="p-3 border">{{ $user->is_manager }}</td>

                        <td class="p-3 border flex justify-center gap-2">
                            <a href="{{ route('admin.users.info', $user) }}" class="px-3 py-1 bg-green-500 text-white rounded">جزییات</a>
                            <a href="{{ route('admin.users.edit', $user->id) }}" class="px-3 py-1 bg-blue-500 text-white rounded">ویرایش</a>
                            <form action="{{ route('admin.users.delete', $user->id) }}" method="POST">
                                @csrf
                                @method('DELETE')
                                <button class="px-3 py-1 bg-red-500 text-white rounded" onclick="return confirm('حذف شود؟')">حذف</button>
                            </form>
                        </td>
                    </tr>
                @endforeach
                </tbody>
            </table>
        </div>


        @if($users->hasPages())
            <div class="bg-white/70 backdrop-blur-sm rounded-2xl shadow-lg border border-gray-100 px-6 py-5 mt-10">

                <div class="flex flex-col sm:flex-row items-center justify-between gap-5">

                    <!-- نمایش وضعیت فعلی (اختیاری، ولی قشنگ) -->
                    <div class="text-gray-600 font-medium">
                        صفحه <span class="text-indigo-600 font-bold">{{ $users->currentPage() }}</span>
                        از <span class="text-purple-600 font-bold">{{ $users->lastPage() }}</span>
                    </div>

                    <!-- پیجینیشن اصلی -->
                    <div class="flex items-center gap-3">

                        <!-- دکمه قبلی -->
                        @if($users->onFirstPage())
                            <span class="px-5 py-3 bg-gray-100 text-gray-400 rounded-xl cursor-not-allowed">
                                                                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/>
                                        </svg>
                                    </span>
                        @else
                            <a href="{{ $users->previousPageUrl() }}"
                               class="px-5 py-3 bg-gradient-to-r from-indigo-500 to-purple-500 text-white rounded-xl shadow-md hover:shadow-lg hover:scale-105 transition flex items-center gap-2">
                                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/>
                                </svg>
                                قبلی
                            </a>
                        @endif

                        <!-- شماره صفحات (فقط چند تا نزدیک به صفحه فعلی) -->
                        <div class="hidden sm:flex items-center gap-2">
                            @foreach($users->getUrlRange(max(1, $users->currentPage() - 2), min($users->lastPage(), $users->currentPage() + 2)) as $page => $url)
                                @if($page == $users->currentPage())
                                    <span class="w-12 h-12 bg-gradient-to-r from-indigo-600 to-purple-600 text-white font-bold rounded-xl shadow-lg flex items-center justify-center">
                                                    {{ $page }}
                                            </span>
                                @else
                                    <a href="{{ $url }}"
                                       class="w-12 h-12 bg-white text-indigo-600 font-semibold rounded-xl shadow hover:bg-indigo-100 hover:shadow-md hover:scale-110 transition flex items-center justify-center">
                                        {{ $page }}
                                    </a>
                                @endif
                            @endforeach
                        </div>

                        <!-- نمایش ساده در موبایل -->
                        <div class="sm:hidden text-lg font-bold text-indigo-600">
                            {{ $users->currentPage() }} / {{ $users->lastPage() }}
                        </div>

                        <!-- دکمه بعدی -->
                        @if($users->hasMorePages())
                            <a href="{{ $users->nextPageUrl() }}"
                               class="px-5 py-3 bg-gradient-to-r from-indigo-500 to-purple-500 text-white rounded-xl shadow-md hover:shadow-lg hover:scale-105 transition flex items-center gap-2">
                                بعدی
                                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"/>
                                </svg>
                            </a>
                        @else
                            <span class="px-5 py-3 bg-gray-100 text-gray-400 rounded-xl cursor-not-allowed flex items-center gap-2">
                                        بعدی
                                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"/>
                                        </svg>
                                    </span>
                        @endif

                    </div>
                </div>
            </div>
        @endif
    </div>
@endsection
