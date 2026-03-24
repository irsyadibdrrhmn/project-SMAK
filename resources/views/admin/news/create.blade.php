@extends('layout.app')

@section('content')
<div class="container py-5">
    <h1 class="h3 mb-4">Tambah Berita</h1>

    @if ($errors->any())
        <div class="alert alert-danger">
            <ul class="mb-0">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form action="{{ route('admin.news.store') }}" method="POST">
        @include('admin.news._form')
    </form>
</div>
@endsection
