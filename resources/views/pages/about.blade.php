@extends('layouts.app')

@section('title', 'Tentang Kami - SDIT Nurhanifa')

@section('content')
<!-- Header Banner -->
<section class="bg-gradient-to-r from-emerald-800 to-teal-800 text-white py-14 px-4 sm:px-6 lg:px-8">
    <div class="max-w-7xl mx-auto">
        <span class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full text-xs font-semibold bg-emerald-900/60 text-emerald-200 border border-emerald-500/30 mb-3">
            Menu 2 &bull; Profil Lembaga
        </span>
        <h1 class="text-3xl sm:text-4xl font-extrabold tracking-tight">Tentang SDIT Nurhanifa</h1>
        <p class="text-emerald-100 text-base max-w-2xl mt-2 leading-relaxed">
            Meneguhkan dedikasi dalam melahirkan generasi muslim yang kokoh akidah, berprestasi akademik, dan berwawasan global.
        </p>
    </div>
</section>

<!-- Sejarah & Filosofi -->
<section class="py-14 max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
    <div class="grid grid-cols-1 lg:grid-cols-12 gap-10 items-center">
        <div class="lg:col-span-6 space-y-4">
            <span class="text-xs font-bold uppercase tracking-wider text-emerald-700">Sejarah Singkat</span>
            <h2 class="text-2xl sm:text-3xl font-extrabold text-slate-900 tracking-tight">
                Tumbuh Bersama Dedikasi Menyiapkan Generasi Rabbani Sejak 2012
            </h2>
            <p class="text-slate-600 text-sm sm:text-base leading-relaxed">
                SDIT Nurhanifa didirikan pada tahun 2012 di bawah naungan Yayasan Nurhanifa Bina Insani dengan tekad mendirikan lembaga pendidikan dasar Islam terpadu yang memadukan keunggulan sains teknologi modern dan keluhuran adab Islami.
            </p>
            <p class="text-slate-600 text-sm sm:text-base leading-relaxed">
                Selama lebih dari satu dekade, sekolah ini telah meraih status <strong>Akreditasi A (Unggul)</strong> dari Badan Akreditasi Nasional, mencetak ratusan alumni yang melanjutkan pendidikan ke pesantren-pesantren terkemuka dan sekolah menengah unggulan di seluruh Indonesia.
            </p>
        </div>

        <div class="lg:col-span-6">
            <div class="grid grid-cols-2 gap-4">
                <div class="bg-emerald-50 border border-emerald-200/60 rounded-2xl p-6 text-center space-y-2">
                    <div class="text-4xl font-extrabold text-emerald-700">2012</div>
                    <div class="text-xs font-bold text-slate-700 uppercase">Tahun Berdiri</div>
                    <p class="text-xs text-slate-500">Berkhidmat memajukan pendidikan dasar Islam</p>
                </div>
                <div class="bg-teal-50 border border-teal-200/60 rounded-2xl p-6 text-center space-y-2">
                    <div class="text-4xl font-extrabold text-teal-700">A</div>
                    <div class="text-xs font-bold text-slate-700 uppercase">Akreditasi BAN-S/M</div>
                    <p class="text-xs text-slate-500">Predikat Unggul dengan skor 96</p>
                </div>
                <div class="bg-amber-50 border border-amber-200/60 rounded-2xl p-6 text-center space-y-2">
                    <div class="text-4xl font-extrabold text-amber-600">100%</div>
                    <div class="text-xs font-bold text-slate-700 uppercase">Guru Bersertifikat</div>
                    <p class="text-xs text-slate-500">Pendidik profesional sarjana & magister</p>
                </div>
                <div class="bg-indigo-50 border border-indigo-200/60 rounded-2xl p-6 text-center space-y-2">
                    <div class="text-4xl font-extrabold text-indigo-700">18+</div>
                    <div class="text-xs font-bold text-slate-700 uppercase">Ekstrakurikuler</div>
                    <p class="text-xs text-slate-500">Bakat sains, seni, beladiri, & bahasa</p>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Visi dan Misi -->
<section class="py-14 bg-white border-y border-slate-200">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="text-center max-w-2xl mx-auto mb-12">
            <span class="text-xs font-bold uppercase tracking-wider text-emerald-700">Arah & Landasan</span>
            <h2 class="text-3xl font-extrabold text-slate-900 tracking-tight mt-1">Visi dan Misi Sekolah</h2>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-2 gap-8">
            <!-- Visi Card -->
            <div class="p-8 rounded-2xl bg-emerald-800 text-white shadow-lg space-y-4">
                <div class="inline-flex items-center gap-2 px-3 py-1 rounded-full bg-emerald-700 text-amber-300 text-xs font-semibold uppercase">
                    Visi SDIT Nurhanifa
                </div>
                <h3 class="text-2xl font-bold leading-snug">
                    "Terwujudnya Generasi Rabbani yang Unggul dalam Prestasi, Teguh dalam Akidah, dan Berkarakter Mandiri."
                </h3>
                <p class="text-emerald-100 text-sm leading-relaxed">
                    Visi ini menjadi kompas seluruh civitas akademika dalam merancang kegiatan belajar, keteladanan harian, dan pembinaan karakter murid.
                </p>
            </div>

            <!-- Misi Card -->
            <div class="p-8 rounded-2xl bg-slate-50 border border-slate-200 space-y-4">
                <div class="inline-flex items-center gap-2 px-3 py-1 rounded-full bg-slate-200 text-slate-800 text-xs font-semibold uppercase">
                    Misi Sekolah
                </div>
                <ul class="space-y-3 text-sm text-slate-700">
                    <li class="flex items-start gap-2.5">
                        <span class="w-5 h-5 rounded-full bg-emerald-100 text-emerald-700 font-bold text-xs flex items-center justify-center shrink-0 mt-0.5">1</span>
                        <span>Menyelenggarakan pembelajaran terpadu antara kurikulum nasional dan kurikulum keislaman yang kontekstual.</span>
                    </li>
                    <li class="flex items-start gap-2.5">
                        <span class="w-5 h-5 rounded-full bg-emerald-100 text-emerald-700 font-bold text-xs flex items-center justify-center shrink-0 mt-0.5">2</span>
                        <span>Membimbing pembiasaan ibadah praktis, adab islami, serta hafalan Al-Qur'an minimal 3 juz bagi setiap lulusan.</span>
                    </li>
                    <li class="flex items-start gap-2.5">
                        <span class="w-5 h-5 rounded-full bg-emerald-100 text-emerald-700 font-bold text-xs flex items-center justify-center shrink-0 mt-0.5">3</span>
                        <span>Mengembangkan potensi minat, bakat, nalar kritis, dan kepemimpinan siswa melalui program kokurikuler & ekstrakurikuler.</span>
                    </li>
                    <li class="flex items-start gap-2.5">
                        <span class="w-5 h-5 rounded-full bg-emerald-100 text-emerald-700 font-bold text-xs flex items-center justify-center shrink-0 mt-0.5">4</span>
                        <span>Membangun kemitraan harmonis antara sekolah, orang tua, dan masyarakat dalam pengasuhan generasi terbaik.</span>
                    </li>
                </ul>
            </div>
        </div>
    </div>
</section>

<!-- Fasilitas Sekolah -->
<section class="py-14 max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
    <div class="text-center max-w-2xl mx-auto mb-12">
        <span class="text-xs font-bold uppercase tracking-wider text-emerald-700">Sarana & Prasarana</span>
        <h2 class="text-3xl font-extrabold text-slate-900 tracking-tight mt-1">Fasilitas Pendukung Belajar</h2>
        <p class="text-slate-600 text-sm mt-1">Lingkungan belajar kondusif yang nyaman, aman, dan modern bagi ananda.</p>
    </div>

    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-6">
        <div class="p-6 rounded-xl bg-white border border-slate-200 shadow-xs">
            <h4 class="font-bold text-slate-800 text-base mb-1">Masjid & Aula Serbaguna</h4>
            <p class="text-xs text-slate-500 leading-relaxed">Pusat shalat berjamaah zhuhur & ashar, pembiasaan dhuha bersama, dan kajian parenting.</p>
        </div>
        <div class="p-6 rounded-xl bg-white border border-slate-200 shadow-xs">
            <h4 class="font-bold text-slate-800 text-base mb-1">Laboratorium Komputer & Sains</h4>
            <p class="text-xs text-slate-500 leading-relaxed">Perangkat komputer modern dan peralatan sains ramah anak untuk kegiatan STEAM & literasi digital.</p>
        </div>
        <div class="p-6 rounded-xl bg-white border border-slate-200 shadow-xs">
            <h4 class="font-bold text-slate-800 text-base mb-1">Perpustakaan Literasi Cilik</h4>
            <p class="text-xs text-slate-500 leading-relaxed">Ribuan koleksi buku cerita anak Islami, ensiklopedia sains, dan pojok baca interaktif yang nyaman.</p>
        </div>
        <div class="p-6 rounded-xl bg-white border border-slate-200 shadow-xs">
            <h4 class="font-bold text-slate-800 text-base mb-1">Lapangan Olahraga & Playground</h4>
            <p class="text-xs text-slate-500 leading-relaxed">Sarana futsal, basket mini, panahan, bulutangkis, serta area bermain pasir & motorik anak.</p>
        </div>
        <div class="p-6 rounded-xl bg-white border border-slate-200 shadow-xs">
            <h4 class="font-bold text-slate-800 text-base mb-1">UKS & Konseling Anak</h4>
            <p class="text-xs text-slate-500 leading-relaxed">Didampingi tenaga medis dan psikolog sekolah untuk pemantauan kesehatan serta tumbuh kembang siswa.</p>
        </div>
        <div class="p-6 rounded-xl bg-white border border-slate-200 shadow-xs">
            <h4 class="font-bold text-slate-800 text-base mb-1">Kantin Sehat & Halal Terstandar</h4>
            <p class="text-xs text-slate-500 leading-relaxed">Penyediaan asupan makanan higienis tanpa pewarna buatan berbahaya dan bebas pengawet.</p>
        </div>
    </div>

    <!-- Link to Menu 3 -->
    <div class="mt-12 text-center">
        <a href="{{ route('teachers.index') }}"
           class="inline-flex items-center gap-2 px-6 py-3.5 bg-emerald-600 hover:bg-emerald-700 text-white font-bold text-sm rounded-xl shadow-md transition-all">
            <span>Kunjungi Menu 3: Direktori Guru (10 Data)</span>
            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M14 5l7 7m0 0l-7 7m7-7H3"/>
            </svg>
        </a>
    </div>
</section>
@endsection

