<?php

namespace Tests\Feature;

use App\Models\PortofolioItem;
use App\Models\User;
use App\Models\UserProfile;
use App\Support\MasterPortfolioCatalog;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class CvBuilderMasterPortfolioIntegrationTest extends TestCase
{
    use RefreshDatabase;

    public function test_builder_shows_empty_master_portfolio_state_without_dummy_data_for_new_user(): void
    {
        $user = User::factory()->create([
            'name' => 'Siswa Baru',
            'role' => 'user',
        ]);

        $response = $this->actingAs($user)->get('/cv/builder?new=1&step=1');

        $response->assertOk()
            ->assertViewIs('cv.builder')
            ->assertViewHas('masterMeta', fn (array $meta): bool => $meta['has_profile'] === false
                && $meta['total_items'] === 0
                && $meta['profile_url'] === route('master-portfolio.profile.edit')
                && $meta['portfolio_url'] === route('master-portfolio.index'))
            ->assertViewHas('builder', function (array $builder): bool {
                $personal = $builder['personal'] ?? [];
                $recordSections = array_filter($builder['sections'], fn (array $s): bool => $s['type'] === 'records');
                $totalItems = array_sum(array_map(fn (array $s): int => count($s['items']), $recordSections));

                return ($personal['full_name'] ?? null) === ''
                    && ($personal['headline'] ?? null) === ''
                    && ($personal['email'] ?? null) === ''
                    && ($personal['phone'] ?? null) === ''
                    && ($personal['location'] ?? null) === ''
                    && ($personal['portfolio_url'] ?? null) === ''
                    && ($builder['summary'] ?? null) === ''
                    && count($recordSections) === 16
                    && $totalItems === 0;
            })
            ->assertSee('CV Baru (Belum Dinamai)')
            ->assertSee('Master Portfolio Anda masih kosong')
            ->assertDontSee('Ir. Asep Surahmat')
            ->assertDontSee('Samora Group')
            ->assertDontSee('RU Dumai')
            ->assertDontSee('CV Professional Trainer');
    }

    public function test_builder_loads_only_authenticated_users_active_master_portfolio_records_and_profile(): void
    {
        $categories = MasterPortfolioCatalog::ensureSeeded();

        $user = User::factory()->create([
            'name' => 'Nadia User',
            'role' => 'user',
        ]);
        $otherUser = User::factory()->create([
            'name' => 'Orang Lain',
            'role' => 'user',
        ]);

        UserProfile::query()->create([
            'user_id' => $user->id,
            'full_name' => 'Nadia Putri Pratama',
            'title_suffix' => 'S.Kom.',
            'profession' => 'Junior Laravel Developer',
            'email' => 'nadia.putri@example.com',
            'phone' => '+62 812-9999-0000',
            'address' => 'Bandung, Indonesia',
            'biography' => 'Pengembang web Laravel yang fokus pada aplikasi portofolio.',
            'linkedin_url' => 'https://linkedin.com/in/nadiaputri',
        ]);

        $eduItem = PortofolioItem::query()->create([
            'user_id' => $user->id,
            'portofolio_category_id' => $categories->get('education')->id,
            'title' => 'Rekayasa Perangkat Lunak',
            'organization' => 'SMK Negeri 1 Bandung',
            'start_date' => '2023-07-01',
            'end_date' => '2026-06-01',
            'short_description' => 'Fokus web development dan basis data.',
            'extra_attributes' => [
                'degree_level' => 'SMA / SMK',
                'tags' => ['Akademik'],
            ],
            'is_featured' => true,
            'is_active' => true,
        ]);

        $workItem = PortofolioItem::query()->create([
            'user_id' => $user->id,
            'portofolio_category_id' => $categories->get('work-experience')->id,
            'title' => 'Magang Web Developer',
            'organization' => 'PT Teknologi Nusantara',
            'start_date' => '2025-07-01',
            'is_current' => true,
            'short_description' => 'Membangun fitur Laravel Blade dan Tailwind CSS.',
            'extra_attributes' => [
                'employment_type' => 'Magang',
                'tags' => ['Laravel'],
            ],
            'is_featured' => false,
            'is_active' => true,
        ]);

        $skillItem = PortofolioItem::query()->create([
            'user_id' => $user->id,
            'portofolio_category_id' => $categories->get('skills-competencies')->id,
            'title' => 'Laravel & PHP',
            'extra_attributes' => [
                'skill_category' => 'Backend',
                'proficiency_level' => 'Menengah (Intermediate)',
            ],
            'is_active' => true,
        ]);

        $projectItem = PortofolioItem::query()->create([
            'user_id' => $user->id,
            'portofolio_category_id' => $categories->get('project-experience')->id,
            'title' => 'Aplikasi PortoCV',
            'organization' => 'Proyek PKL',
            'start_date' => '2025-09-01',
            'is_current' => true,
            'extra_attributes' => [
                'role' => 'Fullstack Developer',
                'technologies' => 'Laravel, Tailwind CSS',
            ],
            'is_active' => true,
        ]);

        // Archived record for the same user MUST be excluded
        PortofolioItem::query()->create([
            'user_id' => $user->id,
            'portofolio_category_id' => $categories->get('work-experience')->id,
            'title' => 'Pengalaman Diarsipkan Rahasia',
            'organization' => 'Perusahaan Lama',
            'start_date' => '2021-01-01',
            'is_active' => false,
        ]);

        // Active record belonging to another user MUST be excluded
        PortofolioItem::query()->create([
            'user_id' => $otherUser->id,
            'portofolio_category_id' => $categories->get('work-experience')->id,
            'title' => 'Pekerjaan Akun Lain Rahasia',
            'organization' => 'PT Rahasia Lain',
            'start_date' => '2025-01-01',
            'is_active' => true,
        ]);

        $response = $this->actingAs($user)->get('/cv/builder?new=1&step=1');

        $response->assertOk()
            ->assertViewHas('masterMeta', fn (array $meta): bool => $meta['has_profile'] === true
                && $meta['total_items'] === 4)
            ->assertViewHas('builder', function (array $builder) use ($eduItem, $workItem, $skillItem, $projectItem): bool {
                $byKey = collect($builder['sections'])->keyBy('key');
                $personal = $builder['personal'];

                $workIds = collect($byKey->get('work-experience')['items'])->pluck('id')->all();
                $eduIds = collect($byKey->get('education')['items'])->pluck('id')->all();
                $skillIds = collect($byKey->get('skills-competencies')['items'])->pluck('id')->all();
                $projectIds = collect($byKey->get('project-experience')['items'])->pluck('id')->all();

                return $personal['full_name'] === 'Nadia Putri Pratama, S.Kom.'
                    && $personal['headline'] === 'Junior Laravel Developer'
                    && $personal['email'] === 'nadia.putri@example.com'
                    && $personal['phone'] === '+62 812-9999-0000'
                    && $personal['location'] === 'Bandung, Indonesia'
                    && $personal['portfolio_url'] === 'https://linkedin.com/in/nadiaputri'
                    && $builder['summary'] === 'Pengembang web Laravel yang fokus pada aplikasi portofolio.'
                    && $workIds === ['mp-'.$workItem->id]
                    && $eduIds === ['mp-'.$eduItem->id]
                    && $skillIds === ['mp-'.$skillItem->id]
                    && $projectIds === ['mp-'.$projectItem->id]
                    && $byKey->get('skills-competencies')['items'][0]['title'] === 'Laravel & PHP'
                    && $byKey->get('education')['items'][0]['featured'] === true
                    && $byKey->get('work-experience')['items'][0]['featured'] === false;
            })
            ->assertSee('Nadia Putri Pratama, S.Kom.')
            ->assertSee('Magang Web Developer')
            ->assertSee('Rekayasa Perangkat Lunak')
            ->assertSee('Aplikasi PortoCV')
            ->assertDontSee('Pengalaman Diarsipkan Rahasia')
            ->assertDontSee('Pekerjaan Akun Lain Rahasia')
            ->assertDontSee('Samora Group')
            ->assertDontSee('RU Dumai')
            ->assertDontSee('Ir. Asep Surahmat');
    }
}
