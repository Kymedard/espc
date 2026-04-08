<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;

class CompressResponse
{
    /**
     * Handle an incoming request.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  \Closure(\Illuminate\Http\Request): (\Illuminate\Http\Response|\Illuminate\Http\RedirectResponse)  $next
     * @return \Illuminate\Http\Response|\Illuminate\Http\RedirectResponse
     */
    public function handle(Request $request, Closure $next)
    {
        $response = $next($request);

        // Only compress HTML responses
        if ($response->headers->get('Content-Type') === 'text/html; charset=UTF-8') {
            $content = $response->getContent();
            
            // Remove comments
            $content = preg_replace('/<!--(.|\s)*?-->/', '', $content);
            
            // Remove extra whitespace
            $content = preg_replace('/\s+/', ' ', $content);
            
            // Remove newlines and tabs
            $content = str_replace(["\n", "\r", "\t"], ' ', $content);
            
            $response->setContent($content);
        }

        return $response;
    }
}
