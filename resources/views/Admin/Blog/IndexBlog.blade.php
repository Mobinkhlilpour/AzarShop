


@extends('Admin.AdminLayout')

@section('title', 'نمایش مقاله ها')
@section('header', 'نمایش مقاله ها')

@section('content')
    <div class="max-w-6xl mx-auto bg-white p-6 md:p-8 rounded-2xl shadow-md border border-stone-200 mb-20">

        {{-- پیام موفقیت --}}
        @if(session('success'))
            <div class="mb-6 bg-green-100 text-green-800 px-4 py-2 rounded-lg text-sm md:text-base">
                {{ session('success') }}
            </div>
        @endif

        {{-- هدر و دکمه افزودن مقاله --}}
        <div class="flex flex-col sm:flex-row justify-between items-center gap-3 mb-6">
            <h2 class="text-lg md:text-xl font-bold text-stone-700 text-center sm:text-right">لیست مقالات</h2>
            <a href="{{ route('admin.blog.create') }}"
               class="bg-amber-500 hover:bg-amber-600 text-white px-4 md:px-5 py-2 rounded-xl shadow transition-all text-sm md:text-base w-full sm:w-auto text-center">
                + مقاله جدید
            </a>
        </div>

        {{-- جدول --}}
        <div class="overflow-x-auto rounded-lg border border-stone-200">
            <table class="min-w-full text-sm md:text-base border-collapse">
                <thead class="bg-stone-100 text-stone-700">
                <tr>
                    <th class="p-3 text-center">#</th>
                    <th class="p-3 text-right">عنوان</th>
                    <th class="p-3 text-center">تاریخ</th>
                    <th class="p-3 text-center">تصویر</th>
                    <th class="p-3 text-center">عملیات</th>
                </tr>
                </thead>
                <tbody>
                @forelse($posts as $index => $post)
                    <tr class="border-b hover:bg-stone-50 transition-colors">
                        <td class="p-3 text-center">{{ $index + 1 }}</td>
                        <td class="p-3 break-words max-w-[200px]">{{ $post->title }}</td>
                        <td class="p-3 text-center whitespace-nowrap">{{ jdate($post->created_at)->format('Y/m/d') }}</td>
                        <td class="p-3 text-center">
                            @if($post->image)
                                <img src="{{ asset( $post->image) }}" alt="{{ $post->title }}"
                                     class="w-12 h-12 md:w-16 md:h-16 object-cover rounded-xl mx-auto">
                            @else
                                <span class="text-gray-400 text-xs">—</span>
                            @endif
                        </td>
                        <td class="p-3 text-center">
                            <div class="flex flex-wrap justify-center gap-2 md:gap-3">
                                {{-- ویرایش --}}
                                <a href="{{ route('admin.blog.edit', $post->id) }}"
                                   class="bg-blue-500 hover:bg-blue-600 text-white px-3 md:px-4 py-1.5 md:py-2 rounded-lg shadow text-xs md:text-sm transition-all">
                                    ویرایش
                                </a>
                                {{-- حذف --}}
                                <form id="delete-form-{{ $post->id }}" action="{{ route('admin.blog.destroy', $post->id) }}" method="POST">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit"
                                            class="bg-red-500 hover:bg-red-600 text-white px-3 md:px-4 py-1.5 md:py-2 rounded-lg shadow text-xs md:text-sm transition-all">
                                        حذف
                                    </button>
                                </form>
                            </div>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="5" class="text-center text-gray-500 py-6">هیچ مقاله‌ای ثبت نشده است 🐝</td>
                    </tr>
                @endforelse
                </tbody>
            </table>
        </div>

        {{-- صفحه‌بندی --}}
        <div class="mt-8">
            {{ $posts->links('pagination::tailwind') }}
        </div>

    </div>

@endsection
