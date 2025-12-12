@extends('Admin.AdminLayout')

@section('title', 'مدیریت رنگ و سایز')
@section('header', 'مدیریت رنگ و سایز')

@section('content')
    <div class="min-h-screen bg-gray-50 py-8">
        <div class="max-w-6xl mx-auto px-4">

            <!-- عنوان -->
            <div class="text-center mb-10">
                <h1 class="text-3xl font-bold text-gray-800">مدیریت رنگ و سایز</h1>
                <p class="text-gray-600 mt-2">اضافه کردن و مدیریت رنگ‌ها و سایزهای محصولات</p>
            </div>

            <!-- پیام موفقیت -->
            @if(session('success'))
                <div class="mb-8 p-4 bg-green-100 border border-green-300 text-green-700 rounded-xl text-center font-medium">
                    {{ session('success') }}
                </div>
            @endif

            <div class="grid grid-cols-1 lg:grid-cols-2 gap-8">

                <!-- بخش رنگ‌ها -->
                <div class="bg-white rounded-2xl shadow-lg border border-gray-200 overflow-hidden">

                    <div class="bg-indigo-600 text-white p-5 text-center">
                        <h2 class="text-2xl font-bold">مدیریت رنگ‌ها</h2>
                    </div>

                    <div class="p-6 space-y-8">

                        <!-- دکمه افزودن رنگ‌های پیشنهادی -->
                        <div class="bg-amber-50 border-2 border-amber-300 rounded-xl p-6 text-center">
                            <h3 class="font-bold text-amber-800 mb-3">افزودن ۳۰ رنگ پرفروش با یک کلیک</h3>
                            <form action="{{ route('admin.colors.seed') }}" method="POST" class="inline">
                                @csrf
                                <button type="submit" onclick="return confirm('۳۰ رنگ اضافه شود؟')"
                                        class="bg-amber-600 hover:bg-amber-700 text-white font-bold py-3 px-8 rounded-xl transition">
                                    افزودن رنگ‌های پیشنهادی
                                </button>
                            </form>
                        </div>

                        <!-- فرم افزودن رنگ دستی -->
                        <div class="border-t pt-6">
                            <h3 class="font-bold text-gray-800 mb-5 text-center">افزودن رنگ جدید</h3>
                            <form action="{{ route('admin.colors.store') }}" method="POST" class="space-y-5">
                                @csrf

                                <div>
                                    <label class="block text-sm font-medium text-gray-700 mb-2">نام رنگ</label>
                                    <input type="text" name="name" required placeholder="مثل: مشکی، قرمز اناری"
                                           class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500 outline-none"
                                           value="{{ old('name') }}">
                                    @error('name') <span class="text-red-500 text-xs">{{ $message }}</span> @enderror
                                </div>

                                <div>
                                    <label class="block text-sm font-medium text-gray-700 mb-2">انتخاب رنگ</label>
                                    <div class="flex items-center gap-4">
                                        <input type="color" name="hex" id="colorPicker"
                                               value="{{ old('hex', '#6366f1') }}" required
                                               class="w-20 h-20 rounded-lg cursor-pointer border-4 border-gray-200">

                                        <input type="text" id="hexInput" readonly
                                               class="w-full px-4 py-3 border border-gray-300 rounded-lg font-mono bg-gray-50"
                                               value="{{ old('hex', '#6366f1') }}">

                                        <div id="colorPreview" class="w-16 h-16 rounded-lg shadow border-2 border-gray-300"
                                             style="background-color: {{ old('hex', '#6366f1') }}"></div>
                                    </div>
                                    @error('hex') <span class="text-red-500 text-xs block mt-1">{{ $message }}</span> @enderror
                                </div>

                                <button type="submit"
                                        class="w-full bg-indigo-600 hover:bg-indigo-700 text-white font-bold py-3 rounded-lg transition">
                                    ذخیره رنگ
                                </button>
                            </form>
                        </div>

                        <!-- لیست رنگ‌ها -->
                        <div class="border-t pt-6">
                            <h3 class="font-bold text-gray-800 mb-4">رنگ‌های ثبت شده ({{ $colors->count() }})</h3>
                            <div class="grid grid-cols-3 sm:grid-cols-4 gap-4">
                                @foreach($colors as $color)
                                    <div class="relative group">
                                        <div class="bg-white border rounded-xl shadow overflow-hidden">
                                            <div class="h-24" style="background-color: {{ $color->hex }}"></div>
                                            <div class="p-3 text-center">
                                                <p class="font-medium text-sm">{{ $color->name }}</p>
                                            </div>
                                        </div>
                                        <form action="{{ route('admin.colors.destroy', $color) }}" method="POST"
                                              class="absolute inset-0 bg-black/60 opacity-0 group-hover:opacity-100 transition flex items-center justify-center rounded-xl">
                                            @csrf @method('DELETE')
                                            <button type="submit" class="bg-red-600 text-white px-4 py-2 rounded-lg text-sm font-bold">
                                                حذف
                                            </button>
                                        </form>
                                    </div>
                                @endforeach
                            </div>
                        </div>

                    </div>
                </div>

                <!-- بخش سایزها -->
                <div class="bg-white rounded-2xl shadow-lg border border-gray-200 overflow-hidden">

                    <div class="bg-emerald-600 text-white p-5 text-center">
                        <h2 class="text-2xl font-bold">مدیریت سایزها</h2>
                    </div>

                    <div class="p-6 space-y-8">

                        <!-- دکمه افزودن سایزهای معروف -->
                        <div class="bg-gradient-to-r from-teal-50 to-emerald-50 border-2 border-emerald-300 rounded-xl p-6 text-center">
                            <h3 class="font-bold text-emerald-800 mb-3 text-lg">افزودن سایزهای معروف با یک کلیک</h3>
                            <p class="text-sm text-emerald-700 mb-4">XS تا XXXL + کفش ۳۵ تا ۴۵ + Free Size</p>

                            <form action="{{ route('admin.sizes.seed') }}" method="POST" class="inline">
                                @csrf
                                <button type="submit" onclick="return confirm('۵۵ سایز معروف اضافه شود؟')"
                                        class="bg-emerald-600 hover:bg-emerald-700 text-white font-bold py-3 px-8 rounded-xl transition shadow-lg">
                                    افزودن همه سایزهای معروف
                                </button>
                            </form>
                        </div>

                        <!-- فرم افزودن سایز دستی -->
                        <div class="border-t pt-6">
                            <h3 class="font-bold text-gray-800 mb-5 text-center">افزودن سایز دلخواه</h3>
                            <form action="{{ route('admin.sizes.store') }}" method="POST" class="space-y-5">
                                @csrf
                                <div>
                                    <label class="block text-sm font-medium text-gray-700 mb-2">نام سایز</label>
                                    <input type="text" name="name" required placeholder="مثل: XXS, 46, One Size"
                                           class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-emerald-500 focus:border-emerald-500 outline-none">
                                    @error('name') <span class="text-red-500 text-xs">{{ $message }}</span> @enderror
                                </div>
                                <div>
                                    <label class="block text-sm font-medium text-gray-700 mb-2">نوع سایز</label>
                                    <select name="type" class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-emerald-500 outline-none">
                                        <option value="clothes">لباس</option>
                                        <option value="shoes">کفش</option>
                                        <option value="other">سایر</option>
                                    </select>
                                </div>
                                <button type="submit"
                                        class="w-full bg-emerald-600 hover:bg-emerald-700 text-white font-bold py-3 rounded-lg transition">
                                    ذخیره سایز
                                </button>
                            </form>
                        </div>

                        <!-- لیست سایزها — ظاهر کاملاً مرتب و ریسپانسیو -->
                        <div class="border-t pt-6">
                            <h3 class="font-bold text-gray-800 mb-5">سایزهای ثبت شده ({{ $sizes->count() }})</h3>

                            <!-- گروه‌بندی شده: لباس | کفش | سایر -->
                            <div class="space-y-8">

                                <!-- سایز لباس -->
                                @if($sizes->where('type', 'clothes')->count())
                                    <div>
                                        <h4 class="font-semibold text-gray-700 mb-3 flex items-center gap-2">
                                            لباس ({{ $sizes->where('type', 'clothes')->count() }} سایز)
                                        </h4>
                                        <div class="grid grid-cols-4 sm:grid-cols-6 md:grid-cols-8 lg:grid-cols-10 gap-3">
                                            @foreach($sizes->where('type', 'clothes') as $size)
                                                <div class="relative group">
                                                    <div class="bg-blue-50 border-2 border-blue-300 rounded-xl p-3 text-center font-bold text-blue-800 text-sm shadow hover:shadow-md transition">
                                                        {{ $size->name }}
                                                    </div>
                                                    <form action="{{ route('admin.sizes.destroy', $size) }}" method="POST"
                                                          class="absolute inset-0 bg-black/60 opacity-0 group-hover:opacity-100 rounded-xl transition flex items-center justify-center">
                                                        @csrf @method('DELETE')
                                                        <button type="submit" class="bg-red-600 text-white px-3 py-1.5 rounded text-xs font-bold">
                                                            حذف
                                                        </button>
                                                    </form>
                                                </div>
                                            @endforeach
                                        </div>
                                    </div>
                                @endif

                                <!-- سایز کفش -->
                                @if($sizes->where('type', 'shoes')->count())
                                    <div>
                                        <h4 class="font-semibold text-gray-700 mb-3 flex items-center gap-2">
                                            کفش ({{ $sizes->where('type', 'shoes')->count() }} سایز)
                                        </h4>
                                        <div class="grid grid-cols-5 sm:grid-cols-7 md:grid-cols-9 lg:grid-cols-12 gap-3">
                                            @foreach($sizes->where('type', 'shoes')->sortBy('name') as $size)
                                                <div class="relative group">
                                                    <div class="bg-orange-50 border-2 border-orange-300 rounded-xl p-3 text-center font-bold text-orange-800 text-sm shadow hover:shadow-md transition">
                                                        {{ $size->name }}
                                                    </div>
                                                    <form action="{{ route('admin.sizes.destroy', $size) }}" method="POST"
                                                          class="absolute inset-0 bg-black/60 opacity-0 group-hover:opacity-100 rounded-xl transition flex items-center justify-center">
                                                        @csrf @method('DELETE')
                                                        <button type="submit" class="bg-red-600 text-white px-3 py-1.5 rounded text-xs font-bold">
                                                            حذف
                                                        </button>
                                                    </form>
                                                </div>
                                            @endforeach
                                        </div>
                                    </div>
                                @endif

                                <!-- سایر -->
                                @if($sizes->where('type', 'other')->count())
                                    <div>
                                        <h4 class="font-semibold text-gray-700 mb-3 flex items-center gap-2">
                                            سایر ({{ $sizes->where('type', 'other')->count() }} سایز)
                                        </h4>
                                        <div class="grid grid-cols-3 sm:grid-cols-4 md:grid-cols-6 gap-3">
                                            @foreach($sizes->where('type', 'other') as $size)
                                                <div class="relative group">
                                                    <div class="bg-purple-50 border-2 border-purple-300 rounded-xl p-3 text-center font-bold text-purple-800 text-sm shadow hover:shadow-md transition">
                                                        {{ $size->name }}
                                                    </div>
                                                    <form action="{{ route('admin.sizes.destroy', $size) }}" method="POST"
                                                          class="absolute inset-0 bg-black/60 opacity-0 group-hover:opacity-100 rounded-xl transition flex items-center justify-center">
                                                        @csrf @method('DELETE')
                                                        <button type="submit" class="bg-red-600 text-white px-3 py-1.5 rounded text-xs font-bold">
                                                            حذف
                                                        </button>
                                                    </form>
                                                </div>
                                            @endforeach
                                        </div>
                                    </div>
                                @endif

                            </div>
                        </div>

                    </div>
                </div>

            </div>
        </div>
    </div>

    <!-- جاوااسکریپت هماهنگی رنگ -->
    <script>
        const picker = document.getElementById('colorPicker');
        const hexInput = document.getElementById('hexInput');
        const preview = document.getElementById('colorPreview');

        picker.addEventListener('input', function() {
            const color = this.value;
            hexInput.value = color;
            preview.style.backgroundColor = color;
        });
    </script>
@endsection
