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

    public function test_all_17_categories_are_seeded_and_submodules_2_to_17_are_accessible(): void
    {
        $user = User::factory()->create();

        $activeSlugs = MasterPortfolioCatalog::activeItemSlugs();
        $this->assertCount(16, $activeSlugs);

        foreach ($activeSlugs as $slug) {
            $this->actingAs($user)
                ->get(route('master-portfolio.category', ['category' => $slug]))
                ->assertOk();
        }

        $this->assertSame(17, PortofolioCategory::query()->count());
        $this->actingAs($user)->get('/master-portfolio/non-existent-submodule')->assertNotFound();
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

    public function test_submodules_7_to_17_validation_and_crud_work_according_to_pdf(): void
    {
        $user = User::factory()->create();

        // #7 Research: validates required year, scheme, funding, role & stores start_date cleanly
        $this->actingAs($user)
            ->from(route('master-portfolio.category', ['category' => 'research']))
            ->post(route('master-portfolio.items.store'), [
                'category_slug' => 'research',
                'title' => 'Riset Tanpa Tahun',
                'year' => '1800',
                'extra' => [],
            ])
            ->assertSessionHasErrors(['year', 'extra.scheme', 'extra.funding', 'extra.role']);

        $this->actingAs($user)->post(route('master-portfolio.items.store'), [
            'category_slug' => 'research',
            'title' => 'Zero-Trust Cloud Security',
            'organization' => 'LPPM',
            'year' => '2025',
            'extra' => [
                'scheme' => 'PDUPT',
                'funding' => 'Kemendikbudristek',
                'role' => 'Ketua Peneliti',
            ],
        ])->assertRedirect(route('master-portfolio.category', ['category' => 'research']));

        $research = PortofolioItem::query()->inCategory('research')->firstOrFail();
        $this->assertSame(2025, $research->start_date?->year);

        // #8 Scientific Publications: DOI, indexing, author_position, URL
        $this->actingAs($user)->post(route('master-portfolio.items.store'), [
            'category_slug' => 'scientific-publications',
            'title' => 'Federated Learning for Banking Networks',
            'organization' => 'IEEE TIFS',
            'year' => '2026',
            'reference_url' => 'doi.org/10.1109/TIFS.2026.01',
            'extra' => [
                'author_position' => 'Penulis Pertama',
                'indexing' => 'Scopus Q1',
                'doi' => '10.1109/TIFS.2026.01',
            ],
        ])->assertRedirect(route('master-portfolio.category', ['category' => 'scientific-publications']));

        // #9 Community Service
        $this->actingAs($user)->post(route('master-portfolio.items.store'), [
            'category_slug' => 'community-service',
            'title' => 'Pendampingan Keamanan Data UMKM',
            'organization' => 'Dinas Koperasi',
            'year' => '2025',
            'extra' => [
                'role' => 'Ketua Pelaksana',
                'output' => 'Modul pelatihan & 40 UMKM terverifikasi',
            ],
        ])->assertRedirect(route('master-portfolio.category', ['category' => 'community-service']));

        // #10 Certifications (lifetime validity via is_current)
        $this->actingAs($user)->post(route('master-portfolio.items.store'), [
            'category_slug' => 'certifications',
            'title' => 'COBIT 2019 Foundation',
            'organization' => 'ISACA',
            'start_date' => '2025-05-01',
            'is_current' => '1',
            'extra' => ['credential_number' => 'CERT-88412'],
        ])->assertRedirect(route('master-portfolio.category', ['category' => 'certifications']));

        // #11 Skills & Competencies (no dates & no organization required)
        $this->actingAs($user)->post(route('master-portfolio.items.store'), [
            'category_slug' => 'skills-competencies',
            'title' => 'IT Governance & Risk Management',
            'extra' => [
                'skill_category' => 'IT Governance',
                'proficiency_level' => 'Ahli (Expert)',
            ],
        ])->assertRedirect(route('master-portfolio.category', ['category' => 'skills-competencies']));

        $skill = PortofolioItem::query()->inCategory('skills-competencies')->firstOrFail();
        $this->assertNull($skill->start_date);
        $this->assertNull($skill->organization);

        // #12 Awards & Achievements
        $this->actingAs($user)->post(route('master-portfolio.items.store'), [
            'category_slug' => 'awards-achievements',
            'title' => 'Best Paper Award',
            'organization' => 'IEEE Indonesia',
            'year' => '2025',
            'extra' => ['level' => 'Internasional'],
        ])->assertRedirect(route('master-portfolio.category', ['category' => 'awards-achievements']));

        // #13 Organization Experience
        $this->actingAs($user)->post(route('master-portfolio.items.store'), [
            'category_slug' => 'organization-experience',
            'title' => 'Ketua Bidang Riset',
            'organization' => 'APTIKOM',
            'start_date' => '2023-01-01',
            'is_current' => '1',
            'extra' => ['responsibilities' => 'Koordinasi forum riset nasional'],
        ])->assertRedirect(route('master-portfolio.category', ['category' => 'organization-experience']));

        // #14 Intellectual Property / HKI
        $this->actingAs($user)->post(route('master-portfolio.items.store'), [
            'category_slug' => 'intellectual-property',
            'title' => 'Sistem Manajemen Portofolio PortoCV',
            'organization' => 'DJKI Kemenkumham',
            'year' => '2026',
            'extra' => [
                'ip_type' => 'Hak Cipta',
                'registration_number' => 'EC00202612345',
            ],
        ])->assertRedirect(route('master-portfolio.category', ['category' => 'intellectual-property']));

        // #15 Business & Entrepreneurship (dates optional)
        $this->actingAs($user)->post(route('master-portfolio.items.store'), [
            'category_slug' => 'business-entrepreneurship',
            'title' => 'PT Solusi Digital Nusantara',
            'extra' => [
                'business_sector' => 'Teknologi Informasi',
                'role' => 'Founder & CEO',
                'products_services' => 'SaaS & Konsultansi TI',
            ],
        ])->assertRedirect(route('master-portfolio.category', ['category' => 'business-entrepreneurship']));

        // #16 Professional References (no dates required)
        $this->actingAs($user)->post(route('master-portfolio.items.store'), [
            'category_slug' => 'professional-references',
            'title' => 'Dr. Budi Santoso, M.T.',
            'organization' => 'PT Samora Group',
            'extra' => [
                'position' => 'Direktur TI',
                'contact' => 'budi@samora.co.id',
                'relationship' => 'Atasan Langsung',
            ],
        ])->assertRedirect(route('master-portfolio.category', ['category' => 'professional-references']));

        // #17 Custom Portfolio + update check on Research year
        $this->actingAs($user)->post(route('master-portfolio.items.store'), [
            'category_slug' => 'custom-portfolio',
            'title' => 'Peer Reviewer IEEE Access',
            'organization' => 'IEEE',
            'extra' => [
                'custom_category' => 'Reviewer Jurnal',
                'additional_info' => 'Meninjau 6 naskah riset keamanan informasi.',
            ],
        ])->assertRedirect(route('master-portfolio.category', ['category' => 'custom-portfolio']));

        $this->actingAs($user)->put(route('master-portfolio.items.update', $research), [
            'category_slug' => 'research',
            'title' => 'Zero-Trust Cloud Security v2',
            'organization' => 'LPPM',
            'year' => '2026',
            'extra' => [
                'scheme' => 'PDUPT',
                'funding' => 'Kemendikbudristek',
                'role' => 'Ketua Peneliti',
            ],
        ])->assertRedirect(route('master-portfolio.category', ['category' => 'research']));

        $this->assertSame(2026, $research->fresh()->start_date?->year);
        $this->assertSame('Zero-Trust Cloud Security v2', $research->fresh()->title);
    }
}
