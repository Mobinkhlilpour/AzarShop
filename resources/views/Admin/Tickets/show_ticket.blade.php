@extends('Admin.AdminLayout')

@section('title', 'پاسخ به تیکت')
@section('header', 'پشتیبانی از کاربر')

@section('content')
    <div class="min-h-screen bg-gray-50 py-6 px-4">
        <div class="max-w-5xl mx-auto">

            <!-- کارت اصلی چت -->
            <div class="bg-white rounded-3xl shadow-xl border border-gray-200 overflow-hidden">

                <!-- هدر زیبا با اطلاعات کاربر -->
                <div class="bg-gradient-to-r from-blue-600 to-purple-600 text-white p-6">
                    <div class="flex items-center justify-between">
                        <div class="flex items-center gap-5">
                            <!-- آواتار کاربر -->
                            <div class="w-16 h-16 bg-white/30 backdrop-blur-sm rounded-full flex items-center justify-center text-2xl font-bold border-4 border-white/50">
                                {{ $ticket->user? substr($ticket->user->name ?? '؟', 0, 2) : '؟' }}
                            </div>

                            <div>
                                <h2 class="text-2xl font-bold">
                                    {{ $ticket->user?->name ?? 'کاربر حذف شده' }}
                                </h2>
                                <div class="flex items-center gap-4 text-sm opacity-90 mt-1">
                                    <span>{{ $ticket->user?->phone ?? $ticket->phone }}</span>
                                    @if($ticket->user?->email)
                                        <span>• {{ $ticket->user->email }}</span>
                                    @endif
                                </div>
                            </div>
                        </div>

                        <div class="flex items-center gap-4">
                            <!-- دکمه پروفایل کاربر -->
                            @if($ticket->user)
                                <a href="{{ route('admin.users.info', $ticket->user) }}"
                                   class="bg-white/20 hover:bg-white/30 backdrop-blur-sm px-5 py-3 rounded-xl transition-all flex items-center gap-2 text-sm font-medium">
                                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"/>
                                    </svg>
                                    پروفایل کاربر
                                </a>
                            @endif

                            <!-- تغییر وضعیت تیکت -->
                            <form method="POST" action="{{ route('admin.tickets.changeStatus', $ticket->id) }}">
                                @csrf
                                <select name="status" onchange="this.form.submit()"
                                        class="bg-white text-gray-800 font-medium text-sm rounded-xl px-4 py-3 focus:outline-none focus:ring-4 focus:ring-white/50 transition">
                                    <option value="new" {{ $ticket->status=='new'?'selected':'' }} class="text-gray-800">جدید</option>
                                    <option value="pending" {{ $ticket->status=='pending'?'selected':'' }} class="text-gray-800">در حال بررسی</option>
                                    <option value="closed" {{ $ticket->status=='closed'?'selected':'' }} class="text-gray-800">بسته شده</option>
                                </select>
                            </form>
                        </div>
                    </div>

                    <!-- موضوع تیکت -->
                    <div class="mt-4 bg-white/20 backdrop-blur-sm rounded-xl p-4">
                        <p class="text-sm font-medium opacity-90">موضوع:</p>
                        <p class="text-lg">{{ $ticket->subject }}</p>
                    </div>
                </div>

                <!-- باکس پیام‌ها -->
                <div id="chat-box" class="h-96 lg:h-[500px] overflow-y-auto p-6 space-y-5 bg-gray-50">
                    @php
                        $groupedMessages = $ticket->messages->groupBy(fn($msg) => $msg->created_at->isToday() ? 'today' : $msg->created_at->format('Y-m-d'));
                    @endphp

                    @foreach($groupedMessages as $date => $msgs)
                        <div class="text-center my-6">
                        <span class="bg-white text-gray-600 text-xs font-medium px-4 py-2 rounded-full shadow-sm">
                            {{ $date === 'today' ? 'امروز' : \Carbon\Carbon::parse($date)->format('d F Y') }}
                        </span>
                        </div>

                        @foreach($msgs as $msg)
                            @php $isAdmin = $msg->sender === 'admin'; @endphp
                            <div class="flex {{ $isAdmin ? 'justify-start' : 'justify-end' }} animate-fade-in">
                                <div class="max-w-xs lg:max-w-md px-5 py-3 rounded-2xl shadow-md text-sm relative
                                        {{ $isAdmin
                                            ? 'bg-blue-100 text-blue-900 rounded-tr-none'
                                            : 'bg-green-100 text-green-900 rounded-tl-none' }}">

                                    <p class="whitespace-pre-line leading-relaxed">{{ $msg->message }}</p>

                                    <div class="flex items-center gap-2 mt-2 text-xs opacity-70 {{ $isAdmin ? 'justify-end' : 'justify-start' }}">
                                        <span>{{ $msg->created_at->format('H:i') }}</span>
                                        @if($isAdmin)
                                            <span class="{{ $msg->is_read ? 'text-blue-600' : 'text-gray-500' }}">
                                            {{ $msg->is_read ? '✔✔' : '✔' }}
                                        </span>
                                        @endif
                                    </div>
                                </div>
                            </div>
                        @endforeach
                    @endforeach
                </div>

                <!-- فرم ارسال پیام -->
                <form id="adminChatForm" class="p-6 bg-white border-t border-gray-200">
                    @csrf
                    <div class="flex gap-4 items-end">
                    <textarea name="message" rows="1" required
                              placeholder="پاسخ خود را بنویسید..."
                              class="flex-1 resize-none border border-gray-300 rounded-2xl px-5 py-4 text-sm focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent transition-shadow"></textarea>

                        <button type="submit"
                                class="bg-gradient-to-r from-blue-600 to-purple-600 hover:from-blue-700 hover:to-purple-700 text-white rounded-2xl px-8 py-4 shadow-lg transition-all transform hover:scale-105 active:scale-95 font-medium flex items-center gap-2">
                            <svg class="w-5 h-5 -rotate-45" fill="currentColor" viewBox="0 0 24 24">
                                <path d="M2.01 21L23 12 2.01 3 2 10l15 2-15 2z"/>
                            </svg>
                            ارسال
                        </button>
                    </div>
                </form>
            </div>
            <!-- پیام‌های آماده ادمین -->
            <div class="flex flex-wrap gap-3 p-4 border-t border-gray-200 bg-gray-50">
                @php
                    $quickReplies = [
                        'در حال بررسی درخواست شما هستیم.',
                        'لطفاً صبر کنید، تیم پشتیبانی در حال رسیدگی است.',
                        'مشکل شما حل شد، لطفاً بررسی کنید.',
                        'از صبر و همکاری شما متشکریم.',
                        'لطفاً اطلاعات بیشتری ارائه دهید.',
                        'تیکت شما به بخش مربوطه ارجاع داده شد.',
                        'با عرض پوزش، در حال برطرف کردن مشکل هستیم.',
                                    // موجودی و سفارش
                        'سفارش شما ثبت شد و در حال پردازش است.',
                        'محصول موردنظر شما فعلاً موجود نیست، به محض موجود شدن اطلاع خواهیم داد.',
                        'لطفاً مدل و سایز دقیق را برای ما ارسال کنید.',
                        'موجودی سایز موردنظر شما محدود است، پیشنهاد می‌کنیم زودتر ثبت سفارش کنید.',

                        // ارسال و تحویل
                        'سفارش شما ارسال شد، کد پیگیری: 123456',
                        'تحویل سفارش شما بین ۲ تا ۵ روز کاری خواهد بود.',
                        'در حال هماهنگی با پیک هستیم، به محض آماده شدن اطلاع‌رسانی خواهد شد.',

                        // مرجوعی و تعویض
                        'در صورت تمایل به مرجوعی، لطفاً محصول را سالم و در بسته‌بندی اصلی بازگردانید.',
                        'برای تعویض سایز، لطفاً سایز جدید را انتخاب کنید.',
                        'هزینه بازگشت کالا به عهده فروشگاه خواهد بود و سفارش شما سریعاً بررسی می‌شود.',

                        // پشتیبانی عمومی
                        'از خرید شما سپاسگزاریم! هر سوالی داشتید در خدمت هستیم.',
                        'لطفاً عکس محصول را در صورت وجود مشکل ارسال کنید.',
                        'برای اطلاعات بیشتر درباره محصولات، صفحه محصول را بررسی کنید.',
                    ];
                @endphp

                @foreach($quickReplies as $reply)
                    <button type="button"
                            class="bg-blue-100 text-blue-900 hover:bg-blue-200 px-4 py-2 rounded-xl text-sm shadow-sm transition"
                            onclick="setQuickReply('{{ $reply }}')">
                        {{ $reply }}
                    </button>
                @endforeach
            </div>

            <script>
                const textarea = document.querySelector('#adminChatForm textarea');

                function setQuickReply(msg) {
                    textarea.value = msg;
                    textarea.focus();
                    textarea.dispatchEvent(new Event('input')); // برای بروزرسانی ارتفاع
                }
            </script>

        </div>
    </div>

    <style>
        .animate-fade-in {
            animation: fadeIn 0.4s ease-out;
        }
        @keyframes fadeIn {
            from { opacity: 0; transform: translateY(10px); }
            to { opacity: 1; transform: translateY(0); }
        }
    </style>

    <script>
        const chatBox = document.getElementById('chat-box');
        const form = document.getElementById('adminChatForm');
        let lastMessageId = {{ $ticket->messages->last()?->id ?? 0 }};

        // اسکرول به پایین
        const scrollToBottom = () => chatBox.scrollTop = chatBox.scrollHeight;
        scrollToBottom();

        form.addEventListener('submit', async e => {
            e.preventDefault();
            const data = new FormData(form);

            const res = await fetch("{{ route('admin.tickets.reply', $ticket->id) }}", {
                method: 'POST',
                headers: { 'X-CSRF-TOKEN': data.get('_token') },
                body: data
            });

            if (res.ok) {
                form.reset();
                fetchMessages();
            }
        });

        async function fetchMessages() {
            try {
                const res = await fetch("{{ route('admin.tickets.messages', $ticket->id) }}");
                if (!res.ok) return;
                const messages = await res.json();

                messages.forEach(msg => {
                    if (msg.id > lastMessageId) {
                        appendMessage(msg);
                        lastMessageId = msg.id;
                    }
                });
                scrollToBottom();
            } catch (err) { console.error(err); }
        }

        function appendMessage(msg) {
            const isAdmin = msg.sender === 'admin';
            const wrapper = document.createElement('div');
            wrapper.className = `flex ${isAdmin ? 'justify-start' : 'justify-end'} animate-fade-in`;

            const tick = isAdmin
                ? (msg.is_read ? '<span class="text-blue-600">✔✔</span>' : '<span class="text-gray-500">✔</span>')
                : '';

            wrapper.innerHTML = `
        <div class="max-w-xs lg:max-w-md px-5 py-3 rounded-2xl shadow-md text-sm ${isAdmin ? 'bg-blue-100 text-blue-900 rounded-tr-none' : 'bg-green-100 text-green-900 rounded-tl-none'}">
            <p class="whitespace-pre-line leading-relaxed">${msg.message}</p>
            <div class="flex items-center gap-2 mt-2 text-xs opacity-70 ${isAdmin ? 'justify-end' : 'justify-start'}">
                <span>${new Date(msg.created_at).toLocaleTimeString('fa-IR', {hour:'2-digit', minute:'2-digit'})}</span>
                ${tick}
            </div>
        </div>`;

            chatBox.appendChild(wrapper);
            scrollToBottom();
        }

        // هر 3 ثانیه چک کن
        setInterval(fetchMessages, 3000);
    </script>
@endsection
