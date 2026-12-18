<?php

namespace Tests\Feature;

use App\Models\PortofolioAttachment;
use App\Models\PortofolioCategory;
use App\Models\PortofolioItem;
use App\Models\User;
use App\Support\MasterPortfolioCatalog;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class MasterPortfolioItemsTest extends TestCase
{
    use RefreshDatabase;

    public function test_all_17_categories_are_seeded_and_submodules_2_to_6_are_accessible(): void
    {
        $user = User::factory()->create();

        foreach (MasterPortfolioCatalog::activeItemSlugs() as $slug) {
            $this->actingAs($user)
                ->get(route('master-portfolio.category', ['category' => $slug]))
                ->assertOk();
        }

        $this->assertSame(17, PortofolioCategory::query()->count());
        $this->actingAs($user)->get('/master-portfolio/research')->assertNotFound();
    }

    public function test_user_can_create_education_record_with_private_attachment_and_tags(): void
    {
        Storage::fake('local');
        $user = User::factory()->create();

        $ijazah = UploadedFile::fake()->create('ijazah-s1.pdf', 512, 'application/pdf');

        $response = $this->actingAs($user)->post(route('master-portfolio.items.store'), [
            'category_slug' => 'education',
            'title' => 'Teknik Informatika',
            'organization' => 'Institut Teknologi Bandung',
            'start_date' => '2018-09-01',
            'end_date' => '2022-07-15',
            'is_current' => '0',
            'tags_input' => '#Akademik, AI, AI',
            'reference_url' => 'itb.ac.id',
            'short_description' => 'Fokus rekayasa perangkat lunak dan kecerdasan buatan.',
            'is_featured' => '1',
            'extra' => [
                'degree_level' => 'D4 / S1',
                'gpa' => '3.88 / 4.00',
            ],
            'attachments' => [$ijazah],
        ]);

        $response->assertRedirect(route('master-portfolio.category', ['category' => 'education']));
        $response->assertSessionHas('status');

        $item = PortofolioItem::query()->where('user_id', $user->id)->firstOrFail();
        $this->assertTrue($item->is_active);
        $this->assertTrue($item->is_featured);
        $this->assertSame('D4 / S1', $item->extra('degree_level'));
        $this->assertSame(['Akademik', 'AI'], $item->tags);
        $this->assertSame('https://itb.ac.id', $item->reference_url);

        $attachment = $item->attachments()->firstOrFail();
        $this->assertFalse($attachment->is_public);
        Storage::disk('local')->assertExists($attachment->file_path);

        $this->actingAs($user)
            ->get(route('master-portfolio.attachments.show', $attachment))
            ->assertOk();
    }

    public function test_submodules_work_through_project_experience_validate_required_fields_and_dates(): void
    {
        $user = User::factory()->create();

        // Education missing degree_level & invalid end_date before start_date
        $this->actingAs($user)
            ->from(route('master-portfolio.category', ['category' => 'education']))
            ->post(route('master-portfolio.items.store'), [
                'category_slug' => 'education',
                'title' => 'Sistem Informasi',
                'organization' => 'Universitas Contoh',
                'start_date' => '2024-01-01',
                'end_date' => '2023-01-01',
                'extra' => [],
            ])
            ->assertSessionHasErrors(['end_date', 'extra.degree_level']);

        // Training & Speaking allows single-day event without end_date
        $this->actingAs($user)
            ->post(route('master-portfolio.items.store'), [
                'category_slug' => 'training-speaking',
                'title' => 'IT Governance – Samora Group',
                'organization' => 'Samora Group',
                'start_date' => '2026-01-15',
                'extra' => [
                    'role' => 'Lead Trainer',
                    'location' => 'Jakarta',
                    'materials' => 'COBIT 2019 & Risk Governance',
                ],
            ])
            ->assertRedirect(route('master-portfolio.category', ['category' => 'training-speaking']));

        // Project Experience ongoing item clears end_date
        $this->actingAs($user)
            ->post(route('master-portfolio.items.store'), [
                'category_slug' => 'project-experience',
                'title' => 'PortoCV Management Platform',
                'organization' => '',
                'start_date' => '2026-02-01',
                'end_date' => '2026-05-01',
                'is_current' => '1',
                'extra' => [
                    'role' => 'Lead Backend Developer',
                    'technologies' => 'Laravel, PostgreSQL, Tailwind CSS',
                    'outcomes' => 'Multi-version CV builder.',
                ],
            ])
            ->assertRedirect(route('master-portfolio.category', ['category' => 'project-experience']));

        $project = PortofolioItem::query()->inCategory('project-experience')->firstOrFail();
        $this->assertTrue($project->is_current);
        $this->assertNull($project->end_date);
    }

    public function test_search_filter_archive_featured_and_user_isolation_work(): void
    {
        Storage::fake('local');
        MasterPortfolioCatalog::ensureSeeded();
        $workCategory = PortofolioCategory::query()->where('slug', 'work-experience')->firstOrFail();

        $owner = User::factory()->create();
        $intruder = User::factory()->create();

        $item = PortofolioItem::query()->create([
            'user_id' => $owner->id,
            'portofolio_category_id' => $workCategory->id,
            'title' => 'Senior Security Architect',
            'organization' => 'PT Cyber Nusantara',
            'start_date' => '2024-03-01',
            'is_current' => true,
            'extra_attributes' => [
                'tags' => ['CyberSecurity', 'ITGovernance'],
                'achievements' => 'Zero-trust rollout',
            ],
            'is_featured' => false,
            'is_active' => true,
        ]);

        $path = Storage::disk('local')->putFile(
            "portfolio-attachments/{$owner->id}/{$item->id}",
            UploadedFile::fake()->create('sk.pdf', 120, 'application/pdf'),
        );

        $attachment = PortofolioAttachment::query()->create([
            'user_id' => $owner->id,
            'portofolio_item_id' => $item->id,
            'title' => 'sk',
            'file_name' => 'sk.pdf',
            'file_path' => $path,
            'mime_type' => 'application/pdf',
            'file_size' => 122880,
            'is_public' => false,
        ]);

        // Intruder cannot edit, archive, feature, delete, or view private attachment
        $this->actingAs($intruder)
            ->get(route('master-portfolio.category', ['category' => 'work-experience', 'edit' => $item->id]))
            ->assertForbidden();
        $this->actingAs($intruder)
            ->patch(route('master-portfolio.items.archive', $item))
            ->assertForbidden();
        $this->actingAs($intruder)
            ->delete(route('master-portfolio.items.destroy', $item))
            ->assertForbidden();
        $this->actingAs($intruder)
            ->get(route('master-portfolio.attachments.show', $attachment))
            ->assertForbidden();

        // Owner toggles featured & archive and filters
        $this->actingAs($owner)->patch(route('master-portfolio.items.featured', $item))->assertRedirect();
        $this->assertTrue($item->fresh()->is_featured);

        $this->actingAs($owner)->patch(route('master-portfolio.items.archive', $item))->assertRedirect();
        $this->assertFalse($item->fresh()->is_active);

        // Consume the archive status flash before checking the record cards themselves.
        $this->actingAs($owner)
            ->get(route('master-portfolio.category', ['category' => 'work-experience']))
            ->assertOk();

        $this->actingAs($owner)
            ->get(route('master-portfolio.category', ['category' => 'work-experience', 'status' => 'active']))
            ->assertDontSee('Senior Security Architect');

        $this->actingAs($owner)
            ->get(route('master-portfolio.category', [
                'category' => 'work-experience',
                'status' => 'archived',
                'tag' => 'CyberSecurity',
                'q' => 'Nusantara',
            ]))
            ->assertSee('Senior Security Architect');

        // Delete removes DB record and file
        $this->actingAs($owner)->delete(route('master-portfolio.items.destroy', $item))->assertRedirect();
        $this->assertDatabaseMissing('portofolio_items', ['id' => $item->id]);
        Storage::disk('local')->assertMissing($path);
    }
}
