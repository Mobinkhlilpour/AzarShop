@extends('Admin.AdminLayout')

@section('title', 'ویرایش دسته بندی')
@section('header', 'ویرایش دسته بندی')

@section('content')
    <div class="bg-gray-100 flex items-center justify-center min-h-screen p-4">
        <form method="POST" action="{{ route('category.edit', ['slug' => $category->slug]) }}" enctype="multipart/form-data"
              class="bg-white p-8 rounded-3xl shadow-xl w-full max-w-lg space-y-6 transition-all duration-300">
            @csrf
            @method('PUT')
            <h2 class="text-3xl font-bold text-center text-gray-800 mb-6">ویرایش دسته بندی</h2>

            <!-- Parent Category -->
            @php
                if (!function_exists('renderCategories')) {
                    function renderCategories($categories, $prefix = '', $excludeId = null, $selectedId = null) {
                        foreach ($categories as $cat) {
                            if ($cat->id == $excludeId) continue;
                            $selected = $selectedId == $cat->id ? 'selected' : '';
                            echo '<option value="'.$cat->id.'" '.$selected.'>'. $prefix . $cat->name .'</option>';
                            if ($cat->children->count()) {
                                renderCategories($cat->children, $prefix.'— ', $excludeId, $selectedId);
                            }
                        }
                    }
                }
            @endphp

            <div>
                <label class="block text-gray-700 mb-2 font-semibold" for="parent_id">دسته مادر (اختیاری)</label>
                <select name="parent_id" id="parent_id" class="w-full px-4 py-3 border border-gray-300 rounded-xl">
                    <option value="">هیچ کدام</option>
                    @php
                        renderCategories($categories, '', $category->id, $category->parent_id);
                    @endphp
                </select>
            </div>

            <!-- Name -->
            <div>
                <label class="block text-gray-700 mb-2 font-semibold" for="name">نام دسته بندی</label>
                <input type="text" id="name" name="name" value="{{ $category->name }}" required
                       class="w-full px-4 py-3 border border-gray-300 rounded-xl focus:outline-none focus:ring-2 focus:ring-blue-500"/>
            </div>

            <!-- Image Upload -->
            <div id="image-upload-wrapper">
                <label for="dropzone-file"
                       class="flex flex-col items-center justify-center w-full h-64 border-2 border-gray-300 border-dashed rounded-lg cursor-pointer bg-gray-50 hover:bg-gray-100 relative overflow-hidden">

                    <div id="preview-container" class="absolute inset-0 flex items-center justify-center bg-white">
                        <img id="image-preview" class="object-contain h-full"
                             src="{{ $category->image ? asset($category->image) : '' }}" alt="پیش‌نمایش تصویر" />
                    </div>

                    <div id="upload-instruction" class="flex flex-col items-center justify-center pt-5 pb-6">
                        <p class="mb-2 text-sm text-gray-500"><span class="font-semibold">برای آپلود یا تغییر عکس کلیک کنید</span></p>
                        <p class="text-xs text-gray-500">JPG, JPEG, PNG, WEBP</p>
                    </div>

                    <input id="dropzone-file" name="image" type="file" class="hidden"/>
                </label>
            </div>

            <!-- Submit -->
            <button type="submit"
                    class="w-full bg-blue-600 text-white py-3 rounded-xl hover:bg-blue-700 font-semibold text-lg">
                بروزرسانی
            </button>
        </form>
    </div>

    <script>
        const dropzone = document.getElementById('dropzone-file');
        const imagePreview = document.getElementById('image-preview');

        // پیش‌نمایش تصویر هنگام انتخاب فایل جدید
        dropzone.addEventListener('change', function(event) {
            const file = event.target.files[0];
            if (file) {
                const reader = new FileReader();
                reader.onload = function(e) {
                    imagePreview.src = e.target.result;
                }
                reader.readAsDataURL(file);
            }
        });
    </script>
@endsection
