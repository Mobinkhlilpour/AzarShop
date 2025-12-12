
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
                <a href="{{route('blog.index') }}"
                   class="text-gray-600 hover:text-amber-600 font-medium transition">
                    محصولات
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

    <!-- تصویر اصلی مقاله -->
    <div class="relative overflow-hidden rounded-3xl shadow-2xl mb-12 -mx-4 md:mx-0">
        <img src="{{ asset($post->image) }}"
             alt="{{ $post->title }}"
             class="w-full h-96 md:h-[500px] object-cover">
        <div class="absolute inset-0 bg-gradient-to-t from-black/60 via-transparent to-transparent"></div>
        <div class="absolute bottom-0 left-0 right-0 p-8 md:p-12 text-white">
            <h1 class="text-3xl md:text-5xl font-YekanBakh-ExtraBlack leading-tight">
                {{ $post->title }}
            </h1>
        </div>
    </div>

    <!-- متادیتا -->
    <div class="flex flex-wrap items-center gap-6 text-sm text-gray-600 mb-10 border-b border-amber-100 pb-8">
        <div class="flex items-center gap-2 font-semibold">
            <svg class="w-5 h-5 text-amber-600" fill="currentColor" viewBox="0 0 20 20">
                <path fill-rule="evenodd" d="M6 2a1 1 0 00-1 1v1H4a2 2 0 00-2 2v10a2 2 0 002 2h12a2 2 0 002-2V6a2 2 0 00-2-2h-1V3a1 1 0 10-2 0v1H7V3a1 1 0 00-1-1z" clip-rule="evenodd"/>
            </svg>
            {{ jdate($post->created_at)->format('j F Y') }}
        </div>
        @if($post->read_time)
            <div class="flex items-center gap-2 font-semibold">
                <svg class="w-5 h-5 text-amber-600" fill="currentColor" viewBox="0 0 20 20">
                    <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm1-12a1 1 0 10-2 0v4a1 1 0 00.293.707l2.828 2.829a1 1 0 101.414-1.414L11 9.586V6z" clip-rule="evenodd"/>
                </svg>
                {{ $post->read_time }} دقیقه مطالعه
            </div>
        @endif
    </div>

    <!-- خلاصه مقاله -->
    <article class="text-2xl max-w-none text-gray-800 leading-relaxed mb-12">
        <p class="text-lg font-semibold text-stone-900 mb-4">
            {{ $post->excerpt }}
        </p>
    </article>

    <!-- محتوای مقاله -->
    <span class="text-xl max-w-none text-gray-800 leading-relaxed mb-20">
    {!! nl2br(str_replace('. ', ".<br>", $post->content)) !!}
    </span>



    <div class="flex justify-center my-20">
        <div class="w-24 h-1 bg-gradient-to-r from-transparent via-orange-500 to-transparent rounded-full"></div>
    </div>

    <!-- مطالب مرتبط -->
    @if($relatedPosts->count() > 0)
        <section class="mt-20 pt-16 border-t-2 border-amber-100">
            <h3 class="text-3xl font-YekanBakh-ExtraBlack text-stone-800 mb-10 text-center">
                مطالب مرتبط
            </h3>
            <div class="grid sm:grid-cols-2 lg:grid-cols-3 gap-8">
                @foreach($relatedPosts as $related)
                    <a href="{{ route('blog.show', $related->title) }}"
                       class="group block bg-white rounded-3xl overflow-hidden shadow-lg border border-amber-100
                              hover:shadow-2xl hover:border-amber-300 transition-all duration-500">
                        <div class="overflow-hidden">
                            <img src="{{ asset($related->image) }}"
                                 alt="{{ $related->title }}"
                                 class="w-full h-48 object-cover group-hover:scale-110 transition-transform duration-700">
                        </div>
                        <div class="p-6">
                            <h4 class="font-YekanBakh-ExtraBlack text-lg text-stone-800 mb-3 line-clamp-2
                                       group-hover:text-amber-700 transition-colors">
                                {{ $related->title }}
                            </h4>
                            <p class="text-sm text-gray-600 line-clamp-2 leading-relaxed">
                                {{ Str::limit(strip_tags($related->excerpt ?? $related->description), 90) }}
                            </p>
                            <span class="inline-flex items-center gap-2 mt-4 text-amber-600 font-bold text-sm">
                                ادامه مطلب
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M9 5l7 7-7 7"/>
                                </svg>
                            </span>
                        </div>
                    </a>
                @endforeach
            </div>
        </section>
    @endif



@endsection

@section('scripts')

@endsection

