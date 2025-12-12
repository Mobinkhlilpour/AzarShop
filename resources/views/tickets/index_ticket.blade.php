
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
                     تیکت ها
                </span>
            </li>



        </ol>
    </nav>

    <main class="flex-1 container mx-auto max-w-5xl  pb-20">
        <div class="bg-white/80 backdrop-blur-sm rounded-3xl shadow-2xl border border-white/50 overflow-hidden">

            <!-- هدر صفحه -->
            <div class="bg-gradient-to-r from-indigo-600 to-purple-600 px-5 py-10 text-white">
                <div class="flex flex-col sm:flex-row justify-between items-start sm:items-center gap-6">
                    <div>
                        <h1 class="text-3xl font-black tracking-tight">تیکت‌های پشتیبانی</h1>
                        <p class="text-white/90 mt-2 text-lg">همه تیکت‌های شما در یک نگاه</p>
                    </div>
                    <a href="{{ route('tickets.create') }}"
                       class="bg-white text-indigo-600 hover:bg-indigo-50 font-bold px-7 py-4 rounded-2xl shadow-lg transition-all hover:shadow-xl hover:scale-105 flex items-center gap-3">
                        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M12 4v16m8-8H4"/>
                        </svg>
                        تیکت جدید
                    </a>
                </div>
            </div>

            <!-- لیست تیکت‌ها -->
            <div class="p-4 sm:p-10">
                @if($tickets->isEmpty())
                    <div class="text-center py-20">
                        <div class="w-32 h-32 mx-auto mb-8 bg-gradient-to-br from-indigo-100 to-purple-100 rounded-full flex items-center justify-center">
                            <svg class="w-16 h-16 text-indigo-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 12h.01M12 12h.01M16 12h.01M21 12c0 4.418-4.03 8-9 8a9.863 9.863 0 01-4.255-.949L3 20l1.395-3.72C3.512 15.042 3 13.574 3 12c0-4.418 4.03-8 9-8s9 3.582 9 8z"/>
                            </svg>
                        </div>
                        <h3 class="text-2xl font-bold text-gray-700 mb-3">هنوز تیکتی ثبت نکرده‌اید</h3>
                        <p class="text-gray-500 text-lg">هر زمان مشکلی داشتید، ما اینجا هستیم!</p>
                    </div>
                @else
                    <div class="space-y-5">
                        @foreach($tickets as $ticket)
                            <a href="{{ route('tickets.show', $ticket->id) }}"
                               class="block group bg-white border border-gray-100 rounded-2xl p-6 hover:shadow-xl hover:border-indigo-200 transition-all duration-300 hover:-translate-y-1">
                                <div class="flex flex-col sm:flex-row justify-between items-start sm:items-center gap-4">
                                    <div class="flex-1">
                                        <h3 class="text-xl font-bold text-gray-800 group-hover:text-indigo-700 transition">
                                            {{ $ticket->subject }}
                                        </h3>
                                        <div class="flex items-center gap-6 mt-3 text-sm text-gray-500">
                                        <span class="flex items-center gap-2">
                                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"/>
                                            </svg>
                                            {{ $ticket->created_at->format('d F Y - H:i') }}
                                        </span>
                                            <span class="flex items-center gap-2">
                                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"/>
                                            </svg>
                                            آخرین پاسخ: {{ $ticket->updated_at->diffForHumans() }}
                                        </span>
                                        </div>
                                    </div>

                                    <!-- وضعیت تیکت -->
                                    <div class="flex items-center gap-4">
                                    <span class="px-5 py-2.5 rounded-full text-sm font-bold shadow-sm
                                        {{ $ticket->status == 'new' ? 'status-new' : ($ticket->status == 'pending' ? 'status-pending' : 'status-closed') }}">
                                        {{ $ticket->status == 'new' ? 'جدید' : ($ticket->status == 'pending' ? 'در حال بررسی' : 'بسته شده') }}
                                    </span>
                                        <svg class="w-6 h-6 text-gray-400 group-hover:text-indigo-600 transition" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/>
                                        </svg>
                                    </div>
                                </div>
                            </a>
                        @endforeach
                    </div>


                @endif
            </div>
        </div>
    </main>

@endsection

@section('scripts')

@endsection

