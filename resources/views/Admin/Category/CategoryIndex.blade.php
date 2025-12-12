@extends('Admin.AdminLayout')

@section('title', 'مدیریت دسته‌بندی‌ها')

@section('content')
    <div class="p-6">
        <h1 class="text-2xl font-bold mb-4">مدیریت دسته‌بندی‌ها</h1>

        <a href="{{ route('category.creat') }}" class="mb-4 inline-block px-4 py-2 bg-green-500 text-white rounded hover:bg-green-600">
            + افزودن دسته جدید
        </a>

        <div class="bg-white shadow rounded p-4">
            <ul class="space-y-1">
                @foreach($categories as $category)
                    @include('Admin.Category.Category-Item', ['category' => $category, 'level' => 0])
                @endforeach
            </ul>
        </div>
    </div>
@endsection
