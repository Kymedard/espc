<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\App;
use Illuminate\Support\Facades\Session;

class SetLocale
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
        // Check if locale is in session
        if (Session::has('locale')) {
            App::setLocale(Session::get('locale'));
        }
        // Check if locale is in request
        elseif ($request->has('locale') && in_array($request->get('locale'), ['fr', 'en'])) {
            App::setLocale($request->get('locale'));
            Session::put('locale', $request->get('locale'));
        }
        // Default to French
        else {
            App::setLocale('fr');
        }

        return $next($request);
    }
}
