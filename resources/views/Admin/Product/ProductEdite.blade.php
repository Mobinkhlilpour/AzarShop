@extends('Admin.AdminLayout')

@section('title', 'ویرایش محصول')
@section('header', 'ویرایش محصول')

@section('content')
    <div class="min-h-screen bg-gray-50 py-8 px-4">
        <div class="max-w-6xl mx-auto">
            <div class="bg-white rounded-3xl shadow-2xl border border-gray-200 overflow-hidden">
                <div class="bg-gradient-to-r from-indigo-600 to-purple-600 text-white p-8 text-center">
                    <h1 class="text-4xl font-black mb-3">ویرایش محصول</h1>
                    <p class="text-indigo-100 text-lg">اطلاعات محصول را بروزرسانی کنید</p>
                </div>

                <div class="p-8">
                    <form id="form-btn-put" method="POST" action="{{ route('product.update', $product->slug) }}" enctype="multipart/form-data" class="space-y-8">
                        @csrf
                        @method('PUT')

                        <!-- پیام خطا -->
                        @if ($errors->any())
                            <div class="p-5 bg-red-100 border-2 border-red-300 text-red-700 rounded-2xl font-bold">
                                <ul class="list-disc list-inside space-y-1">
                                    @foreach ($errors->all() as $error)
                                        <li>{{ $error }}</li>
                                    @endforeach
                                </ul>
                            </div>
                        @endif

                        <!-- ردیف اول: عنوان، دسته، برند -->
                        <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
                            <div>
                                <label class="block text-gray-700 font-bold mb-2">عنوان محصول *</label>
                                <input type="text" name="title" value="{{ old('title', $product->title) }}" required
                                       class="w-full px-5 py-4 border-2 border-gray-300 rounded-xl focus:border-indigo-500 focus:ring-4 outline-none text-lg"
                                       placeholder="مثلاً: تیشرت نخی مشکی">
                            </div>

                            <div>
                                <label class="block text-gray-700 font-bold mb-2">دسته‌بندی *</label>
                                <select name="category_id" required
                                        class="w-full px-5 py-4 border-2 border-gray-300 rounded-xl focus:border-indigo-500 focus:ring-4 outline-none text-lg">
                                    <option value="">انتخاب کنید</option>
                                    @foreach($categories->where('parent_id', null) as $cat)
                                        <option value="{{ $cat->id }}"
                                            {{ (int) old('category_id', $product->category_id) === (int) $cat->id ? 'selected' : '' }}>
                                            {{ $cat->name }}
                                        </option>

                                        {{-- نمایش فرزندان --}}
                                        @foreach($cat->children as $child)
                                            <option value="{{ $child->id }}"
                                                {{ (int) old('category_id', $product->category_id) === (int) $child->id ? 'selected' : '' }}>
                                                └── {{ $child->name }}
                                            </option>
                                        @endforeach
                                    @endforeach

                                    {{-- اگر دسته انتخابی محصول خارج از والدهای بالا است، آن را اضافه کن --}}
                                    @if($product->category && $product->category->parent_id && !$categories->pluck('id')->contains($product->category->parent_id))
                                        <option value="{{ $product->category->id }}" selected>
                                            {{ $product->category->name }}
                                        </option>
                                    @endif
                                </select>
                            </div>

                            <div>
                                <label class="block text-gray-700 font-bold mb-2">برند</label>
                                <input type="text" name="brand" value="{{ old('brand', $product->brand) }}"
                                       class="w-full px-5 py-4 border-2 border-gray-300 rounded-xl focus:border-indigo-500 focus:ring-4 outline-none text-lg"
                                       placeholder="مثل: نایکی">
                            </div>
                        </div>

                        <!-- توضیحات -->
                        <div>
                            <label class="block text-gray-700 font-bold mb-2">توضیحات محصول</label>
                            <textarea name="description" rows="5"
                                      class="w-full px-5 py-4 border-2 border-gray-300 rounded-xl focus:border-indigo-500 focus:ring-4 outline-none text-lg"
                                      placeholder="جنس، ویژگی‌ها و ...">{{ old('description', $product->description) }}</textarea>
                        </div>

                        <!-- جنسیت - وضعیت - قیمت‌ها -->
                        <div class="grid grid-cols-1 md:grid-cols-4 gap-6">
                            <div>
                                <label class="block text-gray-700 font-bold mb-2">جنسیت</label>
                                <select name="gender" class="w-full px-5 py-4 border-2 border-gray-300 rounded-xl">
                                    @foreach(['مردانه و زنانه', 'مردانه', 'زنانه', 'بچگانه'] as $g)
                                        <option value="{{ $g }}" {{ old('gender', $product->gender) == $g ? 'selected' : '' }}>{{ $g }}</option>
                                    @endforeach
                                </select>
                            </div>

                            <div>
                                <label class="block text-gray-700 font-bold mb-2">وضعیت</label>
                                <select name="status" class="w-full px-5 py-4 border-2 border-gray-300 rounded-xl">
                                    <option value="1" {{ old('status', $product->status) == 1 ? 'selected' : '' }}>فعال</option>
                                    <option value="0" {{ old('status', $product->status) == 0 ? 'selected' : '' }}>غیرفعال</option>
                                </select>
                            </div>

                            <!-- قیمت اصلی -->
                            <div>
                                <label class="block text-gray-700 font-bold mb-2">قیمت (تومان) <span class="text-red-500">*</span></label>
                                <input type="text"
                                       name="price"
                                       id="price"
                                       value="{{ old('price', $product->price ? number_format($product->price) : '') }}"
                                       required
                                       autocomplete="off"
                                       dir="ltr"
                                       placeholder="1,250,000"
                                       class="w-full px-5 py-4 border-2 border-gray-300 rounded-xl font-mono text-lg focus:border-indigo-500 focus:ring-4 focus:ring-indigo-100 outline-none transition-all">
                                @error('price')
                                <p class="text-red-500 text-sm mt-2">{{ $message }}</p>
                                @enderror
                            </div>

                            <!-- قیمت تخفیف -->
                            <div>
                                <label class="block text-gray-700 font-bold mb-2">قیمت با تخفیف (تومان)</label>
                                <input type="text"
                                       name="discount_price"
                                       id="discount_price"
                                       value="{{ old('discount_price', $product->discount_price ? number_format($product->discount_price) : '') }}"
                                       autocomplete="off"
                                       dir="ltr"
                                       placeholder="990,000"
                                       class="w-full px-5 py-4 border-2 border-gray-300 rounded-xl font-mono text-lg focus:border-purple-500 focus:ring-4 focus:ring-purple-100 outline-none transition-all">
                                @error('discount_price')
                                <p class="text-red-500 text-sm mt-2">{{ $message }}</p>
                                @enderror
                            </div>
                        </div>

                        <!-- ویژگی‌های اضافی محصول (در حالت ویرایش + قابلیت حذف کامل) -->
                        <div class="my-12">
                            @php
                                $attributes = $product->attributes ? json_decode($product->attributes, true) : [];
                                $attributesArray = [];
                                foreach($attributes as $key => $value) {
                                    $attributesArray[] = ['key' => $key, 'value' => $value];
                                }
                            @endphp
                            <h3 class="text-2xl font-bold text-gray-800 mb-6 text-center bg-gradient-to-r from-indigo-100 to-purple-100 py-4 rounded-2xl">
                                ویژگی‌های اضافی محصول (اختیاری)
                            </h3>


                            <div x-data="productAttributes(@js($attributesArray))" x-init="init()">
                                <template x-for="(field, index) in fields" :key="index">
                                    <div class="flex flex-col md:flex-row gap-4 mb-5 items-stretch md:items-center bg-white rounded-2xl p-5 shadow-md border border-gray-200">
                                        <input type="text" x-model="field.key" placeholder="نام ویژگی" class="flex-1 px-5 py-4 border rounded-xl text-lg">
                                        <input type="text" x-model="field.value" placeholder="مقدار" class="flex-1 px-5 py-4 border rounded-xl text-lg">
                                        <button type="button" @click="removeField(index)" class="text-red-600 w-12 h-12 rounded-xl text-3xl font-black">×</button>
                                    </div>
                                </template>

                                <div class="text-center mt-6">
                                    <button type="button" @click="addField()" class="px-8 py-4 bg-indigo-600 text-white rounded-2xl">
                                        افزودن ویژگی جدید
                                    </button>
                                </div>

                                <input type="hidden" name="attributes" x-model="jsonOutput">
                            </div>

                        </div>

                        <!-- رنگ‌ها -->
                        <div>
                            <label class="block text-gray-700 font-bold mb-4 text-lg">رنگ محصول</label>
                            <div class="grid grid-cols-4 sm:grid-cols-6 md:grid-cols-8 lg:grid-cols-10 gap-4">
                                @foreach($colors as $color)
                                    <label class="cursor-pointer">
                                        <input type="checkbox" name="colors[]" value="{{ $color->id }}" class="hidden peer"
                                               @if(collect(old('colors', $product->colors->pluck('id')))->contains($color->id)) checked @endif>
                                        <div class="p-3 rounded-2xl border-2 border-gray-200 peer-checked:border-indigo-600 transition">
                                            <div class="w-10 h-10 rounded-lg mb-2" style="background: {{ $color->hex }}"></div>
                                            <span class="text-sm">{{ $color->name }}</span>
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
                                    <label>
                                        <input type="checkbox" name="sizes[]" value="{{ $size->id }}" class="hidden peer"
                                            {{ $product->sizes->contains($size->id) ? 'checked' : '' }}>
                                        <div class="px-6 py-3 rounded-xl border-2 border-gray-300 peer-checked:border-indigo-600 transition">
                                            {{ $size->name }}
                                        </div>
                                    </label>
                                @endforeach
                            </div>

                            <!-- موجودی -->
                            <div>
                                <label class="block text-gray-700 font-bold mb-2">موجودی *</label>
                                <input type="number" name="stock" value="{{ old('stock', $product->stock) }}" min="0" required
                                       class="w-full px-5 py-4 border-2 border-gray-300 rounded-xl text-lg">
                            </div>

                            <!-- تصاویر — بدون فرم داخلی -->



                            <!-- دکمه -->

                        </div>

                        <div>
                            <div class="bg-white p-6 rounded-2xl shadow-lg border border-gray-200">
                                <label class="block text-gray-800 font-bold mb-4 text-lg">تغییر تصویر اصلی</label>
                                <input id="main_image" type="file" name="main_image" accept="image/*"
                                       class="block w-full text-sm text-gray-600 file:mr-4 file:py-3 file:px-8 file:rounded-full file:border-0 file:text-sm file:font-semibold file:bg-indigo-600 file:text-white hover:file:bg-indigo-700 cursor-pointer">

                                <div id="main_preview" class="mt-6 flex flex-wrap gap-4"></div>
                            </div>

                            <!-- آپلود تصاویر اضافی -->
                            <div class="bg-white p-6 rounded-2xl shadow-lg border border-gray-200 mt-8">
                                <label class="block text-gray-800 font-bold mb-4 text-lg">افزودن تصاویر جدید</label>
                                <input id="product_images" type="file" name="product_images[]" multiple accept="image/*"
                                       class="block w-full text-sm text-gray-600 file:mr-4 file:py-3 file:px-8 file:rounded-full file:border-0 file:text-sm file:font-semibold file:bg-purple-600 file:text-white hover:file:bg-purple-700 cursor-pointer">

                                <div id="images_preview" class="mt-6 flex flex-wrap gap-5"></div>
                            </div>
                        </div>
                    </form>

                    <div class="grid grid-cols-1 lg:grid-cols-2 gap-8 lg:gap-12 mt-10 lg:mt-16">

                        <!-- تصویر اصلی فعلی -->
                        <div class="bg-gray-50 rounded-3xl p-6 sm:p-8 border border-gray-100">
                            <h3 class="text-lg font-semibold text-gray-700 mb-5 flex items-center gap-2">
                                <span class="text-indigo-500">•</span> تصویر اصلی فعلی
                            </h3>

                            <div class="flex justify-center">
                                @if($product->images->where('position', 0)->first())
                                    @php $main = $product->images->where('position', 0)->first(); @endphp
                                    <div class="relative rounded-3xl overflow-hidden shadow-lg max-w-full">
                                        <!-- تصویر با عرض متغیر بر اساس صفحه -->
                                        <img src="{{ asset($main->image) }}"
                                             class="w-full max-w-sm sm:max-w-md lg:max-w-lg h-64 sm:h-80 lg:h-96 object-cover rounded-3xl transition-transform duration-500 hover:scale-105">

                                        <!-- دکمه حذف — همیشه دیده میشه + کاملاً رسپانسیو -->
                                        <div class="absolute top-3 right-3 sm:top-4 sm:right-4">
                                            <form action="{{ route('product.image.delete', $main->id) }}" method="POST"
                                                  onsubmit="return confirm('آیا از حذف تصویر اصلی مطمئنید؟')">
                                                @csrf @method('DELETE')
                                                <button type="submit"
                                                        class="bg-white/95 hover:bg-white backdrop-blur-md text-red-500
                                           w-10 h-10 sm:w-12 sm:h-12
                                           rounded-full shadow-xl border border-gray-200
                                           flex items-center justify-center text-xl sm:text-2xl font-light
                                           transform hover:scale-110 active:scale-95 transition-all duration-300">
                                                    ×
                                                </button>
                                            </form>
                                        </div>

                                        <!-- برچسب تصویر اصلی -->
                                        <div class="absolute bottom-3 left-3 sm:bottom-4 sm:left-4
                                bg-white/90 backdrop-blur-sm px-3 py-1.5 sm:px-4 sm:py-2
                                rounded-full text-xs sm:text-sm font-medium text-indigo-600
                                shadow-md border border-gray-100">
                                            تصویر اصلی
                                        </div>
                                    </div>
                                @else
                                    <div class="text-center py-16 sm:py-24 text-gray-400 w-full">
                                        <svg class="w-16 h-16 sm:w-20 sm:h-20 mx-auto mb-4 opacity-40" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5"
                                                  d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z"></path>
                                        </svg>
                                        <p class="text-base sm:text-lg">هنوز تصویر اصلی انتخاب نشده</p>
                                    </div>
                                @endif
                            </div>
                        </div>

                        <!-- تصاویر اضافی فعلی -->
                        <div class="bg-gray-50 rounded-3xl p-6 sm:p-8 border border-gray-100">
                            <h3 class="text-lg font-semibold text-gray-700 mb-5 flex items-center justify-between flex-wrap gap-3">
                                <div class="flex items-center gap-2">
                                    <span class="text-purple-500">•</span> تصاویر اضافی فعلی
                                </div>
                                <span class="text-sm font-normal text-gray-500">
                ({{ $product->images->where('position', '>', 0)->count() }} تصویر)
            </span>
                            </h3>

                            <div class="grid grid-cols-3 sm:grid-cols-4 lg:grid-cols-4 xl:grid-cols-5 gap-4 sm:gap-5 lg:gap-6">
                                @foreach($product->images->where('position', '>', 0) as $img)
                                    <div class="relative rounded-2xl overflow-hidden shadow-md group aspect-square">
                                        <img src="{{ asset($img->image) }}"
                                             class="w-full h-full object-cover rounded-2xl transition-transform duration-500 group-hover:scale-110">

                                        <!-- دکمه حذف — همیشه دیده میشه + اندازه مناسب در همه دستگاه‌ها -->
                                        <div class="absolute top-1.5 right-1.5 sm:top-2 sm:right-2">
                                            <form action="{{ route('product.image.delete', $img->id) }}" method="POST"
                                                  onsubmit="return confirm('حذف این تصویر؟')">
                                                @csrf @method('DELETE')
                                                <button type="submit"
                                                        class="bg-white/95 hover:bg-white backdrop-blur-md text-red-500
                                           w-8 h-8 sm:w-9 sm:h-9
                                           rounded-full shadow-lg border border-gray-200
                                           flex items-center justify-center text-lg sm:text-xl
                                           transform hover:scale-110 active:scale-95 transition-all duration-300">
                                                    ×
                                                </button>
                                            </form>
                                        </div>
                                    </div>
                                @endforeach

                                @if($product->images->where('position', '>', 0)->count() == 0)
                                    <div class="col-span-full text-center py-12 sm:py-16 text-gray-400">
                                        <svg class="w-14 h-14 sm:w-16 sm:h-16 mx-auto mb-3 opacity-40" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5"
                                                  d="M19 11H5m14 0a2 2 0 012 2v6a2 2 0 01-2 2H5a2 2 0 01-2-2v-6a2 2 0 012-2m14 0V9a2 2 0 00-2-2M5 11V9a2 2 0 012-2m0 0V5a2 2 0 012-2h6a2 2 0 012 2v2"></path>
                                        </svg>
                                        <p class="text-base sm:text-lg">تصویر اضافی اضافه نشده</p>
                                    </div>
                                @endif
                            </div>
                        </div>
                    </div>

                    <div class="text-center pt-6">
                        <button type="submit"
                                form="form-btn-put"
                                class="bg-gradient-to-r from-indigo-600 to-purple-600 text-white text-2xl px-16 py-6 rounded-3xl shadow-xl hover:shadow-2xl transform hover:scale-105 transition duration-300">
                            بروزرسانی محصول
                        </button>
                    </div>

                </div>
            </div>
        </div>
    </div>



    <script>

        function productAttributes(initial = []) {
            return {
                fields: [],
                jsonOutput: '',
                init() {
                    // تبدیل داده اولیه PHP (آرایه از key/value) به fields
                    this.fields = initial.map(attr => ({
                        key: attr.key ?? '',
                        value: attr.value ?? ''
                    }));
                    // مقداردهی اولیه JSON
                    this.updateJson();

                    // هر تغییر در fields، jsonOutput را آپدیت کند
                    this.$watch('fields', () => this.updateJson(), { deep: true });
                },
                addField() {
                    this.fields.push({ key: '', value: '' });
                },
                removeField(index) {
                    this.fields.splice(index, 1);
                },
                updateJson() {
                    let obj = {};
                    this.fields.forEach(f => {
                        if(f.key) obj[f.key] = f.value;
                    });
                    this.jsonOutput = JSON.stringify(obj);
                }
            }
        }

        document.getElementById('main_image').addEventListener('change', function(e) {
            const preview = document.getElementById('main_preview');
            preview.innerHTML = ''; // پاک کردن قبلی

            const file = e.target.files[0];
            if (file) {
                const reader = new FileReader();
                reader.onload = function(e) {
                    const container = document.createElement('div');
                    container.className = 'relative inline-block group';

                    const img = document.createElement('img');
                    img.src = e.target.result;
                    img.className = 'w-64 h-64 object-cover rounded-2xl shadow-2xl border-4 border-white transition-transform group-hover:scale-105';

                    const removeBtn = document.createElement('button');
                    removeBtn.type = 'button';
                    removeBtn.innerHTML = '×';
                    removeBtn.className = 'absolute -top-3 -right-3 bg-red-600 hover:bg-red-700 text-white w-12 h-12 rounded-full shadow-xl flex items-center justify-center text-3xl font-bold transform hover:scale-110 transition-all';
                    removeBtn.onclick = function() {
                        preview.innerHTML = '';
                        document.getElementById('main_image').value = '';
                    };

                    container.appendChild(img);
                    container.appendChild(removeBtn);
                    preview.appendChild(container);
                }
                reader.readAsDataURL(file);
            }
        });

        // پیش‌نمایش تصاویر اضافی + امکان حذف
        document.getElementById('product_images').addEventListener('change', function(e) {
            const preview = document.getElementById('images_preview');
            preview.innerHTML = ''; // پاک کردن قبلی

            Array.from(e.target.files).forEach((file, index) => {
                const reader = new FileReader();
                reader.onload = function(e) {
                    const container = document.createElement('div');
                    container.className = 'relative group';

                    const img = document.createElement('img');
                    img.src = e.target.result;
                    img.className = 'w-32 h-32 object-cover rounded-2xl shadow-xl border-4 border-white transition-transform group-hover:scale-110';

                    const removeBtn = document.createElement('button');
                    removeBtn.type = 'button';
                    removeBtn.innerHTML = '×';
                    removeBtn.className = 'absolute -top-2 -right-2 bg-red-600 hover:bg-red-700 text-white w-10 h-10 rounded-full shadow-xl flex items-center justify-center text-xl font-bold transform hover:scale-125 transition-all z-10';
                    removeBtn.onclick = function() {
                        container.remove();
                        // برای حذف از input فایل (ترفند با DataTransfer)
                        const dt = new DataTransfer();
                        const files = Array.from(document.getElementById('product_images').files);
                        files.splice(index, 1);
                        files.forEach(f => dt.items.add(f));
                        document.getElementById('product_images').files = dt.files;
                    };

                    container.appendChild(img);
                    container.appendChild(removeBtn);
                    preview.appendChild(container);
                }
                reader.readAsDataURL(file);
            });
        });




        document.addEventListener('DOMContentLoaded', function () {
            const inputs = ['#price', '#discount_price'];

            inputs.forEach(selector => {
                const input = document.querySelector(selector);
                if (!input) return;

                // فرمت‌دهی موقع تایپ
                input.addEventListener('input', function () {
                    let value = this.value.replace(/[^0-9]/g, '');
                    this.value = value ? Number(value).toLocaleString('en-US') : '';
                    // یه دیتای مخفی برای مقدار خالص نگه می‌داریم
                    this.dataset.cleanValue = value;
                });

                // قبل از هر ارسال فرم، مقدار خالص رو بذار تو input اصلی
                document.addEventListener('submit', function (e) {
                    const form = e.target;
                    if (form.contains(input)) {
                        if (input.dataset.cleanValue) {
                            input.value = input.dataset.cleanValue;
                        }
                    }
                }, true); // true = capture phase (حتی قبل از Livewire و Alpine)
            });

            // مقدار اولیه رو هم تمیز کن (برای old values)
            inputs.forEach(selector => {
                const input = document.querySelector(selector);
                if (input && input.value) {
                    let clean = input.value.replace(/,/g, '');
                    if (!isNaN(clean) && clean !== '') {
                        input.value = Number(clean).toLocaleString('en-US');
                        input.dataset.cleanValue = clean;
                    }
                }
            });
        });
    </script>
@endsection
