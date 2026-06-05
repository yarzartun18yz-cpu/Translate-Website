<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;
use Illuminate\Support\Facades\App;

class LanguageMiddleware
{
    /**
     * Handle an incoming request.
     *
     * @param  \Closure(\Illuminate\Http\Request): (\Symfony\Component\HttpFoundation\Response)  $next
     */
    public function handle(Request $request, Closure $next): Response
{
    // Session ထဲမှာ locale ရှိရင် အဲဒီ locale ကို App ရဲ့ ဘာသာစကားအဖြစ် သတ်မှတ်မယ်
    if (session()->has('locale')) {
        App::setLocale(session()->get('locale'));
    }
    
    return $next($request);
}
}
