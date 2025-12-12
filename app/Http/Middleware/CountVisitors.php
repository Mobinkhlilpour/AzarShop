<?php

namespace App\Http\Middleware;

use App\Models\Visitor;
use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class CountVisitors
{
    /**
     * Handle an incoming request.
     *
     * @param  \Closure(\Illuminate\Http\Request): (\Symfony\Component\HttpFoundation\Response)  $next
     */
    public function handle($request, Closure $next)
    {
        $ip = $request->ip();
        $userAgent = $request->userAgent();

        // اگر این آی‌پی امروز ثبت نشده، ذخیره‌اش کن
        if (!Visitor::where('ip', $ip)->whereDate('created_at', today())->exists()) {
            Visitor::create([
                'ip' => $ip,
                'user_agent' => $userAgent
            ]);
        }

        return $next($request);
    }
}
