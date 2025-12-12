














@extends('layouts.app')



@section('content')
    <style>
        .whatsapp-bg {
            background: linear-gradient(rgba(236, 229, 221, 0.97), rgba(236, 229, 221, 0.97)),
            url('https://user-images.githubusercontent.com/15075759/28719144-86dc0f70-73b1-11e7-911d-60d70fcded21.png') center/cover fixed;
        }
        .bubble-user {
            background: linear-gradient(135deg, #dcf8c6 0%, #c2f0b3 100%);
            border-radius: 18px 18px 18px 4px !important;
            position: relative;
            box-shadow: 0 4px 14px rgba(0,0,0,0.08);
        }
        .bubble-user::after {
            content: '';
            position: absolute;
            bottom: 0;
            right: -8px;
            border-left: 14px solid #dcf8c6;
            border-top: 14px solid transparent;
            filter: drop-shadow(1px 1px 2px rgba(0,0,0,0.08));
        }
        .bubble-support {
            background: linear-gradient(135deg, #ffffff 0%, #f9f9f9 100%);
            border-radius: 18px 18px 4px 18px !important;
            border: 1px solid #f0f0f0;
            box-shadow: 0 4px 14px rgba(0,0,0,0.08);
        }
        .bubble-support::after {
            content: '';
            position: absolute;
            bottom: 0;
            left: -8px;
            border-right: 14px solid #fff;
            border-top: 14px solid transparent;
            filter: drop-shadow(-1px 1px 2px rgba(0,0,0,0.08));
        }
        @keyframes messageIn {
            from { opacity: 0; transform: translateY(30px) scale(0.92); }
            to { opacity: 1; transform: translateY(0) scale(1); }
        }
        .new-message { animation: messageIn 0.4s cubic-bezier(0.23, 1, 0.32, 1) forwards; }
        .date-pill {
            background: rgba(255, 255, 255, 0.97);
            backdrop-filter: blur(6px);
            box-shadow: 0 3px 14px rgba(0,0,0,0.12);
            font-weight: 500;
            color: #555;
        }
    </style>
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
                     نمایش تیکت
                </span>
            </li>

        </ol>
    </nav>


    <div class="flex flex-col h-screen w-full bg-[#ECE5DD] whatsapp-bg">

        <!-- Header -->
        <div class="flex items-center justify-between bg-[#128C7E] text-white px-6 py-4 shadow-xl">
            <div class="flex items-center gap-4">
                <button onclick="history.back()" class="hover:bg-white/20 p-2 rounded-full transition">
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M15 19l-7-7 7-7"/>
                    </svg>
                </button>
                <div>
                    <h2 class="font-bold text-xl">{{ $ticket->subject }}</h2>
                    <p class="text-sm opacity-90">تیکت #{{ $ticket->id }}</p>
                </div>
            </div>
            <span class="text-xs bg-white/25 px-4 py-1.5 rounded-full backdrop-blur-md font-medium">
            {{ $ticket->status === 'closed' ? 'بسته شده' : 'در حال بررسی' }}
        </span>
        </div>

        <!-- Messages Area -->
        <div id="chat-box" class="flex-1 overflow-y-auto px-5 py-6 space-y-6">
            @php
                $groupedMessages = $ticket->messages->groupBy(fn($m) => $m->created_at->isToday() ? 'امروز' : $m->created_at->format('d/m/Y'));
            @endphp

            @foreach($groupedMessages as $date => $msgs)
                <div class="text-center my-5">
                <span class="date-pill inline-block text-xs px-5 py-2 rounded-full">
                    {{ $date }}
                </span>
                </div>

                @foreach($msgs as $msg)
                    @php $isUser = $msg->sender === 'user'; @endphp
                    <div class="flex {{ $isUser ? 'justify-start' : 'justify-end' }} new-message">
                        <div class="max-w-[80%] {{ $isUser ? 'bubble-user' : 'bubble-support' }} px-5 py-3.5">
                            <p class="whitespace-pre-line leading-relaxed text-[15.8px] {{ $isUser ? 'text-black' : 'text-gray-800' }}">
                                {{ $msg->message }}
                            </p>
                            <div class="flex items-center gap-1.5 mt-2 text-[11.5px] text-gray-500 {{ $isUser ? 'justify-end' : 'justify-start' }}">
                                <span>{{ $msg->created_at->format('H:i') }}</span>
                                @if($isUser)
                                    @if($msg->is_read)
                                        <span class="text-[#34B7F1] font-bold">✔✔</span>
                                    @else
                                        <span class="text-gray-400">✔</span>
                                    @endif
                                @endif
                            </div>
                        </div>
                    </div>
                @endforeach
            @endforeach
        </div>

        <!-- Input Form -->
        <form id="adminChatForm" class="p-6 bg-white border-t border-gray-200">
            @csrf
            <div class="flex gap-4 items-end">
            <textarea name="message" rows="1" required placeholder="پاسخ خود را بنویسید..."
                      class="flex-1 resize-none border border-gray-300 rounded-2xl px-5 py-4 text-sm focus:outline-none focus:ring-2 focus:ring-[#128C7E] focus:border-transparent transition-shadow"></textarea>

                <button type="submit"
                        class="bg-gradient-to-r from-[#128C7E] to-[#0D9989] hover:from-[#075E54] hover:to-[#128C7E] text-white rounded-2xl px-8 py-4 shadow-lg transition-all transform hover:scale-105 active:scale-95 font-medium">
                    ارسال
                </button>
            </div>
        </form>
    </div>

@endsection

@section('scripts')
    <script>
        const chatBox = document.getElementById('chat-box');
        const form = document.getElementById('adminChatForm');
        const textarea = form.querySelector('textarea[name="message"]');

        // آخرین آیدی پیام که تا الان نمایش داده شده
        let lastMessageId = {{ $ticket->messages->max('id') ?? 0 }};

        // اسکرول به پایین
        const scrollToBottom = () => {
            chatBox.scrollTo({ top: chatBox.scrollHeight, behavior: 'smooth' });
        };
        scrollToBottom();

        // تنظیم خودکار ارتفاع textarea
        textarea.addEventListener('input', function () {
            this.style.height = 'auto';
            this.style.height = this.scrollHeight + 'px';
        });

        // ارسال پیام
        form.addEventListener('submit', async function(e) {
            e.preventDefault();

            const messageText = textarea.value.trim();
            if (!messageText) return;

            // فوری خالی کن تا پیام خالی نره
            textarea.value = '';
            textarea.style.height = 'auto';

            const formData = new FormData();
            formData.append('message', messageText);
            formData.append('_token', document.querySelector('meta[name="csrf-token"]').getAttribute('content'));

            try {
                const response = await fetch("{{ route('tickets.reply', $ticket->id) }}", {
                    method: 'POST',
                    headers: {
                        'X-CSRF-TOKEN': formData.get('_token'),
                        'X-Requested-With': 'XMLHttpRequest'
                    },
                    body: formData
                });

                if (response.ok) {
                    // پیام موقت نمایش نده! فقط یه بار سریع بکش پیام جدید رو
                    fetchMessages(); // پیام اصلی با آیدی واقعی میاد
                } else {
                    // اگه خطا داد متن رو برگردون
                    textarea.value = messageText;
                    textarea.style.height = textarea.scrollHeight + 'px';
                    alert('خطا در ارسال پیام!');
                }
            } catch (err) {
                console.error(err);
                textarea.value = messageText;
                textarea.style.height = textarea.scrollHeight + 'px';
                alert('خطای شبکه!');
            }
        });

        // دریافت پیام‌های جدید (فقط پیام‌هایی که id > lastMessageId)
        async function fetchMessages() {
            try {
                const res = await fetch("{{ route('tickets.fetch', $ticket->id) }}?after=" + lastMessageId + "&t=" + Date.now());
                if (!res.ok) return;

                const messages = await res.json();

                messages.forEach(msg => {
                    if (msg.id > lastMessageId) {
                        appendMessage(msg);
                        lastMessageId = msg.id; // آپدیت آخرین آیدی
                    }
                });

                // فقط وقتی پیام جدید اومد اسکرول کن
                if (messages.length > 0) scrollToBottom();

            } catch (err) {
                console.error('خطا در دریافت پیام‌ها:', err);
            }
        }

        // اضافه کردن پیام به چت
        function appendMessage(msg) {
            const isUser = msg.sender === 'user';
            const time = new Date(msg.created_at).toLocaleTimeString('fa-IR', {
                hour: '2-digit',
                minute: '2-digit'
            });

            const seenIcon = isUser
                ? (msg.is_read
                    ? '<span class="text-[#34B7F1] font-bold">✔✔</span>'
                    : '<span class="text-gray-400">✔</span>')
                : '';

            const bubble = document.createElement('div');
            bubble.className = `flex ${isUser ? 'justify-start' : 'justify-end'} new-message`;

            bubble.innerHTML = `
            <div class="max-w-[80%] ${isUser ? 'bubble-user' : 'bubble-support'} px-5 py-3.5">
                <p class="whitespace-pre-line leading-relaxed text-[15.8px] ${isUser ? 'text-black' : 'text-gray-800'}">
                    ${msg.message.replace(/\n/g, '<br>')}
                </p>
                <div class="flex items-center gap-1.5 mt-2 text-[11.5px] text-gray-500 ${isUser ? 'justify-end' : 'justify-start'}">
                    <span>${time}</span>
                    ${seenIcon}
                </div>
            </div>
        `;

            chatBox.appendChild(bubble);
        }

        // هر ۲.۵ ثانیه چک کن پیام جدید اومده یا نه
        setInterval(fetchMessages, 2500);

        // چک اولیه بعد از ۱ ثانیه
        setTimeout(fetchMessages, 1000);
    </script>
@endsection

