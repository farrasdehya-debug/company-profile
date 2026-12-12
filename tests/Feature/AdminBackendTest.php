<?php

namespace Tests\Feature;

use App\Models\Article;
use App\Models\CompanyProfile;
use App\Models\Gallery;
use App\Models\Service;
use App\Models\Teacher;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class AdminBackendTest extends TestCase
{
    use RefreshDatabase;

    private User $admin;

    protected function setUp(): void
    {
        parent::setUp();

        $this->admin = User::create([
            'name' => 'Administrator',
            'email' => 'admin@sditnurhanifa.sch.id',
            'password' => Hash::make('password'),
        ]);
    }

    public function test_guest_cannot_access_admin_dashboard(): void
    {
        $response = $this->get(route('admin.dashboard'));

        $response->assertRedirect(route('login'));
    }

    public function test_admin_can_login_and_logout_manually(): void
    {
        $response = $this->post(route('login.post'), [
            'email' => 'admin@sditnurhanifa.sch.id',
            'password' => 'password',
        ]);

        $response->assertRedirect(route('admin.dashboard'));
        $this->assertEquals($this->admin->id, session('admin_id'));

        $dashboard = $this->get(route('admin.dashboard'));
        $dashboard->assertStatus(200);

        $logout = $this->post(route('logout'));
        $logout->assertRedirect(route('login'));
        $this->assertNull(session('admin_id'));
    }

    public function test_admin_login_fails_with_wrong_password(): void
    {
        $response = $this->post(route('login.post'), [
            'email' => 'admin@sditnurhanifa.sch.id',
            'password' => 'wrong-password',
        ]);

        $response->assertSessionHasErrors('email');
        $this->assertNull(session('admin_id'));
    }

    public function test_admin_can_crud_article_with_image_and_export_pdf(): void
    {
        Storage::fake('public');

        $this->withSession(['admin_id' => $this->admin->id, 'admin_name' => $this->admin->name]);

        $file = UploadedFile::fake()->image('berita.jpg');

        $store = $this->post(route('admin.articles.store'), [
            'title' => 'Penerimaan Siswa Baru',
            'content' => 'Pendaftaran telah dibuka.',
            'published_at' => '2026-12-12',
            'image' => $file,
        ]);

        $store->assertRedirect(route('admin.articles.index'));
        $article = Article::first();
        $this->assertNotNull($article);
        Storage::disk('public')->assertExists($article->image);

        $update = $this->put(route('admin.articles.update', $article), [
            'title' => 'Penerimaan Siswa Baru Updated',
            'content' => 'Konten diperbarui.',
        ]);
        $update->assertRedirect(route('admin.articles.index'));
        $this->assertEquals('Penerimaan Siswa Baru Updated', $article->fresh()->title);

        $pdf = $this->get(route('admin.articles.pdf'));
        $pdf->assertStatus(200);
        $this->assertStringContainsString('application/pdf', $pdf->headers->get('content-type'));

        $destroy = $this->delete(route('admin.articles.destroy', $article));
        $destroy->assertRedirect(route('admin.articles.index'));
        $this->assertDatabaseCount('articles', 0);
    }

    public function test_admin_can_update_company_profile(): void
    {
        $this->withSession(['admin_id' => $this->admin->id, 'admin_name' => $this->admin->name]);

        $response = $this->put(route('admin.profile.update'), [
            'name' => 'SDIT Nurhanifa',
            'tagline' => 'Generasi Qurani',
            'description' => 'Sekolah Dasar Islam Terpadu.',
            'email' => 'info@sditnurhanifa.sch.id',
        ]);

        $response->assertRedirect(route('admin.profile.index'));
        $this->assertDatabaseHas('company_profiles', ['name' => 'SDIT Nurhanifa']);
    }

    public function test_admin_can_crud_service_gallery_and_teacher_pdf(): void
    {
        Storage::fake('public');
        $this->withSession(['admin_id' => $this->admin->id, 'admin_name' => $this->admin->name]);

        // Service
        $this->post(route('admin.services.store'), [
            'name' => 'Program Tahfidz',
            'description' => 'Menghafal Al-Quran.',
        ])->assertRedirect(route('admin.services.index'));
        $this->assertDatabaseCount('services', 1);

        // Gallery
        $this->post(route('admin.galleries.store'), [
            'title' => 'Kegiatan Upacara',
            'image' => UploadedFile::fake()->image('upacara.jpg'),
        ])->assertRedirect(route('admin.galleries.index'));
        $this->assertDatabaseCount('galleries', 1);

        // Teacher + PDF
        $this->post(route('admin.teachers.store'), [
            'nip' => '198501012010011001',
            'name' => 'Ustadz Ahmad',
            'position' => 'Guru Tahfidz',
            'subject' => 'Tahfidz Al-Quran',
            'education' => 'S1 Pendidikan Islam',
            'email' => 'ahmad@sditnurhanifa.sch.id',
            'phone' => '081234567890',
            'bio' => 'Pengajar berpengalaman.',
        ])->assertRedirect(route('admin.teachers.index'));
        $this->assertDatabaseCount('teachers', 1);

        $pdf = $this->get(route('admin.teachers.pdf'));
        $pdf->assertStatus(200);
        $this->assertStringContainsString('application/pdf', $pdf->headers->get('content-type'));
    }
}
