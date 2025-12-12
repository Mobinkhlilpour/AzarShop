
@extends('layouts.app')

@section('header')
    <h2 class="font-semibold text-xl text-gray-800 leading-tight">
        محصولات فروشگاه
    </h2>
@endsection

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
                    <span href="{{ route('products.showAll') }}"
                          class="text-gray-600 hover:text-amber-600 font-medium transition">
                    محصولات
                </span>
                </li>


            </ol>
        </nav>


        <div class="max-w-7xl mx-auto">
            <h1 class="px-4 text-2xl lg:text-3xl font-bold mb-8 text-center lg:text-right">محصولات</h1>

            @if($products->isEmpty())
                <div class="px-4 text-center py-20 bg-gray-50 rounded-2xl">
                    <p class="text-lg text-gray-600">هیچ محصولی یافت نشد.</p>
                </div>
            @else

                <div class="grid grid-cols-2
                          lg:grid-cols-5
                          gap-0
                          px-2 lg:px-0">

                    @foreach($products as $product)
                        <div class="group relative bg-white border border-gray-200 hover:border-gray-300
                            hover:shadow-xl transition-all duration-300 overflow-hidden flex flex-col h-full">


                            <a href="{{ route('product.show', $product->slug ?? $product->id) }}" class="absolute inset-0 z-10"></a>


                            @if($product->discount_price && $product->discount_price < $product->price)
                                @php $off = round((($product->price - $product->discount_price)/$product->price)*100); @endphp
                                <div class="absolute top-2 left-2 z-20">
                                <span class="px-2.5 py-1 text-xs font-bold text-white bg-red-600 rounded-full shadow-lg">
                                    {{ $off }}٪
                                </span>
                                </div>
                            @endif

                            <!-- تصویر -->
                            <div class="aspect-square bg-gray-100 overflow-hidden">
                                @php
                                    $mainImage = $product->images->where('position', 0)->first();
                                    $imageUrl = $mainImage ? asset($mainImage->image) : asset('images/default.jpg');
                                @endphp
                                <img src="{{ $imageUrl }}"
                                     alt="{{ $product->title }}"
                                     class="w-full h-full object-cover group-hover:scale-110 transition-transform duration-500">
                            </div>

                            <!-- محتوا -->
                            <div class="p-3.5 space-y-2.5 flex flex-col">

                                <h3 class="font-bold text-sm lg:text-base leading-tight line-clamp-2 text-gray-900">
                                    {{ $product->title }}
                                </h3>

                                <div class="flex justify-between">
                                    <p class="text-xs text-gray-500 truncate">
                                        {{ $product->brand ?? $product->gender }}
                                    </p>
                                    <div class="text-xs font-medium">
                                        @if($product->stock == 0)
                                            <span class="text-red-600">ناموجود</span>
                                        @elseif($product->stock < 5)
                                            <span class="text-orange-600">فقط {{ $product->stock }} عدد</span>
                                        @else
                                            <span class="text-green-600">موجود</span>
                                        @endif
                                    </div>
                                </div>


                                <!-- قیمت یا ناموجود — ارتفاع ثابت -->
                                <div class="mt-2 h-[42px] flex items-center">

                                    @if($product->stock == 0)
                                        <!-- نمایش ناموجود همراه با خط چپ و راست -->
                                        <div class="w-full flex items-center justify-center gap-2">
                                            <span class="flex-1 h-px bg-gray-300"></span>
                                            <span class="text-red-600 text-sm font-bold whitespace-nowrap">ناموجود</span>
                                            <span class="flex-1 h-px bg-gray-300"></span>
                                        </div>

                                    @else
                                        <!-- قیمت -->
                                        <div class="flex flex-wrap items-baseline gap-x-2 gap-y-1 text-xs lg:text-sm">

                                            @if($product->discount_price && $product->discount_price < $product->price)
                                                <div class="flex items-baseline gap-2 max-w-full">
                                                <span class="text-lg lg:text-xl font-black text-red-600 whitespace-nowrap leading-none">
                                                    {{ number_format($product->discount_price) }}
                                                </span>
                                                    <del class="text-gray-400 whitespace-nowrap">
                                                        {{ number_format($product->price) }}
                                                    </del>
                                                </div>
                                            @else
                                                <span class="text-lg lg:text-xl font-black text-gray-900 whitespace-nowrap leading-none">
                                                {{ number_format($product->price) }}
                                            </span>
                                            @endif

                                            <!-- آیکن تومان -->
                                            @if($product->stock > 0)
                                                <svg id="toman" xmlns="http://www.w3.org/2000/svg"
                                                     viewBox="0 0 14 14"
                                                     class="w-4 h-4 text-gray-600 inline-block"
                                                     fill="currentColor">
                                                    <path fill-rule="evenodd" d="M3.057 1.742L3.821 1l.78.75-.776.741-.768-.749zm3.23 2.48c0 .622-.16 1.111-.478 1.467-.201.221-.462.39-.783.505a3.251 3.251 0 01-1.083.163h-.555c-.421 0-.801-.074-1.139-.223a2.045 2.045 0 01-.9-.738A2.238 2.238 0 011 4.148c0-.059.001-.117.004-.176.03-.55.204-1.158.525-1.827l1.095.484c-.257.532-.397 1-.419 1.403-.002.04-.004.08-.004.12 0 .252.055.458.166.618a.887.887 0 00.5.354c.085.028.178.048.278.06.079.01.16.014.243.014h.555c.458 0 .769-.081.933-.244.14-.139.21-.383.21-.731V2.02h1.2v2.202zm5.433 3.184l-.72-.7.709-.706.735.707-.724.7zm-2.856.308c.542 0 .973.19 1.293.569.297.346.445.777.445 1.293v.364h.18v-.004h.41c.221 0 .377-.028.467-.084.093-.055.14-.14.14-.258v-.069c.004-.243.017-1.044 0-1.115L13 8.05v1.574a1.4 1.4 0 01-.287.863c-.306.405-.804.607-1.495.607h-.627c-.061.733-.434 1.257-1.117 1.573-.267.122-.58.21-.937.265a5.845 5.845 0 01-.914.067v-1.159c.612 0 1.072-.082 1.38-.247.25-.132.376-.298.376-.499h-.515c-.436 0-.807-.113-1.113-.339-.367-.273-.55-.667-.55-1.18 0-.488.122-.901.367-1.24.296-.415.728-.622 1.296-.622zm.533 2.226v-.364c0-.217-.048-.389-.143-.516a.464.464 0 00-.39-.187.478.478 0 00-.396.187.705.705 0 00-.136.449.65.65 0 00.003.067c.008.125.066.22.177.283.093.054.21.08.352.08h.533zM9.5 6.707l.72.7.724-.7L10.209 6l-.709.707zm-6.694 4.888h.03c.433-.01.745-.106.937-.29.024.012.065.035.12.068l.074.039.081.042c.135.073.261.133.379.18.345.146.67.22.977.22a1.216 1.216 0 00.87-.34c.3-.285.449-.714.449-1.286a2.19 2.19 0 00-.335-1.145c-.299-.457-.732-.685-1.3-.685-.502 0-.916.192-1.242.575-.113.132-.21.284-.294.456-.032.062-.06.125-.084.191a.504.504 0 00-.03.078 1.67 1.67 0 00-.022.06c-.103.309-.171.485-.205.53-.072.09-.214.14-.427.147-.123-.005-.209-.03-.256-.076-.057-.054-.085-.153-.085-.297V7l-1.201-.5v3.562c0 .261.048.496.143.703.071.158.168.296.29.413.123.118.266.211.43.28.198.084.42.13.665.136v.001h.036zm2.752-1.014a.778.778 0 00.044-.353.868.868 0 00-.165-.47c-.1-.134-.217-.201-.35-.201-.18 0-.33.103-.447.31-.042.071-.08.158-.114.262a2.434 2.434 0 00-.04.12l-.015.053-.015.046c.142.118.323.216.544.293.18.062.325.092.433.092.044 0 .086-.05.125-.152z" clip-rule="evenodd"></path>
                                                </svg>
                                            @endif

                                        </div>
                                    @endif

                                </div>


                                <!-- دکمه‌ها -->
                                @if($product->stock > 0)

                                    <div class="flex gap-2 mt-4">
                                        <a href="{{ route('product.show', $product->slug ?? $product->id) }}"
                                           class="flex-1 text-center py-2.5 bg-gray-100 hover:bg-gray-200 text-xs lg:text-sm font-bold rounded-xl transition relative z-20">
                                            مشاهده
                                        </a>
                                        <form action="{{ route('cart.add', $product->id) }}" method="POST" class="flex-1">
                                            @csrf
                                            <input type="hidden" name="color_id" id="color_id" value="{{ $product->colors->first()->id ?? '' }}">
                                            <input type="hidden" name="size_id" id="size_id" value="{{ $product->sizes->first()->id ?? '' }}">

                                            <button type="submit"
                                                    class="w-full py-2.5 bg-emerald-600 hover:bg-emerald-700 text-white text-xs lg:text-sm font-bold rounded-xl transition shadow-sm relative z-20">
                                                خرید
                                            </button>
                                        </form>
                                    </div>
                                @else
                                    <div class="mt-4">
                                        <a href="{{ route('product.show', $product->slug ?? $product->id) }}"
                                           class="block text-center py-2.5 bg-gray-100 hover:bg-gray-200 text-xs lg:text-sm font-bold rounded-xl transition relative z-20">
                                            مشاهده محصول
                                        </a>
                                    </div>
                                @endif
                            </div>
                        </div>

                    @endforeach
                </div>
            @endif
        </div>

        <div class="mt-8 flex justify-center">
            {{ $products->withQueryString()->links('pagination.Custom-Green') }}
        </div>



@endsection
