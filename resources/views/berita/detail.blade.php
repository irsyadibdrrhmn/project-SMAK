@extends('layout.app')

@section('content')
<div class="container py-5" style="margin-top: 70px; max-width: 900px;">
    <a href="{{ route('berita.index') }}" class="btn btn-outline-secondary btn-sm mb-4">← Kembali ke Portal Berita</a>

    <article class="bg-white p-4 rounded shadow-sm">
        <h1 class="h3 mb-2">{{ $news->title }}</h1>
        <p class="text-muted mb-4">Dipublikasikan: {{ $news->published_at?->format('d M Y H:i') }}</p>

        @if($news->excerpt)
            <p class="lead">{{ $news->excerpt }}</p>
        @endif

        <div style="white-space: pre-line; line-height: 1.8;">{{ $news->content }}</div>
    </article>
</div>
@endsection
