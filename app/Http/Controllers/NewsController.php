<?php

namespace App\Http\Controllers;

use App\Models\News;
use Illuminate\View\View;

class NewsController extends Controller
{
    public function index(): View
    {
        $newsList = News::query()
            ->published()
            ->latest('published_at')
            ->paginate(9);

        return view('berita.index', compact('newsList'));
    }

    public function show(News $news): View
    {
        abort_unless(
            $news->is_published && $news->published_at && $news->published_at->lte(now()),
            404
        );

        return view('berita.detail', compact('news'));
    }
}
