@extends('Admin.AdminLayout')

@section('title', 'مدیریت محصولات')
@section('header', 'مدیریت محصولات')

@section('content')
    <div class="min-h-screen bg-gray-50 py-8">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">

            <!-- هدر + دکمه افزودن محصول -->
            <div class="bg-white rounded-2xl shadow-xl border border-gray-200 overflow-hidden mb-8">
                <div class="bg-gradient-to-r from-indigo-600 to-purple-600 text-white p-8 text-center">
                    <h1 class="text-4xl font-black mb-4">مدیریت محصولات فروشگاه</h1>
                    <p class="text-indigo-100 text-lg mb-6">همه محصولات خود را مدیریت کنید</p>

                    <!-- دکمه افزودن محصول جدید — بزرگ و جذاب -->
                    <a href="{{ route('product.creat') }}"
                       class="inline-flex items-center gap-4 bg-white text-indigo-700 hover:text-indigo-800 font-black text-2xl px-12 py-6 rounded-3xl shadow-2xl transition-all transform hover:scale-110 hover:shadow-3xl border-4 border-indigo-100">
                        <svg class="w-12 h-12" fill="currentColor" viewBox="0 0 20 20">
                            <path fill-rule="evenodd" d="M10 3a1 1 0 011 1v5h5a1 1 0 110 2h-5v5a1 1 0 11-2 0v-5H4a1 1 0 110-2h5V4a1 1 0 011-1z" clip-rule="evenodd"></path>
                        </svg>
                        افزودن محصول جدید
                    </a>
                </div>
            </div>

            <!-- فرم جستجو و فیلتر -->
            <div class="bg-white rounded-2xl shadow-lg border border-gray-200 p-6 mb-8">
                <form method="GET" action="{{ route('admin.products.showall') }}" class="grid grid-cols-1 md:grid-cols-4 gap-4 items-end">
                    <div>
                        <label class="block text-sm font-bold text-gray-700 mb-2">جستجو در نام محصول</label>
                        <input type="text" name="search" value="{{ request('search') }}" placeholder="مثلاً: تیشرت مشکی"
                               class="w-full px-4 py-3 border border-gray-300 rounded-xl focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500 outline-none">
                    </div>

                    <div>
                        <label class="block text-sm font-bold text-gray-700 mb-2">دسته‌بندی</label>
                        <select name="category_id" class="w-full px-4 py-3 border border-gray-300 rounded-xl focus:ring-2 focus:ring-indigo-500 outline-none">
                            <option value="">همه دسته‌ها</option>
                            @foreach($categories as $category)
                                <option value="{{ $category->id }}" {{ request('category_id') == $category->id ? 'selected' : '' }}>
                                    {{ $category->name }}
                                </option>
                            @endforeach
                        </select>
                    </div>

                    <div class="flex gap-3">
                        <button type="submit"
                                class="w-full bg-indigo-600  text-white font-bold py-3 px-8 rounded-xl transition shadow-lg">
                            جستجو
                        </button>

                        @if(request()->hasAny(['search', 'category_id']))
                            <a href="{{ route('admin.products.showall') }}"
                               class="w-full bg-white text-black font-bold py-3 px-8 rounded-xl text-center transition shadow-lg">
                                پاک کردن فیلتر
                            </a>
                        @endif
                    </div>
                </form>
            </div>

            <!-- جدول محصولات — فوق‌العاده تمیز و ریسپانسیو -->
            <div class="bg-white rounded-2xl shadow-xl border border-gray-200 overflow-hidden">
                <div class="overflow-x-auto">
                    <table class="w-full text-sm text-gray-700">
                        <thead class="bg-gradient-to-r from-gray-100 to-gray-200 text-gray-800 font-bold">
                        <tr>
                            <th class="px-6 py-4 text-right">#</th>
                            <th class="px-6 py-4 text-right">تصویر</th>
                            <th class="px-6 py-4 text-right">نام محصول</th>
                            <th class="px-6 py-4 text-right">قیمت</th>
                            <th class="px-6 py-4 text-right">دسته‌بندی</th>
                            <th class="px-6 py-4 text-right">موجودی</th>
                            <th class="px-6 py-4 text-right">وضعیت</th>
                            <th class="px-6 py-4 text-center">عملیات</th>
                        </tr>
                        </thead>
                        <tbody class="divide-y divide-gray-200">
                        @forelse($products as $product)
                            <tr class="hover:bg-gray-50 transition">
                                <td class="px-6 py-4 text-center font-medium">{{ $product->id }}</td>
                                <td class="px-6 py-4">
                                    @if($product->images->first())
                                        <img src="{{ asset($product->images->first()->image) }}"
                                             alt="{{ $product->title }}"
                                             class="w-16 h-16 object-cover rounded-lg mx-auto shadow">
                                    @else
                                        <div class="w-16 h-16 bg-gray-200 border-2 border-dashed rounded-lg mx-auto flex items-center justify-center">
                                            <span class="text-gray-400 text-xs">بدون تصویر</span>
                                        </div>
                                    @endif
                                </td>
                                <td class="px-6 py-4 font-bold text-indigo-700">
                                    {{ $product->title }}
                                    <small class="block text-gray-500 text-xs mt-1">
                                        {{ Str::limit($product->description, 60) }}
                                    </small>
                                </td>
                                <td class="px-6 py-4 font-bold text-green-600">
                                    {{ number_format($product->price) }} تومان
                                </td>
                                <td class="px-6 py-4 text-center">
                                    <span class="px-3 py-1 bg-indigo-100 text-indigo-800 rounded-full text-xs font-bold">
                                        {{ $product->category->name ?? 'بدون دسته' }}
                                    </span>
                                </td>
                                <td class="px-6 py-4 text-center">
                                    @if($product->stock > 0)
                                        <span class="px-4 py-2 bg-green-100 text-green-800 rounded-full font-bold text-sm">
                                           {{ $product->stock }}
                                        </span>
                                    @else
                                        <span class="px-4 py-2 bg-red-100 text-red-800 rounded-full font-bold text-sm">
                                            ناموجود
                                        </span>
                                    @endif
                                </td>
                                <td class="px-6 py-4 text-center">
                                    @if($product->status > 0)
                                        <span class="px-4 py-2 bg-green-100 text-green-800 rounded-full font-bold text-sm">
                                            فعال
                                        </span>
                                    @else
                                        <span class="px-4 py-2 bg-red-100 text-red-800 rounded-full font-bold text-sm">
                                            غیر فعال
                                        </span>
                                    @endif
                                </td>
                                <td class="px-6 py-4 text-center space-y-2 sm:space-y-0 sm:space-x-3">
                                    <a href="{{ route('product.update', $product->slug) }}"
                                       class="inline-block bg-blue-600 hover:bg-blue-700 text-white px-5 py-2 rounded-lg font-bold transition shadow">
                                        ویرایش
                                    </a>

                                    <form action="{{ route('product.delete', $product) }}" method="POST" class="inline">
                                        @csrf @method('DELETE')
                                        <button type="submit"
                                                onclick="return confirm('این محصول برای همیشه حذف شود؟')"
                                                class="bg-red-600 hover:bg-red-700 text-white px-5 py-2 rounded-lg font-bold transition shadow">
                                            حذف
                                        </button>
                                    </form>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="7" class="text-center py-12 text-gray-500 text-lg">
                                    هنوز محصولی اضافه نشده است.
                                    <a href="{{ route('product.creat') }}" class="text-indigo-600 hover:underline font-bold">
                                        اولین محصول را همین حالا اضافه کنید
                                    </a>
                                </td>
                            </tr>
                        @endforelse
                        </tbody>
                    </table>
                </div>

                <!-- صفحه‌بندی -->
                @if($products->hasPages())
                    <div class="bg-white/70 backdrop-blur-sm rounded-2xl shadow-lg border border-gray-100 px-6 py-5 mt-10">

                        <div class="flex flex-col sm:flex-row items-center justify-between gap-5">

                            <!-- نمایش وضعیت فعلی (اختیاری، ولی قشنگ) -->
                            <div class="text-gray-600 font-medium">
                                صفحه <span class="text-indigo-600 font-bold">{{ $products->currentPage() }}</span>
                                از <span class="text-purple-600 font-bold">{{ $products->lastPage() }}</span>
                            </div>

                            <!-- پیجینیشن اصلی -->
                            <div class="flex items-center gap-3">

                                <!-- دکمه قبلی -->
                                @if($products->onFirstPage())
                                    <span class="px-5 py-3 bg-gray-100 text-gray-400 rounded-xl cursor-not-allowed">
                                                                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/>
                                        </svg>
                                    </span>
                                @else
                                    <a href="{{ $products->previousPageUrl() }}"
                                       class="px-5 py-3 bg-gradient-to-r from-indigo-500 to-purple-500 text-white rounded-xl shadow-md hover:shadow-lg hover:scale-105 transition flex items-center gap-2">
                                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/>
                                        </svg>
                                        قبلی
                                    </a>
                                @endif

                                <!-- شماره صفحات (فقط چند تا نزدیک به صفحه فعلی) -->
                                <div class="hidden sm:flex items-center gap-2">
                                    @foreach($products->getUrlRange(max(1, $products->currentPage() - 2), min($products->lastPage(), $products->currentPage() + 2)) as $page => $url)
                                        @if($page == $products->currentPage())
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
                                    {{ $products->currentPage() }} / {{ $products->lastPage() }}
                                </div>

                                <!-- دکمه بعدی -->
                                @if($products->hasMorePages())
                                    <a href="{{ $products->nextPageUrl() }}"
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

        </div>
    </div>
@endsection
