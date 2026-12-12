@extends('layouts.admin')

@section('title', 'Edit Guru')
@section('header', 'Edit Data Guru')

@section('content')
<div class="bg-white rounded-xl shadow-sm p-6 border border-slate-200 max-w-2xl">
    <form action="{{ route('admin.teachers.update', $teacher) }}" method="POST" class="space-y-4">
        @csrf
        @method('PUT')
        <div>
            <label for="name" class="block text-sm font-medium text-slate-700 mb-1">Nama Guru</label>
            <input type="text" id="name" name="name" value="{{ old('name', $teacher->name) }}" required
                class="w-full px-3 py-2 border border-slate-300 rounded-lg">
        </div>
        <div>
            <label for="position" class="block text-sm font-medium text-slate-700 mb-1">Jabatan / Mata Pelajaran</label>
            <input type="text" id="position" name="position" value="{{ old('position', $teacher->position) }}" required
                class="w-full px-3 py-2 border border-slate-300 rounded-lg">
        </div>
        <div>
            <label for="bio" class="block text-sm font-medium text-slate-700 mb-1">Bio (Opsional)</label>
            <textarea id="bio" name="bio" rows="4"
                class="w-full px-3 py-2 border border-slate-300 rounded-lg">{{ old('bio', $teacher->bio) }}</textarea>
        </div>
        <div class="flex gap-3">
            <button type="submit" class="px-5 py-2 bg-emerald-600 hover:bg-emerald-700 text-white rounded-lg">Perbarui</button>
            <a href="{{ route('admin.teachers.index') }}" class="px-5 py-2 bg-slate-200 hover:bg-slate-300 text-slate-700 rounded-lg">Batal</a>
        </div>
    </form>
</div>
@endsection
