<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Cache;
use Tests\TestCase;

class CanvaTemplatesTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        Cache::flush();
    }

    private function actingAsUser(): self
    {
        return $this->actingAs(User::factory()->create(['role' => 'user']));
    }

    private function actingAsAdmin(): self
    {
        return $this->actingAs(User::factory()->create(['role' => 'super_admin']));
    }

    public function test_all_four_new_canva_templates_render_standalone_previews(): void
    {
        $this->actingAsUser();

        $cases = [
            'crimson-editorial' => ['T7', 'Olivia Wilson', 'Marketing Manager', 'About Me', 'Work Experience', 'References'],
            'slate-pill' => ['T8', 'Daniel Gallego', 'Lulusan Baru Arsitektur', 'Data Diri', 'Tentang Saya', 'Pengalaman Kerja'],
            'gold-ribbon' => ['T9', 'Sebastian Bennett', 'Lulusan Baru', 'Data Pribadi', 'Pendidikan', 'Keterampilan'],
            'espresso-grid' => ['T10', 'Calvin Tariga', 'Ahli Strategi Merek', 'Profil Pribadi', 'Pendidikan', 'Sertifikasi'],
        ];

        foreach ($cases as $slug => $assertions) {
            $response = $this->get("/cv/preview/{$slug}");
            $response->assertOk()
                ->assertViewIs("cv.templates.{$slug}")
                ->assertDontSee('\n');

            foreach ($assertions as $expectedText) {
                $response->assertSee($expectedText);
            }
        }
    }

    public function test_all_four_canva_templates_render_in_admin_preview(): void
    {
        $this->actingAsAdmin();

        foreach (['crimson-editorial', 'slate-pill', 'gold-ribbon', 'espresso-grid'] as $slug) {
            $this->get("/admin/templates/{$slug}/preview")
                ->assertOk()
                ->assertViewIs("cv.templates.{$slug}");
        }
    }

    public function test_templates_gallery_lists_all_ten_templates_in_order_with_layout_counts(): void
    {
        $response = $this->actingAsUser()->get('/cv/templates');

        $response->assertOk()
            ->assertViewIs('cv.templates')
            ->assertSee('Galeri Template CV (10 Master A4)')
            ->assertSee('Semua (10)')
            ->assertSee('1 Kolom (5)')
            ->assertSee('2 Kolom (5)')
            ->assertSeeInOrder([
                'T1 - ATS Friendly',
                'T2 - Corporate',
                'T3 - Modern',
                'T4 - Academic',
                'T5 - Executive',
                'T6 - Minimalist',
                'T7 - Crimson Editorial',
                'T8 - Slate Pill',
                'T9 - Gold Ribbon',
                'T10 - Espresso Grid',
            ])
            ->assertSee(route('cv.builder', ['new' => 1, 'step' => 1, 'template' => 't7']))
            ->assertSee(route('cv.builder', ['new' => 1, 'step' => 1, 'template' => 't8']))
            ->assertSee(route('cv.builder', ['new' => 1, 'step' => 1, 'template' => 't9']))
            ->assertSee(route('cv.builder', ['new' => 1, 'step' => 1, 'template' => 't10']));
    }

    public function test_builder_supports_all_ten_templates_and_resolves_t7_to_t10_codes(): void
    {
        $this->actingAsUser();

        $codeMap = [
            't7' => 'crimson-editorial',
            't8' => 'slate-pill',
            't9' => 'gold-ribbon',
            't10' => 'espresso-grid',
        ];

        foreach ($codeMap as $code => $expectedSlug) {
            $this->get("/cv/builder?new=1&step=1&template={$code}")
                ->assertOk()
                ->assertViewHas('builder', fn (array $builder): bool => $builder['template'] === $expectedSlug)
                ->assertViewHas('templates', fn (array $templates): bool => count($templates) === 10
                    && array_column($templates, 'code') === ['T1', 'T2', 'T3', 'T4', 'T5', 'T6', 'T7', 'T8', 'T9', 'T10'])
                ->assertSee('T7 · Crimson Editorial')
                ->assertSee('T8 · Slate Pill')
                ->assertSee('T9 · Gold Ribbon')
                ->assertSee('T10 · Espresso Grid');
        }
    }

    public function test_full_preview_supports_all_four_canva_templates(): void
    {
        $this->actingAsUser();

        foreach (['crimson-editorial', 'slate-pill', 'gold-ribbon', 'espresso-grid'] as $slug) {
            $this->get("/cv/preview/{$slug}?cv=new&previewKey=cv_builder_active_draft")
                ->assertOk()
                ->assertViewIs('cv.full-preview')
                ->assertSee("pv-t-{$slug}");
        }
    }

    public function test_admin_templates_page_shows_and_updates_new_canva_templates(): void
    {
        $this->actingAsAdmin();

        $this->get('/admin/templates')
            ->assertOk()
            ->assertSee('T7 - Crimson Editorial')
            ->assertSee('T8 - Slate Pill')
            ->assertSee('T9 - Gold Ribbon')
            ->assertSee('T10 - Espresso Grid')
            ->assertSee('Standar desain T1 – T10');

        $this->patch(route('admin.templates.toggle', ['slug' => 'crimson-editorial']))
            ->assertRedirect(route('admin.templates'))
            ->assertSessionHas('status');

        $this->get('/admin/templates?status=inactive')
            ->assertOk()
            ->assertSee('T7 - Crimson Editorial');
    }
}
