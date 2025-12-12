







@extends('Admin.AdminLayout')

@section('title', 'ایجاد مقاله جدید')
@section('header', 'ایجاد مقاله جدید')

@section('content')

    <div class="p-6">
        {{-- لینک بازگشت --}}
        <a href="{{ route('admin') }}"
           class="inline-block mb-6 text-orange-600 hover:text-orange-700 hover:underline text-base md:text-lg">
            ← بازگشت به پنل مدیریت
        </a>

        {{-- عنوان و دکمه افزودن --}}
        <div class="flex flex-col sm:flex-row justify-between items-center gap-3 mb-8">
            <h2 class="text-lg md:text-2xl font-bold text-gray-800 text-center sm:text-right">
                محصولات دسته: {{ $category->name }}
            </h2>

            <a href="{{ route('product.creat', ['category_id' => $category->id]) }}"
               class="bg-orange-500 hover:bg-orange-600 text-white text-sm font-semibold py-2 px-4 rounded-lg shadow transition w-full sm:w-auto text-center">
                ➕ افزودن محصول جدید
            </a>
        </div>


        @if($products->isEmpty())
            <div class="bg-yellow-100 text-yellow-800 p-4 rounded-lg">
                هیچ محصولی در این دسته وجود ندارد.
            </div>
        @else

            <div class="relative">
                <div class="max-w-7xl mx-auto py-16 px-4 sm:px-6 lg:px-8">
                    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 xl:grid-cols-4 gap-6">
                        @foreach($products as $product)
                            <div class="bg-white rounded-lg shadow-md border border-gray-200 overflow-hidden">
                                {{-- تصویر --}}
                                <div class="relative overflow-hidden bg-gray-50 flex items-center justify-center h-52">
                                    <img src="{{  asset($product->img)  }}" alt="{{ $product->title }}"
                                         class="max-h-full max-w-full object-contain">
                                </div>

                                {{-- جزئیات --}}
                                <div class="p-4">
                                    <h3 class="text-base font-semibold text-stone-900">
                                        {{ $product->title }}
                                    </h3>

                                    <p class="mt-1 text-sm text-gray-500 line-clamp-2 min-h-[32px]">
                                        {{ $product->caption ?: ' ' }}
                                    </p>

                                    {{-- قیمت --}}
                                    <div class="flex justify-between items-center mt-3">
                                        <span class="text-orange-500 font-bold text-base">{{ number_format($product->price) }} تومان</span>
                                    </div>

                                    {{-- دکمه‌ها --}}
                                    <div class="flex flex-col sm:flex-row gap-2 mt-4">
                                        <a href="{{ route('product.update', ['id' => $product->slug]) }}"
                                           class="flex-1 bg-green-500 hover:bg-green-600 text-white text-sm font-semibold py-2 rounded-lg text-center transition-colors">
                                            ویرایش
                                        </a>

                                        <form action="{{ route('product.delete', ['id' => $product->id]) }}" method="POST"
                                              class="flex-1 delete-form">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit"
                                                    class="w-full bg-red-500 hover:bg-red-600 text-white text-sm font-semibold py-2 rounded-lg transition-colors">
                                                حذف
                                            </button>
                                        </form>




                                        <a href="{{ route('productShow.edit', ['id' => $product->id]) }}"
                                           class="flex-1 bg-blue-500 hover:bg-blue-600 text-white text-sm font-semibold py-2 rounded-lg text-center transition-colors">
                                            جزییات
                                        </a>
                                    </div>
                                </div>
                            </div>
                        @endforeach
                    </div>
                </div>
            </div>

        @endif


    </div>

    <script src="//cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <script>
        document.querySelectorAll('.delete-form').forEach(form => {
            form.addEventListener('submit', function(e) {
                e.preventDefault(); // جلوگیری از ارسال فرم به صورت مستقیم

                Swal.fire({
                    title: 'محصول حذف شود؟',
                    text: "این عملیات غیرقابل بازگشت است!",
                    icon: 'warning',
                    showCancelButton: true,
                    confirmButtonColor: '#d33',
                    cancelButtonColor: '#3085d6',
                    confirmButtonText: 'بله، حذف شود!',
                    cancelButtonText: 'لغو'
                }).then((result) => {
                    if (result.isConfirmed) {
                        form.submit(); // اگر کاربر تایید کرد، فرم ارسال شود
                    }
                });
            });
        });
    </script>
@endsection

