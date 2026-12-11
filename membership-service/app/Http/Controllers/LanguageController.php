<?php

namespace App\Http\Controllers;

class LanguageController extends Controller
{
    // saves the chosen language in the session and goes back to the same page
    public function switch($locale)
    {
        if (in_array($locale, ['en', 'ar'])) {
            session(['locale' => $locale]);
        }

        return back();
    }
}
