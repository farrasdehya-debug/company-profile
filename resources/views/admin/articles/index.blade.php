@extends('layouts.admin')

@section('title', 'Artikel / Berita')
@section('header', 'Artikel / Berita')

@section('content')
<div class="flex flex-wrap items-center justify-between gap-3 mb-6">
    <a href="{{ route('admin.articles.create') }}" class="px-4 py-2 bg-emerald-600 hover:bg-emerald-700 text-white text-sm font-medium rounded-lg">
        + Tambah Artikel
    </a>
    <a href="{{ route('admin.articles.pdf') }}" class="px-4 py-2 bg-slate-800 hover:bg-slate-900 text-white text-sm font-medium rounded-lg">
        Export PDF
    </a>
</div>

<div class="bg-white rounded-xl shadow-sm border border-slate-200 overflow-x-auto">
    <table class="w-full text-sm text-left">
        <thead class="bg-slate-50 text-slate-600 border-b border-slate-200">
            <tr>
                <th class="px-4 py-3">Gambar</th>
                <th class="px-4 py-3">Judul</th>
                <th class="px-4 py-3">Tanggal Publikasi</th>
                <th class="px-4 py-3 text-right">Aksi</th>
            </tr>
        </thead>
        <tbody class="divide-y divide-slate-200">
            @forelse ($articles as $article)
                <tr>
                    <td class="px-4 py-3">
                        @if ($article->image)
                            <img src="{{ asset('storage/' . $article->image) }}" alt="{{ $article->title }}" class="h-12 w-16 object-cover rounded">
                        @else
                            <span class="text-xs text-slate-400">-</span>
                        @endif
                    </td>
                    <td class="px-4 py-3 font-medium text-slate-800">{{ $article->title }}</td>
                    <td class="px-4 py-3 text-slate-600">{{ $article->published_at?->format('d M Y') ?? '-' }}</td>
                    <td class="px-4 py-3 text-right space-x-2">
                        <a href="{{ route('admin.articles.edit', $article) }}" class="text-amber-600 hover:underline">Edit</a>
                        <form action="{{ route('admin.articles.destroy', $article) }}" method="POST" class="inline" onsubmit="return confirm('Hapus artikel ini?')">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="text-rose-600 hover:underline">Hapus</button>
                        </form>
                    </td>
                </tr>
            @empty
                <tr>
                    <td colspan="4" class="px-4 py-6 text-center text-slate-500">Belum ada data artikel.</td>
                </tr>
            @endforelse
        </tbody>
    </table>
</div>

<div class="mt-4">
    {{ $articles->links() }}
</div>
@endsection
