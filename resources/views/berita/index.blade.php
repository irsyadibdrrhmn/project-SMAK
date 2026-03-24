@extends('layout.app')

@section('content')
<div class="container py-5" style="margin-top: 70px;">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h1 class="h3 mb-0">Portal Berita Sekolah</h1>
        <a href="/" class="btn btn-outline-secondary">Kembali ke Beranda</a>
    </div>

    <div class="row g-4">
        @forelse($newsList as $news)
            <div class="col-md-6 col-lg-4">
                <div class="card h-100 border-0 shadow-sm">
                    <div class="card-body">
                        <small class="text-muted d-block mb-2">
                            {{ $news->published_at?->format('d M Y H:i') }}
                        </small>
                        <h2 class="h5">{{ $news->title }}</h2>
                        <p class="text-muted">{{ $news->excerpt ?: \Illuminate\Support\Str::limit(strip_tags($news->content), 120) }}</p>
                        <a href="{{ route('berita.show', $news->slug) }}" class="btn btn-sm btn-primary">Baca detail</a>
                    </div>
                </div>
            </div>
        @empty
            <div class="col-12">
                <div class="alert alert-info mb-0">Belum ada berita yang dipublikasikan.</div>
            </div>
        @endforelse
    </div>

    <div class="mt-4">
        {{ $newsList->links() }}
    </div>
</div>
@endsection
