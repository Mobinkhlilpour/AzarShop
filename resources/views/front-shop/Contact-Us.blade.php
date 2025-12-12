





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
                    تماس با ما
                </span>
            </li>

        </ol>
    </nav>


    <section class="px-4 mb-24">
        <div class="container mx-auto max-w-screen-xl">

            <div class="flex justify-center relative my-16">
                <h2 class="font-YekanBakh-ExtraBlack text-3xl">تمــــــاس بــــا مــــا</h2>
                <div class="absolute -top-6">
                    <span class="font-YekanBakh-ExtraBlack text-6xl text-opacity-10 text-stone-900">contact</span>
                </div>
                <div class="bg-orange-200 w-20 h-1.5 rounded-full absolute top-10"></div>
            </div>

            <div class="relative">
                <div class="px-5 mx-auto flex sm:flex-nowrap flex-wrap">
                    <!-- بخش دکمه پشتیبانی -->
                    <div class="lg:w-1/3 md:w-1/2 flex flex-col justify-center items-start md:ml-auto w-full mt-8 md:mt-0 mb-8 md:mb-0">
                        <div class="mr-2 mb-6">
                            <p class="font-YekanBakh-Bold text-base mb-2">نیاز به راهنمایی دارید؟</p>
                            <p class="text-xs leading-6">اگر سوالی دارید یا به پشتیبانی نیاز دارید، از طریق دکمه زیر با ما در ارتباط باشید.</p>
                        </div>
                        <button onclick="window.location.href='{{ route('tickets.index') }}'"
                                class="bg-stone-800 hover:bg-stone-900 text-white px-8 py-3 rounded-full shadow-md text-sm transition-all">
                            ارتباط با پشتیبانی
                        </button>
                    </div>

                    <!-- نقشه و اطلاعات تماس -->
                    <div class="lg:w-2/3 md:w-1/2 rounded-3xl  sm:mr-10 p-10  md:flex items-end justify-start relative">
                        <iframe width="100%" height="100%" class="absolute inset-0" frameborder="0" title="map" marginheight="0"
                                marginwidth="0" scrolling="no"
                                src="https://maps.google.com/maps?width=100%&amp;height=600&amp;hl=en&amp;q=%C4%B0zmir+(My%20Business%20Name)&amp;ie=UTF8&amp;t=&amp;z=14&amp;iwloc=B&amp;output=embed"
                                style="filter: grayscale(1) contrast(1.2) opacity(0.4);"></iframe>
                        <div class="bg-white relative flex flex-wrap py-6 rounded-2xl mx-8">
                            <div class="lg:w-1/2 px-6">
                                <p class="font-YekanBakh-Bold text-base mb-2">مکـــان:</p>
                                <p class="mb-4 text-xs leading-6">جهت ارتباط با ما و ارسال نظرات و پیشنهادات خود می توانید از فرم زیر استفاده نمایید.</p>
                            </div>
                            <div class="lg:w-1/2 px-6 mt-4 lg:mt-0">
                                <p class="font-YekanBakh-Bold text-base mb-2">ایمیــل:</p>
                                <a class="text-orange-500 leading-relaxed">{{$setting->email}}</a>
                                <p class="font-YekanBakh-Bold text-base mb-2">تمـاس:</p>
                                <p class="leading-relaxed">{{$setting->phone}}</p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

@endsection

@section('scripts')

@endsection

