<?php

namespace App\Http\Controllers;

use Illuminate\View\View;

class StaticPageController extends Controller
{
    /**
     * Mostra a página "About Us"
     */
    public function about(): View
    {
        return view('pages.about');
    }
}