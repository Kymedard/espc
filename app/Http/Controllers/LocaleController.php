<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Session;

class LocaleController extends Controller
{
    /**
     * Switch the application locale.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  string  $locale
     * @return \Illuminate\Http\RedirectResponse
     */
    public function switch(Request $request, $locale)
    {
        if (in_array($locale, ['fr', 'en'])) {
            Session::put('locale', $locale);
            app()->setLocale($locale);
        }

        return redirect()->back();
    }

    /**
     * Get the current locale.
     *
     * @return string
     */
    public function getCurrent()
    {
        return app()->getLocale();
    }

    /**
     * Get all supported locales.
     *
     * @return array
     */
    public function getSupported()
    {
        return [
            'fr' => [
                'name' => 'Français',
                'flag' => 'fr',
                'native' => 'Français'
            ],
            'en' => [
                'name' => 'English',
                'flag' => 'us',
                'native' => 'English'
            ]
        ];
    }
}
