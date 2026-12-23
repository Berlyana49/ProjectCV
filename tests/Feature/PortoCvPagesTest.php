<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class PortoCvPagesTest extends TestCase
{
    use RefreshDatabase;

    public function test_document_library_renders_preview_layout_and_filters(): void
    {
        $user = User::factory()->create();

        $this->actingAs($user)
            ->get(route('document-library.index'))
            ->assertOk()
            ->assertSee('Document Library')
            ->assertSee('Sertifikat_COBIT2019_ISACA.pdf')
            ->assertSee('LOA_IJAI_Disaster_Management_2026.pdf')
            ->assertSee('Kebijakan Lampiran:');

        $this->actingAs($user)
            ->get(route('document-library.index', ['type' => 'hki']))
            ->assertOk()
            ->assertSee('Sertifikat_HKI_PortoCV_EC002026.pdf')
            ->assertDontSee('Ijazah_MKom_Universitas_Indonesia.pdf');
    }

    public function test_activity_history_page_filters_and_exports_csv(): void
    {
        $user = User::factory()->create(['role' => 'user']);

        $this->actingAs($user)->get(route('activity-history.index'))
            ->assertOk()
            ->assertSee('Activity History &amp; Audit Log', false)
            ->assertSee('Riwayat Log Aktivitas')
            ->assertSee('Ringkasan 30 Hari')
            ->assertSee('Mempublikasikan CV Professional Trainer (v2.0) ke Public URL');

        $this->actingAs($user)->get(route('activity-history.index', ['module' => 'publikasi']))
            ->assertOk()
            ->assertSee('Publikasi CV')
            ->assertDontSee('Backup Data');

        $csvResponse = $this->actingAs($user)->get(route('activity-history.export'));
        $csvResponse->assertOk();
        $csvResponse->assertHeader('content-type', 'text/csv; charset=UTF-8');
        $this->assertStringContainsString('Deskripsi Aktivitas', $csvResponse->streamedContent());
    }

    public function test_public_cv_page_and_short_url_render_snapshot_and_pdf(): void
    {
        $this->get(route('cv.public', ['slug' => 'asep-surahmat-trainer']))
            ->assertOk()
            ->assertSee('portocv.id/p/asep-surahmat-trainer')
            ->assertSee('Ir. Asep Surahmat, M.Kom.')
            ->assertSee('Snapshot Resmi v2.0')
            ->assertSee('Informasi Publikasi CV')
            ->assertSee('Salin Tautan Publik');

        $this->get(route('cv.public.short', ['slug' => 'asep-surahmat-trainer']))
            ->assertOk()
            ->assertSee('LOA_IJAI_Disaster_Management_2026.pdf');

        $pdfResponse = $this->get(route('cv.public.pdf', ['slug' => 'asep-surahmat-trainer']));
        $pdfResponse->assertOk();
        $pdfResponse->assertHeader('content-type', 'application/pdf');
    }

    public function test_settings_page_saves_preferences_and_exports_json_backup(): void
    {
        $user = User::factory()->create(['role' => 'user']);

        $this->actingAs($user)->get(route('settings.index'))
            ->assertOk()
            ->assertSee('Pengaturan Akun &amp; Preferensi', false)
            ->assertSee('Profil Akun &amp; Lokalisasi', false)
            ->assertSee('Kebijakan Privasi &amp; Snapshot Default', false)
            ->assertSee('Backup &amp; Portabilitas Data (JSON)', false);

        $this->actingAs($user)->put(route('settings.update'), [
            'full_name' => 'Dr. Ir. Asep Surahmat, M.Kom.',
            'email' => 'asep.baru@institusi.ac.id',
            'language' => 'id',
            'paper_size' => 'a4',
            'private_by_default' => '1',
            'preserve_snapshot' => '1',
            'allow_public_pdf' => '1',
        ])->assertRedirect(route('settings.index'))
            ->assertSessionHas('status');

        $this->actingAs($user)->get(route('settings.index'))
            ->assertOk()
            ->assertSee('Dr. Ir. Asep Surahmat, M.Kom.')
            ->assertSee('asep.baru@institusi.ac.id');

        $backupResponse = $this->actingAs($user)->get(route('settings.backup.export'));
        $backupResponse->assertOk();
        $backupResponse->assertHeader('content-type', 'application/json; charset=UTF-8');
        $this->assertStringContainsString('master_portfolio_records', $backupResponse->streamedContent());
    }

    public function test_public_visitor_access_page_and_url_resolver_work(): void
    {
        $this->get(route('public.visitor'))
            ->assertOk()
            ->assertSee('Akses CV Profesional Melalui Tautan Publik')
            ->assertSee('Contoh Tautan CV Publik')
            ->assertSee('Daftar Registered User')
            ->assertSee('Catatan Privasi:');

        $this->post(route('public.visitor.open'), [
            'target' => 'portocv.id/cv/asep-surahmat-akademik',
        ])->assertRedirect(route('cv.public', ['slug' => 'asep-surahmat-akademik']));

        $this->post(route('public.visitor.open'), [
            'target' => 'budi-santoso-technopreneur',
        ])->assertRedirect(route('cv.public', ['slug' => 'budi-santoso-technopreneur']));

        $this->from(route('public.visitor'))
            ->post(route('public.visitor.open'), ['target' => '///'])
            ->assertRedirect(route('public.visitor'))
            ->assertSessionHasErrors('target');
    }

    public function test_public_directory_filters_and_links_to_matching_snapshots(): void
    {
        $this->get(route('public.directory'))
            ->assertOk()
            ->assertSee('Jelajahi Profil &amp; CV Profesional Terpublikasi', false)
            ->assertSee('Ir. Asep Surahmat, M.Kom.')
            ->assertSee('Dr. Nadia Kusuma, M.T.')
            ->assertSee('Budi Santoso, M.B.A.');

        $this->get(route('public.directory', ['category' => 'technopreneur']))
            ->assertOk()
            ->assertSee('Budi Santoso, M.B.A.')
            ->assertDontSee('Dr. Nadia Kusuma, M.T.');

        $this->get(route('public.directory', ['q' => 'Cyber Security']))
            ->assertOk()
            ->assertSee('Dr. Nadia Kusuma, M.T.')
            ->assertDontSee('Budi Santoso, M.B.A.');

        $this->get(route('cv.public', ['slug' => 'nadia-kusuma-cyber']))
            ->assertOk()
            ->assertSee('Dr. Nadia Kusuma, M.T.')
            ->assertSee('Implementasi ISO/IEC 27001:2022');

        $this->get(route('cv.public', ['slug' => 'budi-santoso-technopreneur']))
            ->assertOk()
            ->assertSee('Budi Santoso, M.B.A.')
            ->assertSee('Transformasi Sistem Informasi Enterprise');

        $this->get(route('cv.public', ['slug' => 'asep-surahmat-akademik']))
            ->assertOk()
            ->assertSee('LECTURER &amp; RESEARCHER', false);
    }
}
