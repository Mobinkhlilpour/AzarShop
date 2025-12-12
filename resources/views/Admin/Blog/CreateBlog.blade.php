
@extends('Admin.AdminLayout')

@section('title', 'ایجاد مقاله جدید')
@section('header', 'ایجاد مقاله جدید')

@section('content')
    <main class="flex-1  md:ml-64 overflow-auto">
        <div class="bg-white p-10 rounded-3xl shadow-xl border border-stone-200 mb-20">

            {{-- پیام موفقیت --}}
            @if(session('success'))
                <div class="mb-6 bg-green-100 text-green-800 px-5 py-3 rounded-xl shadow-sm flex items-center gap-3">
                    ✅ {{ session('success') }}
                </div>
            @endif

            <form action="{{ route('admin.blog.store') }}" method="POST" enctype="multipart/form-data" class="space-y-6">
                @csrf

                {{-- عنوان --}}
                <div>
                    <label for="title" class="block text-sm font-semibold text-stone-700 mb-2">عنوان مقاله</label>
                    <input type="text" id="title" name="title" placeholder="عنوان مقاله را وارد کنید..."
                           value="{{ old('title') }}"
                           class="w-full border border-stone-300 rounded-xl px-4 py-3 focus:ring-2 focus:ring-amber-500 focus:border-amber-500 outline-none transition-all duration-200 hover:shadow-sm">
                    @error('title')
                    <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                    @enderror
                </div>

                {{-- تصویر شاخص --}}
                <div>
                    <label for="image" class="block text-sm font-semibold text-stone-700 mb-2">تصویر شاخص</label>
                    <input type="file" id="image" name="image"
                           class="w-full border border-stone-300 rounded-xl px-4 py-3 bg-stone-50 hover:bg-stone-100 focus:ring-2 focus:ring-amber-500 transition-all cursor-pointer">
                    @error('image')
                    <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                    @enderror
                </div>

                {{-- توضیح کوتاه --}}
                <div>
                    <label for="excerpt" class="block text-sm font-semibold text-stone-700 mb-2">توضیح کوتاه</label>
                    <textarea id="excerpt" name="excerpt" rows="3" placeholder="توضیح کوتاهی درباره مقاله..."
                              class="w-full border border-stone-300 rounded-xl px-4 py-3 focus:ring-2 focus:ring-amber-500 outline-none transition-all duration-200 hover:shadow-sm">{{ old('excerpt') }}</textarea>
                    @error('excerpt')
                    <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                    @enderror
                </div>

                {{-- محتوای مقاله --}}
                <div>
                    <label for="content" class="block text-sm font-semibold text-stone-700 mb-2">محتوای مقاله</label>
                    <textarea id="content" name="content" rows="8" placeholder="متن کامل مقاله را اینجا وارد کنید..."
                              class="w-full border border-stone-300 rounded-xl px-4 py-3 focus:ring-2 focus:ring-amber-500 outline-none transition-all duration-200 hover:shadow-sm">{{ old('content') }}</textarea>
                    @error('content')
                    <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                    @enderror
                </div>

                {{-- دکمه ثبت --}}
                <div class="text-center pt-6">
                    <button type="submit"
                            class="bg-amber-500 hover:bg-amber-600 text-white font-semibold px-10 py-3 rounded-2xl shadow-lg hover:shadow-xl transition-all duration-300">
                        💾 ذخیره مقاله
                    </button>
                </div>

            </form>
        </div>
    </main>

@endsection
