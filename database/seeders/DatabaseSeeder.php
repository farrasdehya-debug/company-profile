<?php

namespace Database\Seeders;

use App\Models\CompanyProfile;
use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        User::firstOrCreate(
            ['email' => 'admin@sditnurhanifa.sch.id'],
            [
                'name' => 'Administrator',
                'password' => Hash::make('password'),
            ]
        );

        CompanyProfile::firstOrCreate(
            ['name' => 'SDIT Nurhanifa'],
            [
                'tagline' => 'Membentuk Generasi Qurani, Cerdas, dan Berakhlak Mulia',
                'description' => 'SDIT Nurhanifa adalah Sekolah Dasar Islam Terpadu yang memadukan kurikulum nasional dengan nilai-nilai keislaman dan program tahfidz Al-Qur\'an.',
                'vision' => 'Menjadi sekolah dasar Islam terpadu unggulan yang melahirkan generasi beriman, berilmu, dan berakhlak karimah.',
                'mission' => "1. Menyelenggarakan pendidikan berbasis Al-Qur'an dan Sunnah.\n2. Mengembangkan potensi akademik dan non-akademik siswa secara optimal.\n3. Membiasakan adab islami dalam kehidupan sehari-hari.",
                'address' => 'Jl. Pendidikan No. 10, Indonesia',
                'phone' => '021-1234567',
                'email' => 'info@sditnurhanifa.sch.id',
            ]
        );

        $this->call(TeacherSeeder::class);
    }
}
