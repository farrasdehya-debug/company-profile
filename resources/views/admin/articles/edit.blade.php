@extends('layouts.admin')

@section('title', 'Edit Artikel')
@section('header', 'Edit Artikel')

@section('content')
<div class="bg-white rounded-xl shadow-sm p-6 border border-slate-200 max-w-2xl">
    <form action="{{ route('admin.articles.update', $article) }}" method="POST" enctype="multipart/form-data" class="space-y-4">
        @csrf
        @method('PUT')
        <div>
            <label for="title" class="block text-sm font-medium text-slate-700 mb-1">Judul</label>
            <input type="text" id="title" name="title" value="{{ old('title', $article->title) }}" required
                class="w-full px-3 py-2 border border-slate-300 rounded-lg">
        </div>
        <div>
            <label for="published_at" class="block text-sm font-medium text-slate-700 mb-1">Tanggal Publikasi</label>
            <input type="date" id="published_at" name="published_at" value="{{ old('published_at', $article->published_at?->format('Y-m-d')) }}"
                class="w-full px-3 py-2 border border-slate-300 rounded-lg">
        </div>
        <div>
            <label for="content" class="block text-sm font-medium text-slate-700 mb-1">Konten</label>
            <textarea id="content" name="content" rows="6" required
                class="w-full px-3 py-2 border border-slate-300 rounded-lg">{{ old('content', $article->content) }}</textarea>
        </div>
        <div>
            <label for="image" class="block text-sm font-medium text-slate-700 mb-1">Gambar (Opsional)</label>
            @if ($article->image)
                <img src="{{ asset('storage/' . $article->image) }}" alt="{{ $article->title }}" class="h-20 mb-2 rounded">
            @endif
            <input type="file" id="image" name="image" accept="image/*" class="text-sm text-slate-600">
        </div>
        <div class="flex gap-3">
            <button type="submit" class="px-5 py-2 bg-emerald-600 hover:bg-emerald-700 text-white rounded-lg">Perbarui</button>
            <a href="{{ route('admin.articles.index') }}" class="px-5 py-2 bg-slate-200 hover:bg-slate-300 text-slate-700 rounded-lg">Batal</a>
        </div>
    </form>
</div>
@endsection
