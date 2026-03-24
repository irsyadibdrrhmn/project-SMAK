@csrf

<div class="mb-3">
    <label for="title" class="form-label">Judul</label>
    <input type="text" class="form-control" id="title" name="title" value="{{ old('title', $news->title ?? '') }}" required>
</div>

<div class="mb-3">
    <label for="slug" class="form-label">Slug (opsional)</label>
    <input type="text" class="form-control" id="slug" name="slug" value="{{ old('slug', $news->slug ?? '') }}">
</div>

<div class="mb-3">
    <label for="excerpt" class="form-label">Ringkasan (opsional)</label>
    <textarea class="form-control" id="excerpt" name="excerpt" rows="3">{{ old('excerpt', $news->excerpt ?? '') }}</textarea>
</div>

<div class="mb-3">
    <label for="content" class="form-label">Isi Berita</label>
    <textarea class="form-control" id="content" name="content" rows="10" required>{{ old('content', $news->content ?? '') }}</textarea>
</div>

<div class="row g-3 align-items-end">
    <div class="col-md-4">
        <label for="published_at" class="form-label">Tanggal Publikasi</label>
        <input type="datetime-local" class="form-control" id="published_at" name="published_at" value="{{ old('published_at', isset($news) && $news->published_at ? $news->published_at->format('Y-m-d\\TH:i') : '') }}">
    </div>
    <div class="col-md-4">
        <div class="form-check mt-4">
            <input class="form-check-input" type="checkbox" value="1" id="is_published" name="is_published" {{ old('is_published', $news->is_published ?? false) ? 'checked' : '' }}>
            <label class="form-check-label" for="is_published">
                Publikasikan
            </label>
        </div>
    </div>
</div>

<div class="mt-4 d-flex gap-2">
    <button type="submit" class="btn btn-primary">Simpan</button>
    <a href="{{ route('admin.news.index') }}" class="btn btn-outline-secondary">Batal</a>
</div>
