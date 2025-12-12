@extends('Admin.AdminLayout')




@section('title', 'مدیریت نظرات کاربران')
@section('header', 'مدیریت نظرات کاربران')

@section('content')
    <div class="max-w-7xl mx-auto px-4 py-8">
        <div class="mb-8">
            <h1 class="text-3xl font-bold text-gray-900 flex items-center gap-3">
                <svg class="w-9 h-9 text-amber-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                          d="M11.049 2.927c.3-.921 1.603-.921 1.902 0l1.519 4.674a1 1 0 00.95.69h4.915c.969 0 1.371 1.24.588 1.81l-3.976 2.888a1 1 0 00-.363 1.118l1.518 4.674c.3.922-.755 1.688-1.538 1.118l-3.976-2.888a1 1 0 00-1.176 0l-3.976 2.888c-.783.57-1.838-.197-1.538-1.118l1.518-4.674a1 1 0 00-.363-1.118l-3.976-2.888c-.784-.57-.38-1.81.588-1.81h4.914a1 1 0 00.951-.69l1.519-4.674z"/>
                </svg>
                مدیریت نظرات کاربران
            </h1>
            <p class="text-gray-600 mt-2">تعداد نظرات در انتظار تأیید:
                <span class="font-bold text-amber-600">{{ $pendingCount }}</span>
            </p>
        </div>

        <!-- کارت‌های آمار -->
        <div class="grid grid-cols-1 md:grid-cols-4 gap-5 mb-8">
            <div class="bg-white rounded-2xl shadow-sm border border-gray-100 p-6 text-center">
                <div class="text-4xl font-bold text-amber-600">{{ $pendingCount }}</div>
                <p class="text-gray-600 mt-2">در انتظار تأیید</p>
            </div>
            <div class="bg-white rounded-2xl shadow-sm border border-gray-100 p-6 text-center">
                <div class="text-4xl font-bold text-green-600">{{ $approvedCount }}</div>
                <p class="text-gray-600 mt-2">تأیید شده</p>
            </div>
            <div class="bg-white rounded-2xl shadow-sm border border-gray-100 p-6 text-center">
                <div class="text-4xl font-bold text-red-600">{{ $rejectedCount }}</div>
                <p class="text-gray-600 mt-2">رد شده</p>
            </div>
            <div class="bg-white rounded-2xl shadow-sm border border-gray-100 p-6 text-center">
                <div class="text-4xl font-bold text-blue-600">{{ $totalCount }}</div>
                <p class="text-gray-600 mt-2">کل نظرات</p>
            </div>
        </div>

        <!-- فیلتر و جستجو -->
        <div class="bg-white rounded-2xl shadow-sm border border-gray-100 p-6 mb-6">
            <form method="GET" action="{{ route('admin.reviews.index') }}" class="grid grid-cols-1 md:grid-cols-3 gap-5">
                <!-- جستجو -->
                <div>
                    <label for="search" class="block text-sm font-medium text-gray-700 mb-2">
                        جستجو در نام کاربر یا محصول
                    </label>
                    <div class="relative">
                        <input
                            type="text"
                            id="search"
                            name="search"
                            value="{{ request('search') }}"
                            placeholder="مثلاً: علی، آیفون ۱۵..."
                            class="w-full pl-12 pr-5 py-3.5 border border-gray-300 rounded-xl focus:outline-none focus:border-amber-500 focus:ring-4 focus:ring-amber-100 transition-all duration-300 placeholder-gray-400"
                        >
                        <svg class="absolute left-4 top-1/2 -translate-y-1/2 w-5 h-5 text-gray-400 pointer-events-none" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/>
                        </svg>
                    </div>
                </div>

                <!-- وضعیت نظر -->
                <div>
                    <label for="status" class="block text-sm font-medium text-gray-700 mb-2">
                        وضعیت نظر
                    </label>
                    <select
                        id="status"
                        name="status"
                        class="w-full px-5 py-3.5 border border-gray-300 rounded-xl focus:outline-none focus:border-amber-500 focus:ring-4 focus:ring-amber-100 transition-all duration-300 appearance-none bg-white"
                        style="background-image: url('data:image/svg+xml;charset=UTF-8,%3csvg xmlns=%22http://www.w3.org/2000/svg%22 viewBox=%220 0 24 24%22 fill=%22none%22 stroke=%22%236b7280%22 stroke-width=%222%22 stroke-linecap=%22round%22 stroke-linejoin=%22round%22%3e%3cpolyline points=%226 9 12 15 18 9%22%3e%3c/polyline%3e%3c/svg%3e'); background-position: left 1rem center; background-repeat: no-repeat; background-size: 1rem;"
                    >
                        <option value="" {{ !request('status') ? 'selected' : '' }}>همه نظرات</option>
                        <option value="pending" {{ request('status') === 'pending' ? 'selected' : '' }}>در انتظار تأیید</option>
                        <option value="approved" {{ request('status') === 'approved' ? 'selected' : '' }}>تأیید شده</option>
                        <option value="rejected" {{ request('status') === 'rejected' ? 'selected' : '' }}>رد شده</option>
                    </select>
                </div>

                <!-- دکمه‌ها -->
                <div class="flex items-end gap-3">
                    <button
                        type="submit"
                        class="flex-1 px-6 py-3.5 bg-gradient-to-r from-amber-500 to-orange-600 text-white font-bold rounded-xl hover:shadow-xl hover:scale-105 transition-all duration-300 flex items-center justify-center gap-2"
                    >
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/>
                        </svg>
                        اعمال فیلتر
                    </button>

                    @if(request()->hasAny(['search', 'status']))
                        <a href="{{ route('admin.reviews.index') }}"
                           class="px-5 py-3.5 bg-gray-100 text-gray-700 font-medium rounded-xl hover:bg-gray-200 transition-all duration-300 flex items-center justify-center"
                           title="حذف فیلترها">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M6 18L18 6M6 6l12 12"/>
                            </svg>
                        </a>
                    @endif
                </div>

        </form>
        </div>

        <!-- لیست نظرات -->
        <div class="bg-white rounded-2xl shadow-sm border border-gray-100 overflow-hidden">
            <div class="overflow-x-auto">
                <table class="w-full">
                    <thead class="bg-gray-50 border-b border-gray-200">
                    <tr>
                        <th class="px-6 py-4 text-right text-xs font-bold text-gray-600 uppercase tracking-wider">کاربر</th>
                        <th class="px-6 py-4 text-right text-xs font-bold text-gray-600 uppercase tracking-wider">محصول</th>
                        <th class="px-6 py-4 text-center text-xs font-bold text-gray-600 uppercase tracking-wider">امتیاز</th>
                        <th class="px-6 py-4 text-right text-xs font-bold text-gray-600 uppercase tracking-wider">نظر</th>
                        <th class="px-6 py-4 text-center text-xs font-bold text-gray-600 uppercase tracking-wider">تاریخ</th>
                        <th class="px-6 py-4 text-center text-xs font-bold text-gray-600 uppercase tracking-wider">وضعیت</th>
                        <th class="px-6 py-4 text-center text-xs font-bold text-gray-600 uppercase tracking-wider">عملیات</th>
                    </tr>
                    </thead>
                    <tbody class="divide-y divide-gray-100">
                    @forelse($reviews as $review)
                        <tr class="hover:bg-gray-50 transition" x-data="{ open: false }">
                            <td class="px-6 py-5 text-sm">
                                <div class="flex items-center gap-3">
                                    <div class="w-10 h-10 rounded-full bg-gradient-to-br from-amber-400 to-orange-600 flex items-center justify-center text-white font-bold">
                                        {{ Str::substr($review->user?->name ?? 'م', 0, 1) }}
                                    </div>
                                    <div>
                                        <p class="font-medium text-gray-900">{{ $review->user?->name ?? 'حذف شده' }}</p>
                                        <p class="text-xs text-gray-500">{{ $review->user?->phone_number ?? '-' }}</p>
                                    </div>
                                </div>
                            </td>
                            <td class="px-6 py-5 text-sm">
                                <a href="{{ route('product.show', $review->product->slug) }}" target="_blank" class="text-amber-600 hover:underline font-medium">
                                    {{ Str::limit($review->product->title ?? 'محصول حذف شده', 40) }}
                                </a>
                            </td>
                            <td class="px-6 py-5 text-center">
                                <div class="flex justify-center gap-1">
                                    @for($i = 1; $i <= 5; $i++)
                                        <svg class="w-5 h-5 {{ $i <= $review->rating ? 'text-amber-500' : 'text-gray-300' }}" fill="currentColor" viewBox="0 0 20 20">
                                            <path d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.286 3.953a1 1 0 00.95.69h4.163c.969 0 1.371 1.24.588 1.81l-3.37 2.448a1 1 0 00-.364 1.118l1.287 3.953c.3.921-.755 1.688-1.538 1.118l-3.37-2.448a1 1 0 00-1.176 0l-3.37 2.448c-.783.57-1.838-.197-1.538-1.118l1.287-3.953a1 1 0 00-.364-1.118L2.35 9.38c-.784-.57-.38-1.81.588-1.81h4.163a1 1 0 00.95-.69l1.286-3.953z"/>
                                        </svg>
                                    @endfor
                                </div>
                            </td>
                            <td class="px-6 py-5 text-sm text-gray-700 max-w-xs">
                                <p class="line-clamp-2" x-on:click="open = !open">
                                    {{ $review->comment ?? '— بدون نظر —' }}
                                </p>
                                <p x-show="open" class="mt-3 text-gray-600 bg-gray-50 p-4 rounded-xl text-xs leading-relaxed">
                                    {{ $review->comment ?? 'بدون متن' }}
                                </p>
                            </td>
                            <td class="px-6 py-5 text-xs text-gray-500 text-center">
                                {{ $review->created_at->translatedFormat('d F Y') }}
                                <br>
                                <span class="text-xs">{{ $review->created_at->diffForHumans() }}</span>
                            </td>
                            <td class="px-6 py-5 text-center">
                                @if(!$review->approved)
                                    <span class="px-3 py-1 rounded-full text-xs font-medium bg-amber-100 text-amber-800">
                                        در انتظار تأیید
                                    </span>
                                @elseif($review->approved == 1)
                                    <span class="px-3 py-1 rounded-full text-xs font-medium bg-green-100 text-green-800">
                                        تأیید شده
                                    </span>
                                @else
                                    <span class="px-3 py-1 rounded-full text-xs font-medium bg-red-100 text-red-800">
                                        رد شده
                                    </span>
                                @endif
                            </td>
                            <td class="px-6 py-5 text-center">
                                <div class="flex justify-center gap-2">
                                    @if(!$review->approved)
                                        <form action="{{ route('admin.reviews.approve', $review) }}" method="POST" class="inline">
                                            @csrf @method('PATCH')
                                            <button class="p-2 bg-green-100 text-green-700 rounded-lg hover:bg-green-200 transition">
                                                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/>
                                                </svg>
                                            </button>
                                        </form>
                                    @endif

                                    <form action="{{ route('admin.reviews.destroy', $review) }}" method="POST" class="inline">
                                        @csrf @method('DELETE')
                                        <button onclick="return confirm('مطمئنی می‌خوای این نظر رو حذف کنی؟')"
                                                class="p-2 bg-red-100 text-red-700 rounded-lg hover:bg-red-200 transition">
                                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/>
                                            </svg>
                                        </button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="7" class="text-center py-16 text-gray-500">
                                <svg class="w-20 h-20 mx-auto mb-4 text-gray-300" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M20 13V6a2 2 0 00-2-2H6a2 2 0 00-2 2v7m16 0v5a2 2 0 01-2 2H6a2 2 0 01-2-2v-5m16 0h-2.586a1 1 0 00-.707.293l-2.414 2.414a1 1 0 01-.707.293h-3.172a1 1 0 01-.707-.293l-2.414-2.414A1 1 0 006.586 13H4"/>
                                </svg>
                                <p class="text-xl">هیچ نظری یافت نشد</p>
                            </td>
                        </tr>
                    @endforelse
                    </tbody>
                </table>
            </div>

            <!-- صفحه‌بندی -->
            <div class="px-6 py-4 border-t border-gray-200">
                {{ $reviews->links() }}
            </div>
        </div>
    </div>
@endsection
