{{-- صفحه‌بندی حرفه‌ای سبز ملایم – 2025 Style --}}
<nav class="flex items-center justify-center gap-1" aria-label="Pagination">
    {{-- لینک قبلی --}}
    @if ($paginator->onFirstPage())
        <span class="px-4 py-3 text-gray-400 bg-gray-100 rounded-xl cursor-not-allowed">
            قبلی
        </span>
    @else
        <a href="{{ $paginator->previousPageUrl() }}" rel="prev"
           class="px-5 py-3 bg-white border border-gray-200 text-gray-800 rounded-xl hover:bg-green-50 hover:border-green-400 hover:text-green-700 transition-all duration-200 font-medium shadow-sm">
            قبلی
        </a>
    @endif

    {{-- اعداد صفحه --}}
    @foreach ($elements as $element)
        @if (is_string($element))
            <span class="px-4 py-3 text-gray-400">{{ $element }}</span>
        @endif

        @if (is_array($element))
            @foreach ($element as $page => $url)
                @if ($page == $paginator->currentPage())
                    <span class="px-5 py-3 bg-gradient-to-r from-green-500 to-emerald-600 text-white font-bold rounded-xl shadow-lg shadow-green-500/30">
                        {{ $page }}
                    </span>
                @else
                    <a href="{{ $url }}"
                       class="px-5 py-3 bg-white border border-gray-200 text-gray-700 hover:bg-green-50 hover:border-green-400 hover:text-green-700 rounded-xl font-medium transition-all duration-200 shadow-sm hover:shadow-md">
                        {{ $page }}
                    </a>
                @endif
            @endforeach
        @endif
    @endforeach

    {{-- لینک بعدی --}}
    @if ($paginator->hasMorePages())
        <a href="{{ $paginator->nextPageUrl() }}" rel="next"
           class="px-5 py-3 bg-white border border-gray-200 text-gray-800 rounded-xl hover:bg-green-50 hover:border-green-400 hover:text-green-700 transition-all duration-200 font-medium shadow-sm">
            بعدی
        </a>
    @else
        <span class="px-4 py-3 text-gray-400 bg-gray-100 rounded-xl cursor-not-allowed">
            بعدی
        </span>
    @endif
</nav>
