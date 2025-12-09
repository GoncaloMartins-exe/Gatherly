<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class FAQController extends Controller
{
    public function index()
    {
        $categories = [
            ['name' => 'Gestão de Eventos',
                'faqs' => [
                    [
                        'question' => 'Pergunta exemplo',
                        'answer' => '<p>Resposta exemplo</p>'
                    ],
                    [
                        'question' => 'Pergunta Exemplo2',
                        'answer' => '<p>Resposta Exemplo2</p>'
                    ],
                ],
            ],
        ];

        return view('pages.faq', compact('categories'));
    }
}
