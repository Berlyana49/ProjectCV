<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class CvBuilderPreviewTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();

        $user = User::factory()->create(['role' => 'user']);
        $this->actingAs($user);
    }

    public function test_ats_friendly_preview_renders_dummy_cv_data(): void
    {
        $response = $this->get('/cv/preview/ats-friendly');

        $response->assertOk()
            ->assertViewIs('cv.templates.ats-friendly')
            ->assertViewHas('cv', function (array $cv): bool {
                return isset(
                    $cv['full_name'],
                    $cv['headline'],
                    $cv['contact'],
                    $cv['summary'],
                    $cv['experiences'],
                    $cv['educations'],
                    $cv['certifications'],
                    $cv['technical_skills'],
                );
            })
            ->assertSee('Dr. Raka Pratama, M.T.')
            ->assertSee('Associate Professor in Artificial Intelligence & CyberSecurity')
            ->assertSee('raka.pratama@univ.ac.id')
            ->assertSee('Ringkasan Profesional')
            ->assertSee('Pengalaman Kerja')
            ->assertSee('Lektor Kepala & Ketua Lab AI Security')
            ->assertSee('Pendidikan')
            ->assertSee('Doktor (S3) Teknik Elektro & Informatika')
            ->assertSee('Sertifikasi & Keahlian Teknis')
            ->assertSee('AWS Solutions Architect Professional (2025)')
            ->assertSee('Python, PyTorch, Federated Learning')
            ->assertDontSee('\n');
    }

    public function test_corporate_preview_renders_dummy_cv_data(): void
    {
        $response = $this->get('/cv/preview/corporate');

        $response->assertOk()
            ->assertViewIs('cv.templates.corporate')
            ->assertSee('Nadia Kusuma, M.T.')
            ->assertSee('Principal Cloud Architect & Enterprise IT Trainer')
            ->assertSee('nadia.kusuma@cloud.id')
            ->assertSee('Profil Eksekutif')
            ->assertSee('Pengalaman Profesional')
            ->assertSee('PT Bank Digital Indonesia')
            ->assertSee('Pendidikan & Sertifikasi Utama')
            ->assertSee('Pelatihan & Speaking Terpilih')
            ->assertSee('Enterprise Cloud Native Workshop (Bank Indonesia, 2025)')
            ->assertDontSee('\n');
    }

    public function test_modern_preview_renders_dummy_cv_data(): void
    {
        $response = $this->get('/cv/preview/modern');

        $response->assertOk()
            ->assertViewIs('cv.templates.modern')
            ->assertSee('AS')
            ->assertSee('Ir. Asep Surahmat, M.Kom')
            ->assertSee('Lead CyberSecurity & IT Trainer')
            ->assertSee('asep.surahmat@secops.co.id')
            ->assertSee('/p/asep-surahmat')
            ->assertSee('Keahlian Utama')
            ->assertSee('Penetration Testing')
            ->assertSee('Sertifikasi')
            ->assertSee('CISSP (ISC2)')
            ->assertSee('Tentang Saya')
            ->assertSee('Pengalaman Kerja')
            ->assertSee('SecOps Indonesia')
            ->assertSee('Proyek & Pelatihan Unggulan')
            ->assertSee('Kementerian Kominfo (2025)')
            ->assertSee('Pendidikan')
            ->assertSee('Universitas Indonesia')
            ->assertDontSee('\n');
    }

    public function test_academic_preview_renders_dummy_cv_data(): void
    {
        $response = $this->get('/cv/preview/academic');

        $response->assertOk()
            ->assertViewIs('cv.templates.academic')
            ->assertSee('Ir. Asep Surahmat, M.Kom.')
            ->assertSee('Lecturer & Researcher · Fakultas Ilmu Komputer')
            ->assertSee('ORCID: 0000-0002-1842-9104')
            ->assertSee('SINTA ID: 6124890')
            ->assertSee('Pendidikan Akademik')
            ->assertSee('Pengalaman Mengajar')
            ->assertSee('Publikasi Ilmiah Terpilih')
            ->assertSee('Leveraging AI in Disaster Management: A Decision Support Framework')
            ->assertSee('Penelitian & Hibah')
            ->assertSee('HKI & Pengabdian Masyarakat')
            ->assertSee('EC0020261420')
            ->assertDontSee('\n');
    }

    public function test_executive_preview_renders_dummy_cv_data(): void
    {
        $response = $this->get('/cv/preview/executive');

        $response->assertOk()
            ->assertViewIs('cv.templates.executive')
            ->assertSee('AS')
            ->assertSee('Ir. Asep Surahmat, M.Kom.')
            ->assertSee('IT Governance & Strategy Executive')
            ->assertSee('Kontak Eksekutif')
            ->assertSee('Keahlian Strategis')
            ->assertSee('Kredensial')
            ->assertSee('Ringkasan Eksekutif')
            ->assertSee('Pengalaman Kepemimpinan')
            ->assertSee('Mandiri Konsultan TI')
            ->assertSee('Pendidikan')
            ->assertDontSee('\n');
    }

    public function test_minimalist_preview_renders_dummy_cv_data(): void
    {
        $response = $this->get('/cv/preview/minimalist');

        $response->assertOk()
            ->assertViewIs('cv.templates.minimalist')
            ->assertSee('Ir. Asep Surahmat, M.Kom.')
            ->assertSee('Consultant · Lecturer · Professional IT Trainer')
            ->assertSee('portocv.id/cv/asep-surahmat')
            ->assertSee('Tentang')
            ->assertSee('Pengalaman Utama')
            ->assertSee('Principal IT Governance Consultant')
            ->assertSee('Pelatihan & Publikasi Terpilih')
            ->assertSee('Pendidikan & Sertifikasi')
            ->assertSee('COBIT 2019 Foundation')
            ->assertDontSee('\n');
    }

    public function test_unknown_template_returns_not_found(): void
    {
        $this->get('/cv/preview/tidak-tersedia')->assertNotFound();
    }
}
