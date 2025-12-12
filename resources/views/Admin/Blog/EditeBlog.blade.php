


@extends('Admin.AdminLayout')

@section('title', 'ویرایش مقاله')
@section('header', 'ویرایش مقاله')

@section('content')
    <div class="max-w-3xl mx-auto bg-white p-8 rounded-2xl shadow-md border border-stone-200 mb-20">

        {{-- پیام خطا --}}
        @if($errors->any())
            <div class="bg-red-100 text-red-700 px-4 py-2 rounded-lg mb-6">
                <ul class="list-disc list-inside text-sm">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        {{-- فرم ویرایش مقاله --}}
        <form action="{{ route('admin.blog.update', $post->id) }}" method="POST" enctype="multipart/form-data">
            @csrf
            @method('PUT')

            {{-- عنوان --}}
            <div class="mb-6">
                <label class="block mb-2 font-semibold text-stone-700">عنوان مقاله</label>
                <input type="text" name="title" value="{{ old('title', $post->title) }}"
                       class="w-full border border-stone-300 rounded-xl px-4 py-2 focus:ring-2 focus:ring-amber-500 outline-none">
            </div>

            {{-- توضیح کوتاه --}}
            <div class="mb-6">
                <label class="block mb-2 font-semibold text-stone-700">توضیح کوتاه</label>
                <textarea name="excerpt" rows="3"
                          class="w-full border border-stone-300 rounded-xl px-4 py-2 focus:ring-2 focus:ring-amber-500 outline-none">{{ old('excerpt', $post->excerpt) }}</textarea>
            </div>

            {{-- متن اصلی --}}
            <div class="mb-6">
                <label class="block mb-2 font-semibold text-stone-700">محتوای مقاله</label>
                <textarea name="content" rows="8"
                          class="w-full border border-stone-300 rounded-xl px-4 py-2 focus:ring-2 focus:ring-amber-500 outline-none">{{ old('content', $post->content) }}</textarea>
            </div>

            {{-- تصویر فعلی --}}
            <div class="mb-6">
                <label class="block mb-2 font-semibold text-stone-700">تصویر فعلی</label>
                @if($post->image)
                    <img src="{{ asset( $post->image) }}" alt="{{ $post->title }}"
                         class="w-32 h-32 object-cover rounded-xl shadow-md mb-3 border border-stone-200">
                @else
                    <p class="text-gray-500 text-sm">تصویری آپلود نشده است.</p>
                @endif
            </div>

            {{-- تصویر جدید --}}
            <div class="mb-6">
                <label class="block mb-2 font-semibold text-stone-700">تغییر تصویر (اختیاری)</label>
                <input type="file" name="image" accept="image/*"
                       class="block w-full border border-stone-300 rounded-xl px-4 py-2 bg-gray-50 cursor-pointer focus:ring-2 focus:ring-amber-500">
            </div>

            {{-- دکمه‌ها --}}
            <div class="flex justify-between mt-8">
                <a href="{{ route('admin.blog.index') }}"
                   class="px-6 py-2 rounded-xl bg-gray-200 hover:bg-gray-300 text-stone-700 font-medium shadow-sm transition-all">
                    بازگشت
                </a>

                <button type="submit"
                        class="px-6 py-2 rounded-xl bg-amber-500 hover:bg-amber-600 text-white font-medium shadow transition-all">
                    💾 به‌روزرسانی مقاله
                </button>
            </div>

        </form>
    </div>
@endsection
