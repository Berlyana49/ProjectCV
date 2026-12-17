<?php

namespace Tests\Feature;

use PHPUnit\Framework\Attributes\DataProvider;
use Tests\TestCase;

class CvBuilderPreviewTest extends TestCase
{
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

    #[DataProvider('additionalTemplateProvider')]
    public function test_additional_template_slugs_render_successfully(string $slug, string $expectedName): void
    {
        $response = $this->get("/cv/preview/{$slug}");

        $response->assertOk()
            ->assertSee($expectedName)
            ->assertDontSee('\n');
    }

    /**
     * @return array<string, array{0: string, 1: string}>
     */
    public static function additionalTemplateProvider(): array
    {
        return [
            'academic' => ['academic', 'Prof. Dr. Hendra Wijaya, M.Sc.'],
            'executive' => ['executive', 'Budi Santoso, M.B.A.'],
            'minimalist' => ['minimalist', 'Siti Rahmawati, S.Kom'],
        ];
    }

    public function test_unknown_template_returns_not_found(): void
    {
        $this->get('/cv/preview/tidak-tersedia')->assertNotFound();
    }
}
