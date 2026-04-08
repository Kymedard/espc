<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Cache;

class CacheResponse
{
    /**
     * Handle an incoming request.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  \Closure(\Illuminate\Http\Request): (\Illuminate\Http\Response|\Illuminate\Http\RedirectResponse)  $next
     * @param  int  $seconds
     * @return \Illuminate\Http\Response|\Illuminate\Http\RedirectResponse
     */
    public function handle(Request $request, Closure $next, int $seconds = 3600)
    {
        // Only cache GET requests
        if ($request->method() !== 'GET') {
            return $next($request);
        }

        // Generate cache key
        $key = 'response_' . md5($request->fullUrl()) . '_' . app()->getLocale();
        
        // Get cached response if exists
        if (Cache::has($key)) {
            return Cache::get($key);
        }

        // Get response and cache it
        $response = $next($request);
        
        // Only cache successful responses
        if ($response->getStatusCode() === 200) {
            Cache::put($key, $response, $seconds);
        }

        return $response;
    }
}
