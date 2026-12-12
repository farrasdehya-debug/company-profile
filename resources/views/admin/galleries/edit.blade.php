@extends('layouts.admin')

@section('title', 'Edit Foto Galeri')
@section('header', 'Edit Foto Galeri')

@section('content')
<div class="bg-white rounded-xl shadow-sm p-6 border border-slate-200 max-w-2xl">
    <form action="{{ route('admin.galleries.update', $gallery) }}" method="POST" enctype="multipart/form-data" class="space-y-4">
        @csrf
        @method('PUT')
        <div>
            <label for="title" class="block text-sm font-medium text-slate-700 mb-1">Judul</label>
            <input type="text" id="title" name="title" value="{{ old('title', $gallery->title) }}" required
                class="w-full px-3 py-2 border border-slate-300 rounded-lg">
        </div>
        <div>
            <label for="caption" class="block text-sm font-medium text-slate-700 mb-1">Keterangan (Opsional)</label>
            <textarea id="caption" name="caption" rows="3"
                class="w-full px-3 py-2 border border-slate-300 rounded-lg">{{ old('caption', $gallery->caption) }}</textarea>
        </div>
        <div>
            <label for="image" class="block text-sm font-medium text-slate-700 mb-1">Ganti Gambar (Opsional)</label>
            @if ($gallery->image)
                <img src="{{ asset('storage/' . $gallery->image) }}" alt="{{ $gallery->title }}" class="h-24 mb-2 rounded">
            @endif
            <input type="file" id="image" name="image" accept="image/*" class="text-sm text-slate-600">
        </div>
        <div class="flex gap-3">
            <button type="submit" class="px-5 py-2 bg-emerald-600 hover:bg-emerald-700 text-white rounded-lg">Perbarui</button>
            <a href="{{ route('admin.galleries.index') }}" class="px-5 py-2 bg-slate-200 hover:bg-slate-300 text-slate-700 rounded-lg">Batal</a>
        </div>
    </form>
</div>
@endsection
