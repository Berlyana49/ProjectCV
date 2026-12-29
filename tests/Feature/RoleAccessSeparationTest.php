<?php

namespace Tests\Feature;

use App\Models\User;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Cache;
use Tests\TestCase;

class RoleAccessSeparationTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        Cache::flush();
    }

    public function test_guests_are_redirected_to_login_for_admin_and_user_routes(): void
    {
        $protectedUrls = [
            '/dashboard',
            '/dashboard/super-admin',
            '/admin/users',
            '/admin/templates',
            '/admin/settings',
            '/admin/activity-logs',
            '/admin/backup',
            '/dashboard/user',
            '/cv/my-cvs',
            '/cv/templates',
            '/cv/builder',
            '/published-cvs',
            '/master-portfolio/education',
            '/document-library',
            '/activity-history',
            '/settings',
        ];

        foreach ($protectedUrls as $url) {
            $this->get($url)->assertRedirect(route('login'));
        }
    }

    public function test_public_visitor_routes_work_without_login_and_without_workspace_sidebars(): void
    {
        $this->get('/cv/asep-surahmat-trainer')
            ->assertOk()
            ->assertSee('portocv.id/p/asep-surahmat-trainer')
            ->assertDontSee('PortoCV Admin')
            ->assertDontSee('Portfolio &amp; CV System', false)
            ->assertDontSee(route('master-portfolio.index'))
            ->assertDontSee('Manajemen Pengguna');

        $this->get('/p/asep-surahmat-trainer')
            ->assertOk()
            ->assertDontSee('PortoCV Admin')
            ->assertDontSee('Portfolio &amp; CV System', false)
            ->assertDontSee(route('master-portfolio.index'));

        if (class_exists(Pdf::class)) {
            $pdf = $this->get('/cv/public/asep-surahmat-trainer/pdf');
            $pdf->assertOk();
            $pdf->assertHeader('content-type', 'application/pdf');
        } else {
            $this->assertFalse($this->get('/cv/public/asep-surahmat-trainer/pdf')->isRedirection());
        }
    }

    public function test_super_admin_uses_admin_layout_and_cannot_access_user_routes(): void
    {
        $admin = User::factory()->create([
            'name' => 'Admin Utama',
            'role' => 'super_admin',
        ]);

        $adminUrls = [
            '/dashboard/super-admin',
            '/admin/users',
            '/admin/templates',
            '/admin/templates/corporate/preview',
            '/admin/settings',
            '/admin/activity-logs',
            '/admin/backup',
        ];

        foreach ($adminUrls as $url) {
            $response = $this->actingAsSuperAdmin($admin)->get($url)->assertOk();
            if ($url !== '/admin/templates/corporate/preview') {
                $response->assertSee('PortoCV Admin')
                    ->assertSee('Master Template CV')
                    ->assertDontSee('My CVs')
                    ->assertDontSee('CV Builder');
            }
        }

        $this->actingAsSuperAdmin($admin)
            ->get('/dashboard/super-admin')
            ->assertSee(route('admin.templates'))
            ->assertSee(route('admin.users'))
            ->assertDontSee(route('cv.templates'));

        $this->actingAsSuperAdmin($admin)
            ->get('/dashboard')
            ->assertRedirect(route('dashboard.super-admin'));

        $userOnlyUrls = [
            '/dashboard/user',
            '/cv/my-cvs',
            '/cv/templates',
            '/cv/builder',
            '/published-cvs',
            '/master-portfolio/education',
            '/document-library',
            '/settings',
        ];

        foreach ($userOnlyUrls as $url) {
            $this->actingAsSuperAdmin($admin)
                ->get($url)
                ->assertRedirect(route('dashboard.super-admin'));
        }
    }

    public function test_registered_user_uses_user_layout_and_cannot_access_admin_routes(): void
    {
        $user = User::factory()->create([
            'name' => 'Nadia User',
            'role' => 'user',
        ]);

        $userUrls = [
            '/dashboard/user',
            '/cv/my-cvs',
            '/cv/templates',
            '/cv/builder',
            '/published-cvs',
            '/document-library',
            '/activity-history',
            '/settings',
        ];

        foreach ($userUrls as $url) {
            $this->actingAs($user)
                ->get($url)
                ->assertOk()
                ->assertSee('PortoCV')
                ->assertSee(route('published-cvs.index'))
                ->assertDontSee('PortoCV Admin')
                ->assertDontSee('Master Template CV');
        }

        $this->actingAs($user)
            ->get('/dashboard')
            ->assertRedirect(route('dashboard.user'));

        $adminOnlyUrls = [
            '/dashboard/super-admin',
            '/admin/users',
            '/admin/templates',
            '/admin/settings',
            '/admin/activity-logs',
            '/admin/backup',
        ];

        foreach ($adminOnlyUrls as $url) {
            $this->actingAs($user)
                ->get($url)
                ->assertRedirect(route('dashboard.user'));
        }
    }

    public function test_super_admin_interactive_management_endpoints_work(): void
    {
        $admin = User::factory()->create([
            'name' => 'Admin Pengelola',
            'role' => 'super_admin',
        ]);

        // Toggle & update master template
        $this->actingAsSuperAdmin($admin)
            ->patch(route('admin.templates.toggle', ['slug' => 'corporate']))
            ->assertRedirect(route('admin.templates'))
            ->assertSessionHas('status');

        $this->actingAsSuperAdmin($admin)
            ->get(route('admin.templates', ['status' => 'inactive']))
            ->assertOk()
            ->assertSee('T2 - Corporate');

        $this->actingAsSuperAdmin($admin)
            ->put(route('admin.templates.update', ['slug' => 'corporate']), [
                'description' => 'Template korporat terstandar untuk laporan eksekutif.',
                'default_paper' => 'Letter',
                'default_accent' => '#1E40AF',
            ])
            ->assertRedirect(route('admin.templates'))
            ->assertSessionHas('status');

        // Create user & toggle role
        $this->actingAsSuperAdmin($admin)
            ->post(route('admin.users.store'), [
                'name' => 'Anggota Baru',
                'email' => 'anggota.baru@example.com',
                'password' => 'password123',
                'role' => 'user',
            ])
            ->assertRedirect(route('admin.users'))
            ->assertSessionHas('status');

        $createdUser = User::query()->where('email', 'anggota.baru@example.com')->firstOrFail();

        $this->actingAsSuperAdmin($admin)
            ->patch(route('admin.users.role', ['user' => $createdUser]))
            ->assertRedirect(route('admin.users'))
            ->assertSessionHas('status');

        $this->assertSame('super_admin', $createdUser->fresh()->role);

        // Update global settings
        $this->actingAsSuperAdmin($admin)
            ->put(route('admin.settings.update'), [
                'platform_name' => 'PortoCV Enterprise',
                'support_email' => 'help@portocv.id',
                'default_paper_size' => 'A4',
                'max_upload_mb' => 15,
                'allow_registration' => '1',
                'allow_public_pdf' => '1',
            ])
            ->assertRedirect(route('admin.settings'))
            ->assertSessionHas('status');

        $this->actingAsSuperAdmin($admin)
            ->get(route('admin.settings'))
            ->assertOk()
            ->assertSee('PortoCV Enterprise');

        // Export activity logs CSV
        $csv = $this->actingAsSuperAdmin($admin)->get(route('admin.activity-logs.export'));
        $csv->assertOk();
        $csv->assertHeader('content-type', 'text/csv; charset=UTF-8');
        $this->assertStringContainsString('Deskripsi Aktivitas', $csv->streamedContent());

        // Trigger manual backup & update policy
        $this->actingAsSuperAdmin($admin)
            ->post(route('admin.backup.run'))
            ->assertRedirect(route('admin.backup'))
            ->assertSessionHas('status');

        $this->actingAsSuperAdmin($admin)
            ->put(route('admin.backup.policy'), [
                'schedule' => 'weekly_sun',
                'retention_days' => 60,
                'include_attachments' => '1',
            ])
            ->assertRedirect(route('admin.backup'))
            ->assertSessionHas('status');

        // Logout clears authentication
        $this->actingAsSuperAdmin($admin)
            ->post(route('logout'))
            ->assertRedirect(route('login'));

        $this->assertGuest();
    }
}
