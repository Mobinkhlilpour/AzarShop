




@extends('layouts.app')



@section('content')

    <nav class="max-w-7xl mx-auto px-4 py-5 " aria-label="Breadcrumb">
        <ol class="flex items-center space-x-3 rtl:space-x-reverse text-sm">
            <li>
                <a href="{{ route('index') }}"
                   class="text-gray-500 hover:text-amber-600 font-medium transition flex items-center gap-2">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                              d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6"/>
                    </svg>
                    خانه
                </a>
            </li>

            <li class="flex items-center">
                <svg class="w-4 h-4 text-gray-400 mx-2" fill="currentColor" viewBox="0 0 24 24">
                    <path d="M9 5l7 7-7 7"/>
                </svg>
                <span
                      class="text-gray-600 font-medium transition">
                     وبلاگ ها
                </span>

            </li>


        </ol>
    </nav>

    <main class="container mx-auto max-w-screen-lg  flex-grow">

        <section class="container mx-auto max-w-3xl px-4 ">
            <form action="{{ route('blog.search') }}" method="GET" class="flex flex-col sm:flex-row gap-3 sm:gap-0">

                <!-- فیلد جستجو -->
                <input type="text"
                       name="q"
                       value="{{ request('q') }}"
                       placeholder="جستجو در مقالات..."
                       class="w-full sm:flex-1 p-4 border border-gray-300 rounded-lg focus:outline-none focus:border-amber-400"
                       autocomplete="off">

                <!-- دکمه جستجو -->
                <button type="submit"
                        class="w-full sm:w-auto mt-2 sm:mt-0 px-6 py-3 bg-amber-500 text-white rounded-lg hover:bg-amber-600 transition-colors">
                    جستجو
                </button>
            </form>

            <!-- متن اختیاری پایین فرم -->
            <p class="text-center mt-4 text-sm text-gray-500">
                بیش از {{ $posts->total() ?? 0 }} مقاله موجود است
            </p>
        </section>



        {{-- لیست مقالات --}}
        <main class="container mx-auto max-w-6xl px-6 grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-8 pb-20">



            @forelse($posts as $post)
                <article class="bg-white rounded-2xl shadow-md border border-amber-100 hover:shadow-lg hover:-translate-y-1 transition-all duration-200">
                    <img src="{{ asset($post->image) }}"
                         alt="{{ $post->title }}" class="rounded-t-2xl h-52 w-full object-cover">
                    <div class="p-6">
                        <h2 class="text-xl font-semibold text-amber-700 mb-3 line-clamp-2">{{ $post->title }}</h2>
                        <p class="text-gray-500 text-sm clamp-2 my-4">
                            {{ strip_tags($post->excerpt) }}
                        </p>
                        <div class="flex items-center justify-between text-sm text-gray-400">
                            <span>{{ jdate($post->created_at)->format('d F Y') }}</span>
                            <a href="{{ route('blog.show', $post->title) }}"
                               class="text-amber-600 hover:underline font-semibold">ادامه مطلب →</a>
                        </div>
                    </div>
                </article>
            @empty
                <div class="col-span-full text-center text-gray-500 py-20">
                    <p>هیچ مقاله‌ای یافت نشد 🐝</p>
                </div>
            @endforelse

        </main>

        {{-- صفحه‌بندی --}}
        <div class="container mx-auto max-w-5xl px-6 pb-16">
            {{ $posts->links('pagination::tailwind') }}
        </div>

    </main>


@endsection

@section('scripts')
    <script>
        // گرفتن متن
        const p = document.getElementById('post-summary');
        const fullText = p.textContent;

        // تعداد کاراکتری که میخوایم نمایش بدیم
        const maxLength = 60;

        // برش متن بدون خراب شدن کاراکترهای فارسی
        if(fullText.length > maxLength){
            p.textContent = fullText.slice(0, maxLength) + '...';
        }
    </script>

@endsection
