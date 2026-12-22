<?php

namespace Tests\Feature;

use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class PublicVisitorPortalTest extends TestCase
{
    use RefreshDatabase;

    public function test_public_visitor_portal_renders_without_login_or_workspace_sidebars(): void
    {
        $this->get('/public-visitor')
            ->assertOk()
            ->assertViewIs('cv.public-portal')
            ->assertSee('Akses CV Publik')
            ->assertSee('Direktori CV')
            ->assertSee('Tentang PortoCV')
            ->assertSee('Daftar Akun')
            ->assertSee('PUBLIC VISITOR ACCESS')
            ->assertSee('Akses CV Profesional Melalui Tautan Publik')
            ->assertSee('Tautan atau Kode CV Publik')
            ->assertSee('Buka CV Publik')
            ->assertSee('Contoh Tautan CV Publik')
            ->assertSee('CV Akademik 2026 — Ir. Asep Surahmat, M.Kom.')
            ->assertSee('CV IT Trainer — Ir. Asep Surahmat, M.Kom.')
            ->assertSee('Buat Portofolio Sendiri')
            ->assertSee('Daftar Registered User')
            ->assertSee('Catatan Privasi:')
            ->assertSee(route('login'))
            ->assertSee(route('register'))
            ->assertSee(route('cv.public', ['slug' => 'asep-surahmat-akademik']))
            ->assertSee(route('cv.public', ['slug' => 'asep-surahmat-trainer']))
            ->assertDontSee('PortoCV Admin')
            ->assertDontSee(route('dashboard.user'))
            ->assertDontSee(route('cv.my-cvs'))
            ->assertDontSee(route('cv.builder'));
    }

    public function test_akses_publik_redirects_to_public_visitor_portal(): void
    {
        $this->get('/akses-publik')
            ->assertRedirect(route('public-visitor'));
    }

    public function test_open_by_query_extracts_clean_slug_from_supported_inputs(): void
    {
        $cases = [
            'asep-trainer' => 'asep-trainer',
            'cv/asep-trainer' => 'asep-trainer',
            '/cv/asep-surahmat-akademik' => 'asep-surahmat-akademik',
            'https://portocv.id/cv/asep-surahmat-akademik' => 'asep-surahmat-akademik',
            'portocv.id/p/asep-surahmat-trainer?ref=1#top' => 'asep-surahmat-trainer',
            'http://127.0.0.1:8000/cv/public/asep-surahmat-trainer/pdf' => 'asep-surahmat-trainer',
            'cv%2Fasep-surahmat-trainer' => 'asep-surahmat-trainer',
            'https://portocv.id/cv/cv%2Fasep-surahmat-akademik?share=1' => 'asep-surahmat-akademik',
        ];

        foreach ($cases as $input => $expectedSlug) {
            $this->get(route('public-visitor.open', ['q' => $input]))
                ->assertRedirect(route('cv.public', ['slug' => $expectedSlug]));
        }
    }

    public function test_open_by_query_rejects_empty_and_invalid_inputs(): void
    {
        $invalidInputs = [
            '',
            '   ',
            'https://portocv.id',
            'portocv.id',
            'cv/',
            '/p/',
            'public-visitor',
        ];

        foreach ($invalidInputs as $input) {
            $this->get(route('public-visitor.open', ['q' => $input]))
                ->assertRedirect(route('public-visitor'))
                ->assertSessionHasErrors('q');
        }
    }

    public function test_public_cv_routes_render_presets_fallback_and_canonicalize_encoded_slashes(): void
    {
        $this->get('/cv/asep-surahmat-akademik')
            ->assertOk()
            ->assertSee('Academic A4')
            ->assertSee('Snapshot Resmi v1.2')
            ->assertSee('Leveraging AI in Disaster Management')
            ->assertDontSee('PortoCV Admin')
            ->assertDontSee(route('dashboard.user'))
            ->assertDontSee(route('cv.my-cvs'))
            ->assertDontSee(route('cv.builder'));

        $this->get('/cv/asep-surahmat-trainer')
            ->assertOk()
            ->assertSee('portocv.id/p/asep-surahmat-trainer')
            ->assertSee('Snapshot Resmi v2.0')
            ->assertSee('Corporate A4')
            ->assertSee('IT Governance Framework — Samora Group')
            ->assertDontSee('PortoCV Admin')
            ->assertDontSee(route('dashboard.user'))
            ->assertDontSee(route('cv.my-cvs'))
            ->assertDontSee(route('cv.builder'));

        $this->get('/cv/cv-baru-published')
            ->assertOk()
            ->assertSee('portocv.id/cv/cv-baru-published')
            ->assertSee('cv_builder_saved_list')
            ->assertDontSee('PortoCV Admin');

        $encodedResponse = $this->get('/cv/cv%2Fasep-surahmat-trainer');
        $encodedResponse->assertRedirect(route('cv.public', ['slug' => 'asep-surahmat-trainer']));
    }

    public function test_login_page_links_pengunjung_tab_to_public_visitor_portal(): void
    {
        $this->get(route('login'))
            ->assertOk()
            ->assertSee('Pengunjung')
            ->assertSee('href="'.route('public-visitor').'"', false)
            ->assertDontSee('id="form-visitor"', false);
    }
}
