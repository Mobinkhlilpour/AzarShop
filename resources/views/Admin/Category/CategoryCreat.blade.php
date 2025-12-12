@extends('Admin.AdminLayout')

@section('title', 'ایجاد دسته بندی جدید')
@section('header', 'ایجاد دسته بندی جدید')

@section('content')
    <div class="bg-gray-100 flex items-center justify-center min-h-screen p-4">
        <form method="POST" action="{{ route('category.creat') }}" enctype="multipart/form-data"
              class="bg-white p-8 rounded-3xl shadow-xl w-full max-w-lg space-y-6 transition-all duration-300">
            @csrf
            <h2 class="text-3xl font-bold text-center text-gray-800 mb-6">ثبت دسته بندی جدید</h2>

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
                    @php renderCategories($categories, '', null, old('parent_id')) @endphp
                </select>
                @error('parent_id')
                <span class="text-red-500 text-sm mt-1">{{ $message }}</span>
                @enderror
            </div>

            <!-- Name -->
            <div>
                <label class="block text-gray-700 mb-2 font-semibold" for="name">نام دسته بندی</label>
                <input type="text" id="name" name="name" value="{{ old('name') }}" required
                       class="w-full px-4 py-3 border border-gray-300 rounded-xl focus:outline-none focus:ring-2 focus:ring-blue-500 transition"/>
                @error('name')
                <span class="text-red-500 text-sm mt-1">{{ $message }}</span>
                @enderror
            </div>

            <!-- Image Upload (اختیاری برای همه) -->
            <div id="image-upload-wrapper">
                <label for="dropzone-file"
                       class="flex flex-col items-center justify-center w-full h-64 border-2 border-gray-300 border-dashed rounded-lg cursor-pointer bg-gray-50 hover:bg-gray-100 relative overflow-hidden">
                    <div id="preview-container" class="absolute inset-0 flex items-center justify-center bg-white hidden">
                        <img id="image-preview" class="object-contain h-full" alt="پیش‌نمایش تصویر" />
                    </div>
                    <div id="upload-instruction" class="flex flex-col items-center justify-center pt-5 pb-6">
                        <p class="mb-2 text-sm text-gray-500"><span class="font-semibold">برای آپلود عکس کلیک کنید</span></p>
                        <p class="text-xs text-gray-500">JPG, JPEG, PNG, WEBP</p>
                    </div>
                    <input id="dropzone-file" name="image" type="file" class="hidden" />
                </label>
                @error('image')
                <span class="text-red-500 text-sm mt-1">{{ $message }}</span>
                @enderror
            </div>

            <!-- Submit -->
            <button type="submit"
                    class="w-full bg-blue-600 text-white py-3 rounded-xl hover:bg-blue-700 transition duration-300 font-semibold text-lg">
                ذخیره
            </button>
        </form>
    </div>

    <script>
        const fileInput = document.getElementById('dropzone-file');
        const previewContainer = document.getElementById('preview-container');
        const uploadInstruction = document.getElementById('upload-instruction');

        // پیش‌نمایش تصویر
        fileInput.addEventListener('change', function () {
            const file = this.files[0];
            if (file && file.type.startsWith('image/')) {
                const reader = new FileReader();
                reader.onload = function (e) {
                    previewContainer.classList.remove('hidden');
                    uploadInstruction.classList.add('hidden');
                    document.getElementById('image-preview').src = e.target.result;
                };
                reader.readAsDataURL(file);
            } else {
                previewContainer.classList.add('hidden');
                uploadInstruction.classList.remove('hidden');
            }
        });
    </script>
@endsection
