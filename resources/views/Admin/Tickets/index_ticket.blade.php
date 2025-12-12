@extends('Admin.AdminLayout')

@section('title', 'تیکت‌های پشتیبانی')
@section('header', 'تیکت‌ها')

@section('content')
    <div class="min-h-screen bg-gray-50 py-6 px-3">
        <div class="max-w-5xl mx-auto">

            <!-- هدر -->
            <div class="mb-8 text-center">
                <h1 class="text-3xl font-extrabold text-gray-800">تیکت‌های پشتیبانی</h1>
                <p class="text-gray-500 mt-2">{{ $tickets->count() }} تیکت فعال</p>
            </div>

            @if($tickets->isEmpty())
                <div class="bg-white rounded-2xl shadow-sm p-12 text-center border border-gray-100">
                    <div class="w-16 h-16 mx-auto mb-5 bg-gradient-to-br from-gray-100 to-gray-200 rounded-2xl flex items-center justify-center">
                        <svg class="w-9 h-9 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                  d="M8 12h.01M12 12h.01M16 12h.01M21 12c0 4.418-4.03 8-9 8a9.863 9.863 0 01-4.255-.949L3 20l1.395-3.72C3.512 15.042 3 13.574 3 12c0-4.418 4.03-8 9-8s9 3.582 9 8z"/>
                        </svg>
                    </div>
                    <p class="text-gray-500 font-medium">هیچ تیکتی پیدا نشد</p>
                </div>

            @else
                @php
                    $groupedTickets = $tickets->groupBy(fn($t) =>
                        $t->created_at->isToday() ? 'today' : $t->created_at->format('Y-m-d')
                    );
                @endphp

                <div class="space-y-8">

                    @foreach($groupedTickets as $date => $dayTickets)
                        <!-- تاریخ -->
                        <div class="text-center">
                        <span class="inline-block px-5 py-1.5 bg-white border border-gray-200 text-xs font-semibold rounded-full text-gray-600 shadow-sm">
                            {{ $date === 'today' ? 'امروز' : \Morilog\Jalali\Jalalian::fromDateTime($date)->format('d F Y') }}
                        </span>
                        </div>

                        <!-- لیست تیکت‌ها -->
                        <div class="grid gap-3">
                            @foreach($dayTickets as $ticket)
                                <a href="{{ route('admin.tickets.show', $ticket->id) }}"
                                   class="group block bg-white rounded-2xl border border-gray-200 hover:border-gray-300 hover:shadow-lg transition-all duration-300 p-4">

                                    <div class="flex items-start justify-between gap-5">

                                        <!-- آواتار + اطلاعات -->
                                        <div class="flex items-start gap-4 flex-1">
                                            <div class="w-11 h-11 rounded-2xl bg-gradient-to-br from-indigo-500 to-purple-600 flex items-center justify-center text-white font-bold text-sm shadow-md">
                                                {{ substr($ticket->user?->name ?? '؟', 0, 2) }}
                                            </div>

                                            <div class="flex-1">
                                                <h3 class="font-bold text-gray-800 group-hover:text-indigo-600 transition text-base">
                                                    {{ $ticket->subject }}
                                                </h3>

                                                <div class="flex items-center gap-3 text-xs text-gray-500 mt-1.5">
                                                    <span class="font-medium">{{ $ticket->phone ?? $ticket->user?->phone }}</span>
                                                    <span class="text-gray-400">•</span>
                                                    <span>{{ \Morilog\Jalali\Jalalian::fromDateTime($ticket->created_at)->format('H:i') }}</span>
                                                </div>

                                                @if($ticket->messages->last())
                                                    <p class="text-xs text-gray-400 mt-2 line-clamp-1 leading-relaxed">
                                                        {{ Str::limit($ticket->messages->last()->message, 80) }}
                                                    </p>
                                                @endif
                                            </div>
                                        </div>

                                        <!-- وضعیت + پیام‌های جدید -->
                                        <div class="flex flex-col items-end gap-3">

                                            <!-- وضعیت -->
                                            <span class="px-4 py-1.5 rounded-full text-xs font-bold border
                                            @if($ticket->status == 'new') bg-emerald-50 text-emerald-700 border-emerald-300
                                            @elseif($ticket->status == 'pending') bg-amber-50 text-amber-700 border-amber-300
                                            @else bg-gray-100 text-gray-600 border-gray-300 @endif">
                                            @if($ticket->status == 'new') جدید
                                                @elseif($ticket->status == 'pending') در حال بررسی
                                                @else بسته شده @endif
                                        </span>

                                            <!-- پیام خوانده‌نشده -->
                                            @php
                                                $unread = $ticket->messages()
                                                    ->where('sender','user')
                                                    ->where('is_read',false)->count();
                                            @endphp

                                            @if($unread > 0)
                                                <div class="w-7 h-7 bg-red-500 text-white text-xs font-bold rounded-full flex items-center justify-center shadow-lg">
                                                    {{ $unread }}
                                                </div>
                                            @endif
                                        </div>
                                    </div>
                                </a>
                            @endforeach
                        </div>
                    @endforeach
                </div>
            @endif
        </div>
    </div>
@endsection
