@extends('layouts.admin')

@section('title', 'Profil Perusahaan')
@section('header', 'Profil Perusahaan')

@section('content')
<div class="bg-white rounded-xl shadow-sm p-6 border border-slate-200 max-w-3xl">
    <form action="{{ route('admin.profile.update') }}" method="POST" enctype="multipart/form-data" class="space-y-4">
        @csrf
        @method('PUT')

        <div>
            <label for="name" class="block text-sm font-medium text-slate-700 mb-1">Nama Perusahaan / Sekolah</label>
            <input type="text" id="name" name="name" value="{{ old('name', $profile?->name) }}" required
                class="w-full px-3 py-2 border border-slate-300 rounded-lg">
        </div>

        <div>
            <label for="tagline" class="block text-sm font-medium text-slate-700 mb-1">Tagline</label>
            <input type="text" id="tagline" name="tagline" value="{{ old('tagline', $profile?->tagline) }}"
                class="w-full px-3 py-2 border border-slate-300 rounded-lg">
        </div>

        <div>
            <label for="description" class="block text-sm font-medium text-slate-700 mb-1">Deskripsi</label>
            <textarea id="description" name="description" rows="4" required
                class="w-full px-3 py-2 border border-slate-300 rounded-lg">{{ old('description', $profile?->description) }}</textarea>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
            <div>
                <label for="vision" class="block text-sm font-medium text-slate-700 mb-1">Visi</label>
                <textarea id="vision" name="vision" rows="3"
                    class="w-full px-3 py-2 border border-slate-300 rounded-lg">{{ old('vision', $profile?->vision) }}</textarea>
            </div>
            <div>
                <label for="mission" class="block text-sm font-medium text-slate-700 mb-1">Misi</label>
                <textarea id="mission" name="mission" rows="3"
                    class="w-full px-3 py-2 border border-slate-300 rounded-lg">{{ old('mission', $profile?->mission) }}</textarea>
            </div>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
            <div>
                <label for="address" class="block text-sm font-medium text-slate-700 mb-1">Alamat</label>
                <input type="text" id="address" name="address" value="{{ old('address', $profile?->address) }}"
                    class="w-full px-3 py-2 border border-slate-300 rounded-lg">
            </div>
            <div>
                <label for="phone" class="block text-sm font-medium text-slate-700 mb-1">Telepon</label>
                <input type="text" id="phone" name="phone" value="{{ old('phone', $profile?->phone) }}"
                    class="w-full px-3 py-2 border border-slate-300 rounded-lg">
            </div>
            <div>
                <label for="email" class="block text-sm font-medium text-slate-700 mb-1">Email</label>
                <input type="email" id="email" name="email" value="{{ old('email', $profile?->email) }}"
                    class="w-full px-3 py-2 border border-slate-300 rounded-lg">
            </div>
        </div>

        <div>
            <label for="logo" class="block text-sm font-medium text-slate-700 mb-1">Logo (Opsional)</label>
            @if ($profile?->logo)
                <img src="{{ asset('storage/' . $profile->logo) }}" alt="Logo" class="h-16 mb-2 rounded">
            @endif
            <input type="file" id="logo" name="logo" accept="image/*" class="text-sm text-slate-600">
        </div>

        <button type="submit" class="px-5 py-2.5 bg-emerald-600 hover:bg-emerald-700 text-white font-medium rounded-lg">
            Simpan Perubahan
        </button>
    </form>
</div>
@endsection
