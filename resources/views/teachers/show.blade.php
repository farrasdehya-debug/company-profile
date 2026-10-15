@extends('layouts.app')

@section('title', $teacher->name . ' - Profil Guru SDIT Nurhanifa')

@section('content')
<div class="max-w-5xl mx-auto px-4 sm:px-6 lg:px-8 py-10">
    <!-- Breadcrumb -->
    <nav class="flex items-center gap-2 text-xs text-slate-500 mb-6">
        <a href="{{ route('home') }}" class="hover:text-emerald-600">Beranda</a>
        <span>/</span>
        <a href="{{ route('teachers.index') }}" class="hover:text-emerald-600">Direktori Guru</a>
        <span>/</span>
        <span class="text-slate-800 font-medium truncate">{{ $teacher->name }}</span>
    </nav>

    <!-- Main Card -->
    <div class="bg-white rounded-2xl border border-slate-200 shadow-md overflow-hidden">
        <div class="grid grid-cols-1 md:grid-cols-12">
            <!-- Left Side: Large Portrait & Basic Tags -->
            <div class="md:col-span-5 bg-slate-900 relative min-h-[380px] md:min-h-[460px]">
                <img src="{{ asset($teacher->image) }}"
                     alt="{{ $teacher->name }}"
                     class="w-full h-full object-cover object-top">
                <div class="absolute inset-0 bg-gradient-to-t from-slate-950/90 via-slate-900/30 to-transparent"></div>
                <div class="absolute bottom-5 left-5 right-5 text-white">
                    <span class="inline-block px-2.5 py-1 rounded-md text-xs font-semibold bg-emerald-600 text-white mb-2 shadow-xs">
                        {{ $teacher->position }}
                    </span>
                    <h1 class="text-2xl font-bold leading-tight">{{ $teacher->name }}</h1>
                    <p class="text-xs text-amber-300 font-medium mt-1">{{ $teacher->subject }}</p>
                </div>
            </div>

            <!-- Right Side: All 9 Custom Fields Details -->
            <div class="md:col-span-7 p-6 sm:p-8 flex flex-col justify-between space-y-6">
                <div>
                    <div class="flex items-center justify-between border-b border-slate-100 pb-4 mb-6">
                        <div>
                            <span class="text-xs uppercase font-bold tracking-wider text-emerald-700">Biodata Lengkap Pendidik</span>
                            <h2 class="text-xl font-extrabold text-slate-900">Informasi Resmi</h2>
                        </div>
                        <span class="px-3 py-1 bg-slate-100 text-slate-700 font-mono text-xs rounded-lg font-semibold">
                            NIP: {{ $teacher->nip }}
                        </span>
                    </div>

                    <!-- Details List Table-style -->
                    <dl class="space-y-4 text-sm">
                        <div class="grid grid-cols-3 gap-2 py-2 border-b border-slate-100">
                            <dt class="font-medium text-slate-500">Nama Lengkap</dt>
                            <dd class="col-span-2 font-semibold text-slate-800">{{ $teacher->name }}</dd>
                        </div>
                        <div class="grid grid-cols-3 gap-2 py-2 border-b border-slate-100">
                            <dt class="font-medium text-slate-500">Jabatan Sekolah</dt>
                            <dd class="col-span-2 text-slate-800">{{ $teacher->position }}</dd>
                        </div>
                        <div class="grid grid-cols-3 gap-2 py-2 border-b border-slate-100">
                            <dt class="font-medium text-slate-500">Mata Pelajaran</dt>
                            <dd class="col-span-2 text-emerald-700 font-semibold">{{ $teacher->subject }}</dd>
                        </div>
                        <div class="grid grid-cols-3 gap-2 py-2 border-b border-slate-100">
                            <dt class="font-medium text-slate-500">Pendidikan Terakhir</dt>
                            <dd class="col-span-2 text-slate-800">{{ $teacher->education }}</dd>
                        </div>
                        <div class="grid grid-cols-3 gap-2 py-2 border-b border-slate-100">
                            <dt class="font-medium text-slate-500">Email Resmi</dt>
                            <dd class="col-span-2 text-slate-800">
                                <a href="mailto:{{ $teacher->email }}" class="text-emerald-600 hover:underline">
                                    {{ $teacher->email }}
                                </a>
                            </dd>
                        </div>
                        <div class="grid grid-cols-3 gap-2 py-2 border-b border-slate-100">
                            <dt class="font-medium text-slate-500">Kontak Kerja</dt>
                            <dd class="col-span-2 text-slate-800">
                                <a href="tel:{{ $teacher->phone }}" class="text-emerald-600 hover:underline">
                                    {{ $teacher->phone }}
                                </a>
                            </dd>
                        </div>
                    </dl>

                    <!-- Bio Section -->
                    <div class="mt-6">
                        <h4 class="text-xs uppercase font-bold tracking-wider text-slate-500 mb-2">Filosofi & Moto Mengajar</h4>
                        <div class="p-4 bg-emerald-50/70 border-l-4 border-emerald-600 rounded-r-xl text-slate-700 text-sm leading-relaxed italic">
                            "{{ $teacher->bio }}"
                        </div>
                    </div>
                </div>

                <!-- Footer Back Button -->
                <div class="pt-6 border-t border-slate-100 flex items-center justify-between">
                    <a href="{{ route('teachers.index') }}"
                       class="inline-flex items-center gap-2 px-5 py-2.5 bg-slate-100 hover:bg-slate-200 text-slate-700 rounded-lg text-sm font-semibold transition-colors">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"/>
                        </svg>
                        <span>Kembali ke Direktori Guru</span>
                    </a>

                    <a href="https://wa.me/{{ preg_replace('/[^0-9]/', '', $teacher->phone) }}"
                       target="_blank"
                       rel="noopener noreferrer"
                       class="inline-flex items-center gap-2 px-5 py-2.5 bg-emerald-600 hover:bg-emerald-700 text-white rounded-lg text-sm font-semibold shadow-sm transition-colors">
                        <span>Hubungi via WhatsApp</span>
                    </a>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection

