<?php

namespace App\Http\Controllers;

use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;

class LocaleController extends Controller
{
    /**
     * Store the chosen locale in the session and redirect back.
     */
    public function switch(Request $request, string $locale): RedirectResponse
    {
        if (in_array($locale, ['en', 'ms'])) {
            $request->session()->put('locale', $locale);
        }

        return redirect()->back();
    }
}
