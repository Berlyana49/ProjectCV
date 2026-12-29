<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class UserIdentityAndMasterPortfolioLayoutTest extends TestCase
{
    use RefreshDatabase;

    public function test_registered_user_sees_dynamic_identity_and_logout_across_all_workspace_pages(): void
    {
        $user = User::factory()->create([
            'name' => 'Budi Test User',
            'email' => 'budi.test@example.com',
            'role' => 'user',
        ]);

        $userUrls = [
            '/dashboard/user',
            '/master-portfolio/education',
            '/master-portfolio/profile',
            '/cv/my-cvs',
            '/cv/builder?new=1&step=1',
            '/cv/templates',
            '/document-library',
            '/published-cvs',
            '/activity-history',
            '/settings',
        ];

        foreach ($userUrls as $url) {
            $response = $this->actingAs($user)->get($url)->assertOk();
            $response->assertSee('Budi Test User')
                ->assertSee('Registered User')
                ->assertSee('action="'.route('logout').'"', false)
                ->assertSee('Keluar')
                ->assertDontSee('Admin User');

            // /cv/my-cvs, /published-cvs, /cv/templates, and /cv/builder carry sample CV template/record content
            // whose author names are sample data — verify specifically the sidebar/topbar identity never falls back
            // to the old hardcoded user name on pages that previously hardcoded it.
            if (in_array($url, ['/document-library', '/activity-history', '/settings', '/master-portfolio/education', '/master-portfolio/profile'], true)) {
                $response->assertDontSee('Ir. Asep Surahmat, M.Kom.');
            }
        }
    }

    public function test_super_admin_sees_dynamic_identity_and_logout_across_all_admin_pages(): void
    {
        $admin = User::factory()->create([
            'name' => 'Siti Admin Utama',
            'email' => 'siti.admin@example.com',
            'role' => 'super_admin',
        ]);

        $adminUrls = [
            '/dashboard/super-admin',
            '/admin/users',
            '/admin/templates',
            '/admin/settings',
            '/admin/activity-logs',
            '/admin/backup',
        ];

        foreach ($adminUrls as $url) {
            $response = $this->actingAsSuperAdmin($admin)->get($url)
                ->assertOk()
                ->assertSee('Siti Admin Utama')
                ->assertSee('Super Administrator')
                ->assertSee('action="'.route('logout').'"', false)
                ->assertSee('Keluar');

            // /admin/activity-logs displays historical audit rows whose sample actor text is "Tim Administrator".
            // Verify sidebar/topbar never hardcode "Tim Administrator" across all admin pages.
            if ($url !== '/admin/activity-logs') {
                $response->assertDontSee('Tim Administrator');
            } else {
                $response->assertDontSee('<p class="truncate text-[12px] font-semibold text-white">Tim Administrator</p>', false);
            }
        }
    }

    public function test_master_portfolio_renders_two_column_grid_and_active_submodule_highlight(): void
    {
        $user = User::factory()->create([
            'name' => 'Budi Test User',
            'role' => 'user',
        ]);

        $this->actingAs($user)
            ->get('/master-portfolio/education')
            ->assertOk()
            ->assertSee('mp-workspace-grid')
            ->assertSee('260px minmax(0, 1fr)')
            ->assertSee('17 Submodul Data')
            ->assertSee('mp-submodule-active')
            ->assertSee('Semua')
            ->assertSee('Judul &amp; Klien', false)
            ->assertSee('Tag Klasifikasi')
            ->assertSee('Tahun')
            ->assertSee('Lampiran')
            ->assertSee('Status')
            ->assertSee('Konsistensi Data');
    }
}
