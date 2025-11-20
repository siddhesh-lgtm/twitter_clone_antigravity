<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\App;
use Illuminate\Support\Facades\Session;

class LanguageController extends Controller
{
    public function switch($locale)
    {
        if (!in_array($locale, ['en', 'mr'])) {
            abort(400);
        }

        Session::put('locale', $locale);
        
        // Update user's language preference in database
        if (auth()->check()) {
            auth()->user()->update(['language' => $locale]);
        }

        return redirect()->back();
    }
}
