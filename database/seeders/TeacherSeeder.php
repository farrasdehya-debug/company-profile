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
                'subject' => 'Bahasa Arab',
                'education' => 'S1 Sarjana Agama (S.Ag.) - UIN Syarif Hidayatullah Jakarta',
                'email' => 'maslikha@sdit-nurhanifa.sch.id',
                'phone' => '+62 812-3456-7801',
                'bio' => 'Berkomitmen mewujudkan generasi cerdas, mandiri, dan berakhlak mulia melalui ekosistem pendidikan yang inklusif dan islami.',
                'image' => 'images/teachers/guru-01.jpg',
            ],
            [
                'nip' => '198403152008012002',
                'name' => 'Moch Dwika Praja, S.Pd.,Gr.',
                'position' => 'Wakasek Bid. Kesiswaan',
                'subject' => 'Tematik & Literasi Dasar',
                'education' => 'S1 Pendidikan Kewarganegaraan - Universitas Pamulang',
                'email' => 'dwika.praja@sdit-nurhanifa.sch.id',
                'phone' => '+62 813-2345-6702',
                'bio' => 'Bapak Moch Dwika Praja, S.Pd.,Gr. berkomitmen membina kedisiplinan, budi pekerti, dan pengembangan karakter siswa secara menyeluruh di lingkungan SDIT Nurhanifa.',
                'image' => 'images/teachers/guru-02.jpg',
            ],
            [
                'nip' => '199002142014022004',
                'name' => 'Siti Hanifah, S.Pd.,Gr.',
                'position' => 'Wakasek Bid. Kurikulum',
                'subject' => 'Matematika Terapan & Logika Cilik',
                'education' => 'S1 PGSD - Universitas Terbuka',
                'email' => 'siti.hanifah@sdit-nurhanifa.sch.id',
                'phone' => '+62 815-9876-5404',
                'bio' => 'Bu Siti Hanifah, S.Pd.,Gr. berdedikasi dalam merancang kurikulum terpadu yang memadukan standar akademik tinggi dengan nilai-nilai keislaman untuk seluruh sivitas SDIT Nurhanifa.',
                'image' => 'images/teachers/guru-04.jpg',
            ],
            [
                'nip' => '199204102017011006',
                'name' => 'Farras Dehya Al Qalbi, S.Kom.',
                'position' => 'Guru Mata Pelajaran & Koordinator Pramuka',
                'subject' => 'Teknologi Informasi & Kepramukaan',
                'education' => 'S1 Ilmu Komputer - Universitas Pamulang',
                'email' => 'farras.dehya@sdit-nurhanifa.sch.id',
                'phone' => '+62 821-3456-7806',
                'bio' => 'Farras Dehya Al Qalbi, S.Kom. membimbing siswa dalam literasi digital dan kepramukaan, membangun jiwa mandiri, kreatif, dan berjiwa pemimpin sejak dini.',
                'image' => 'images/teachers/guru-06.jpg',
            ],
        ];

        Teacher::truncate();

        foreach ($teachers as $teacher) {
            Teacher::create($teacher);
        }
    }
}
