@extends('layouts.app')

@section('title', 'Beranda - SDIT Nurhanifa')

@section('content')
<!-- Hero Section -->
<section class="relative bg-gradient-to-br from-emerald-900 via-emerald-800 to-teal-900 text-white overflow-hidden py-16 sm:py-24">
    <!-- Subtle Background Pattern Decoration -->
    <div class="absolute inset-0 opacity-10 bg-[radial-gradient(#ffffff_1px,transparent_1px)] [background-size:20px_20px]"></div>
    
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 relative z-10">
        <div class="grid grid-cols-1 lg:grid-cols-12 gap-12 items-center">
            
            <div class="lg:col-span-7 space-y-6 text-center lg:text-left">
                <div class="inline-flex items-center gap-2 px-3.5 py-1.5 rounded-full bg-emerald-700/80 border border-emerald-500/40 text-amber-300 text-xs font-semibold uppercase tracking-wider">
                    <span class="w-2 h-2 rounded-full bg-amber-400 animate-pulse"></span>
                    Tahun Ajaran Baru &bull; SDIT Nurhanifa
                </div>

                <h1 class="text-4xl sm:text-5xl lg:text-6xl font-extrabold tracking-tight leading-tight">
                    Mencetak Generasi <span class="text-transparent bg-clip-text bg-gradient-to-r from-amber-300 to-yellow-400">Qur'ani, Cerdas</span> & Berakhlak Mulia
                </h1>

                <p class="text-emerald-100 text-base sm:text-lg leading-relaxed max-w-2xl mx-auto lg:mx-0">
                    Selamat datang di website resmi <strong>SDIT Nurhanifa</strong>. Kami menghadirkan pendidikan dasar terintegrasi yang memadukan keunggulan akademik Kurikulum Merdeka dengan penanaman akidah, adab, dan tahfidz Al-Qur'an.
                </p>

                <div class="flex flex-col sm:flex-row items-center justify-center lg:justify-start gap-4 pt-2">
                    <!-- Link to required Menu 3 -->
                    <a href="{{ route('teachers.index') }}"
                       class="w-full sm:w-auto inline-flex items-center justify-center gap-2 px-6 py-3.5 rounded-xl bg-amber-500 hover:bg-amber-600 text-slate-950 font-bold text-sm shadow-lg shadow-amber-500/25 transition-all">
                        <span>Lihat Direktori Guru (10 Data)</span>
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M14 5l7 7m0 0l-7 7m7-7H3"/>
                        </svg>
                    </a>

                    <a href="{{ route('about') }}"
                       class="w-full sm:w-auto inline-flex items-center justify-center gap-2 px-6 py-3.5 rounded-xl bg-white/10 hover:bg-white/20 text-white font-semibold text-sm border border-white/20 backdrop-blur-xs transition-all">
                        <span>Tentang Sekolah</span>
                    </a>
                </div>
            </div>

            <!-- Hero Image Banner / Welcome Graphic -->
            <div class="lg:col-span-5 relative">
                <div class="relative mx-auto max-w-md bg-gradient-to-b from-emerald-700/50 to-teal-800/50 p-3 rounded-3xl border border-white/20 shadow-2xl backdrop-blur-md">
                    <img src="{{ asset('images/teachers/guru-01.jpg') }}"
                         alt="Kepala Sekolah SDIT Nurhanifa"
                         class="rounded-2xl w-full h-80 object-cover object-top shadow-md">
                    <div class="p-4 bg-slate-900/80 rounded-xl mt-3 text-white border border-white/10">
                        <div class="flex items-center justify-between mb-1">
                            <span class="text-xs font-semibold text-amber-300">Kepala Sekolah</span>
                            <span class="text-[11px] text-emerald-300 bg-emerald-950 px-2 py-0.5 rounded">NIP: 197508122002121001</span>
                        </div>
                        <h4 class="font-bold text-sm">Maslikha, S.Ag.</h4>
                        <p class="text-xs text-slate-300 mt-1 italic">
                            "Mendidik dengan hati, meneladankan budi pekerti."
                        </p>
                    </div>
                </div>
            </div>

        </div>
    </div>
</section>

<!-- Statistik Sekolah 4 Kolom -->
<section class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 -mt-8 relative z-20">
    <div class="grid grid-cols-2 md:grid-cols-4 gap-4 bg-white p-6 rounded-2xl shadow-xl border border-slate-200">
        <div class="text-center p-3 border-r border-slate-100 last:border-r-0">
            <div class="text-3xl sm:text-4xl font-extrabold text-emerald-700">{{ $totalTeachers }}</div>
            <div class="text-xs sm:text-sm text-slate-600 font-medium mt-1">Guru & Staf Berdedikasi</div>
        </div>
        <div class="text-center p-3 border-r border-slate-100 last:border-r-0">
            <div class="text-3xl sm:text-4xl font-extrabold text-emerald-700">650+</div>
            <div class="text-xs sm:text-sm text-slate-600 font-medium mt-1">Siswa & Siswi Aktif</div>
        </div>
        <div class="text-center p-3 border-r border-slate-100 last:border-r-0">
            <div class="text-3xl sm:text-4xl font-extrabold text-emerald-700">3 Juz</div>
            <div class="text-xs sm:text-sm text-slate-600 font-medium mt-1">Target Tahfidz Kelulusan</div>
        </div>
        <div class="text-center p-3">
            <div class="text-3xl sm:text-4xl font-extrabold text-amber-500">A</div>
            <div class="text-xs sm:text-sm text-slate-600 font-medium mt-1">Akreditasi BAN-S/M Unggul</div>
        </div>
    </div>
</section>

<!-- Sambutan Kepala Sekolah -->
<section class="py-16 max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
    <div class="bg-gradient-to-r from-emerald-50 via-teal-50 to-slate-50 rounded-3xl p-8 sm:p-12 border border-emerald-100 shadow-sm">
        <div class="grid grid-cols-1 md:grid-cols-12 gap-8 items-center">
            <div class="md:col-span-4 text-center">
                <img src="{{ asset('images/teachers/guru-01.jpg') }}"
                     alt="Maslikha, S.Ag."
                     class="w-40 h-40 sm:w-48 sm:h-48 rounded-full object-cover object-top mx-auto ring-4 ring-emerald-500/30 shadow-lg">
                <h4 class="font-extrabold text-slate-900 mt-4 text-lg">Maslikha, S.Ag.</h4>
                <p class="text-xs text-emerald-700 font-semibold">Kepala Sekolah SDIT Nurhanifa</p>
            </div>
            <div class="md:col-span-8 space-y-4">
                <span class="text-xs font-bold uppercase tracking-wider text-emerald-700">Kata Sambutan</span>
                <h2 class="text-2xl sm:text-3xl font-extrabold text-slate-900 tracking-tight">
                    Mempersiapkan Pemimpin Masa Depan Berlandaskan Nilai Islam
                </h2>
                <p class="text-slate-600 text-sm sm:text-base leading-relaxed">
                    <em>Assalamu'alaikum Warahmatullahi Wabarakatuh.</em><br>
                    Puji syukur ke hadirat Allah SWT, kami menyambut Anda di portal informasi SDIT Nurhanifa. Pendidikan di era modern menuntut sinergi antara kecerdasan intelektual, kematangan emosional, dan kekuatan spiritual. Melalui lingkungan sekolah yang ramah anak, bimbingan para guru profesional, dan kurikulum islami terpadu, kami berikhtiar mendidik tunas bangsa yang unggul dalam ilmu dan mulia dalam amal.
                </p>
                <div class="pt-2">
                    <a href="{{ route('about') }}" class="inline-flex items-center gap-1.5 text-sm font-semibold text-emerald-700 hover:text-emerald-800">
                        <span>Baca Sejarah & Visi Misi Sekolah</span>
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 8l4 4m0 0l-4 4m4-4H3"/>
                        </svg>
                    </a>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Program Unggulan Sekolah -->
<section class="py-12 bg-white border-y border-slate-200">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="text-center max-w-2xl mx-auto mb-12">
            <span class="text-xs font-bold uppercase tracking-wider text-emerald-700">Keunggulan Lembaga</span>
            <h2 class="text-3xl font-extrabold text-slate-900 tracking-tight mt-1">Program Unggulan SDIT Nurhanifa</h2>
            <p class="text-slate-600 text-sm mt-2">Dukungan komprehensif bagi tumbuh kembang optimal seluruh potensi ananda.</p>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-3 gap-8">
            <!-- Card 1 -->
            <div class="p-6 rounded-2xl bg-slate-50 border border-slate-200 hover:border-emerald-300 hover:shadow-lg transition-all group">
                <div class="w-12 h-12 rounded-xl bg-emerald-600 text-white flex items-center justify-center mb-5 group-hover:scale-110 transition-transform">
                    <svg class="w-6 h-6 text-amber-300" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.747 0 3.332.477 4.5 1.253v13C19.832 18.477 18.247 18 16.5 18c-1.746 0-3.332.477-4.5 1.253"/>
                    </svg>
                </div>
                <h3 class="text-lg font-bold text-slate-900 mb-2">Tahfidz & Tahsin Al-Qur'an</h3>
                <p class="text-sm text-slate-600 leading-relaxed">
                    Bimbingan talaqqi bersanad, target hafalan 3 juz (Juz 30, 29, 28) dengan pelafalan makharijul huruf yang fasih dan pemahaman kandungan surat.
                </p>
            </div>

            <!-- Card 2 -->
            <div class="p-6 rounded-2xl bg-slate-50 border border-slate-200 hover:border-emerald-300 hover:shadow-lg transition-all group">
                <div class="w-12 h-12 rounded-xl bg-teal-600 text-white flex items-center justify-center mb-5 group-hover:scale-110 transition-transform">
                    <svg class="w-6 h-6 text-amber-300" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9.663 17h4.673M12 3v1m6.364 1.636l-.707.707M21 12h-1M4 12H3m3.343-5.657l-.707-.707m2.828 9.9a5 5 0 117.072 0l-.548.547A3.374 3.374 0 0014 18.469V19a2 2 0 11-4 0v-.531c0-.895-.356-1.754-.988-2.386l-.548-.547z"/>
                    </svg>
                </div>
                <h3 class="text-lg font-bold text-slate-900 mb-2">STEAM & Sains Eksperimental</h3>
                <p class="text-sm text-slate-600 leading-relaxed">
                    Pembelajaran berbasis inkuiri sains, logika coding anak, dan eksplorasi lingkungan yang mengasah nalar kritis dan kreativitas pemecahan masalah.
                </p>
            </div>

            <!-- Card 3 -->
            <div class="p-6 rounded-2xl bg-slate-50 border border-slate-200 hover:border-emerald-300 hover:shadow-lg transition-all group">
                <div class="w-12 h-12 rounded-xl bg-amber-600 text-white flex items-center justify-center mb-5 group-hover:scale-110 transition-transform">
                    <svg class="w-6 h-6 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0zm6 3a2 2 0 11-4 0 2 2 0 014 0zM7 10a2 2 0 11-4 0 2 2 0 014 0z"/>
                    </svg>
                </div>
                <h3 class="text-lg font-bold text-slate-900 mb-2">Bilingual & Character Building</h3>
                <p class="text-sm text-slate-600 leading-relaxed">
                    Pembiasaan bahasa Arab dan Inggris sehari-hari yang dikombinasikan dengan 7 pilar karakter santri mandiri, disiplin, dan santun bertutur kata.
                </p>
            </div>
        </div>
    </div>
</section>

<!-- Highlight Guru (Preview Menu Objek Utama) -->
<section class="py-16 max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
    <div class="flex flex-col sm:flex-row sm:items-end justify-between mb-10 gap-4">
        <div>
            <span class="text-xs font-bold uppercase tracking-wider text-emerald-700">Tenaga Pendidik Unggulan</span>
            <h2 class="text-3xl font-extrabold text-slate-900 tracking-tight mt-1">Para Guru & Asatidz</h2>
            <p class="text-slate-600 text-sm mt-1">Sebagian profil pengajar yang membimbing putra-putri di SDIT Nurhanifa.</p>
        </div>
        <a href="{{ route('teachers.index') }}"
           class="inline-flex items-center gap-1.5 text-sm font-bold text-emerald-700 hover:text-emerald-800">
            <span>Buka Semua 10 Profil Guru</span>
            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M14 5l7 7m0 0l-7 7m7-7H3"/>
            </svg>
        </a>
    </div>

    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-6">
        @foreach($featuredTeachers as $teacher)
            <div class="bg-white rounded-2xl border border-slate-200 overflow-hidden shadow-xs hover:shadow-lg transition-all group">
                <div class="h-48 overflow-hidden bg-slate-100">
                    <img src="{{ asset($teacher->image) }}"
                         alt="{{ $teacher->name }}"
                         class="w-full h-full object-cover object-top group-hover:scale-105 transition-transform duration-300">
                </div>
                <div class="p-4 space-y-2">
                    <span class="inline-block px-2 py-0.5 rounded text-[11px] font-semibold bg-emerald-50 text-emerald-700">
                        {{ $teacher->position }}
                    </span>
                    <h3 class="font-bold text-sm text-slate-900 truncate" title="{{ $teacher->name }}">
                        {{ $teacher->name }}
                    </h3>
                    <p class="text-xs text-slate-500 truncate">{{ $teacher->subject }}</p>
                    <a href="{{ route('teachers.show', $teacher->id) }}" class="inline-block text-xs font-semibold text-emerald-600 hover:text-emerald-700 pt-1">
                        Lihat Profil &rarr;
                    </a>
                </div>
            </div>
        @endforeach
    </div>
</section>

<!-- Call to Action Banner PPDB -->
<section class="bg-gradient-to-r from-emerald-800 to-teal-800 text-white py-14 px-4 sm:px-6 lg:px-8">
    <div class="max-w-4xl mx-auto text-center space-y-5">
        <h2 class="text-3xl font-extrabold tracking-tight">Pendaftaran Peserta Didik Baru (PPDB) Telah Dibuka</h2>
        <p class="text-emerald-100 text-sm sm:text-base leading-relaxed">
            Daftarkan putra-putri Anda sekarang juga untuk mendapatkan fasilitas pendidikan islami terbaik bersama asatidz berpengalaman. Kuota terbatas tiap rombel!
        </p>
        <div class="pt-2">
            <a href="{{ route('contact') }}#ppdb" class="inline-flex items-center gap-2 px-6 py-3 bg-amber-400 hover:bg-amber-500 text-slate-950 font-bold text-sm rounded-xl shadow-lg transition-all">
                <span>Hubungi Panitia PPDB Sekarang</span>
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M14 5l7 7m0 0l-7 7m7-7H3"/>
                </svg>
            </a>
        </div>
    </div>
</section>
@endsection

