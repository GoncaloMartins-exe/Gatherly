<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class FAQController extends Controller
{
    public function index()
    {
        //perguntas aki
        $faqs = [];

        return view('pages.faq', compact('faqs'));
    }
}
