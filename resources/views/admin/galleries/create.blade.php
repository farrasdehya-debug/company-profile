@extends('layouts.admin')

@section('title', 'Tambah Foto Galeri')
@section('header', 'Tambah Foto Galeri')

@section('content')
<div class="bg-white rounded-xl shadow-sm p-6 border border-slate-200 max-w-2xl">
    <form action="{{ route('admin.galleries.store') }}" method="POST" enctype="multipart/form-data" class="space-y-4">
        @csrf
        <div>
            <label for="title" class="block text-sm font-medium text-slate-700 mb-1">Judul</label>
            <input type="text" id="title" name="title" value="{{ old('title') }}" required
                class="w-full px-3 py-2 border border-slate-300 rounded-lg">
        </div>
        <div>
            <label for="caption" class="block text-sm font-medium text-slate-700 mb-1">Keterangan (Opsional)</label>
            <textarea id="caption" name="caption" rows="3"
                class="w-full px-3 py-2 border border-slate-300 rounded-lg">{{ old('caption') }}</textarea>
        </div>
        <div>
            <label for="image" class="block text-sm font-medium text-slate-700 mb-1">File Gambar</label>
            <input type="file" id="image" name="image" accept="image/*" required class="text-sm text-slate-600">
        </div>
        <div class="flex gap-3">
            <button type="submit" class="px-5 py-2 bg-emerald-600 hover:bg-emerald-700 text-white rounded-lg">Simpan</button>
            <a href="{{ route('admin.galleries.index') }}" class="px-5 py-2 bg-slate-200 hover:bg-slate-300 text-slate-700 rounded-lg">Batal</a>
        </div>
    </form>
</div>
@endsection
