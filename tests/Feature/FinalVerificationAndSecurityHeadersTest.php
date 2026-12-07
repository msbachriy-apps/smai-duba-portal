<?php

namespace Tests\Feature;

use App\Models\Achievement;
use App\Models\AlumniTracer;
use App\Models\Article;
use App\Models\Facility;
use App\Models\Faq;
use App\Models\Program;
use App\Models\SchoolProfile;
use App\Models\Staff;
use App\Models\User;
use Database\Seeders\DatabaseSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class FinalVerificationAndSecurityHeadersTest extends TestCase
{
    use RefreshDatabase;

    public function test_all_multilingual_public_pages_and_sitemap_render_with_security_headers(): void
    {
        $this->seed(DatabaseSeeder::class);

        $paths = [
            '/sitemap.xml',
        ];

        $firstArticleSlug = Article::published()->value('slug');

        foreach (['id', 'en', 'ar'] as $locale) {
            $paths[] = "/{$locale}";
            $paths[] = "/{$locale}/profil";
            $paths[] = "/{$locale}/program";
            $paths[] = "/{$locale}/prestasi";
            $paths[] = "/{$locale}/artikel";
            if ($firstArticleSlug) {
                $paths[] = "/{$locale}/artikel/{$firstArticleSlug}";
            }
            $paths[] = "/{$locale}/jejak-alumni";
            $paths[] = "/{$locale}/kontak";
        }

        foreach ($paths as $path) {
            $response = $this->get($path);

            $response->assertOk()
                ->assertHeader('X-Frame-Options', 'SAMEORIGIN')
                ->assertHeader('X-Content-Type-Options', 'nosniff')
                ->assertHeader('Referrer-Policy', 'strict-origin-when-cross-origin')
                ->assertHeader('Permissions-Policy', 'camera=(), microphone=(), geolocation=()');
        }
    }

    public function test_custom_admin_panel_auth_rbac_routes_and_alumni_moderation(): void
    {
        $this->seed(DatabaseSeeder::class);

        $this->get('/admin')->assertRedirect('/admin/login');
        $this->get('/admin/login')->assertOk();

        $admin = User::where('role', User::ROLE_SUPER_ADMIN)->first()
            ?? User::factory()->create(['role' => User::ROLE_SUPER_ADMIN, 'is_active' => true]);

        $this->actingAs($admin);

        $this->get('/admin')
            ->assertOk()
            ->assertSee('Artikel Terbit')
            ->assertSee('Prestasi Siswa')
            ->assertSee('Alumni Terverifikasi')
            ->assertSee('Kepuasan Layanan');

        $adminUris = [
            '/admin/settings',
            '/admin/school-profiles',
            '/admin/staff',
            '/admin/facilities',
            '/admin/programs',
            '/admin/achievements',
            '/admin/articles',
            '/admin/article-categories',
            '/admin/alumni-tracers',
            '/admin/faqs',
            '/admin/feedback',
            '/admin/surveys',
            '/admin/users',
        ];

        foreach ($adminUris as $uri) {
            $this->get($uri)->assertOk();
        }

        // One-click alumni approval & bulk approval
        $pendingAlumni = AlumniTracer::create([
            'full_name' => 'Santri Baru Lulus Moderasi',
            'graduation_year' => 2025,
            'current_status' => 'kuliah',
            'institution_name' => 'Universitas Gadjah Mada',
            'is_approved' => false,
        ]);

        $this->patch("/admin/alumni-tracers/{$pendingAlumni->id}/toggle-approve")->assertRedirect();
        $this->assertTrue($pendingAlumni->fresh()->is_approved);

        $pendingTwo = AlumniTracer::create([
            'full_name' => 'Santri Kedua Moderasi',
            'graduation_year' => 2025,
            'current_status' => 'bekerja',
            'institution_name' => 'BUMN',
            'is_approved' => false,
        ]);

        $this->post('/admin/alumni-tracers/bulk-approve', ['ids' => [$pendingTwo->id]])->assertRedirect();
        $this->assertTrue($pendingTwo->fresh()->is_approved);

        // RBAC checks
        $humas = User::create([
            'name' => 'Tim Humas',
            'email' => 'humas@smai.sch.id',
            'password' => Hash::make('password123'),
            'role' => User::ROLE_HUMAS,
            'is_active' => true,
        ]);

        $this->actingAs($humas);
        $this->get('/admin/articles')->assertOk();
        $this->get('/admin/users')->assertForbidden();
        $this->get('/admin/settings')->assertForbidden();

        $layanan = User::create([
            'name' => 'Admin Layanan',
            'email' => 'layanan@smai.sch.id',
            'password' => Hash::make('password123'),
            'role' => User::ROLE_LAYANAN,
            'is_active' => true,
        ]);

        $this->actingAs($layanan);
        $this->get('/admin/alumni-tracers')->assertOk();
        $this->get('/admin/articles')->assertForbidden();
        $this->get('/admin/users')->assertForbidden();
    }

    public function test_admin_settings_image_upload_stores_and_replaces_files(): void
    {
        $this->seed(DatabaseSeeder::class);
        Storage::fake('public');

        $admin = User::where('role', User::ROLE_SUPER_ADMIN)->firstOrFail();
        $this->actingAs($admin);

        $logo = UploadedFile::fake()->image('logo-baru.png', 200, 200);
        $hero = UploadedFile::fake()->image('hero-baru.jpg', 1200, 600);

        $response = $this->put('/admin/settings', [
            'school_name' => 'SMA AL-ITSBATIYAH',
            'school_subtitle' => 'Darul Ulum Banyuanyar',
            'npsn' => '69774631',
            'akreditasi' => 'AKREDITASI BAIK',
            'address' => 'Potoan Daya, Palengaan, Pamekasan',
            'email' => 'info@smai-banyuanyar.sch.id',
            'phone' => '0878-6192-0666',
            'whatsapp' => '0878-6192-0666',
            'whatsapp_url' => 'https://wa.me/6287861920666',
            'hours' => 'Sabtu - Kamis, 07.00 - 14.00 WIB',
            'logo' => $logo,
            'image' => $hero,
        ]);

        $response->assertRedirect('/admin/settings');

        $identitas = SchoolProfile::where('key', 'identitas')->firstOrFail();
        $this->assertNotEmpty($identitas->meta['logo_path']);
        $this->assertNotEmpty($identitas->image);
        Storage::disk('public')->assertExists($identitas->meta['logo_path']);
        Storage::disk('public')->assertExists($identitas->image);
    }

    public function test_model_saved_and_deleted_events_automatically_invalidate_public_caches(): void
    {
        $this->seed(DatabaseSeeder::class);

        // Warm caches via public requests
        $this->get('/id')->assertOk();
        $this->get('/id/profil')->assertOk();
        $this->get('/id/program')->assertOk();
        $this->get('/id/prestasi')->assertOk();
        $this->get('/id/artikel')->assertOk();
        $this->get('/id/jejak-alumni')->assertOk();
        $this->get('/id/kontak')->assertOk();
        $this->get('/sitemap.xml')->assertOk();

        $this->assertTrue(Cache::has('public.profile.sections'));
        $this->assertTrue(Cache::has('public.profile.staffs'));
        $this->assertTrue(Cache::has('public.profile.facilities'));
        $this->assertTrue(Cache::has('public.programs.featured'));
        $this->assertTrue(Cache::has('public.achievements.all'));
        $this->assertTrue(Cache::has('public.home.articles'));
        $this->assertTrue(Cache::has('public.alumni.stats'));
        $this->assertTrue(Cache::has('public.contact.faqs'));

        // Updating each model must invalidate its corresponding public cache keys immediately
        SchoolProfile::where('key', 'visi')->firstOrFail()->update([
            'title' => ['id' => 'Visi Terbarukan 2027', 'en' => 'Updated Vision', 'ar' => 'رؤية محدثة'],
        ]);
        $this->assertFalse(Cache::has('public.profile.sections'));
        $this->get('/id/profil')->assertOk()->assertSee('Visi Terbarukan 2027');

        $staff = Staff::firstOrFail();
        $staff->update(['name' => 'KH. Ahmad Fauzi Terbarukan']);
        $this->assertFalse(Cache::has('public.profile.staffs'));
        $this->get('/id/profil')->assertOk()->assertSee('KH. Ahmad Fauzi Terbarukan');

        $facility = Facility::firstOrFail();
        $facility->update(['quantity' => 12]);
        $this->assertFalse(Cache::has('public.profile.facilities'));

        $program = Program::firstOrFail();
        $program->update(['order' => 99]);
        $this->assertFalse(Cache::has('public.programs.featured'));

        $achievement = Achievement::firstOrFail();
        $achievement->update(['rank' => 'Juara Umum']);
        $this->assertFalse(Cache::has('public.achievements.all'));

        $article = Article::firstOrFail();
        $article->delete();
        $this->assertFalse(Cache::has('public.home.articles'));
        $this->assertFalse(Cache::has('public.sitemap.articles'));

        $alumni = AlumniTracer::approved()->firstOrFail();
        $alumni->update(['institution_name' => 'Universitas Oxford']);
        $this->assertFalse(Cache::has('public.alumni.stats'));
        $this->assertFalse(Cache::has('public.home.alumni'));

        $faq = Faq::firstOrFail();
        $faq->delete();
        $this->assertFalse(Cache::has('public.contact.faqs'));
        $this->assertFalse(Cache::has('public.home.faqs'));
    }
}
