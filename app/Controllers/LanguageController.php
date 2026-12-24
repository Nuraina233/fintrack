<?php

namespace App\Controllers;

use App\Controllers\BaseController;

class LanguageController extends BaseController
{
    public function switch(string $locale)
    {
        $supportedLocales = ['en', 'ms'];

        if (!in_array($locale, $supportedLocales, true)) {
            return redirect()->back();
        }

        session()->set('locale', $locale);

        return redirect()->back();
    }
}