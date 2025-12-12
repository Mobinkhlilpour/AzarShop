<script src="https://cdnjs.cloudflare.com/ajax/libs/flowbite/2.3.0/flowbite.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/alpinejs@3.x.x/dist/cdn.min.js" defer></script>

<header class="bg-white/95 backdrop-blur-md border-b border-gray-100 sticky top-0 z-50 shadow-sm">

    <div class="max-w-screen-xl mx-auto px-4">
        <div class="flex items-center justify-between h-16 md:h-20">

            <!-- === منوی موبایل + لوگو === -->
            <div class="flex items-center gap-4">

                <!-- دکمه منوی موبایل (زیبا و مینیمال) -->
                <div class="lg:hidden">
                    <label for="mobile-drawer" class="cursor-pointer p-2 rounded-lg hover:bg-gray-100 transition">
                        <svg class="w-6 h-6 text-gray-700 swap-off" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M4 6h16M4 12h16M4 18h16"/>
                        </svg>
                    </label>
                </div>

            </div>

            <!-- لوگو -->
            @php $setting = \App\Models\Setting::first(); @endphp
            <a href="{{ route('index') }}" class="flex items-center">
                @if($setting && $setting->logo)
                    <img src="{{ asset($setting->logo) }}" alt="لوگو" class="h-10 w-auto object-contain">
                @endif
            </a>

            <!-- === منوی دسکتاپ === -->
            <nav class="hidden lg:flex items-center"  x-data="{ open: false, active: null }">
                <ul class="flex items-center gap-8">

                    <li>
                        <a href="{{ route('index') }}"
                           class="hover:text-amber-600 transition relative group py-2">
                            خانه
                            <span class="absolute bottom-0 left-0 w-0 h-0.5 bg-amber-500 group-hover:w-full transition-all duration-300"></span>
                        </a>
                    </li>



                    @php
                        use App\Models\Category;

                        // همه دسته‌ها
                        $allCategories = Category::all();

                        // دسته‌های مادر
                        $parents = $allCategories->where('parent_id', null);
                    @endphp

                    <li class="relative" x-data="{ open:false, active:null }"
                        @mouseenter="open = true"
                        @mouseleave="open = false; active = null">


                        <button class="flex items-center gap-1 hover:text-amber-600 transition font-medium py-2 relative group">
                            دسته‌بندی محصولات
                            <svg class="w-4 h-4 transition" :class="open ? 'rotate-180' : ''" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"/>
                            </svg>

                            <!-- خط زیر متن -->
                            <span class="absolute bottom-0 left-0 w-0 h-0.5 bg-amber-500 transition-all duration-300 group-hover:w-full"></span>
                        </button>

                        <!-- مگامنو -->
                        <div x-show="open"
                             x-transition
                             class="fixed inset-x-0 top-20 mx-auto w-full max-w-7xl bg-white rounded-2xl shadow-2xl border border-gray-100 z-50 overflow-hidden"
                             style="display: none;">

                            <div class="grid grid-cols-9 gap-6 p-8 h-[400px]">

                                <!-- دسته‌های مادر -->
                                <div class="col-span-3 bg-gray-50 rounded-xl p-5 overflow-y-auto max-h-[560px]">
                                    <h3 class="font-bold text-lg text-gray-800 mb-4">همه دسته‌ها</h3>

                                    <script>
                                        window.categoriesData = {
                                            parents: @json($parents->values()),
                                            subs: @json($allCategories->values())
                                        }
                                    </script>

                                    <ul class="space-y-1">
                                        @foreach($parents as $parent)
                                            <li>
                                                <button @click="active = {{ $parent->id }}"
                                                        class="w-full text-right px-4 py-3 rounded-lg transition flex items-center justify-between gap-2"
                                                        :class="active === {{ $parent->id }} ?
                                                                    'bg-amber-100 text-amber-700 font-semibold' :
                                                                    'hover:bg-gray-200'">
                                                    <span>{{ $parent->name }}</span>
                                                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"/>
                                                    </svg>
                                                </button>
                                            </li>
                                        @endforeach
                                    </ul>
                                </div>

                                <!-- زیرمجموعه‌ها -->
                                <div class="col-span-6 overflow-y-auto max-h-[560px] pr-6" x-show="active !== null">
                                    <template x-if="active !== null">
                                        <div>

                                            <!-- عنوان دسته مادر -->
                                            <h3 class="font-bold text-2xl text-gray-800 mb-8 pb-4 border-b border-gray-200">
                                                <span x-text="window.categoriesData.parents.find(c => c.id === active)?.name"></span>
                                            </h3>

                                            <!-- زیرمجموعه‌ها ۴ ستونه -->
                                            <div class="grid grid-cols-4 gap-x-10 gap-y-10">
                                                <template x-for="sub in window.categoriesData.subs.filter(s => s.parent_id === active)" :key="sub.id">
                                                    <div class="space-y-4">
                                                        <h4 class="font-bold text-gray-800 hover:text-amber-600 transition text-base cursor-pointer"
                                                            x-text="sub.name"></h4>

                                                        <!-- لینک‌های نمونه (می‌تونی حذف یا دینامیک کنی) -->
                                                        <ul class="space-y-2.5 text-sm text-gray-600">
                                                            <template x-for="child in window.categoriesData.subs.filter(c => c.parent_id === sub.id)" :key="child.id">
                                                                <li>
                                                                    <a :href="'/category/' + child.id + '/products'"
                                                                       class="hover:text-amber-600 block"
                                                                       x-text="child.name">
                                                                    </a>
                                                                </li>
                                                            </template>

                                                            <li class="pt-3">
                                                                <a :href="'/category/' + sub.id + '/products'"
                                                                   class="text-amber-600 font-medium text-xs hover:underline flex items-center gap-1">
                                                                    مشاهده همه
                                                                    <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M9 5l7 7-7 7"/>
                                                                    </svg>
                                                                </a>
                                                            </li>
                                                        </ul>

                                                    </div>
                                                </template>
                                            </div>

                                        </div>
                                    </template>
                                </div>

                            </div>
                        </div>
                    </li>



                    <li>
                        <a href="{{ route('products.showAll') }}"
                           class="hover:text-amber-600 transition relative group py-2">
                            محصولات
                            <span class="absolute bottom-0 left-0 w-0 h-0.5 bg-amber-500 group-hover:w-full transition-all duration-300"></span>
                        </a>
                    </li>

                    <li>
                        <a href="{{ route('faq.show') }}"
                           class="hover:text-amber-600 transition relative group py-2">
                            سوالات متداول
                            <span class="absolute bottom-0 left-0 w-0 h-0.5 bg-amber-500 group-hover:w-full transition-all duration-300"></span>
                        </a>
                    </li>

                    <li>
                        <a href="{{ route('blog.index') }}"
                           class="hover:text-amber-600 transition relative group py-2">
                            وبلاگ
                            <span class="absolute bottom-0 left-0 w-0 h-0.5 bg-amber-500 group-hover:w-full transition-all duration-300"></span>
                        </a>
                    </li>

                    <li>
                        <a href="{{route('about.show')}}"
                           class="hover:text-amber-600 transition relative group py-2">
                            درباره ما
                            <span class="absolute bottom-0 left-0 w-0 h-0.5 bg-amber-500 group-hover:w-full transition-all duration-300"></span>
                        </a>
                    </li>

                    <li>
                        <a href="{{ route('contact.show') }}"
                           class="hover:text-amber-600 transition relative group py-2">
                            تماس با ما
                            <span class="absolute bottom-0 left-0 w-0 h-0.5 bg-amber-500 group-hover:w-full transition-all duration-300"></span>
                        </a>
                    </li>

                </ul>



            </nav>

            <!-- === آیکون‌های راست (سبد خرید + کاربر) === -->
            <div class="flex items-center gap-4">

                <!-- علاقه‌مندی‌ها -->
                @php
                    $wishlistCount = auth()->check()
                        ? auth()->user()->wishlists()->count()
                        : 0;
                @endphp

                <a href="{{ route('wishlist.index') }}" class="relative group p-2.5 rounded-full hover:bg-pink-50 transition">
                    <svg class="w-6 h-6 text-gray-700 group-hover:text-pink-600 transition" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                              d="M4.318 6.318a4.5 4.5 0 000 6.364L12 20.364l7.682-7.682a4.5 4.5 0 00-6.364-6.364L12 7.636l-1.318-1.318a4.5 4.5 0 00-6.364 0z"/>
                    </svg>

                    @if($wishlistCount > 0)
                        <span class="absolute -top-1 -right-1 bg-gradient-to-r from-pink-500 to-red-500 text-white text-xs font-bold rounded-full w-5 h-5 flex items-center justify-center shadow-lg animate-pulse">
                {{ $wishlistCount }}
            </span>
                    @endif
                </a>

                <!-- سبد خرید -->
                @php
                    $cartCount = \App\Helpers\Cart\Cart::count();
                @endphp

                <a href="{{ route('cart.index') }}" class="relative group p-2.5 rounded-full hover:bg-pink-50 transition">
                    <svg class="w-6 h-6 text-gray-700 group-hover:text-pink-600 transition" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                              d="M3 3h2l.4 2M7 13h10l4-8H5.4m0 0L7 13m0 0l-1.5 6m1.5-6h10m-10 6h8m-8 0a2 2 0 11-4 0 2 2 0 014 0z"/>
                    </svg>

                    @if($cartCount > 0)
                        <span class="absolute -top-1 -right-1 bg-gradient-to-r from-pink-500 to-red-500 text-white text-xs font-bold rounded-full w-5 h-5 flex items-center justify-center shadow-lg animate-pulse">
                {{ $cartCount }}
            </span>
                    @endif
                </a>

                <!-- پروفایل کاربر – مینیمال و مدرن -->
                @if(auth()->check())
                    <div class="relative">

                        <!-- دکمه آواتار -->
                        <button type="button" data-dropdown-toggle="user-dropdown"
                                class="w-11 h-11 rounded-full overflow-hidden ring-1 ring-gray-300 hover:ring-pink-400 transition-shadow shadow-sm">
                            @if(Auth::user()->avatar)
                                <img src="{{ Auth::user()->avatar }}" alt="آواتار" class="w-full h-full object-cover">
                            @else
                                <div class="w-full h-full bg-gradient-to-br from-pink-100 to-red-100 flex items-center justify-center text-gray-700 font-bold text-lg">
                                    {{ Str::substr(Auth::user()->name, 0, 1) }}
                                </div>
                            @endif
                        </button>

                        <!-- دراپ‌داون -->
                        <div id="user-dropdown" class="hidden absolute right-0 mt-2 w-64 bg-white rounded-2xl shadow-xl border border-gray-100 overflow-hidden z-50">

                            <!-- هدر پروفایل -->
                            <div class="p-4 bg-gradient-to-br from-pink-50 to-red-50 text-center border-b border-gray-100">
                                <div class="w-16 h-16 mx-auto rounded-full bg-white shadow flex items-center justify-center text-2xl font-bold text-pink-600">
                                    {{ Str::substr(Auth::user()->name, 0, 1) }}
                                </div>
                                <p class="mt-2 font-semibold text-gray-800 text-base truncate">{{ Auth::user()->name }}</p>
                                <p class="text-xs text-gray-500 truncate">{{ Auth::user()->phone_number }}</p>
                            </div>

                            <!-- منو -->
                            <div class="p-2.5 space-y-1">
                                @if(Auth::user()->is_manager ?? false)
                                    <a href="{{ route('admin') }}" class="flex items-center gap-3 px-3 py-2 rounded-lg hover:bg-pink-50 transition text-gray-700">
                                        <svg class="w-5 h-5 text-pink-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                                  d="M10.325 4.317c.426-1.756 2.924-1.756 3.35 0a1.724 1.724 0 002.573 1.066c1.543-.94 3.31.826 2.37 2.37a1.724 1.724 0 001.065 2.572c1.756.426 1.756 2.924 0 3.35a1.724 1.724 0 00-1.066 2.573c.94 1.543-.826 3.31-2.37 2.37a1.724 1.724 0 00-2.572 1.065c-.426 1.756-2.924 1.756-3.35 0a1.724 1.724 0 00-2.573-1.066c-1.543.94-3.31-.826-2.37-2.37a1.724 1.724 0 00-1.065-2.572c-1.756-.426-1.756-2.924 0-3.35a1.724 1.724 0 001.066-2.573c-.94-1.543.826-3.31 2.37-2.37.996.608 2.296.07 2.572-1.065z M15 12a3 3 0 11-6 0 3 3 0 016 0z"/>
                                        </svg>
                                        <span class="text-sm font-medium">پنل مدیریت</span>
                                    </a>
                                @endif

                                <a href="{{ url('/dashboard') }}" class="flex items-center gap-3 px-3 py-2 rounded-lg hover:bg-pink-50 transition text-gray-700">
                                    <svg class="w-5 h-5 text-pink-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                              d="M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4"/>
                                    </svg>
                                    <span class="text-sm font-medium">سفارش‌های من</span>
                                </a>

                                <a href="{{ route('wishlist.index') }}" class="flex items-center gap-3 px-3 py-2 rounded-lg hover:bg-pink-50 transition text-gray-700">
                                    <svg class="w-5 h-5 text-pink-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                              d="M4.318 6.318a4.5 4.5 0 000 6.364L12 20.364l7.682-7.682a4.5 4.5 0 00-6.364-6.364L12 7.636l-1.318-1.318a4.5 4.5 0 00-6.364 0z"/>
                                    </svg>
                                    <span class="text-sm font-medium">علاقه‌مندی‌ها</span>
                                </a>

                                <a href="{{ route('tickets.index') }}" class="flex items-center gap-3 px-3 py-2 rounded-lg hover:bg-pink-50 transition text-gray-700">
                                    <svg class="w-5 h-5 text-pink-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                              d="M8 12h.01M12 12h.01M16 12h.01M21 12c0 4.418-4.03 8-9 8a9.863 9.863 0 01-4.255-.949L3 20l1.395-3.72C3.512 15.042 3 13.574 3 12c0-4.418 4.03-8 9-8s9 3.582 9 8z"/>
                                    </svg>
                                    <span class="text-sm font-medium">پشتیبانی</span>
                                </a>

                                <div class="h-px bg-gray-200 my-2"></div>

                                <form method="POST" action="{{ route('logout') }}">
                                    @csrf
                                    <button class="w-full flex items-center gap-3 px-3 py-2 rounded-lg hover:bg-red-50 text-red-600 transition text-sm font-medium">
                                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                                  d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h4a3 3 0 013 3v1"/>
                                        </svg>
                                        خروج از حساب
                                    </button>
                                </form>

                            </div>
                        </div>
                    </div>
                @else
                    <a href="{{ route('login.Show') }}" class="px-4 py-2 bg-gradient-to-r from-pink-600 to-red-600 text-white font-medium rounded-full hover:shadow-lg hover:scale-105 transition transform text-sm">
                        ورود | ثبت‌نام
                    </a>
                @endif

        </div>
    </div>

    <!-- نوار جستجوی مینیمال و فوق‌العاده شیک – مخصوص فروشگاه لباس 2025 -->
    <div class="bg-white border-b border-gray-100 sticky top-0 z-20">
        <div class="max-w-screen-xl mx-auto px-4 py-3">
            <form action="{{ route('search.index') }}" method="GET" class="max-w-4xl mx-auto">
                <div class="relative">
                    <input
                        type="text"
                        name="q"
                        placeholder="جستجوی مانتو، لباس مجلسی، کتونی، شال ..."
                        value="{{ request('q') }}"
                        autocomplete="off"
                        class="w-full h-12 pl-12 pr-6 text-gray-800 bg-gray-50/70
                           border border-transparent rounded-full
                           transition-all duration-300 ease-out
                           placeholder:text-gray-400 text-base font-light
                           focus:bg-white focus:border-amber-300 focus:outline-none
                           focus:ring-4 focus:ring-amber-400/10
                           hover:bg-gray-100/80 backdrop-blur-sm"
                    >

                    <!-- آیکون جستجو – کمی بزرگ‌تر و ظریف‌تر -->
                    <div class="absolute left-4 top-1/2 -translate-y-1/2 text-gray-500 pointer-events-none">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.2"
                                  d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/>
                        </svg>
                    </div>
                </div>
            </form>
        </div>
    </div>
    </div>

</header>

<!-- دراور موبایل (زیبا و مدرن) -->
<input type="checkbox" id="mobile-drawer" class="drawer-toggle" />

<div class="drawer-side z-[9999]">
    <label for="mobile-drawer" class="drawer-overlay"></label>

    <div class="bg-white w-64 min-h-full shadow-2xl flex flex-col">
        <!-- هدر کوچک -->
        <div class="flex items-center justify-between p-4 border-b">
            <h3 class="text-xl font-bold bg-gradient-to-r from-amber-600 to-orange-600 bg-clip-text text-transparent">
                منو
            </h3>
            <label for="mobile-drawer" class="cursor-pointer p-2 hover:bg-gray-100 rounded-lg transition">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="3" d="M6 18L18 6M6 6l12 12"/>
                </svg>
            </label>
        </div>

        <!-- لیست منو (فشرده و زیبا) -->
        <nav class="flex-1 px-3 py-2">
            <ul class="space-y-1">
                {{-- دسته بندی‌ها در موبایل --}}
                <div class="mt-4 border-t pt-4" x-data="{ openCat:false, active:null }">

                    <!-- عنوان دسته‌بندی‌ها -->
                    <button @click="openCat = !openCat"
                            class="w-full flex items-center justify-between px-4 py-3 rounded-xl bg-gray-50 hover:bg-gray-100 transition text-gray-700 font-semibold">

                        <svg class="w-6 h-6 text-amber-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                  d="M4 4h6v6H4V4zm10 0h6v6h-6V4zM4 14h6v6H4v-6zm10 0h6v6h-6v-6z" />
                        </svg>

                        دسته‌بندی محصولات
                        <svg class="w-5 h-5 transition" :class="openCat ? 'rotate-180' : ''" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"/>
                        </svg>
                    </button>

                    <!-- والدها -->
                    <div x-show="openCat" x-transition class="mt-3 space-y-2">

                        @foreach($parents as $parent)
                            <div x-data="{ openSub:false }" class="border rounded-lg overflow-hidden">

                                <button @click="openSub = !openSub"
                                        class="flex items-center justify-between w-full px-4 py-3 bg-gray-100 hover:bg-gray-200 text-gray-800">
                                    {{ $parent->name }}
                                    <svg class="w-4 h-4 transition" :class="openSub ? 'rotate-180' : ''" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"/>
                                    </svg>
                                </button>

                                <!-- زیرمجموعه سطح ۲ -->
                                <div x-show="openSub" x-transition class="bg-white px-4 py-2 space-y-2">

                                    @foreach($allCategories->where('parent_id', $parent->id) as $sub)
                                        <div x-data="{ openChild:false }" class="border-l pl-3">

                                            <button @click="openChild = !openChild"
                                                    class="flex justify-between w-full py-2 text-gray-700 hover:text-amber-600">
                                                {{ $sub->name }}
                                                <svg class="w-3 h-3 transition" :class="openChild ? 'rotate-180' : ''" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"/>
                                                </svg>
                                            </button>

                                            <!-- سطح ۳ -->
                                            <ul x-show="openChild" x-transition class="pl-3 text-sm text-gray-600 space-y-1">
                                                @foreach($allCategories->where('parent_id', $sub->id) as $child)
                                                    <li>
                                                        <a href="{{route('product.category' , $child->id)}}" class="hover:text-amber-600">
                                                            {{ $child->name }}
                                                        </a>
                                                    </li>
                                                @endforeach

                                                <li>
                                                    <a href="{{route('product.category' , $child->id)}}" class="text-amber-600 font-medium text-xs">
                                                        مشاهده همه →
                                                    </a>
                                                </li>
                                            </ul>

                                        </div>
                                    @endforeach

                                </div>

                            </div>
                        @endforeach

                    </div>

                </div>

                <li>
                    <a href="{{ route('index') }}" class="flex items-center gap-3 px-4 py-3 rounded-xl hover:bg-amber-50 transition text-gray-700 font-medium">
                        <svg class="w-5 h-5 text-amber-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0h6"/>
                        </svg>
                        خانه
                    </a>
                </li>

                <li>
                    <a href="{{ route('products.showAll') }}" class="flex items-center gap-3 px-4 py-3 rounded-xl hover:bg-amber-50 transition text-gray-700 font-medium">
                        <svg class="w-5 h-5 text-pink-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 11V7a4 4 0 00-8 0v4M5 9h14l1 12H4L5 9z"/>
                        </svg>
                        محصولات
                    </a>
                </li>

                <li>
                    <a href="{{ route('faq.show') }}" class="flex items-center gap-3 px-4 py-3 rounded-xl hover:bg-amber-50 transition text-gray-700 font-medium">
                        <svg class="w-5 h-5 text-blue-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8.228 9a3.5 3.5 0 003.272-2.5c1.482 0 2.794 1.079 3.272 2.5H8.228zM12 14v2m0 4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/>
                        </svg>
                        سوالات متداول
                    </a>
                </li>

                <li>
                    <a href="{{ route('blog.index') }}" class="flex items-center gap-3 px-4 py-3 rounded-xl hover:bg-amber-50 transition text-gray-700 font-medium">
                        <svg class="w-5 h-5 text-purple-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.747 0 3.332.477 4.5 1.253v13C19.832 18.477 18.247 18 16.5 18c-1.746 0-3.332.477-4.5 1.253"/>
                        </svg>
                        وبلاگ
                    </a>
                </li>

                <li>
                    <a href="{{route('about.show')}}" class="flex items-center gap-3 px-4 py-3 rounded-xl hover:bg-amber-50 transition text-gray-700 font-medium">
                        <svg class="w-5 h-5 text-green-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M15 7a3 3 0 11-6 0 3 3 0 016 0z"/>
                        </svg>
                        درباره ما
                    </a>
                </li>

                <li>
                    <a href="{{ route('contact.show') }}" class="flex items-center gap-3 px-4 py-3 rounded-xl hover:bg-amber-50 transition text-gray-700 font-medium">
                        <svg class="w-5 h-5 text-red-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"/>
                        </svg>
                        تماس با ما
                    </a>
                </li>
            </ul>
        </nav>

        <!-- پروفایل کاربر (در صورت لاگین) — زمینه سفید -->
        @auth
            <div class="border-t p-4 z-50 bg-white">
                <div class="flex items-center gap-3">
                    <div class="w-10 h-10 rounded-full overflow-hidden bg-gray-200 flex items-center justify-center text-gray-500 font-bold">
                        @if(Auth::user()->avatar)
                            <img src="{{ Auth::user()->avatar }}" alt="آواتار" class="w-full h-full object-cover">
                        @else
                            {{ Str::substr(Auth::user()->name, 0, 1) }}
                        @endif
                    </div>
                    <div>
                        <p class="font-semibold text-sm text-gray-800">{{ Auth::user()->name }}</p>
                        <p class="text-xs text-gray-500">{{ Auth::user()->phone_number }}</p>
                    </div>
                </div>
            </div>
        @endauth


    </div>
</div>
