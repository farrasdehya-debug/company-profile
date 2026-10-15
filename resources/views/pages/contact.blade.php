@extends('layouts.app')

@section('title', 'Kontak & PPDB - SDIT Nurhanifa')

@section('content')
<!-- Header Banner -->
<section class="bg-gradient-to-r from-emerald-800 to-teal-800 text-white py-14 px-4 sm:px-6 lg:px-8">
    <div class="max-w-7xl mx-auto">
        <span class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full text-xs font-semibold bg-emerald-900/60 text-emerald-200 border border-emerald-500/30 mb-3">
            Menu 4 &bull; Layanan Informasi
        </span>
        <h1 class="text-3xl sm:text-4xl font-extrabold tracking-tight">Hubungi Kami & Informasi PPDB</h1>
        <p class="text-emerald-100 text-base max-w-2xl mt-2 leading-relaxed">
            Pintu komunikasi kami senantiasa terbuka untuk ayah bunda, calon wali murid, dan masyarakat luas yang ingin bersilaturahmi.
        </p>
    </div>
</section>

<!-- Content Section -->
<section class="py-14 max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
    <div class="grid grid-cols-1 lg:grid-cols-12 gap-10">
        
        <!-- Info Cards (Left) -->
        <div class="lg:col-span-5 space-y-6">
            <div>
                <span class="text-xs font-bold uppercase tracking-wider text-emerald-700">Sekretariat Resmi</span>
                <h2 class="text-2xl font-extrabold text-slate-900 tracking-tight mt-1">Kantor SDIT Nurhanifa</h2>
                <p class="text-slate-600 text-sm mt-2 leading-relaxed">
                    Silakan berkunjung langsung pada jam operasional kerja atau menghubungi kami melalui nomor layanan resmi berikut.
                </p>
            </div>

            <!-- Card Alamat -->
            <div class="bg-white p-5 rounded-2xl border border-slate-200 shadow-xs flex items-start gap-4">
                <div class="w-10 h-10 rounded-xl bg-emerald-100 text-emerald-700 flex items-center justify-center shrink-0 mt-1">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"/>
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z"/>
                    </svg>
                </div>
                <div class="text-sm">
                    <h4 class="font-bold text-slate-900">Alamat Kampus Utama</h4>
                    <p class="text-slate-600 mt-1">Jl. Pendidikan Islam No. 45, Kebayoran Baru, Kota Jakarta Selatan, DKI Jakarta 12150</p>
                </div>
            </div>

            <!-- Card Telepon & WA -->
            <div class="bg-white p-5 rounded-2xl border border-slate-200 shadow-xs flex items-start gap-4">
                <div class="w-10 h-10 rounded-xl bg-emerald-100 text-emerald-700 flex items-center justify-center shrink-0 mt-1">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 5a2 2 0 012-2h3.28a1 1 0 01.948.684l1.498 4.493a1 1 0 01-.502 1.21l-2.257 1.13a11.042 11.042 0 005.516 5.516l1.13-2.257a1 1 0 011.21-.502l4.493 1.498a1 1 0 01.684.949V19a2 2 0 01-2 2h-1C9.716 21 3 14.284 3 6V5z"/>
                    </svg>
                </div>
                <div class="text-sm">
                    <h4 class="font-bold text-slate-900">Telepon & WhatsApp</h4>
                    <p class="text-slate-600 mt-1">
                        Telp Kantor: (021) 7890-1234<br>
                        Hotline PPDB (WA): +62 812-3456-7801
                    </p>
                </div>
            </div>

            <!-- Card Email -->
            <div class="bg-white p-5 rounded-2xl border border-slate-200 shadow-xs flex items-start gap-4">
                <div class="w-10 h-10 rounded-xl bg-emerald-100 text-emerald-700 flex items-center justify-center shrink-0 mt-1">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"/>
                    </svg>
                </div>
                <div class="text-sm">
                    <h4 class="font-bold text-slate-900">Surat Elektronik</h4>
                    <p class="text-slate-600 mt-1">
                        info@sdit-nurhanifa.sch.id<br>
                        ppdb@sdit-nurhanifa.sch.id
                    </p>
                </div>
            </div>

            <!-- Jam Pelayanan -->
            <div class="bg-emerald-50/70 border border-emerald-200 rounded-2xl p-5">
                <h4 class="font-bold text-emerald-900 text-sm mb-2">Jam Layanan Front Office:</h4>
                <ul class="text-xs text-slate-700 space-y-1.5">
                    <li class="flex justify-between"><span>Senin – Kamis</span> <span class="font-semibold">07.30 – 15.30 WIB</span></li>
                    <li class="flex justify-between"><span>Jumat</span> <span class="font-semibold">07.30 – 11.30 WIB</span></li>
                    <li class="flex justify-between"><span>Sabtu (Layanan PPDB)</span> <span class="font-semibold">08.00 – 12.00 WIB</span></li>
                </ul>
            </div>
        </div>

        <!-- Form Kirim Pesan / PPDB (Right) -->
        <div id="ppdb" class="lg:col-span-7">
            <div class="bg-white rounded-2xl border border-slate-200 shadow-lg p-6 sm:p-8">
                <div class="mb-6">
                    <span class="text-xs font-bold uppercase tracking-wider text-amber-600">Formulir Pesan & Pertanyaan</span>
                    <h3 class="text-2xl font-extrabold text-slate-900 tracking-tight mt-1">Kirim Pesan / Konsultasi PPDB</h3>
                    <p class="text-xs sm:text-sm text-slate-500 mt-1">
                        Isi data berikut untuk menyampaikan pesan, saran, atau pertanyaan seputar pendaftaran santri baru SDIT Nurhanifa.
                    </p>
                </div>

                <form onsubmit="event.preventDefault(); alert('Terima kasih! Pesan dan formulir konsultasi PPDB Anda telah kami terima. Tim Tata Usaha SDIT Nurhanifa akan segera menghubungi Anda.');" class="space-y-4">
                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                        <div>
                            <label class="block text-xs font-semibold text-slate-700 mb-1">Nama Lengkap Orang Tua / Wali *</label>
                            <input type="text" required placeholder="Contoh: Bpk. Hendro Wicaksono"
                                   class="w-full px-3.5 py-2.5 text-sm bg-slate-50 border border-slate-300 rounded-lg focus:outline-hidden focus:ring-2 focus:ring-emerald-500 focus:bg-white transition-all text-slate-800">
                        </div>
                        <div>
                            <label class="block text-xs font-semibold text-slate-700 mb-1">Nomor WhatsApp Aktif *</label>
                            <input type="tel" required placeholder="Contoh: 081234567890"
                                   class="w-full px-3.5 py-2.5 text-sm bg-slate-50 border border-slate-300 rounded-lg focus:outline-hidden focus:ring-2 focus:ring-emerald-500 focus:bg-white transition-all text-slate-800">
                        </div>
                    </div>

                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                        <div>
                            <label class="block text-xs font-semibold text-slate-700 mb-1">Alamat Email *</label>
                            <input type="email" required placeholder="nama@email.com"
                                   class="w-full px-3.5 py-2.5 text-sm bg-slate-50 border border-slate-300 rounded-lg focus:outline-hidden focus:ring-2 focus:ring-emerald-500 focus:bg-white transition-all text-slate-800">
                        </div>
                        <div>
                            <label class="block text-xs font-semibold text-slate-700 mb-1">Kategori Kepentingan *</label>
                            <select class="w-full px-3.5 py-2.5 text-sm bg-slate-50 border border-slate-300 rounded-lg focus:outline-hidden focus:ring-2 focus:ring-emerald-500 focus:bg-white transition-all text-slate-800">
                                <option value="ppdb">Informasi & Biaya PPDB Baru</option>
                                <option value="pindahan">Informasi Siswa Pindahan / Mutasi</option>
                                <option value="kunjungan">Jadwal School Tour / Kunjungan</option>
                                <option value="umum">Pertanyaan Umum / Kerjasama</option>
                            </select>
                        </div>
                    </div>

                    <div>
                        <label class="block text-xs font-semibold text-slate-700 mb-1">Pesan / Pertanyaan Detail *</label>
                        <textarea rows="4" required placeholder="Tuliskan pesan, usia calon anak, atau pertanyaan yang ingin Anda konsultasikan..."
                                  class="w-full px-3.5 py-2.5 text-sm bg-slate-50 border border-slate-300 rounded-lg focus:outline-hidden focus:ring-2 focus:ring-emerald-500 focus:bg-white transition-all text-slate-800"></textarea>
                    </div>

                    <div class="pt-2">
                        <button type="submit"
                                class="w-full py-3 px-6 bg-emerald-600 hover:bg-emerald-700 text-white font-bold text-sm rounded-xl shadow-md transition-all flex items-center justify-center gap-2">
                            <span>Kirim Formulir Konsultasi</span>
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M14 5l7 7m0 0l-7 7m7-7H3"/>
                            </svg>
                        </button>
                    </div>
                </form>
            </div>
        </div>

    </div>
</section>
@endsection

