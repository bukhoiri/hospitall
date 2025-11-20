<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class NewsController extends Controller
{
    public function index()
    {
        $news = [
            [
                'title' => 'Laravel 11 Resmi Dirilis',
                'date' => '2025-01-12',
                'image' => 'https://via.placeholder.com/600x300',
                'content' => 'Laravel 11 hadir dengan fitur baru yang lebih cepat dan stabil...'
            ],
            [
                'title' => 'Teknologi AI Meningkat pesat',
                'date' => '2025-02-01',
                'image' => 'https://via.placeholder.com/600x300',
                'content' => 'Perkembangan AI semakin pesat sejak perilisan GPT-5...'
            ]
        ];

        return view('news.index', compact('news'));
    }
}
