<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;
use Illuminate\Support\Facades\App;
use Illuminate\Support\Facades\Auth;

class SetLanguage
{
    /**
     * Handle an incoming request.
     *
     * @param  \Closure(\Illuminate\Http\Request): (\Symfony\Component\HttpFoundation\Response)  $next
     */
    public function handle(Request $request, Closure $next): Response
    {
        // Check session first, then user preference
        $locale = session('locale');
        
        if (!$locale && Auth::check()) {
            $locale = Auth::user()->language;
        }
        
        if ($locale && in_array($locale, ['en', 'mr'])) {
            App::setLocale($locale);
        }

        return $next($request);
    }
}
