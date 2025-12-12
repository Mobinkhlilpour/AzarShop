@extends('Admin.AdminLayout')

@section('title', 'ایجاد محصول جدید')
@section('header', 'ایجاد محصول جدید')

@section('content')
    <div class="min-h-screen bg-gray-50 py-8 px-4">
        <div class="max-w-6xl mx-auto">

            <div class="bg-white rounded-3xl shadow-2xl border border-gray-200 overflow-hidden">
                <div class="bg-gradient-to-r from-indigo-600 to-purple-600 text-white p-8 text-center">
                    <h1 class="text-4xl font-black mb-3">ثبت محصول جدید</h1>
                    <p class="text-indigo-100 text-lg">همه اطلاعات محصول را وارد کنید</p>
                </div>

                <div class="p-8">
                    <form method="POST" action="{{ route('product.creat') }}" enctype="multipart/form-data" class="space-y-10">
                        @csrf

                        <!-- پیام خطا -->
                        @if ($errors->any())
                            <div class="p-5 bg-red-100 border-2 border-red-300 text-red-700 rounded-2xl font-bold text-lg">
                                <ul class="list-disc list-inside space-y-1">
                                    @foreach ($errors->all() as $error)
                                        <li>{{ $error }}</li>
                                    @endforeach
                                </ul>
                            </div>
                        @endif

                        <!-- ردیف اول -->
                        <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
                            <div>
                                <label class="block text-gray-700 font-bold mb-2">عنوان محصول *</label>
                                <input type="text" name="title" value="{{ old('title') }}" required
                                       class="w-full px-5 py-4 border-2 border-gray-300 rounded-xl focus:border-indigo-500 focus:ring-4 outline-none text-lg"
                                       placeholder="مثلاً: تیشرت نخی مشکی">
                            </div>

                            <div>
                                <label class="block text-gray-700 font-bold mb-2">دسته‌بندی *</label>
                                <select name="category_id" required
                                        class="w-full px-5 py-4 border-2 border-gray-300 rounded-xl focus:border-indigo-500 focus:ring-4 outline-none text-lg">
                                    <option value="">انتخاب کنید</option>
                                    @foreach($categories->where('parent_id', null) as $cat)
                                        <option value="{{ $cat->id }}">{{ $cat->name }}</option>
                                        @foreach($cat->children as $child)
                                            <option value="{{ $child->id }}">└── {{ $child->name }}</option>
                                        @endforeach
                                    @endforeach
                                </select>
                            </div>

                            <div>
                                <label class="block text-gray-700 font-bold mb-2">برند</label>
                                <input type="text" name="brand" value="{{ old('brand') }}"
                                       class="w-full px-5 py-4 border-2 border-gray-300 rounded-xl focus:border-indigo-500 focus:ring-4 outline-none text-lg"
                                       placeholder="مثل: نایکی، آدیداس">
                            </div>
                        </div>

                        <!-- توضیحات -->
                        <div>
                            <label class="block text-gray-700 font-bold mb-2">توضیحات محصول</label>
                            <textarea name="description" rows="5"
                                      class="w-full px-5 py-4 border-2 border-gray-300 rounded-xl focus:border-indigo-500 focus:ring-4 outline-none text-lg"
                                      placeholder="جنس، کاربرد، ویژگی‌های خاص و ...">{{ old('description') }}</textarea>
                        </div>

                        <!-- جنسیت، وضعیت، قیمت‌ها -->
                        <div class="grid grid-cols-1 md:grid-cols-4 gap-6">
                            <div>
                                <label class="block text-gray-700 font-bold mb-2">جنسیت</label>
                                <select name="gender" class="w-full px-5 py-4 border-2 border-gray-300 rounded-xl">
                                    <option value="مردانه و زنانه">مردانه و زنانه</option>
                                    <option value="مردانه">مردانه</option>
                                    <option value="زنانه">زنانه</option>
                                    <option value="بچگانه">بچگانه</option>
                                </select>
                            </div>

                            <div>
                                <label class="block text-gray-700 font-bold mb-2">وضعیت</label>
                                <select name="status" class="w-full px-5 py-4 border-2 border-gray-300 rounded-xl">
                                    <option value="1">فعال</option>
                                    <option value="0">غیرفعال</option>
                                </select>
                            </div>

                            <div>
                                <label class="block text-gray-700 font-bold mb-2">قیمت (تومان) *</label>
                                <input type="text" name="price" id="price" value="{{ old('price') }}" required
                                       class="w-full px-5 py-4 border-2 border-gray-300 rounded-xl font-mono text-lg"
                                       placeholder="250,000">
                            </div>

                            <div>
                                <label class="block text-gray-700 font-bold mb-2">قیمت تخفیف</label>
                                <input type="text" name="discount_price" id="discount_price" value="{{ old('discount_price') }}"
                                       class="w-full px-5 py-4 border-2 border-gray-300 rounded-xl font-mono text-lg"
                                       placeholder="199,000">
                            </div>
                        </div>

                        <!-- رنگ‌ها -->
                        <div>
                            <label class="block text-gray-700 font-bold mb-4 text-lg">رنگ محصول</label>
                            <div class="grid grid-cols-4 sm:grid-cols-6 md:grid-cols-8 lg:grid-cols-10 gap-4">
                                @foreach($colors as $color)
                                    <label class="cursor-pointer">
                                        <input type="checkbox" name="colors[]" value="{{ $color->id }}" class="hidden peer">
                                        <div class="p-4 rounded-2xl border-2 border-gray-200 peer-checked:border-indigo-600 peer-checked:bg-indigo-50 transition text-center">
                                            <div class="w-12 h-12 rounded-full mx-auto mb-2 shadow" style="background: {{ $color->hex }}"></div>
                                            <span class="text-sm font-medium">{{ $color->name }}</span>
                                        </div>
                                    </label>
                                @endforeach
                            </div>
                        </div>

                        <!-- سایزها -->
                        <div>
                            <label class="block text-gray-700 font-bold mb-4 text-lg">سایزها</label>
                            <div class="flex flex-wrap gap-4">
                                @foreach($sizes as $size)
                                    <label class="cursor-pointer">
                                        <input type="checkbox" name="sizes[]" value="{{ $size->id }}" class="hidden peer">
                                        <div class="px-8 py-4 rounded-xl border-2 border-gray-300 peer-checked:border-indigo-600 peer-checked:bg-indigo-50 transition font-bold text-lg">
                                            {{ $size->name }}
                                        </div>
                                    </label>
                                @endforeach
                            </div>

                            <!-- موجودی -->
                            <div class="max-w-xs">
                                <label class="block text-gray-700 font-bold mb-2">موجودی *</label>
                                <input type="number" name="stock" value="{{ old('stock', 0) }}" min="0" required
                                       class="w-full px-5 py-4 border-2 border-gray-300 rounded-xl text-lg">
                            </div>

                            <!-- ویژگی‌های دینامیک (جدید!) -->
                            <div class="m-4 md:m-10">
                                <h3 class="text-2xl font-bold text-gray-800 mb-6 text-center bg-gradient-to-r from-indigo-100 to-purple-100 py-4 rounded-2xl">
                                    ویژگی‌های اضافی محصول (اختیاری)
                                </h3>

                                <div x-data="productAttributes()" class="bg-gray-50 border-2 border-dashed border-indigo-300 rounded-3xl p-6 md:p-8">
                                    <template x-for="(field, index) in fields" :key="index">
                                        <div class="flex flex-col md:flex-row gap-4 mb-4 items-stretch md:items-center">
                                            <input
                                                type="text"
                                                x-model="field.key"
                                                placeholder="نام ویژگی (مثال: جنس "
                                                class="flex-1 px-4 py-3 md:py-4 border-2 border-gray-300 rounded-xl focus:border-indigo-500 focus:ring-4 outline-none text-base md:text-lg">

                                            <input
                                                type="text"
                                                x-model="field.value"
                                                placeholder="مقدار (مثال: کتان)"
                                                class="flex-1 px-4 py-3 md:py-4 border-2 border-gray-300 rounded-xl focus:border-indigo-500 focus:ring-4 outline-none text-base md:text-lg">

                                            <button
                                                type="button"
                                                @click="removeField(index)"
                                                class="text-red-600 hover:text-red-800 text-3xl font-black w-12 h-12 rounded-xl hover:bg-red-50 transition mt-2 md:mt-0">
                                                ×
                                            </button>
                                        </div>
                                    </template>

                                    <div class="text-center mt-6">
                                        <button
                                            type="button"
                                            @click="addField()"
                                            class="inline-flex flex-wrap items-center justify-center gap-2 md:gap-3 px-6 md:px-8 py-3 md:py-4 bg-gradient-to-r from-indigo-600 to-purple-600 text-white font-bold text-base md:text-lg rounded-2xl hover:shadow-2xl transform hover:scale-105 transition">
                                            <svg class="w-5 h-5 md:w-6 md:h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="3" d="M12 4v16m8-8H4"/>
                                            </svg>
                                            افزودن ویژگی جدید
                                        </button>
                                    </div>

                                    <!-- اینپوت مخفی -->
                                    <input type="hidden" name="attributes" x-model="jsonOutput">
                                </div>
                            </div>

                            <!-- تصاویر -->
                            <div class="grid grid-cols-1 lg:grid-cols-2 gap-10">
                                <div>
                                    <label class="block text-gray-700 font-bold mb-3 text-lg">تصویر اصلی *</label>
                                    <input id="main_image" type="file" name="main_image" accept="image/*" required
                                           class="file:py-4 file:px-8 file:bg-gradient-to-r file:from-indigo-600 file:to-purple-600 file:text-white file:rounded-2xl file:border-0 file:text-lg">
                                    <div id="main_preview" class="mt-6"></div>
                                </div>

                                <div>
                                    <label class="block text-gray-700 font-bold mb-3 text-lg">تصاویر اضافی</label>
                                    <input id="product_images" type="file" name="product_images[]" multiple accept="image/*"
                                           class="file:py-4 file:px-8 file:bg-gradient-to-r file:from-purple-600 file:to-pink-600 file:text-white file:rounded-2xl file:border-0 file:text-lg">
                                    <div id="images_preview" class="mt-6 flex flex-wrap gap-4"></div>
                                </div>
                            </div>

                            <!-- دکمه ثبت -->
                            <div class="text-center pt-10">
                                <button type="submit"
                                        class="bg-gradient-to-r from-indigo-600 to-purple-600 hover:from-indigo-700 hover:to-purple-700 text-white text-2xl font-black px-20 py-7 rounded-3xl shadow-2xl transform hover:scale-105 transition duration-300">
                                    ثبت محصول جدید
                                </button>
                            </div>
                    </form>
                </div>
            </div>
        </div>
    </div>

    <!-- Alpine.js + اسکریپت‌ها -->
    <script src="https://cdn.jsdelivr.net/npm/alpinejs@3.x.x/dist/cdn.min.js" defer></script>
    <script>
        function productAttributes() {
            return {
                fields: [], // شروع با خالی

                addField() {
                    this.fields.push({ key: '', value: '' });
                },

                removeField(index) {
                    this.fields.splice(index, 1);
                },

                get jsonOutput() {
                    const obj = {};
                    this.fields.forEach(field => {
                        if (field.key.trim() && field.value.trim()) {
                            obj[field.key.trim()] = field.value.trim();
                        }
                    });
                    return JSON.stringify(obj) === '{}' ? null : JSON.stringify(obj);
                }
            }
        }

        // فرمت قیمت
        function formatNumber(input) {
            let val = input.value.replace(/,/g, '');
            if (!/^\d*$/.test(val)) return;
            input.value = val.replace(/\B(?=(\d{3})+(?!\d))/g, ",");
        }

        document.getElementById("price")?.addEventListener("input", function () { formatNumber(this); });
        document.getElementById("discount_price")?.addEventListener("input", function () { formatNumber(this); });

        // حذف ویرگول قبل از ارسال
        document.querySelector("form").addEventListener("submit", function () {
            ['price', 'discount_price'].forEach(id => {
                const el = document.getElementById(id);
                if (el) el.value = el.value.replace(/,/g, '');
            });
        });

        // پیش‌نمایش تصاویر
        document.getElementById("main_image")?.addEventListener("change", e => {
            const preview = document.getElementById("main_preview");
            preview.innerHTML = e.target.files[0] ? `<img src="${URL.createObjectURL(e.target.files[0])}" class="w-48 h-48 object-cover rounded-2xl shadow-2xl border-4 border-white">` : '';
        });

        document.getElementById("product_images")?.addEventListener("change", e => {
            const box = document.getElementById("images_preview");
            box.innerHTML = "";
            Array.from(e.target.files).forEach(file => {
                box.innerHTML += `<img src="${URL.createObjectURL(file)}" class="w-32 h-32 object-cover rounded-2xl shadow-xl border-4 border-white">`;
            });
        });
    </script>
@endsection
