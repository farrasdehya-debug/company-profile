@extends('layouts.admin')

@section('title', 'Edit Layanan')
@section('header', 'Edit Produk / Layanan')

@section('content')
<div class="bg-white rounded-xl shadow-sm p-6 border border-slate-200 max-w-2xl">
    <form action="{{ route('admin.services.update', $service) }}" method="POST" enctype="multipart/form-data" class="space-y-4">
        @csrf
        @method('PUT')
        <div>
            <label for="name" class="block text-sm font-medium text-slate-700 mb-1">Nama Layanan / Program</label>
            <input type="text" id="name" name="name" value="{{ old('name', $service->name) }}" required
                class="w-full px-3 py-2 border border-slate-300 rounded-lg">
        </div>
        <div>
            <label for="description" class="block text-sm font-medium text-slate-700 mb-1">Deskripsi</label>
            <textarea id="description" name="description" rows="4" required
                class="w-full px-3 py-2 border border-slate-300 rounded-lg">{{ old('description', $service->description) }}</textarea>
        </div>
        <div>
            <label for="image" class="block text-sm font-medium text-slate-700 mb-1">Gambar (Opsional)</label>
            @if ($service->image)
                <img src="{{ asset('storage/' . $service->image) }}" alt="{{ $service->name }}" class="h-20 mb-2 rounded">
            @endif
            <input type="file" id="image" name="image" accept="image/*" class="text-sm text-slate-600">
        </div>
        <div class="flex gap-3">
            <button type="submit" class="px-5 py-2 bg-emerald-600 hover:bg-emerald-700 text-white rounded-lg">Perbarui</button>
            <a href="{{ route('admin.services.index') }}" class="px-5 py-2 bg-slate-200 hover:bg-slate-300 text-slate-700 rounded-lg">Batal</a>
        </div>
    </form>
</div>
@endsection
