<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class CvBuilderPagesTest extends TestCase
{
    use RefreshDatabase;

    private function actingAsUser(array $overrides = []): self
    {
        $user = User::factory()->create(array_merge([
            'name' => 'Nadia User',
            'role' => 'user',
        ], $overrides));

        return $this->actingAs($user);
    }

    private function actingAsAdmin(array $overrides = []): self
    {
        $admin = User::factory()->create(array_merge([
            'name' => 'Admin PortoCV',
            'role' => 'super_admin',
        ], $overrides));

        return $this->actingAsSuperAdmin($admin);
    }

    public function test_my_cvs_page_renders_stats_flow_and_table(): void
    {
        $response = $this->actingAsUser()->get('/cv/my-cvs');

        $response->assertOk()
            ->assertViewIs('cv.my-cvs')
            ->assertSee('My CVs & Versi Publikasi')
            ->assertSee('Buat CV Baru')
            ->assertSee('Total Versi CV')
            ->assertSee('CV Published')
            ->assertSee('Draft Aktif')
            ->assertSee('Snapshot Tersimpan')
            ->assertSee('Alur Status Versi CV')
            ->assertSee('Saved Version')
            ->assertSee('CV Akademik 2026')
            ->assertSee('Academic')
            ->assertSee('Published (3)')
            ->assertSee('Arsip (1)')
            ->assertSee('PortoCV')
            ->assertSee('Portfolio &amp; CV System', false)
            ->assertSee('Document Library')
            ->assertSee('Published CVs')
            ->assertSee(route('published-cvs.index'))
            ->assertSee('Activity History')
            ->assertSee('Settings')
            ->assertSee('Registered User')
            ->assertSee('Nadia User')
            ->assertSee('cv_builder_saved_list')
            ->assertSee('modal-rename-cv')
            ->assertSee('modal-snapshots-cv')
            ->assertSee('modal-delete-cv')
            ->assertSee('data-stat="total"', false)
            ->assertSee('data-stat="published"', false)
            ->assertSee('data-stat="draft"', false)
            ->assertSee('data-stat="snapshots"', false)
            ->assertSee(route('cv.builder', ['new' => 1, 'step' => 1]));
    }

    public function test_builder_page_renders_two_panel_layout(): void
    {
        $response = $this->actingAsUser()->get('/cv/builder');

        $response->assertOk()
            ->assertViewIs('cv.builder')
            ->assertViewHas('activeStep', 1)
            ->assertSee(route('cv.builder', ['new' => 1, 'step' => 1]))
            ->assertSee('PortoCV')
            ->assertSee('Portfolio &amp; CV System', false)
            ->assertSee('Document Library')
            ->assertSee('Published CVs')
            ->assertSee(route('published-cvs.index'))
            ->assertSee('Activity History')
            ->assertSee('Settings')
            ->assertSee('Registered User')
            ->assertSee('Nadia User')
            ->assertSee('CV Baru (Belum Dinamai)')
            ->assertDontSee('Ir. Asep Surahmat')
            ->assertSee('1. Create New CV')
            ->assertSee('2. Personal Information')
            ->assertSee('3. Select Portfolio')
            ->assertSee('4. Manage Content')
            ->assertSee('5. Choose Template')
            ->assertSee('6. Live Preview')
            ->assertSee('7. Save & Export')
            ->assertSee('Simpan Snapshot')
            ->assertSee('Publish CV')
            ->assertDontSee('CV Structure')
            ->assertSee('Live Preview')
            ->assertSee('Export PDF')
            ->assertSee('Konten')
            ->assertSee('Preview');
    }

    public function test_builder_falls_back_to_default_cv_and_template_for_invalid_query(): void
    {
        $this->actingAsUser()->get('/cv/builder?cv=999&template=tidak-ada')
            ->assertOk()
            ->assertViewHas('builder', fn (array $builder): bool => $builder['template'] === 'ats-friendly')
            ->assertSee('CV Baru (Belum Dinamai)')
            ->assertDontSee('Ir. Asep Surahmat');
    }

    public function test_builder_accepts_cv_and_template_query(): void
    {
        $this->actingAsUser()->get('/cv/builder?cv=3&template=modern')
            ->assertOk()
            ->assertViewHas('builder', fn (array $builder): bool => $builder['template'] === 'modern')
            ->assertSee('CV Baru (Belum Dinamai)')
            ->assertDontSee('Ir. Asep Surahmat');
    }

    public function test_builder_new_cv_mode_starts_at_step_one_with_empty_personal_data(): void
    {
        $this->actingAsUser()->get('/cv/builder?new=1&step=5&template=t2')
            ->assertOk()
            ->assertViewIs('cv.builder')
            ->assertViewHas('activeStep', 1)
            ->assertViewHas('cvMeta', fn (array $meta): bool => $meta['is_new'] === true && $meta['title'] === '')
            ->assertViewHas('builder', function (array $builder): bool {
                $personal = $builder['personal'] ?? [];

                return $builder['template'] === 'corporate'
                    && ($personal['full_name'] ?? null) === ''
                    && ($personal['headline'] ?? null) === ''
                    && ($personal['email'] ?? null) === ''
                    && ($personal['phone'] ?? null) === ''
                    && ($personal['location'] ?? null) === ''
                    && ($personal['portfolio_url'] ?? null) === ''
                    && ($builder['summary'] ?? null) === '';
            })
            ->assertSee('CV Baru (Belum Dinamai)')
            ->assertDontSee('Ir. Asep Surahmat');
    }

    public function test_templates_gallery_displays_all_six_master_templates(): void
    {
        $this->actingAsUser()->get('/cv/templates')
            ->assertOk()
            ->assertViewIs('cv.templates')
            ->assertSee('PortoCV')
            ->assertSee('Document Library')
            ->assertSee('Registered User')
            ->assertSee('Nadia User')
            ->assertSee('Galeri Template CV (10 Master A4)')
            ->assertSee('T1 - ATS Friendly')
            ->assertSee('T2 - Corporate')
            ->assertSee('T3 - Modern')
            ->assertSee('T4 - Academic')
            ->assertSee('T5 - Executive')
            ->assertSee('T6 - Minimalist')
            ->assertSee(route('cv.builder', ['new' => 1, 'step' => 1, 'template' => 't2']));
    }

    public function test_dashboards_render_portocv_overview_and_search_filters(): void
    {
        $this->actingAsUser()->get('/dashboard/user')
            ->assertOk()
            ->assertSee('PortoCV')
            ->assertSee('Portfolio Overview')
            ->assertSee('Total Portofolio')
            ->assertSee('Distribusi Portofolio')
            ->assertSee('Quick Actions')
            ->assertSee('CV Akademik 2026')
            ->assertSee('Aktivitas Terbaru');

        $this->actingAsUser()->get('/dashboard/user?q=Technopreneur')
            ->assertOk()
            ->assertSee('CV Technopreneur')
            ->assertDontSee('CV Akademik 2026');

        $this->actingAsAdmin()->get('/dashboard/super-admin')
            ->assertOk()
            ->assertSee('PortoCV Admin')
            ->assertSee('Dashboard Super Administrator')
            ->assertSee('Sistem Normal · Uptime 99.9%')
            ->assertSee('Manajemen Pengguna Terbaru')
            ->assertSee('Distribusi Template CV')
            ->assertSee('Penyimpanan &amp; Backup Sistem', false)
            ->assertSee('Ir. Asep Surahmat, M.Kom.');

        $this->actingAsAdmin()->get('/dashboard/super-admin?q=Nadia')
            ->assertOk()
            ->assertSee('Dr. Nadia Kusuma, M.T.')
            ->assertDontSee('Budi Santoso, M.B.A.');
    }

    public function test_full_preview_route_with_preview_key_renders_synced_view(): void
    {
        $this->actingAsUser()->get('/cv/preview/corporate?cv=new&previewKey=cv_builder_active_draft')
            ->assertOk()
            ->assertViewIs('cv.full-preview')
            ->assertSee('Kembali ke CV Builder')
            ->assertSee('cv_builder_active_draft')
            ->assertSee(route('cv.builder', ['resume' => 1, 'template' => 'corporate']))
            ->assertDontSee('Ir. Asep Surahmat');
    }

    public function test_builder_resume_mode_does_not_inject_dummy_user_data(): void
    {
        $this->actingAsUser()->get('/cv/builder?resume=1&template=corporate')
            ->assertOk()
            ->assertViewIs('cv.builder')
            ->assertViewHas('cvMeta', fn (array $meta): bool => $meta['is_resume'] === true && $meta['is_new'] === false && $meta['title'] === '')
            ->assertSee('cv_builder_active_draft')
            ->assertSee('cv_builder_saved_list')
            ->assertDontSee('Ir. Asep Surahmat');

        $this->actingAsUser()->get('/cv/builder?resume=1&id=cv_12345_test')
            ->assertOk()
            ->assertViewIs('cv.builder')
            ->assertViewHas('cvMeta', fn (array $meta): bool => $meta['is_resume'] === true && $meta['resume_id'] === 'cv_12345_test')
            ->assertDontSee('Ir. Asep Surahmat');
    }

    public function test_full_preview_supports_saved_id_and_published_mode_without_dummy_leak(): void
    {
        $this->actingAsUser()->get('/cv/preview/corporate?id=cv_12345_test&mode=published')
            ->assertOk()
            ->assertViewIs('cv.full-preview')
            ->assertViewHas('previewId', 'cv_12345_test')
            ->assertViewHas('previewMode', 'published')
            ->assertSee('cv_builder_saved_list')
            ->assertDontSee('Ir. Asep Surahmat');
    }

    public function test_cv_public_route_is_not_shadowed_by_new_routes(): void
    {
        $this->get('/cv/contoh-cv')->assertOk();
    }

    public function test_root_redirects_to_login_and_dashboard_redirects_to_main_dashboard(): void
    {
        $this->get('/')
            ->assertRedirect(route('login'));

        $this->get('/dashboard')
            ->assertRedirect(route('login'));

        $this->actingAsUser()->get('/dashboard')
            ->assertRedirect(route('dashboard.user'));

        $this->actingAsAdmin()->get('/dashboard')
            ->assertRedirect(route('dashboard.super-admin'));
    }
}
