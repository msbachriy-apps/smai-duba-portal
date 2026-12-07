<?php

namespace Tests\Feature;

use App\Models\AlumniTracer;
use App\Models\Article;
use App\Models\ArticleCategory;
use App\Models\Faq;
use App\Models\Feedback;
use App\Models\Survey;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class PublicModulesAndSitemapTest extends TestCase
{
    use RefreshDatabase;

    public function test_articles_index_and_show_support_multilingual_seo_and_increment_views(): void
    {
        $category = ArticleCategory::create([
            'name' => ['id' => 'Riset Ilmiah', 'en' => 'Scientific Research', 'ar' => 'البحث العلمي'],
            'slug' => 'riset-ilmiah',
        ]);

        $article = Article::create([
            'article_category_id' => $category->id,
            'title' => [
                'id' => 'Sidang Makalah Akhir Tahun Santri',
                'en' => 'Final Year Student Paper Defense',
                'ar' => 'مناقشة الأبحاث السنوية للطلاب',
            ],
            'slug' => 'sidang-makalah-akhir-tahun-santri',
            'excerpt' => [
                'id' => 'Ringkasan sidang makalah santri kelas akhir.',
                'en' => 'Summary of final year paper defense.',
                'ar' => 'ملخص مناقشة أبحاث طلاب السنة النهائية.',
            ],
            'content' => [
                'id' => '<p>Isi berita lengkap sidang makalah.</p><script>alert(1)</script>',
                'en' => '<p>Full news content of paper defense.</p>',
                'ar' => '<p>تفاصيل الخبر الكاملة لمناقشة الأبحاث.</p>',
            ],
            'author_name' => 'Tim Humas',
            'is_featured' => true,
            'is_published' => true,
            'published_at' => now()->subDay(),
            'views' => 10,
        ]);

        foreach (['id', 'en', 'ar'] as $locale) {
            $indexResponse = $this->get("/{$locale}/artikel");
            $indexResponse->assertOk();
            if ($locale === 'ar') {
                $indexResponse->assertSee('dir="rtl"', false);
            }
        }

        // Category & search filter
        $this->get('/id/artikel?kategori=riset-ilmiah&q=Sidang')
            ->assertOk()
            ->assertSee('Sidang Makalah Akhir Tahun Santri');

        // Show page: increments views, outputs NewsArticle JSON-LD & Open Graph, strips <script>
        $showResponse = $this->get('/id/artikel/sidang-makalah-akhir-tahun-santri');
        $showResponse->assertOk()
            ->assertSee('"@type":"NewsArticle"', false)
            ->assertSee('property="og:type" content="article"', false)
            ->assertSee('https://wa.me/?text=', false)
            ->assertDontSee('<script>alert(1)</script>', false);

        $this->assertSame(11, $article->fresh()->views);
    }

    public function test_alumni_directory_and_tracer_study_submission_security_and_throttling(): void
    {
        Storage::fake('public');

        AlumniTracer::create([
            'full_name' => 'Ahmad Approved',
            'graduation_year' => 2021,
            'current_status' => 'kuliah',
            'institution_name' => 'Universitas Al-Azhar',
            'major_or_role' => 'Ushuluddin',
            'testimonial' => ['id' => 'Alhamdulillah berkah.', 'en' => 'Blessed.', 'ar' => 'الحمد لله.'],
            'is_approved' => true,
        ]);

        AlumniTracer::create([
            'full_name' => 'Hidden Pending Alumni',
            'graduation_year' => 2022,
            'current_status' => 'kerja',
            'is_approved' => false,
        ]);

        $this->get('/id/jejak-alumni')
            ->assertOk()
            ->assertSee('Ahmad Approved')
            ->assertDontSee('Hidden Pending Alumni');

        $photo = UploadedFile::fake()->image('original-unsafe-name.jpg', 400, 400);

        $postResponse = $this->post('/id/jejak-alumni', [
            'full_name' => '<b>Budi Santoso</b><script>evil()</script>',
            'graduation_year' => 2023,
            'phone' => '0812-3456-7890',
            'email' => 'budi@example.com',
            'current_status' => 'wirausaha',
            'institution_name' => '<i>Batik Madura</i>',
            'major_or_role' => 'Founder',
            'testimonial' => '<script>xss()</script>Sangat bangga menjadi alumni.',
            'photo' => $photo,
        ]);

        $postResponse->assertRedirect('/id/jejak-alumni#tracer-study');
        $postResponse->assertSessionHas('alumni_success');

        $saved = AlumniTracer::where('email', 'budi@example.com')->firstOrFail();
        $this->assertSame('Budi Santoso', $saved->full_name);
        $this->assertFalse($saved->is_approved);
        $this->assertNotNull($saved->photo);
        $this->assertStringStartsWith('alumni/', $saved->photo);
        $this->assertStringNotContainsString('original-unsafe-name', $saved->photo);
        Storage::disk('public')->assertExists($saved->photo);
    }

    public function test_contact_page_faq_schema_feedback_survey_and_rate_limiting(): void
    {
        Faq::create([
            'category' => 'pendaftaran',
            'question' => [
                'id' => 'Apakah santri wajib mukim?',
                'en' => 'Is boarding mandatory?',
                'ar' => 'هل السكن إلزامي؟',
            ],
            'answer' => [
                'id' => 'Ya, wajib mukim di pesantren.',
                'en' => 'Yes, boarding is mandatory.',
                'ar' => 'نعم، السكن الداخلي إلزامي.',
            ],
            'order' => 1,
            'is_active' => true,
        ]);

        $this->get('/ar/kontak')
            ->assertOk()
            ->assertSee('dir="rtl"', false)
            ->assertSee('"@type":"FAQPage"', false)
            ->assertSee('smaitsbatiyahduba@gmail.com');

        // Anonymous feedback submission with XSS tags
        $this->post('/id/kontak/aspirasi', [
            'is_anonymous' => '1',
            'sender_name' => 'Should Be Hidden',
            'sender_role' => 'wali_murid',
            'category' => 'fasilitas',
            'message' => '<b>Mohon penambahan buku perpustakaan sains.</b>',
        ])->assertRedirect('/id/kontak#layanan-publik')
            ->assertSessionHas('feedback_success');

        $feedback = Feedback::firstOrFail();
        $this->assertSame('Anonim', $feedback->sender_name);
        $this->assertSame('Mohon penambahan buku perpustakaan sains.', $feedback->message);

        // Survey submission + throttle:5,1 verification (1 feedback above + 4 surveys = 5 requests in this 1-min window)
        for ($i = 1; $i <= 4; $i++) {
            $this->post('/id/kontak/survei', [
                'respondent_role' => 'siswa',
                'rating_teaching' => 5,
                'rating_facility' => 4,
                'rating_service' => 5,
                'suggestion' => '<p>Pelayanan sangat ramah.</p>',
            ])->assertRedirect('/id/kontak#layanan-publik');
        }

        $this->assertSame(4, Survey::count());
        $this->assertSame('Pelayanan sangat ramah.', Survey::first()->suggestion);

        // 6th POST request within 1 minute must be throttled (429)
        $this->post('/id/kontak/survei', [
            'respondent_role' => 'siswa',
            'rating_teaching' => 5,
            'rating_facility' => 5,
            'rating_service' => 5,
        ])->assertStatus(429);
    }

    public function test_sitemap_xml_contains_all_pages_and_published_articles_in_three_locales(): void
    {
        $category = ArticleCategory::create([
            'name' => ['id' => 'Pengumuman', 'en' => 'Announcements', 'ar' => 'إعلانات'],
            'slug' => 'pengumuman',
        ]);

        Article::create([
            'article_category_id' => $category->id,
            'title' => ['id' => 'PPDB Dibuka', 'en' => 'Admissions Open', 'ar' => 'فتح القبول'],
            'slug' => 'ppdb-dibuka-2026',
            'excerpt' => ['id' => 'Info PPDB', 'en' => 'PPDB info', 'ar' => 'معلومات القبول'],
            'content' => ['id' => '<p>Konten</p>', 'en' => '<p>Content</p>', 'ar' => '<p>محتوى</p>'],
            'is_published' => true,
            'published_at' => now()->subHour(),
        ]);

        Article::create([
            'article_category_id' => $category->id,
            'title' => ['id' => 'Draft Artikel', 'en' => 'Draft', 'ar' => 'مسودة'],
            'slug' => 'draft-unpublished-article',
            'excerpt' => ['id' => 'Draft', 'en' => 'Draft', 'ar' => 'مسودة'],
            'content' => ['id' => 'Draft', 'en' => 'Draft', 'ar' => 'مسودة'],
            'is_published' => false,
        ]);

        $response = $this->get('/sitemap.xml');
        $response->assertOk();

        $xml = $response->getContent();
        foreach (['id', 'en', 'ar'] as $locale) {
            $this->assertStringContainsString("/{$locale}</loc>", $xml);
            $this->assertStringContainsString("/{$locale}/profil</loc>", $xml);
            $this->assertStringContainsString("/{$locale}/program</loc>", $xml);
            $this->assertStringContainsString("/{$locale}/prestasi</loc>", $xml);
            $this->assertStringContainsString("/{$locale}/artikel</loc>", $xml);
            $this->assertStringContainsString("/{$locale}/jejak-alumni</loc>", $xml);
            $this->assertStringContainsString("/{$locale}/kontak</loc>", $xml);
            $this->assertStringContainsString("/{$locale}/artikel/ppdb-dibuka-2026</loc>", $xml);
        }

        $this->assertStringNotContainsString('draft-unpublished-article', $xml);
    }
}
