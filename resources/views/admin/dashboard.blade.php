@extends('layouts.admin')

@section('title', 'Dashboard Admin')
@section('header', 'Dashboard')

@section('content')
<div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-6 mb-8">
    <div class="bg-white rounded-xl shadow-sm p-6 border border-slate-200">
        <p class="text-sm text-slate-500">Total Artikel / Berita</p>
        <p class="text-3xl font-bold text-slate-800 mt-2">{{ $articlesCount }}</p>
        <a href="{{ route('admin.articles.index') }}" class="text-xs text-emerald-600 hover:underline mt-3 inline-block">Kelola Artikel &rarr;</a>
    </div>

    <div class="bg-white rounded-xl shadow-sm p-6 border border-slate-200">
        <p class="text-sm text-slate-500">Total Produk / Layanan</p>
        <p class="text-3xl font-bold text-slate-800 mt-2">{{ $servicesCount }}</p>
        <a href="{{ route('admin.services.index') }}" class="text-xs text-emerald-600 hover:underline mt-3 inline-block">Kelola Layanan &rarr;</a>
    </div>

    <div class="bg-white rounded-xl shadow-sm p-6 border border-slate-200">
        <p class="text-sm text-slate-500">Total Foto Galeri</p>
        <p class="text-3xl font-bold text-slate-800 mt-2">{{ $galleriesCount }}</p>
        <a href="{{ route('admin.galleries.index') }}" class="text-xs text-emerald-600 hover:underline mt-3 inline-block">Kelola Galeri &rarr;</a>
    </div>

    <div class="bg-white rounded-xl shadow-sm p-6 border border-slate-200">
        <p class="text-sm text-slate-500">Total Data Guru</p>
        <p class="text-3xl font-bold text-slate-800 mt-2">{{ $teachersCount }}</p>
        <a href="{{ route('admin.teachers.index') }}" class="text-xs text-emerald-600 hover:underline mt-3 inline-block">Kelola Guru &rarr;</a>
    </div>
</div>

<div class="bg-white rounded-xl shadow-sm p-6 border border-slate-200">
    <h3 class="text-lg font-semibold text-slate-800 mb-2">Ringkasan Profil Perusahaan</h3>
    @if ($companyProfile)
        <p class="text-slate-700 font-medium">{{ $companyProfile->name }}</p>
        <p class="text-sm text-slate-500 mt-1">{{ $companyProfile->tagline }}</p>
        <p class="text-sm text-slate-600 mt-3">{{ $companyProfile->description }}</p>
    @else
        <p class="text-sm text-slate-500">Profil perusahaan belum diatur.</p>
    @endif
    <a href="{{ route('admin.profile.index') }}" class="mt-4 inline-block px-4 py-2 bg-emerald-600 text-white text-sm rounded-lg hover:bg-emerald-700">
        Edit Profil Perusahaan
    </a>
</div>
@endsection
