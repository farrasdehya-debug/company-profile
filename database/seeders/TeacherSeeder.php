<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

use App\Models\Teacher;

class TeacherSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $teachers = [
            [
                'nip' => '197508122002121001',
                'name' => 'Maslikha, S.Ag.',
                'position' => 'Kepala Sekolah',
                'subject' => 'Manajemen Pendidikan & Kepemimpinan Islami',
                'education' => 'S1 Sarjana Agama (S.Ag.) - Universitas Islam Negeri',
                'email' => 'maslikha@sdit-nurhanifa.sch.id',
                'phone' => '+62 812-3456-7801',
                'bio' => 'Berkomitmen mewujudkan generasi cerdas, mandiri, dan berakhlak mulia melalui ekosistem pendidikan yang inklusif dan islami.',
                'image' => 'images/teachers/guru-01.jpg',
            ],
            [
                'nip' => '198403152008012002',
                'name' => 'Ustadzah Siti Rahmawati, S.Pd.',
                'position' => 'Wali Kelas 1A (Fase A)',
                'subject' => 'Tematik & Literasi Dasar',
                'education' => 'S1 PGSD - Universitas Pendidikan Indonesia',
                'email' => 'siti.rahmawati@sdit-nurhanifa.sch.id',
                'phone' => '+62 813-2345-6702',
                'bio' => 'Mendidik anak usia dini dengan kehangatan kasih sayang agar senang membaca, berhitung, dan mengenal budi pekerti luhur sejak kelas satu.',
                'image' => 'images/teachers/guru-02.jpg',
            ],
            [
                'nip' => '198711202010121003',
                'name' => 'Ustadz Muhammad Syukri, Lc., M.Ag.',
                'position' => 'Koordinator Keagamaan & Tahfidz',
                'subject' => 'Pendidikan Agama Islam & Tahfidz Al-Qur\'an',
                'education' => 'S2 Studi Islam - UIN Syarif Hidayatullah Jakarta (Alumnus Al-Azhar Kairo)',
                'email' => 'muhammad.syukri@sdit-nurhanifa.sch.id',
                'phone' => '+62 812-8765-4303',
                'bio' => 'Menanamkan kecintaan pada kalam Ilahi dan pembiasaan adab harian santri cilik demi membangun karakter rabbani.',
                'image' => 'images/teachers/guru-03.jpg',
            ],
            [
                'nip' => '199002142014022004',
                'name' => 'Nurul Hidayah, S.Pd.Gr.',
                'position' => 'Wali Kelas 2B (Fase A)',
                'subject' => 'Matematika Terapan & Logika Cilik',
                'education' => 'S1 Pendidikan Matematika - Universitas Negeri Semarang',
                'email' => 'nurul.hidayah@sdit-nurhanifa.sch.id',
                'phone' => '+62 815-9876-5404',
                'bio' => 'Mengubah matematika menjadi permainan logika yang seru, konkret, dan menyenangkan bagi anak-anak usia sekolah dasar.',
                'image' => 'images/teachers/guru-04.jpg',
            ],
            [
                'nip' => '198906252013111005',
                'name' => 'Rahmat Ramadhan, M.Ed.',
                'position' => 'Guru Mata Pelajaran',
                'subject' => 'Bahasa Inggris & Global Communication',
                'education' => 'Master of Education - Monash University, Australia',
                'email' => 'rahmat.ramadhan@sdit-nurhanifa.sch.id',
                'phone' => '+62 818-0987-6505',
                'bio' => 'Membekali murid dengan rasa percaya diri berbicara bahasa Inggris melalui metode storytelling, drama, dan lagu-lagu edukatif.',
                'image' => 'images/teachers/guru-05.jpg',
            ],
            [
                'nip' => '199204102017011006',
                'name' => 'Budi Prasetyo, S.Pd.',
                'position' => 'Guru Mata Pelajaran & Pembina Ekskul',
                'subject' => 'Pendidikan Jasmani, Olahraga & Kesehatan (PJOK)',
                'education' => 'S1 Pendidikan Jasmani & Kesehatan - Universitas Negeri Yogyakarta',
                'email' => 'budi.prasetyo@sdit-nurhanifa.sch.id',
                'phone' => '+62 821-3456-7806',
                'bio' => 'Mens sana in corpore sano: membina kebugaran fisik, kedisiplinan, kerjasama tim, dan sportivitas siswa sejak dini.',
                'image' => 'images/teachers/guru-06.jpg',
            ],
            [
                'nip' => '198807182012032007',
                'name' => 'Dewi Sartika, S.Si., M.Pd.',
                'position' => 'Wali Kelas 4A (Fase B)',
                'subject' => 'IPAS (Ilmu Pengetahuan Alam dan Sosial)',
                'education' => 'S2 Pendidikan IPA - Institut Pertanian Bogor (IPB)',
                'email' => 'dewi.sartika@sdit-nurhanifa.sch.id',
                'phone' => '+62 813-7890-1207',
                'bio' => 'Mengajak siswa mengagumi kebesaran ciptaan Tuhan melalui eksperimen sains sederhana yang interaktif dan ramah lingkungan.',
                'image' => 'images/teachers/guru-07.jpg',
            ],
            [
                'nip' => '199309052018042008',
                'name' => 'Ustadzah Fatimah Azzahra, S.Hum.',
                'position' => 'Guru Mata Pelajaran',
                'subject' => 'Bahasa Arab & Mahfuzhat',
                'education' => 'S1 Sastra & Bahasa Arab - UIN Sunan Kalijaga',
                'email' => 'fatimah.azzahra@sdit-nurhanifa.sch.id',
                'phone' => '+62 878-1234-5608',
                'bio' => 'Mengenalkan kosakata bahasa Arab praktis sehari-hari dan kata-kata mutiara mahfuzhat dengan suasana riang gembira.',
                'image' => 'images/teachers/guru-08.jpg',
            ],
            [
                'nip' => '199105122016021009',
                'name' => 'Hendra Gunawan, S.Sn.',
                'position' => 'Koordinator Ekstrakurikuler Seni',
                'subject' => 'Seni Rupa & Kriya Prakarya',
                'education' => 'S1 Seni Murni & Desain - Institut Seni Indonesia (ISI) Surakarta',
                'email' => 'hendra.gunawan@sdit-nurhanifa.sch.id',
                'phone' => '+62 857-4321-8709',
                'bio' => 'Mengeksplorasi daya imajinasi dan kreativitas visual anak lewat melukis, origami, dan kerajinan tangan daur ulang.',
                'image' => 'images/teachers/guru-09.jpg',
            ],
            [
                'nip' => '198612012011012010',
                'name' => 'Aisyah Putri, S.Psi., M.Psi., Psikolog',
                'position' => 'Wali Kelas 6A & Konselor Sekolah',
                'subject' => 'Bimbingan Konseling & Pengembangan Karakter',
                'education' => 'Magister Psikologi Profesi Pendidikan - Universitas Gadjah Mada',
                'email' => 'aisyah.putri@sdit-nurhanifa.sch.id',
                'phone' => '+62 812-9012-3410',
                'bio' => 'Mendampingi tumbuh kembang emosional dan kesiapan mental siswa menghadapi ujian kelulusan serta transisi ke jenjang SMP.',
                'image' => 'images/teachers/guru-10.jpg',
            ],
        ];

        foreach ($teachers as $teacher) {
            Teacher::updateOrCreate(
                ['nip' => $teacher['nip']],
                $teacher
            );
        }
    }
}
