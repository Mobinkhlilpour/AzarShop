@php
    $level = $level ?? 0;
@endphp

<div class="mb-3">
    <div class="flex items-center justify-between p-3 rounded border shadow-sm cursor-pointer
                hover:bg-gray-100 transition-colors duration-150
                {{ $level == 0 ? 'bg-blue-50 border-blue-300' : 'bg-white border-gray-300' }}"
         onclick="this.querySelector('.toggle-icon')?.classList.toggle('rotate-90'); this.nextElementSibling.classList.toggle('hidden')">

        <div class="flex items-center space-x-2">
            {{-- فلش باز/بسته شدن --}}
            @if($category->children->count())
                <svg class="toggle-icon w-4 h-4 transform transition-transform duration-300 text-gray-600" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/>
                </svg>
            @else
                <span class="w-4 h-4 inline-block"></span>
            @endif

            {{-- نام دسته --}}
            <span class="font-medium text-gray-800 ml-{{ $level * 4 }}">
                {{ $category->name }}
                @if($category->children->count())
                    <span class="text-sm text-gray-500">({{ $category->children->count() }})</span>
                @endif
            </span>
        </div>

        {{-- عملیات --}}
        <div class="flex ">
            {{-- ویرایش --}}
            <a href="{{ route('categoryShow.edit', ['slug' => $category->slug]) }}"
               class="bg-blue-600 p-2 rounded-full text-white hover:bg-blue-700 flex items-center justify-center mx-2">
                <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4" fill="none"
                     viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                    <path stroke-linecap="round" stroke-linejoin="round"
                          d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5"/>
                    <path stroke-linecap="round" stroke-linejoin="round"
                          d="M18.5 2.5a2.121 2.121 0 113 3L12 15l-4 1 1-4 9.5-9.5z"/>
                </svg>
            </a>

            {{-- حذف --}}
            <form action="{{ route('category.delete', ['slug' => $category->slug]) }}" method="POST"
                  onsubmit="return confirm('آیا از حذف این دسته مطمئن هستید؟')">
                @csrf
                @method('DELETE')
                <button type="submit"
                        class="bg-red-600 p-2 rounded-full text-white hover:bg-red-700 flex items-center justify-center">
                    <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4" fill="none"
                         viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                        <path stroke-linecap="round" stroke-linejoin="round"
                              d="M6 18L18 6M6 6l12 12"/>
                    </svg>
                </button>
            </form>
        </div>

    </div>

    {{-- زیر دسته‌ها --}}
    @if($category->children->count())
        <div class="ml-4 mt-2 hidden space-y-2">
            @foreach($category->children as $child)
                @include('Admin.Category.Category-Item', [
                    'category' => $child,
                    'level' => $level + 1
                ])
            @endforeach
        </div>
    @endif
</div>
