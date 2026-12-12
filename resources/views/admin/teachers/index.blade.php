@extends('layouts.admin')

@section('title', 'Data Guru')
@section('header', 'Data Guru')

@section('content')
<div class="flex flex-wrap items-center justify-between gap-3 mb-6">
    <a href="{{ route('admin.teachers.create') }}" class="px-4 py-2 bg-emerald-600 hover:bg-emerald-700 text-white text-sm font-medium rounded-lg">
        + Tambah Guru
    </a>
    <a href="{{ route('admin.teachers.pdf') }}" class="px-4 py-2 bg-slate-800 hover:bg-slate-900 text-white text-sm font-medium rounded-lg">
        Export PDF
    </a>
</div>

<div class="bg-white rounded-xl shadow-sm border border-slate-200 overflow-x-auto">
    <table class="w-full text-sm text-left">
        <thead class="bg-slate-50 text-slate-600 border-b border-slate-200">
            <tr>
                <th class="px-4 py-3">Nama</th>
                <th class="px-4 py-3">Jabatan</th>
                <th class="px-4 py-3">Bio</th>
                <th class="px-4 py-3 text-right">Aksi</th>
            </tr>
        </thead>
        <tbody class="divide-y divide-slate-200">
            @forelse ($teachers as $teacher)
                <tr>
                    <td class="px-4 py-3 font-medium text-slate-800">{{ $teacher->name }}</td>
                    <td class="px-4 py-3 text-slate-600">{{ $teacher->position }}</td>
                    <td class="px-4 py-3 text-slate-600">{{ Str::limit($teacher->bio, 60) }}</td>
                    <td class="px-4 py-3 text-right space-x-2">
                        <a href="{{ route('admin.teachers.edit', $teacher) }}" class="text-amber-600 hover:underline">Edit</a>
                        <form action="{{ route('admin.teachers.destroy', $teacher) }}" method="POST" class="inline" onsubmit="return confirm('Hapus data guru ini?')">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="text-rose-600 hover:underline">Hapus</button>
                        </form>
                    </td>
                </tr>
            @empty
                <tr>
                    <td colspan="4" class="px-4 py-6 text-center text-slate-500">Belum ada data guru.</td>
                </tr>
            @endforelse
        </tbody>
    </table>
</div>

<div class="mt-4">
    {{ $teachers->links() }}
</div>
@endsection
