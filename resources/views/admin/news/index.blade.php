@extends('layout.app')

@section('content')
<div class="container py-5">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h1 class="h3 mb-0">Manajemen Berita</h1>
        <a href="{{ route('admin.news.create') }}" class="btn btn-primary">Tambah Berita</a>
    </div>

    @if (session('status'))
        <div class="alert alert-success">{{ session('status') }}</div>
    @endif

    @if ($errors->any())
        <div class="alert alert-danger">
            <ul class="mb-0">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <div class="table-responsive">
        <table class="table table-bordered align-middle">
            <thead>
            <tr>
                <th>Judul</th>
                <th>Status</th>
                <th>Publikasi</th>
                <th style="width: 180px;">Aksi</th>
            </tr>
            </thead>
            <tbody>
            @forelse ($newsList as $news)
                <tr>
                    <td>{{ $news->title }}</td>
                    <td>
                        @if($news->is_published)
                            <span class="badge bg-success">Published</span>
                        @else
                            <span class="badge bg-secondary">Draft</span>
                        @endif
                    </td>
                    <td>{{ $news->published_at?->format('d M Y H:i') ?? '-' }}</td>
                    <td>
                        <a href="{{ route('admin.news.edit', $news) }}" class="btn btn-sm btn-outline-primary">Edit</a>
                        <form action="{{ route('admin.news.destroy', $news) }}" method="POST" class="d-inline">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="btn btn-sm btn-outline-danger" onclick="return confirm('Hapus berita ini?')">Hapus</button>
                        </form>
                    </td>
                </tr>
            @empty
                <tr>
                    <td colspan="4" class="text-center">Belum ada berita.</td>
                </tr>
            @endforelse
            </tbody>
        </table>
    </div>

    {{ $newsList->links() }}
</div>
@endsection
