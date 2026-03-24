<?php

namespace App\Http\Controllers;

use App\Models\News;
use Illuminate\View\View;

class HomeController extends Controller
{
    public function index(): View
    {
        $latestNews = News::query()
            ->published()
            ->latest('published_at')
            ->take(3)
            ->get();

        return view('home.index', compact('latestNews'));
    }
}
