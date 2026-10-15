@extends('layouts.app')

@section('title', 'Direktori Guru & Tenaga Pendidik - SDIT Nurhanifa')

@section('content')
<!-- Header Banner Section -->
<section class="bg-gradient-to-r from-emerald-800 via-emerald-700 to-teal-800 text-white py-14 px-4 sm:px-6 lg:px-8 shadow-inner">
    <div class="max-w-7xl mx-auto">
        <div class="flex flex-col md:flex-row md:items-center md:justify-between gap-6">
            <div class="max-w-2xl">
                <span class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full text-xs font-semibold bg-emerald-900/60 text-emerald-200 border border-emerald-500/30 mb-3">
                    <svg class="w-4 h-4 text-amber-300" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 20H5a2 2 0 01-2-2V6a2 2 0 012-2h10a2 2 0 012 2v1m2 13a2 2 0 01-2-2V7m2 13a2 2 0 002-2V9a2 2 0 00-2-2h-2m-4-3H9M7 16h6M7 8h6v4H7V8z" />
                    </svg>
                    Menu Utama Tugas Rekayasa Web &bull; Object: Teacher
                </span>
                <h1 class="text-3xl sm:text-4xl font-extrabold tracking-tight text-white mb-2">
                    Direktori Guru & Tenaga Pendidik
                </h1>
                <p class="text-emerald-100 text-base leading-relaxed">
                    Mengenal para asatidz dan pendidik profesional SDIT Nurhanifa yang berdedikasi membimbing dan mendampingi putra-putri Anda dengan kurikulum terpadu dan keteladanan akhlak.
                </p>
            </div>

            <!-- Ringkasan Statistik -->
            <div class="flex items-center gap-4 bg-white/10 backdrop-blur-xs p-4 rounded-2xl border border-white/15 self-start md:self-auto">
                <div class="text-center px-3 border-r border-white/20">
                    <div class="text-3xl font-extrabold text-amber-300">{{ $teachers->count() }}</div>
                    <div class="text-xs text-emerald-100 font-medium">Total Pengajar</div>
                </div>
                <div class="text-center px-3">
                    <div class="text-3xl font-extrabold text-white">100%</div>
                    <div class="text-xs text-emerald-100 font-medium">Tersertifikasi</div>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Filter & Search Bar -->
<section class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 -mt-6">
    <div class="bg-white rounded-xl shadow-md border border-slate-200 p-4">
        <form method="GET" action="{{ route('teachers.index') }}" class="grid grid-cols-1 md:grid-cols-12 gap-3 items-center">
            <!-- Search Text -->
            <div class="md:col-span-6 relative">
                <div class="absolute inset-y-0 left-0 pl-3.5 flex items-center pointer-events-none text-slate-400">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/>
                    </svg>
                </div>
                <input type="text"
                       name="search"
                       value="{{ request('search') }}"
                       placeholder="Cari nama guru, NIP, atau mata pelajaran..."
                       class="w-full pl-10 pr-4 py-2.5 text-sm bg-slate-50 border border-slate-300 rounded-lg focus:outline-hidden focus:ring-2 focus:ring-emerald-500 focus:bg-white transition-all text-slate-800 placeholder-slate-400">
            </div>

            <!-- Dropdown Filter Mata Pelajaran -->
            <div class="md:col-span-4">
                <select name="subject" class="w-full py-2.5 px-3 text-sm bg-slate-50 border border-slate-300 rounded-lg focus:outline-hidden focus:ring-2 focus:ring-emerald-500 focus:bg-white transition-all text-slate-800">
                    <option value="">Semua Bidang Studi</option>
                    @foreach($subjects as $subj)
                        <option value="{{ $subj }}" {{ request('subject') == $subj ? 'selected' : '' }}>
                            {{ $subj }}
                        </option>
                    @endforeach
                </select>
            </div>

            <!-- Action Buttons -->
            <div class="md:col-span-2 flex gap-2">
                <button type="submit" class="w-full inline-flex items-center justify-center gap-1.5 px-4 py-2.5 bg-emerald-600 hover:bg-emerald-700 text-white font-semibold text-sm rounded-lg shadow-sm transition-all">
                    <span>Filter</span>
                </button>
                @if(request('search') || request('subject'))
                    <a href="{{ route('teachers.index') }}" title="Reset Filter" class="inline-flex items-center justify-center px-3 py-2.5 bg-slate-100 hover:bg-slate-200 text-slate-600 rounded-lg text-sm transition-colors">
                        Reset
                    </a>
                @endif
            </div>
        </form>
    </div>
</section>

<!-- Teachers Grid Section (Minimal 10 Data Wajib Tampil Rapi) -->
<section class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-10">
    @if($teachers->isEmpty())
        <div class="bg-white rounded-2xl border border-slate-200 p-12 text-center max-w-lg mx-auto">
            <div class="w-16 h-16 rounded-full bg-amber-50 text-amber-500 mx-auto flex items-center justify-center mb-4">
                <svg class="w-8 h-8" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z"/>
                </svg>
            </div>
            <h3 class="text-lg font-bold text-slate-800 mb-1">Data Guru Tidak Ditemukan</h3>
            <p class="text-sm text-slate-500 mb-6">Tidak ada profil guru yang cocok dengan kata kunci pencarian Anda.</p>
            <a href="{{ route('teachers.index') }}" class="inline-flex items-center px-4 py-2 bg-emerald-600 text-white rounded-lg text-sm font-semibold hover:bg-emerald-700 transition-colors">
                Tampilkan Semua Guru
            </a>
        </div>
    @else
        <!-- Grid 3 Kolom Desktop / 2 Kolom Tablet / 1 Kolom Mobile -->
        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-6">
            @foreach($teachers as $teacher)
                <div class="group bg-white rounded-2xl border border-slate-200/80 shadow-xs hover:shadow-xl hover:border-emerald-300 transition-all duration-300 flex flex-col overflow-hidden">
                    
                    <!-- Teacher Image Banner with Hover Zoom -->
                    <div class="relative h-64 overflow-hidden bg-slate-100">
                        <img src="{{ asset($teacher->image) }}"
                             alt="{{ $teacher->name }}"
                             class="w-full h-full object-cover object-top group-hover:scale-105 transition-transform duration-500"
                             loading="lazy">
                        <div class="absolute inset-0 bg-gradient-to-t from-slate-900/80 via-slate-900/20 to-transparent"></div>
                        
                        <!-- Badges on Image -->
                        <div class="absolute top-3 left-3">
                            <span class="inline-flex items-center px-2.5 py-1 rounded-md text-xs font-semibold bg-emerald-600/90 text-white backdrop-blur-xs shadow-xs">
                                {{ $teacher->position }}
                            </span>
                        </div>
                        <div class="absolute top-3 right-3">
                            <span class="inline-flex items-center px-2 py-0.5 rounded text-[11px] font-mono font-medium bg-slate-900/70 text-slate-200 backdrop-blur-xs">
                                NIP: {{ $teacher->nip }}
                            </span>
                        </div>

                        <!-- Name on Image Overlay -->
                        <div class="absolute bottom-3 left-3 right-3 text-white">
                            <h3 class="text-lg font-bold leading-snug drop-shadow-xs">
                                {{ $teacher->name }}
                            </h3>
                            <p class="text-xs text-amber-300 font-medium flex items-center gap-1 mt-0.5">
                                <svg class="w-3.5 h-3.5 shrink-0" fill="currentColor" viewBox="0 0 20 20">
                                    <path d="M10.394 2.08a1 1 0 00-.788 0l-7 3a1 1 0 000 1.84L5.25 8.051a10.99 10.99 0 00-.25 2.349v2.5a1 1 0 00.553.894l4 2a1 1 0 00.894 0l4-2a1 1 0 00.553-.894v-2.5c0-.8-.09-1.584-.25-2.349l2.644-1.131a1 1 0 000-1.84l-7-3z"/>
                                </svg>
                                {{ $teacher->subject }}
                            </p>
                        </div>
                    </div>

                    <!-- Card Body: Attributes & Information -->
                    <div class="p-5 flex-1 flex flex-col justify-between space-y-4">
                        <!-- Education -->
                        <div class="flex items-start gap-2.5 text-xs text-slate-600">
                            <div class="w-7 h-7 rounded-lg bg-emerald-50 text-emerald-700 flex items-center justify-center shrink-0 mt-0.5">
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path d="M12 14l9-5-9-5-9 5 9 5z"/>
                                    <path d="M12 14l6.16-3.422a12.083 12.083 0 01.665 6.479A11.952 11.952 0 0012 20.055a11.952 11.952 0 00-6.824-2.998 12.078 12.078 0 01.665-6.479L12 14z"/>
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 14l9-5-9-5-9 5 9 5zm0 0l6.16-3.422a12.083 12.083 0 01.665 6.479A11.952 11.952 0 0012 20.055a11.952 11.952 0 00-6.824-2.998 12.078 12.078 0 01.665-6.479L12 14zm-4 6v-7.5l4-2.222"/>
                                </svg>
                            </div>
                            <div>
                                <span class="font-semibold text-slate-700 block">Riwayat Pendidikan:</span>
                                <span>{{ $teacher->education }}</span>
                            </div>
                        </div>

                        <!-- Quote / Bio -->
                        <div class="bg-slate-50 border-l-2 border-emerald-500 rounded-r-lg p-3 text-xs italic text-slate-600 leading-relaxed">
                            "{{ Str::limit($teacher->bio, 110) }}"
                        </div>

                        <!-- Contact Badges (Email & Phone) -->
                        <div class="space-y-1.5 pt-1 text-xs">
                            <a href="mailto:{{ $teacher->email }}" class="flex items-center gap-2 text-slate-600 hover:text-emerald-600 truncate transition-colors">
                                <svg class="w-3.5 h-3.5 text-slate-400 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"/>
                                </svg>
                                <span class="truncate">{{ $teacher->email }}</span>
                            </a>
                            <a href="tel:{{ $teacher->phone }}" class="flex items-center gap-2 text-slate-600 hover:text-emerald-600 truncate transition-colors">
                                <svg class="w-3.5 h-3.5 text-slate-400 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 5a2 2 0 012-2h3.28a1 1 0 01.948.684l1.498 4.493a1 1 0 01-.502 1.21l-2.257 1.13a11.042 11.042 0 005.516 5.516l1.13-2.257a1 1 0 011.21-.502l4.493 1.498a1 1 0 01.684.949V19a2 2 0 01-2 2h-1C9.716 21 3 14.284 3 6V5z"/>
                                </svg>
                                <span>{{ $teacher->phone }}</span>
                            </a>
                        </div>

                        <!-- Action Button to Show Full Details -->
                        <div class="pt-3 border-t border-slate-100 flex items-center justify-between">
                            <a href="{{ route('teachers.show', $teacher->id) }}"
                               class="w-full inline-flex items-center justify-center gap-2 px-4 py-2 bg-emerald-50 hover:bg-emerald-600 text-emerald-700 hover:text-white rounded-lg text-xs font-semibold transition-all group-hover:bg-emerald-600 group-hover:text-white">
                                <span>Lihat Profil Lengkap</span>
                                <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/>
                                </svg>
                            </a>
                        </div>
                    </div>
                </div>
            @endforeach
        </div>
    @endif
</section>
@endsection

