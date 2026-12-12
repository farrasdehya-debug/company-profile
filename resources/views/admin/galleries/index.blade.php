@extends('layouts.admin')

@section('title', 'Galeri')
@section('header', 'Galeri')

@section('content')
<div class="mb-6">
    <a href="{{ route('admin.galleries.create') }}" class="px-4 py-2 bg-emerald-600 hover:bg-emerald-700 text-white text-sm font-medium rounded-lg">
        + Tambah Foto Galeri
    </a>
</div>

<div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-6">
    @forelse ($galleries as $gallery)
        <div class="bg-white rounded-xl shadow-sm border border-slate-200 overflow-hidden">
            <img src="{{ asset('storage/' . $gallery->image) }}" alt="{{ $gallery->title }}" class="w-full h-48 object-cover">
            <div class="p-4">
                <h3 class="font-semibold text-slate-800">{{ $gallery->title }}</h3>
                @if ($gallery->caption)
                    <p class="text-sm text-slate-600 mt-1">{{ $gallery->caption }}</p>
                @endif
                <div class="mt-4 flex justify-end gap-3 text-sm">
                    <a href="{{ route('admin.galleries.edit', $gallery) }}" class="text-amber-600 hover:underline">Edit</a>
                    <form action="{{ route('admin.galleries.destroy', $gallery) }}" method="POST" onsubmit="return confirm('Hapus foto ini?')">
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="text-rose-600 hover:underline">Hapus</button>
                    </form>
                </div>
            </div>
        </div>
    @empty
        <div class="col-span-full bg-white rounded-xl p-8 text-center text-slate-500 border border-slate-200">
            Belum ada foto di galeri.
        </div>
    @endforelse
</div>

<div class="mt-4">
    {{ $galleries->links() }}
</div>
@endsection
