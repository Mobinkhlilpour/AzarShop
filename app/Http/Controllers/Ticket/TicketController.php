<?php

namespace App\Http\Controllers\Ticket;

use App\Http\Controllers\Public\Controller;
use App\Models\Setting;
use Illuminate\Http\Request;
use App\Models\Ticket;
use App\Models\TicketMessage;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Mail;



class TicketController extends Controller
{
    public function indexTicket()
    {
        $tickets = Ticket::where('user_id', Auth::id())->latest()->get();
        $setting = Setting::first();
        $this->seo()
            ->setTitle('تیکت‌های من | ' . $setting->site_name)
            ->setDescription('مشاهده و مدیریت تیکت‌های ثبت شده شما در ' . $setting->site_name)
            ->setCanonical(url()->current())
            ->addImages(url('images/AA.png'));

        return view('tickets.index_ticket', compact('tickets'));
    }


    public function create()
    {
        $setting = Setting::first();
        $this->seo()
            ->setTitle('ایجاد تیکت جدید | ' . $setting->site_name)
            ->setDescription('ایجاد تیکت جدید برای ارتباط با تیم پشتیبانی ' . $setting->site_name)
            ->setCanonical(url()->current())
            ->addImages(url('images/AA.png'));

        return view('tickets.create_ticket');
    }


    // ذخیره تیکت و پیام اولیه
    public function store(Request $request)
    {
        $request->validate([

            'subject' => 'required|string|max:255',
            'message' => 'required|string|min:2',
        ]);



        $ticket = Ticket::create([
            'user_id' => Auth::id(),
            'phone' => auth()->user()->phone_number,
            'subject' => $request->subject,
            'status' => 'new',
        ]);

        $ticket->messages()->create([
            'sender' => 'user',
            'message' => $request->message,
        ]);

        return redirect()->route('tickets.index')->with('success', 'تیکت شما ایجاد شد.');
    }

    // نمایش تیکت و پیام‌ها
    public function show(Ticket $ticket)
    {
        if ($ticket->user_id !== Auth::id()) abort(403);

        $ticket->messages()
            ->where('sender', 'admin')
            ->where('is_read', false)
            ->update(['is_read' => true]);

        $ticket->load('messages');



        $setting = Setting::first();
        $this->seo()
            ->setTitle('تیکت #' . $ticket->id . ' | ' . $setting->site_name)
            ->setDescription('نمایش جزئیات و پاسخ‌های تیکت شما در ' . $setting->site_name)
            ->setCanonical(url()->current())
            ->addImages(url('images/AA.png')); // تصویر پیش‌فرض

        $this->seo()->metatags()->addMeta('robots', 'noindex, nofollow');


        return view('tickets.show_ticket', compact('ticket'));
    }

    // ارسال پیام جدید در تیکت
    public function reply(Request $request, Ticket $ticket)
    {
        if ($ticket->user_id !== Auth::id()) abort(403);

        $request->validate(['message'=>'required|string|min:2']);

        $ticket->messages()->create([
            'sender' => 'user',
            'message' => $request->message
        ]);

        $ticket->update(['status'=>'pending']);

        return response()->json(['success' => true]);
    }

    // ریل‌تایم: گرفتن پیام‌ها
    public function fetchMessages(Ticket $ticket)
    {
        if ($ticket->user_id !== Auth::id()) abort(403);

        $messages = $ticket->messages()->get();
        return response()->json($messages);
    }

    public function markAsRead(Ticket $ticket)
    {
        // پیام‌هایی که کاربر مقابل فرستاده و هنوز خوانده نشده‌اند
        $ticket->messages()->where('sender', 'user')->where('is_read', false)->update(['is_read' => true]);

        return response()->json(['success' => true]);
    }

}
