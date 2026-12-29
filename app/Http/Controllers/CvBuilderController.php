<?php

namespace App\Http\Controllers;

use App\Models\CvDocument;
use App\Models\CvExport;
use App\Models\PortofolioItem;
use App\Models\User;
use App\Support\MasterPortfolioCatalog;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\View\View;

class CvBuilderController extends Controller
{
    /**
     * Display the My CVs & Published Versions management page using dummy data.
     */
    public function myCvs(Request $request): View
    {
        $cvs = $this->dummyMyCvs();

        $publishedCount = count(array_filter($cvs, static fn (array $item): bool => $item['status'] === 'published'));
        $draftCount = count(array_filter($cvs, static fn (array $item): bool => $item['status'] === 'draft'));
        $archivedCount = count(array_filter($cvs, static fn (array $item): bool => $item['status'] === 'archived'));

        return view('cv.my-cvs', [
            'currentUser' => $this->currentWorkspaceUser($request),
            'stats' => [
                'total_versions' => count($cvs),
                'published_count' => $publishedCount,
                'draft_count' => $draftCount,
                'snapshot_count' => 14,
                'archived_count' => $archivedCount,
            ],
            'statusFlow' => [
                [
                    'step' => '1. Draft',
                    'description' => 'Edit konten & live preview (privat)',
                    'is_highlighted' => false,
                ],
                [
                    'step' => '2. Saved Version',
                    'description' => 'Snapshot tersimpan & siap ekspor PDF',
                    'is_highlighted' => false,
                ],
                [
                    'step' => '3. Published',
                    'description' => 'Versi publik aktif via Public URL',
                    'is_highlighted' => true,
                ],
            ],
            'cvs' => $cvs,
            'defaultBuilderSkeleton' => $this->buildPortfolioBuilderData($request->user(), 'corporate')['builder'],
        ]);
    }

    /**
     * Display the CV Builder workspace connected directly to the user's Master Portfolio.
     */
    public function builder(Request $request): View
    {
        $isNew = $request->boolean('new');
        $isResume = $request->boolean('resume') && ! $isNew;

        $catalog = $this->templateCatalog();
        $defaultTemplate = 'ats-friendly';
        $template = $this->resolveTemplateSlug((string) $request->query('template', $defaultTemplate), $defaultTemplate);

        $templates = [];
        foreach ($this->masterTemplateItems() as $meta) {
            $templates[] = [
                'slug' => $meta['slug'],
                'code' => $meta['code'],
                'name' => $meta['name'],
                'layout_key' => $meta['layout_key'],
                'layout_label' => $meta['layout_label'],
                'default_accent' => $meta['default_accent'],
            ];
        }

        $requestedStep = (int) $request->query('step', 1);
        $activeStep = $isNew ? 1 : max(1, min(7, $requestedStep));

        $portfolioPayload = $this->buildPortfolioBuilderData($request->user(), $template);

        return view('cv.builder', [
            'currentUser' => $this->currentWorkspaceUser($request),
            'cvMeta' => [
                'id' => null,
                'resume_id' => $request->filled('id') ? (string) $request->query('id') : null,
                'title' => '',
                'purpose' => '',
                'public_slug' => '',
                'version' => 'v0.1',
                'status' => 'draft',
                'status_label' => 'Draft',
                'is_new' => $isNew,
                'is_resume' => $isResume,
            ],
            'masterMeta' => $portfolioPayload['master_meta'],
            'steps' => [
                ['number' => 1, 'label' => 'Create New CV'],
                ['number' => 2, 'label' => 'Personal Information'],
                ['number' => 3, 'label' => 'Select Portfolio'],
                ['number' => 4, 'label' => 'Manage Content'],
                ['number' => 5, 'label' => 'Choose Template'],
                ['number' => 6, 'label' => 'Live Preview'],
                ['number' => 7, 'label' => 'Save & Export'],
            ],
            'activeStep' => $activeStep,
            'templates' => $templates,
            'builder' => $portfolioPayload['builder'],
        ]);
    }

    /**
     * Display the CV Templates gallery showing all 6 master templates with live A4 thumbnails.
     */
    public function templates(Request $request): View
    {
        return view('cv.templates', [
            'currentUser' => $this->currentWorkspaceUser($request),
            'templates' => $this->masterTemplateItems(),
        ]);
    }

    /**
     * Display the Published CVs management page for Registered Users.
     */
    public function publishedCvs(Request $request): View
    {
        $currentUser = $this->currentWorkspaceUser($request);
        $published = array_values(array_filter(
            $this->dummyMyCvs(),
            static fn (array $item): bool => $item['status'] === 'published'
        ));

        return view('cv.published-cvs', [
            'currentUser' => $currentUser,
            'displayName' => $currentUser['name'],
            'publishedCvs' => $published,
            'search' => trim((string) $request->query('q', '')),
        ]);
    }

    /**
     * Build the 6 master CV template definitions with live preview states (reused by Admin panel).
     *
     * @return list<array{
     *     slug: string,
     *     code: string,
     *     name: string,
     *     title: string,
     *     layout_key: string,
     *     layout_label: string,
     *     default_accent: string,
     *     description: string,
     *     preview_state: array<string, mixed>,
     * }>
     */
    public function masterTemplateItems(): array
    {
        $descriptions = [
            'ats-friendly' => [
                'layout_key' => '1-kolom',
                'layout_label' => '1 Kolom',
                'description' => '1 kolom bersih dominan hitam-putih untuk lolos pembacaan sistem ATS dan rekrutmen korporat.',
            ],
            'corporate' => [
                'layout_key' => '1-kolom',
                'layout_label' => '1 Kolom',
                'description' => 'Header blok navy formal dengan aksen biru tegas, ideal untuk profesional industri & trainer.',
            ],
            'modern' => [
                'layout_key' => '2-kolom',
                'layout_label' => '2 Kolom',
                'description' => 'Layout 2 kolom dengan sidebar gelap, avatar inisial/foto, kontak, dan keahlian utama.',
            ],
            'academic' => [
                'layout_key' => '1-kolom',
                'layout_label' => '1 Kolom',
                'description' => 'Tipografi serif formal untuk dosen dan peneliti dengan fokus pendidikan, riset, publikasi, dan HKI.',
            ],
            'executive' => [
                'layout_key' => '2-kolom',
                'layout_label' => '2 Kolom',
                'description' => 'Sidebar eksekutif beraksen tegas dengan ringkasan kepemimpinan, kredensial, dan keahlian strategis.',
            ],
            'minimalist' => [
                'layout_key' => '1-kolom',
                'layout_label' => '1 Kolom',
                'default_accent' => '#4f46e5',
                'description' => 'Whitespace lega dan tipografi ringan yang menonjolkan pengalaman serta pencapaian utama.',
            ],
            'crimson-editorial' => [
                'layout_key' => '2-kolom',
                'layout_label' => '2 Kolom',
                'default_accent' => '#8A2432',
                'description' => 'Sidebar burgundy berpotongan diagonal dengan tipografi serif elegan di atas latar krem hangat.',
            ],
            'slate-pill' => [
                'layout_key' => '2-kolom',
                'layout_label' => '2 Kolom',
                'default_accent' => '#3B4754',
                'description' => 'Sidebar kapsul abu-slate dengan foto berbingkai ganda, pita putih, dan heading pill gelap.',
            ],
            'gold-ribbon' => [
                'layout_key' => '1-kolom',
                'layout_label' => '1 Kolom',
                'default_accent' => '#C9AC68',
                'description' => 'Aksen geometris pita navy & emas dengan foto persegi membulat dan blok data pribadi rapi.',
            ],
            'espresso-grid' => [
                'layout_key' => '2-kolom',
                'layout_label' => '2 Kolom',
                'default_accent' => '#46372F',
                'description' => 'Header editorial cokelat espresso dengan band stone hangat, garis tengah tegas, dan timeline.',
            ],
        ];

        $templates = [];
        foreach ($this->templateCatalog() as $slug => $meta) {
            $previewState = $this->dummyBuilderData($slug);
            $cvInfo = $this->dummyCvData($slug);
            $previewState['personal']['full_name'] = $cvInfo['full_name'];
            $previewState['personal']['initials'] = $cvInfo['initials'];
            $previewState['personal']['headline'] = $cvInfo['headline'];
            $previewState['personal']['email'] = $cvInfo['contact']['email'];
            $previewState['personal']['phone'] = $cvInfo['contact']['phone'];
            $previewState['personal']['location'] = $cvInfo['contact']['location'];
            $previewState['personal']['portfolio_url'] = $cvInfo['contact']['portfolio_url'];
            $previewState['summary'] = $cvInfo['summary'] !== '' ? $cvInfo['summary'] : $previewState['summary'];

            if (in_array($slug, ['crimson-editorial', 'slate-pill', 'gold-ribbon', 'espresso-grid'], true)) {
                $previewState['sections'] = $this->previewSectionsFromCvInfo($cvInfo);
                $previewState['extra'] = [
                    'languages' => $cvInfo['languages'] ?? [],
                    'references' => $cvInfo['references'] ?? [],
                    'personal_details' => $cvInfo['personal_details'] ?? [],
                    'social_media' => $cvInfo['social_media'] ?? [],
                ];
            }

            $extra = $descriptions[$slug];
            $templates[] = [
                'slug' => $slug,
                'code' => $meta['code'],
                'name' => Str::before($meta['title'], ' — '),
                'title' => $meta['title'],
                'layout_key' => $extra['layout_key'],
                'layout_label' => $extra['layout_label'],
                'default_accent' => $extra['default_accent'] ?? '#4f46e5',
                'description' => $extra['description'],
                'preview_state' => $previewState,
            ];
        }

        return $templates;
    }

    /**
     * Convert a dummy CV payload into builder-compatible sections for gallery thumbnails (T7-T10).
     *
     * @param  array<string, mixed>  $cvInfo
     * @return list<array<string, mixed>>
     */
    private function previewSectionsFromCvInfo(array $cvInfo): array
    {
        $sections = [
            [
                'key' => 'personal',
                'label' => 'Personal Information',
                'preview_title' => 'Personal Information',
                'type' => 'fields',
                'display' => 'header',
                'enabled' => true,
                'helper' => '',
                'items' => [],
            ],
            [
                'key' => 'summary',
                'label' => 'Professional Summary',
                'preview_title' => 'About Me',
                'type' => 'text',
                'display' => 'text',
                'enabled' => ($cvInfo['summary'] ?? '') !== '',
                'helper' => '',
                'items' => [],
            ],
        ];

        $workItems = [];
        foreach (($cvInfo['experiences'] ?? []) as $i => $exp) {
            $workItems[] = [
                'id' => 'pv-work-'.$i,
                'title' => (string) ($exp['role'] ?? ''),
                'organization' => $exp['organization'] ?? null,
                'year' => (string) ($exp['period'] ?? ''),
                'role' => $exp['location'] ?? null,
                'description' => implode(' · ', $exp['highlights'] ?? []),
                'tag' => 'Pengalaman',
                'selected' => true,
                'override_title' => null,
                'override_description' => null,
            ];
        }
        $sections[] = [
            'key' => 'work-experience',
            'label' => 'Pengalaman Kerja',
            'preview_title' => 'Pengalaman Kerja',
            'type' => 'records',
            'display' => 'list',
            'enabled' => $workItems !== [],
            'helper' => '',
            'items' => $workItems,
        ];

        $eduItems = [];
        foreach (($cvInfo['educations'] ?? []) as $i => $edu) {
            $eduItems[] = [
                'id' => 'pv-edu-'.$i,
                'title' => (string) ($edu['degree'] ?? ''),
                'organization' => $edu['institution'] ?? null,
                'year' => (string) ($edu['period'] ?? ''),
                'role' => null,
                'description' => (string) ($edu['note'] ?? ''),
                'tag' => 'Pendidikan',
                'selected' => true,
                'override_title' => null,
                'override_description' => null,
            ];
        }
        $sections[] = [
            'key' => 'education',
            'label' => 'Pendidikan',
            'preview_title' => 'Pendidikan',
            'type' => 'records',
            'display' => 'list',
            'enabled' => $eduItems !== [],
            'helper' => '',
            'items' => $eduItems,
        ];

        $skillItems = [];
        foreach (($cvInfo['technical_skills'] ?? []) as $i => $skill) {
            $skillItems[] = [
                'id' => 'pv-skill-'.$i,
                'title' => (string) $skill,
                'organization' => null,
                'year' => '',
                'role' => null,
                'description' => '',
                'tag' => 'Keahlian',
                'selected' => true,
                'override_title' => null,
                'override_description' => null,
            ];
        }
        $sections[] = [
            'key' => 'skills-competencies',
            'label' => 'Keahlian & Kompetensi',
            'preview_title' => 'Keahlian',
            'type' => 'records',
            'display' => 'inline',
            'enabled' => $skillItems !== [],
            'helper' => '',
            'items' => $skillItems,
        ];

        $certItems = [];
        foreach (($cvInfo['certifications'] ?? []) as $i => $cert) {
            $certItems[] = [
                'id' => 'pv-cert-'.$i,
                'title' => (string) ($cert['name'] ?? ''),
                'organization' => null,
                'year' => (string) ($cert['year'] ?? ''),
                'role' => null,
                'description' => (string) ($cert['note'] ?? ''),
                'tag' => 'Sertifikasi',
                'selected' => true,
                'override_title' => null,
                'override_description' => null,
            ];
        }
        $sections[] = [
            'key' => 'certifications',
            'label' => 'Sertifikasi',
            'preview_title' => 'Sertifikasi',
            'type' => 'records',
            'display' => 'inline',
            'enabled' => $certItems !== [],
            'helper' => '',
            'items' => $certItems,
        ];

        return $sections;
    }

    /**
     * Resolve current workspace user display metadata without dummy CV author leakage.
     *
     * @return array{name: string, role_label: string}
     */
    private function currentWorkspaceUser(Request $request): array
    {
        $user = $request->user();
        $roleLabel = match ((string) ($user?->role ?? '')) {
            'super_admin' => 'Super Administrator',
            'user' => 'Registered User',
            default => 'Guest',
        };

        return [
            'name' => $user?->name ?? 'Guest',
            'role_label' => $roleLabel,
        ];
    }

    /**
     * Build CV Builder initial state strictly from the authenticated user's Master Portfolio records.
     *
     * @return array{
     *     builder: array{
     *         template: string,
     *         active_section: string,
     *         personal: array{full_name: string, initials: string, headline: string, email: string, phone: string, location: string, portfolio_url: string},
     *         summary: string,
     *         sections: list<array<string, mixed>>,
     *     },
     *     master_meta: array{
     *         has_profile: bool,
     *         total_items: int,
     *         profile_url: string,
     *         portfolio_url: string,
     *     },
     * }
     */
    private function buildPortfolioBuilderData(?User $user, string $template): array
    {
        MasterPortfolioCatalog::ensureSeeded();

        $user?->loadMissing('profile');
        $profile = $user?->profile;

        $personal = $profile !== null
            ? [
                'full_name' => $profile->formatted_name ?: ($profile->full_name ?: ''),
                'initials' => $profile->initials ?: '',
                'avatar_url' => filled($profile->photo_path) ? route('master-portfolio.profile.photo') : '',
                'headline' => $profile->profession ?: '',
                'email' => $profile->email ?: '',
                'phone' => $profile->phone ?: '',
                'location' => $profile->address ?: '',
                'portfolio_url' => $profile->linkedin_url ?: ($profile->website_url ?: ''),
            ]
            : [
                'full_name' => '',
                'initials' => '',
                'avatar_url' => '',
                'headline' => '',
                'email' => '',
                'phone' => '',
                'location' => '',
                'portfolio_url' => '',
            ];

        $summary = $profile?->biography ?: '';

        $itemsBySlug = $user !== null
            ? PortofolioItem::query()
                ->ownedBy($user)
                ->active()
                ->with('category')
                ->latestFirst()
                ->get()
                ->groupBy(fn (PortofolioItem $item): string => (string) ($item->category?->slug ?? ''))
            : collect();

        $sectionSpecs = [
            ['slug' => 'work-experience', 'label' => 'Pengalaman Kerja', 'preview_title' => 'Work Experience', 'display' => 'list'],
            ['slug' => 'education', 'label' => 'Pendidikan', 'preview_title' => 'Education', 'display' => 'list'],
            ['slug' => 'training-speaking', 'label' => 'Pelatihan & Pembicara', 'preview_title' => 'Training & Speaking', 'display' => 'list'],
            ['slug' => 'project-experience', 'label' => 'Pengalaman Proyek', 'preview_title' => 'Project Experience', 'display' => 'list'],
            ['slug' => 'certifications', 'label' => 'Sertifikasi', 'preview_title' => 'Certifications', 'display' => 'inline'],
            ['slug' => 'skills-competencies', 'label' => 'Keahlian & Kompetensi', 'preview_title' => 'Skills & Competencies', 'display' => 'inline'],
            ['slug' => 'teaching-experience', 'label' => 'Pengalaman Mengajar', 'preview_title' => 'Teaching Experience', 'display' => 'list'],
            ['slug' => 'research', 'label' => 'Penelitian', 'preview_title' => 'Research', 'display' => 'list'],
            ['slug' => 'scientific-publications', 'label' => 'Publikasi Ilmiah', 'preview_title' => 'Scientific Publications', 'display' => 'list'],
            ['slug' => 'awards-achievements', 'label' => 'Penghargaan & Prestasi', 'preview_title' => 'Awards & Achievements', 'display' => 'list'],
            ['slug' => 'organization-experience', 'label' => 'Pengalaman Organisasi', 'preview_title' => 'Organization Experience', 'display' => 'list'],
            ['slug' => 'intellectual-property', 'label' => 'HKI / Paten', 'preview_title' => 'Intellectual Property / HKI', 'display' => 'list'],
            ['slug' => 'community-service', 'label' => 'Pengabdian Masyarakat', 'preview_title' => 'Community Service', 'display' => 'list'],
            ['slug' => 'business-entrepreneurship', 'label' => 'Bisnis & Kewirausahaan', 'preview_title' => 'Business & Entrepreneurship', 'display' => 'list'],
            ['slug' => 'professional-references', 'label' => 'Referensi Profesional', 'preview_title' => 'Professional References', 'display' => 'list'],
            ['slug' => 'custom-portfolio', 'label' => 'Portofolio Kustom', 'preview_title' => 'Custom Portfolio', 'display' => 'list'],
        ];

        $sections = [
            [
                'key' => 'personal',
                'label' => 'Personal Information',
                'preview_title' => 'Personal Information',
                'type' => 'fields',
                'display' => 'header',
                'enabled' => true,
                'helper' => 'Data diambil dari profil Master Portfolio. Perubahan di sini hanya berlaku untuk versi CV ini.',
                'items' => [],
            ],
            [
                'key' => 'summary',
                'label' => 'Professional Summary',
                'preview_title' => 'Professional Summary',
                'type' => 'text',
                'display' => 'text',
                'enabled' => true,
                'helper' => 'Tulis ringkasan profesional khusus untuk versi CV ini.',
                'items' => [],
            ],
        ];

        $totalItems = 0;
        $firstPopulatedSlug = null;

        foreach ($sectionSpecs as $spec) {
            $slug = $spec['slug'];
            $mappedItems = $itemsBySlug
                ->get($slug, collect())
                ->map(fn (PortofolioItem $item): array => $this->mapPortfolioItemToBuilderRecord($item, $slug))
                ->values()
                ->all();

            $count = count($mappedItems);
            $totalItems += $count;
            if ($firstPopulatedSlug === null && $count > 0) {
                $firstPopulatedSlug = $slug;
            }

            $sections[] = [
                'key' => $slug,
                'master_slug' => $slug,
                'master_url' => route('master-portfolio.category', ['category' => $slug]),
                'label' => $spec['label'],
                'preview_title' => $spec['preview_title'],
                'type' => 'records',
                'display' => $spec['display'],
                'enabled' => $count > 0,
                'helper' => "Centang record {$spec['label']} dari Master Portfolio yang ingin ditampilkan pada CV ini.",
                'items' => $mappedItems,
            ];
        }

        $hasProfile = $profile !== null && (
            $profile->formatted_name !== ''
            || filled($profile->profession)
            || filled($profile->biography)
            || filled($profile->email)
        );

        return [
            'builder' => [
                'template' => $template,
                'active_section' => $firstPopulatedSlug ?? 'work-experience',
                'personal' => $personal,
                'summary' => $summary,
                'sections' => $sections,
            ],
            'master_meta' => [
                'has_profile' => $hasProfile,
                'total_items' => $totalItems,
                'profile_url' => route('master-portfolio.profile.edit'),
                'portfolio_url' => route('master-portfolio.index'),
            ],
        ];
    }

    /**
     * Map an active Master Portfolio Eloquent item into the CV Builder record schema.
     *
     * @return array<string, mixed>
     */
    private function mapPortfolioItemToBuilderRecord(PortofolioItem $item, string $categorySlug): array
    {
        $role = null;
        foreach (['role', 'teaching_role', 'degree_level', 'author_position', 'proficiency_level', 'ip_type', 'position', 'custom_category'] as $key) {
            $value = $item->extra($key);
            if (is_string($value) && trim($value) !== '') {
                $role = trim($value);
                break;
            }
        }

        $description = '';
        if (filled($item->short_description)) {
            $description = trim((string) $item->short_description);
        } elseif (filled($item->full_description)) {
            $description = Str::limit(trim(strip_tags((string) $item->full_description)), 180);
        } else {
            $skipParts = array_filter([
                $role ? mb_strtolower($role) : null,
                $item->organization ? mb_strtolower(trim((string) $item->organization)) : null,
            ]);
            $filteredParts = array_values(array_filter(
                MasterPortfolioCatalog::subtitlePartsFor($item, $categorySlug),
                static fn (string $part): bool => ! in_array(mb_strtolower(trim($part)), $skipParts, true)
            ));
            $description = implode(' · ', $filteredParts);
        }

        $tags = $item->tags;
        $primaryTag = $tags[0] ?? null;
        if ($primaryTag === null || $primaryTag === '') {
            foreach (['skill_category', 'scheme', 'indexing', 'business_sector', 'custom_category'] as $tagFallbackKey) {
                $fallbackVal = $item->extra($tagFallbackKey);
                if (is_string($fallbackVal) && trim($fallbackVal) !== '') {
                    $primaryTag = trim($fallbackVal);
                    break;
                }
            }
        }

        return [
            'id' => 'mp-'.$item->id,
            'portofolio_item_id' => (int) $item->id,
            'title' => (string) $item->title,
            'organization' => $item->organization ? (string) $item->organization : null,
            'year' => $item->period_label ?: ($item->start_date?->format('Y') ?? $item->end_date?->format('Y') ?? ''),
            'role' => $role,
            'description' => $description,
            'tag' => $primaryTag ?: 'Umum',
            'tags' => $tags,
            'selected' => false,
            'override_title' => null,
            'override_description' => null,
            'featured' => (bool) $item->is_featured,
            'sort_year' => (int) ($item->start_date?->year ?? $item->end_date?->year ?? 0),
        ];
    }

    /**
     * Dummy builder state (sections + sample records) retained only for Master Template gallery previews.
     *
     * @return array{
     *     template: string,
     *     active_section: string,
     *     personal: array{full_name: string, initials: string, headline: string, email: string, phone: string, location: string, portfolio_url: string},
     *     summary: string,
     *     sections: list<array{
     *         key: string,
     *         label: string,
     *         preview_title: string,
     *         type: 'fields'|'text'|'records',
     *         display: 'list'|'inline'|'text'|'header',
     *         enabled: bool,
     *         helper: string,
     *         items: list<array{id: string, title: string, organization: string|null, year: string, role: string|null, description: string, tag: string, selected: bool, override_title: string|null, override_description: string|null}>,
     *     }>,
     * }
     */
    private function dummyBuilderData(string $template): array
    {
        $record = static fn (string $id, string $title, ?string $organization, string $year, ?string $role, string $description, string $tag, bool $selected, ?string $overrideDescription = null): array => [
            'id' => $id,
            'title' => $title,
            'organization' => $organization,
            'year' => $year,
            'role' => $role,
            'description' => $description,
            'tag' => $tag,
            'selected' => $selected,
            'override_title' => null,
            'override_description' => $overrideDescription,
        ];

        return [
            'template' => $template,
            'active_section' => 'training',
            'personal' => [
                'full_name' => 'Ir. Asep Surahmat, M.Kom.',
                'initials' => 'AS',
                'headline' => 'Professional IT Trainer',
                'email' => 'asep.surahmat@institusi.ac.id',
                'phone' => '+62 812-3456-7890',
                'location' => 'Jakarta, Indonesia',
                'portfolio_url' => 'portocv.id/cv/asep-trainer',
            ],
            'summary' => 'Pelatih TI profesional dengan pengalaman lebih dari 12 tahun di bidang IT Governance, Risk Management, dan analitik data korporat.',
            'sections' => [
                [
                    'key' => 'personal',
                    'label' => 'Personal Information',
                    'preview_title' => 'Personal Information',
                    'type' => 'fields',
                    'display' => 'header',
                    'enabled' => true,
                    'helper' => 'Data diambil dari profil Master Portfolio. Perubahan di sini hanya berlaku untuk versi CV ini.',
                    'items' => [],
                ],
                [
                    'key' => 'summary',
                    'label' => 'Professional Summary',
                    'preview_title' => 'Professional Summary',
                    'type' => 'text',
                    'display' => 'text',
                    'enabled' => true,
                    'helper' => 'Tulis ringkasan profesional khusus untuk versi CV ini.',
                    'items' => [],
                ],
                [
                    'key' => 'work',
                    'label' => 'Work Experience',
                    'preview_title' => 'Work Experience',
                    'type' => 'records',
                    'display' => 'list',
                    'enabled' => true,
                    'helper' => 'Centang record dari Master Portfolio yang ingin ditampilkan pada CV ini.',
                    'items' => [
                        $record('work-1', 'Principal IT Governance Consultant', 'Mandiri Konsultan TI', '2021 – Sekarang', null, 'Asesmen COBIT 2019 & ISO 27001', 'Konsultan', true),
                        $record('work-2', 'Dosen & Peneliti', 'Fakultas Ilmu Komputer', '2016 – Sekarang', null, 'Tata Kelola TI & AI Terapan', 'Akademik', true),
                        $record('work-3', 'Senior Security Analyst', 'Mandiri Cyber Lab', '2012 – 2016', null, 'Arsitektur WAF & Zero-Trust', 'Keamanan', false),
                    ],
                ],
                [
                    'key' => 'training',
                    'label' => 'Training Experience',
                    'preview_title' => 'Training Experience',
                    'type' => 'records',
                    'display' => 'list',
                    'enabled' => true,
                    'helper' => 'Centang record dari Master Portfolio yang ingin ditampilkan pada CV ini.',
                    'items' => [
                        $record('training-1', 'IT Governance', 'Samora Group', '2026', 'Lead Trainer', 'Tata kelola TI korporat', 'Governance', true, 'Override deskripsi lokal aktif'),
                        $record('training-2', 'Risk Sharing Forum', 'RU Dumai', '2026', 'Keynote Speaker', 'Manajemen Risiko TI Korporat', 'Risk', true),
                        $record('training-3', 'Power Query Training', null, '2025', 'Corporate Trainer', 'Analitik & Pengolahan Data', 'Data', true),
                        $record('training-4', 'Cyber Security Workshop', null, '2025', 'Instruktur', 'Tidak dipilih untuk versi CV ini', 'Security', false),
                        $record('training-5', 'IT Service Management', null, '2024', 'Trainer', 'Kerangka Kerja ITIL v4', 'Governance', false),
                    ],
                ],
                [
                    'key' => 'certifications',
                    'label' => 'Certifications',
                    'preview_title' => 'Certifications',
                    'type' => 'records',
                    'display' => 'inline',
                    'enabled' => true,
                    'helper' => 'Pilih sertifikasi yang relevan untuk versi CV ini.',
                    'items' => [
                        $record('cert-1', 'COBIT 2019 Foundation', 'ISACA', '2023', null, 'Tata kelola TI enterprise', 'Governance', true),
                        $record('cert-2', 'ISO/IEC 27001 Lead Auditor', 'PECB', '2022', null, 'Audit sistem manajemen keamanan informasi', 'Security', true),
                        $record('cert-3', 'ITIL v4 Foundation', 'Axelos', '2021', null, 'Manajemen layanan TI', 'Governance', true),
                        $record('cert-4', 'CISSP', 'ISC2', '2020', null, 'Keamanan informasi profesional', 'Security', false),
                    ],
                ],
                [
                    'key' => 'skills',
                    'label' => 'Skills',
                    'preview_title' => 'Skills',
                    'type' => 'records',
                    'display' => 'inline',
                    'enabled' => true,
                    'helper' => 'Pilih keahlian utama yang ingin ditonjolkan.',
                    'items' => [
                        $record('skill-1', 'IT Governance', null, '', null, 'COBIT, ITIL, ISO 27001', 'Governance', true),
                        $record('skill-2', 'Risk Management', null, '', null, 'ISO 31000, Risk Register', 'Risk', true),
                        $record('skill-3', 'Power BI & Power Query', null, '', null, 'Analitik data korporat', 'Data', true),
                        $record('skill-4', 'Public Speaking', null, '', null, 'Fasilitasi kelas & forum', 'Soft Skill', false),
                    ],
                ],
                [
                    'key' => 'education',
                    'label' => 'Education',
                    'preview_title' => 'Education',
                    'type' => 'records',
                    'display' => 'inline',
                    'enabled' => true,
                    'helper' => 'Pilih riwayat pendidikan yang ditampilkan.',
                    'items' => [
                        $record('edu-1', 'Magister Ilmu Komputer (M.Kom.)', 'Universitas Indonesia', '2015', null, 'Tata Kelola TI', 'Pascasarjana', true),
                        $record('edu-2', 'Sarjana Teknik Informatika (Ir.)', 'Institut Teknologi Bandung', '2011', null, 'Rekayasa Perangkat Lunak', 'Sarjana', true),
                    ],
                ],
                [
                    'key' => 'publications',
                    'label' => 'Publications',
                    'preview_title' => 'Publications',
                    'type' => 'records',
                    'display' => 'list',
                    'enabled' => false,
                    'helper' => 'Pilih publikasi ilmiah yang ingin ditampilkan.',
                    'items' => [
                        $record('pub-1', 'Leveraging AI in Disaster Management', 'International Journal of Applied AI', '2026', 'Penulis Utama', 'Scopus Q2', 'Jurnal', true),
                        $record('pub-2', 'AI-Based Waste Detection for Smart Cities', 'IEEE Access', '2025', 'Penulis Pendamping', 'Scopus Q1', 'Jurnal', false),
                    ],
                ],
            ],
        ];
    }

    /**
     * Dummy list of user CV versions for My CVs & Published CVs preview.
     *
     * @return list<array{
     *     id: int,
     *     title: string,
     *     headline: string,
     *     public_slug: string|null,
     *     public_url: string|null,
     *     template_name: string,
     *     template_slug: string,
     *     version: string,
     *     status: 'published'|'draft'|'archived',
     *     status_label: string,
     *     needs_sync: bool,
     *     sync_count: int,
     *     is_private: bool,
     * }>
     */
    private function dummyMyCvs(): array
    {
        return [
            [
                'id' => 1,
                'title' => 'CV Akademik 2026',
                'headline' => 'Lecturer & Researcher',
                'public_slug' => 'asep-akademik',
                'public_url' => 'portocv.id/cv/asep-akademik',
                'template_name' => 'Academic',
                'template_slug' => 'academic',
                'version' => 'v1.2',
                'status' => 'published',
                'status_label' => 'Published',
                'needs_sync' => false,
                'sync_count' => 0,
                'is_private' => false,
            ],
            [
                'id' => 2,
                'title' => 'CV Professional Trainer',
                'headline' => 'Professional IT Trainer',
                'public_slug' => 'asep-trainer',
                'public_url' => 'portocv.id/cv/asep-trainer',
                'template_name' => 'Corporate',
                'template_slug' => 'corporate',
                'version' => 'v2.0',
                'status' => 'published',
                'status_label' => 'Published',
                'needs_sync' => false,
                'sync_count' => 0,
                'is_private' => false,
            ],
            [
                'id' => 3,
                'title' => 'CV Technopreneur',
                'headline' => 'Technology Entrepreneur',
                'public_slug' => null,
                'public_url' => null,
                'template_name' => 'Modern',
                'template_slug' => 'modern',
                'version' => 'v0.4',
                'status' => 'draft',
                'status_label' => 'Draft',
                'needs_sync' => true,
                'sync_count' => 2,
                'is_private' => true,
            ],
            [
                'id' => 4,
                'title' => 'CV IT Governance Consultant',
                'headline' => 'IT Governance Advisor',
                'public_slug' => null,
                'public_url' => null,
                'template_name' => 'Executive',
                'template_slug' => 'executive',
                'version' => 'v0.2',
                'status' => 'draft',
                'status_label' => 'Draft',
                'needs_sync' => false,
                'sync_count' => 0,
                'is_private' => true,
            ],
            [
                'id' => 5,
                'title' => 'CV Konsultan Keamanan Siber',
                'headline' => 'Lead CyberSecurity & IT Trainer',
                'public_slug' => 'asep-cybersecurity',
                'public_url' => 'portocv.id/cv/asep-cybersecurity',
                'template_name' => 'ATS Friendly',
                'template_slug' => 'ats-friendly',
                'version' => 'v1.5',
                'status' => 'published',
                'status_label' => 'Published',
                'needs_sync' => false,
                'sync_count' => 0,
                'is_private' => false,
            ],
            [
                'id' => 6,
                'title' => 'CV Ringkas Portofolio 2026',
                'headline' => 'Consultant · Lecturer · IT Trainer',
                'public_slug' => null,
                'public_url' => null,
                'template_name' => 'Minimalist',
                'template_slug' => 'minimalist',
                'version' => 'v0.3',
                'status' => 'draft',
                'status_label' => 'Draft',
                'needs_sync' => false,
                'sync_count' => 0,
                'is_private' => true,
            ],
            [
                'id' => 7,
                'title' => 'CV Hibah Riset Nasional',
                'headline' => 'Principal Investigator AI Governance',
                'public_slug' => null,
                'public_url' => null,
                'template_name' => 'Academic',
                'template_slug' => 'academic',
                'version' => 'v0.1',
                'status' => 'draft',
                'status_label' => 'Draft',
                'needs_sync' => true,
                'sync_count' => 1,
                'is_private' => true,
            ],
            [
                'id' => 8,
                'title' => 'CV Konferensi Nasional 2024',
                'headline' => 'Keynote Speaker & IT Auditor',
                'public_slug' => null,
                'public_url' => null,
                'template_name' => 'Corporate',
                'template_slug' => 'corporate',
                'version' => 'v1.0',
                'status' => 'archived',
                'status_label' => 'Arsip',
                'needs_sync' => false,
                'sync_count' => 0,
                'is_private' => true,
            ],
        ];
    }

    /**
     * Preview a CV template using dummy data or synced builder state.
     */
    public function previewTemplate(Request $request, string $template = 'ats-friendly'): View
    {
        $catalog = $this->templateCatalog();

        abort_unless(array_key_exists($template, $catalog), 404);

        $meta = $catalog[$template];

        if ($request->filled('previewKey') || $request->filled('id')) {
            $previewId = $request->filled('id') ? (string) $request->query('id') : null;
            $fallback = $this->buildPortfolioBuilderData($request->user(), $template)['builder'];
            if ($request->query('cv') === 'new' || ($previewId !== null && str_starts_with($previewId, 'cv_'))) {
                $fallback = $this->emptyNewBuilderState($fallback);
            }

            return view('cv.full-preview', [
                'template' => $template,
                'templateMeta' => $meta,
                'templateCatalog' => $catalog,
                'previewKey' => (string) $request->query('previewKey', 'cv_builder_active_draft'),
                'previewId' => $previewId,
                'previewMode' => $request->query('mode') === 'published' ? 'published' : 'draft',
                'autoPrint' => $request->boolean('print'),
                'cvId' => $request->query('cv') !== 'new' ? $request->query('cv') : null,
                'fallbackBuilder' => $fallback,
            ]);
        }

        $cv = $this->dummyCvData($template);

        $viewName = "cv.templates.{$template}";
        if (! view()->exists($viewName)) {
            $viewName = "cv.templates.{$meta['fallback_view']}";
        }

        return view($viewName, [
            'cv' => $cv,
            'template' => $template,
            'templateMeta' => $meta,
        ]);
    }

    /**
     * Resolve a template query parameter (slug or T1-T6 code) into a catalog slug.
     */
    private function resolveTemplateSlug(string $requested, string $fallback): string
    {
        $catalog = $this->templateCatalog();
        $normalized = strtolower(trim($requested));

        if (array_key_exists($normalized, $catalog)) {
            return $normalized;
        }

        foreach ($catalog as $slug => $meta) {
            if (strtolower($meta['code']) === $normalized) {
                return $slug;
            }
        }

        return $fallback;
    }

    /**
     * Clear personal info, summary, and selected records for a brand-new CV.
     *
     * @param  array<string, mixed>  $builder
     * @return array<string, mixed>
     */
    private function emptyNewBuilderState(array $builder): array
    {
        $builder['personal'] = [
            'full_name' => '',
            'initials' => '',
            'avatar_url' => '',
            'headline' => '',
            'email' => '',
            'phone' => '',
            'location' => '',
            'portfolio_url' => '',
        ];
        $builder['summary'] = '';

        foreach ($builder['sections'] as &$section) {
            if ($section['type'] === 'records') {
                foreach ($section['items'] as &$item) {
                    $item['selected'] = false;
                    $item['override_title'] = null;
                    $item['override_description'] = null;
                }
            }
        }
        unset($section, $item);

        return $builder;
    }

    /**
     * Metadata for available CV templates.
     *
     * @return array<string, array{code: string, title: string, fallback_view: string}>
     */
    private function templateCatalog(): array
    {
        return [
            'ats-friendly' => [
                'code' => 'T1',
                'title' => 'ATS Friendly — 1 Kolom Bersih (Hitam-Putih)',
                'fallback_view' => 'ats-friendly',
            ],
            'corporate' => [
                'code' => 'T2',
                'title' => 'Corporate — Formal Profesional & Header Tegas',
                'fallback_view' => 'corporate',
            ],
            'modern' => [
                'code' => 'T3',
                'title' => 'Modern — 2 Kolom (Sidebar Berwarna + Konten Kanan)',
                'fallback_view' => 'modern',
            ],
            'academic' => [
                'code' => 'T4',
                'title' => 'Academic — Tipografi Serif (Pendidikan, Riset, Publikasi, HKI)',
                'fallback_view' => 'academic',
            ],
            'executive' => [
                'code' => 'T5',
                'title' => 'Executive — Aksen Garis Tebal & Summary Menonjol',
                'fallback_view' => 'executive',
            ],
            'minimalist' => [
                'code' => 'T6',
                'title' => 'Minimalist — Whitespace Lega & Tipografi Ringan',
                'fallback_view' => 'minimalist',
            ],
            'crimson-editorial' => [
                'code' => 'T7',
                'title' => 'Crimson Editorial — 2 Kolom Burgundy Diagonal & Serif',
                'fallback_view' => 'crimson-editorial',
            ],
            'slate-pill' => [
                'code' => 'T8',
                'title' => 'Slate Pill — 2 Kolom Sidebar Kapsul & Pill Gelap',
                'fallback_view' => 'slate-pill',
            ],
            'gold-ribbon' => [
                'code' => 'T9',
                'title' => 'Gold Ribbon — 1 Kolom Geometris Navy & Emas',
                'fallback_view' => 'gold-ribbon',
            ],
            'espresso-grid' => [
                'code' => 'T10',
                'title' => 'Espresso Grid — 2 Kolom Editorial Hangat & Timeline',
                'fallback_view' => 'espresso-grid',
            ],
        ];
    }

    /**
     * Prepare dummy CV payload for the selected template slug.
     *
     * @return array{
     *     full_name: string,
     *     initials: string,
     *     avatar_url: string|null,
     *     headline: string,
     *     contact: array{
     *         email: string,
     *         phone: string,
     *         location: string,
     *         portfolio_url: string,
     *         portfolio_label?: string,
     *         orcid?: string,
     *         sinta_id?: string,
     *     },
     *     summary: string,
     *     experiences: list<array{
     *         role: string,
     *         organization: string,
     *         period: string,
     *         location: string|null,
     *         highlights: list<string>,
     *     }>,
     *     educations: list<array{
     *         degree: string,
     *         institution: string,
     *         period: string,
     *         note: string|null,
     *         display?: string,
     *     }>,
     *     certifications: list<array{
     *         name: string,
     *         year: string|null,
     *     }>,
     *     technical_skills: list<string>,
     *     trainings_speaking: list<string>,
     *     publications?: list<array{
     *         title: string,
     *         year: string,
     *         role: string,
     *         venue: string,
     *         doi: string,
     *     }>,
     *     research_grants?: list<array{
     *         role: string,
     *         title: string,
     *         source: string,
     *         year: string,
     *     }>,
     *     ip_community?: list<string>,
     * }
     */
    private function dummyCvData(string $template): array
    {
        return match ($template) {
            'corporate' => [
                'full_name' => 'Nadia Kusuma, M.T.',
                'initials' => 'NK',
                'avatar_url' => null,
                'headline' => 'Principal Cloud Architect & Enterprise IT Trainer',
                'contact' => [
                    'email' => 'nadia.kusuma@cloud.id',
                    'phone' => '+62 811-9876-5432',
                    'location' => 'Jakarta Selatan',
                    'portfolio_url' => 'portocv.id/p/nadia-kusuma',
                ],
                'summary' => 'Principal Cloud Architect bersertifikasi AWS & GCP dengan pengalaman 10+ tahun membangun infrastruktur perbankan berskala nasional serta melatih lebih dari 1.800 engineer korporasi.',
                'experiences' => [
                    [
                        'role' => 'Principal Cloud Architect',
                        'organization' => 'PT Bank Digital Indonesia',
                        'period' => '2022 – Sekarang',
                        'location' => 'Jakarta',
                        'highlights' => [
                            'Memimpin migrasi core banking ke multi-region Kubernetes dengan uptime 99.99% dan efisiensi biaya 34%.',
                            'Menginisiasi standar Cloud Security Posture Management (CSPM) untuk 45 layanan mikro.',
                        ],
                    ],
                    [
                        'role' => 'Lead DevOps Engineer',
                        'organization' => 'Telkom Enterprise Digital',
                        'period' => '2018 – 2022',
                        'location' => 'Bandung',
                        'highlights' => [
                            'Membangun pipeline CI/CD terotomatisasi bagi 120 developer dengan waktu rilis 4× lebih cepat.',
                        ],
                    ],
                ],
                'educations' => [
                    [
                        'degree' => 'S2 Teknik Informatika',
                        'institution' => 'Institut Teknologi Bandung',
                        'period' => '2016–2018',
                        'note' => null,
                    ],
                ],
                'certifications' => [
                    [
                        'name' => 'AWS Certified Solutions Architect Professional',
                        'year' => null,
                    ],
                    [
                        'name' => 'Google Cloud Architect',
                        'year' => null,
                    ],
                    [
                        'name' => 'CKA Kubernetes',
                        'year' => null,
                    ],
                ],
                'technical_skills' => [
                    'Multi-Region Kubernetes',
                    'AWS',
                    'Google Cloud Platform',
                    'Terraform',
                    'CI/CD Automation',
                    'Cloud Security (CSPM)',
                ],
                'trainings_speaking' => [
                    'Instruktur Utama: Enterprise Cloud Native Workshop (Bank Indonesia, 2025)',
                    'Pembicara: AWS Summit Jakarta — Resilient FinTech Architecture (2024)',
                ],
            ],
            'modern' => [
                'full_name' => 'Ir. Asep Surahmat, M.Kom',
                'initials' => 'AS',
                'avatar_url' => null,
                'headline' => 'Lead CyberSecurity & IT Trainer',
                'contact' => [
                    'email' => 'asep.surahmat@secops.co.id',
                    'phone' => '+62 813-2200-4455',
                    'location' => 'Jakarta, Indonesia',
                    'portfolio_url' => 'portocv.id/p/asep-surahmat',
                    'portfolio_label' => '/p/asep-surahmat',
                ],
                'summary' => 'Konsultan keamanan siber dan IT Trainer dengan 11 tahun pengalaman mengamankan sistem perbankan, e-government, serta melatih 900+ praktisi keamanan informasi.',
                'experiences' => [
                    [
                        'role' => 'Lead Security Consultant',
                        'organization' => 'SecOps Indonesia',
                        'period' => '2021–Kini',
                        'location' => null,
                        'highlights' => [
                            'Mengawal 30+ proyek penetration testing dan red-teaming bank buku 4.',
                            'Menurunkan waktu deteksi insiden SOC sebesar 62% melalui otomasi SOAR.',
                        ],
                    ],
                    [
                        'role' => 'Senior Security Analyst',
                        'organization' => 'Mandiri Cyber Lab',
                        'period' => '2017–2021',
                        'location' => null,
                        'highlights' => [
                            'Merancang arsitektur WAF dan Zero-Trust akses internal bagi 15.000 pegawai.',
                        ],
                    ],
                ],
                'educations' => [
                    [
                        'degree' => 'S1 Teknik Informatika',
                        'institution' => 'Universitas Indonesia',
                        'period' => '2011–2015',
                        'note' => 'Fokus Keamanan Jaringan & Kriptografi Terapan',
                    ],
                ],
                'certifications' => [
                    [
                        'name' => 'CISSP (ISC2)',
                        'year' => null,
                    ],
                    [
                        'name' => 'OSCP Offensive Sec',
                        'year' => null,
                    ],
                    [
                        'name' => 'CEH Master',
                        'year' => null,
                    ],
                    [
                        'name' => 'CISM Governance',
                        'year' => null,
                    ],
                ],
                'technical_skills' => [
                    'Penetration Testing',
                    'Cloud Security AWS',
                    'ISO 27001 Audit',
                    'SOC & SIEM Ops',
                    'Threat Modeling',
                    'Python Security',
                ],
                'trainings_speaking' => [
                    'Proyek Audit ISO 27001 — Kementerian Kominfo (2025)',
                    'Trainer Utama — Bootcamp Cyber Defense BSSN (2024–2025)',
                    'Speaker — ID-SIRTII National Security Forum (2024)',
                ],
            ],
            'academic' => [
                'full_name' => 'Ir. Asep Surahmat, M.Kom.',
                'initials' => 'AS',
                'avatar_url' => null,
                'headline' => 'Lecturer & Researcher · Fakultas Ilmu Komputer',
                'contact' => [
                    'email' => 'asep.surahmat@institusi.ac.id',
                    'phone' => '',
                    'location' => '',
                    'portfolio_url' => '',
                    'orcid' => '0000-0002-1842-9104',
                    'sinta_id' => '6124890',
                ],
                'summary' => '',
                'experiences' => [
                    [
                        'role' => 'Tata Kelola & Audit Sistem Informasi',
                        'organization' => 'Prodi Sistem Informasi',
                        'period' => '2018 – Sekarang',
                        'location' => null,
                        'highlights' => [],
                    ],
                    [
                        'role' => 'Kecerdasan Buatan Terapan & Pembelajaran Mesin',
                        'organization' => 'Prodi Teknik Informatika',
                        'period' => '2020 – Sekarang',
                        'location' => null,
                        'highlights' => [],
                    ],
                ],
                'educations' => [
                    [
                        'degree' => 'Magister Ilmu Komputer (M.Kom.)',
                        'institution' => 'Universitas Indonesia',
                        'period' => '2013 – 2015',
                        'note' => null,
                    ],
                    [
                        'degree' => 'Sarjana Teknik Informatika (Ir.)',
                        'institution' => 'Institut Teknologi Bandung',
                        'period' => '2007 – 2011',
                        'note' => null,
                    ],
                ],
                'certifications' => [],
                'technical_skills' => [],
                'trainings_speaking' => [],
                'publications' => [
                    [
                        'title' => 'Leveraging AI in Disaster Management: A Decision Support Framework',
                        'year' => '2026',
                        'role' => 'Penulis Utama',
                        'venue' => 'International Journal of Applied AI (Scopus Q2)',
                        'doi' => '10.1016/ijai.2026.014',
                    ],
                    [
                        'title' => 'AI-Based Waste Detection and Efficient Classification for Smart Cities',
                        'year' => '2025',
                        'role' => 'Penulis Pendamping',
                        'venue' => 'IEEE Access (Scopus Q1)',
                        'doi' => '10.1109/ACCESS.2025.88412',
                    ],
                ],
                'research_grants' => [
                    [
                        'role' => 'Ketua Peneliti',
                        'title' => 'Model Kesiapan Tata Kelola AI Perguruan Tinggi',
                        'source' => 'Hibah Nasional',
                        'year' => '2025',
                    ],
                    [
                        'role' => 'Anggota Peneliti',
                        'title' => 'Arsitektur Keamanan Data Akademik Terdistribusi',
                        'source' => 'Hibah Institusi',
                        'year' => '2024',
                    ],
                ],
                'ip_community' => [
                    'Hak Cipta Program Komputer: Sistem Manajemen Portofolio Akademik PortoCV (EC0020261420)',
                    'Pendampingan Digitalisasi Tata Kelola Data Pendidikan — Mitra Sekolah Wilayah Jawa Barat (2025)',
                ],
            ],
            'executive' => [
                'full_name' => 'Ir. Asep Surahmat, M.Kom.',
                'initials' => 'AS',
                'avatar_url' => null,
                'headline' => 'IT Governance & Strategy Executive',
                'contact' => [
                    'email' => 'asep.surahmat@institusi.ac.id',
                    'phone' => '+62 812-3456-7890',
                    'location' => 'Jakarta, Indonesia',
                    'portfolio_url' => '',
                ],
                'summary' => 'Penasihat senior tata kelola TI dan transformasi digital yang mendampingi jajaran direksi dalam menyelaraskan investasi teknologi, manajemen risiko, dan kepatuhan regulasi korporat.',
                'experiences' => [
                    [
                        'role' => 'Principal Advisor',
                        'organization' => 'Mandiri Konsultan TI',
                        'period' => '2021 – Sekarang',
                        'location' => null,
                        'highlights' => [
                            'Mengarahkan asesmen kematangan COBIT 2019 & ISO 27001 pada 14 korporasi energi, manufaktur, dan keuangan.',
                            'Mempercepat kesiapan audit kepatuhan TI sebesar 40% melalui standar dokumentasi risiko terpadu.',
                        ],
                    ],
                    [
                        'role' => 'Board & Executive Trainer',
                        'organization' => 'Samora Group & Pertamina RU Dumai',
                        'period' => '2024 – 2026',
                        'location' => null,
                        'highlights' => [
                            'Memfasilitasi forum manajemen risiko siber dan tata kelola operasional TI bagi level VP dan Manajer Senior.',
                        ],
                    ],
                ],
                'educations' => [
                    [
                        'degree' => 'Magister Ilmu Komputer (M.Kom.)',
                        'institution' => 'Universitas Indonesia',
                        'period' => '2015',
                        'note' => null,
                    ],
                    [
                        'degree' => 'Sarjana Teknik Informatika (Ir.)',
                        'institution' => 'Institut Teknologi Bandung',
                        'period' => '2011',
                        'note' => null,
                    ],
                ],
                'certifications' => [
                    [
                        'name' => 'COBIT 2019 Foundation',
                        'year' => null,
                    ],
                    [
                        'name' => 'ISO/IEC 27001 Lead Auditor',
                        'year' => null,
                    ],
                    [
                        'name' => 'ITIL v4 Foundation',
                        'year' => null,
                    ],
                ],
                'technical_skills' => [
                    'Enterprise IT Governance',
                    'Cyber & Risk Advisory',
                    'Digital Transformation',
                    'Board & C-Level Coaching',
                    'Enterprise AI Strategy',
                ],
                'trainings_speaking' => [],
            ],
            'minimalist' => [
                'full_name' => 'Ir. Asep Surahmat, M.Kom.',
                'initials' => 'AS',
                'avatar_url' => null,
                'headline' => 'Consultant · Lecturer · Professional IT Trainer',
                'contact' => [
                    'email' => 'asep.surahmat@institusi.ac.id',
                    'phone' => '',
                    'location' => 'Jakarta, Indonesia',
                    'portfolio_url' => 'portocv.id/cv/asep-surahmat',
                ],
                'summary' => 'Profesional TI multidisiplin yang menggabungkan pengalaman akademik, konsultasi tata kelola TI, dan pelatihan korporat untuk membantu organisasi mencapai kematangan digital secara terukur.',
                'experiences' => [
                    [
                        'role' => 'Principal IT Governance Consultant',
                        'organization' => 'Mandiri Konsultan TI',
                        'period' => '2021 - Sekarang',
                        'location' => null,
                        'highlights' => [
                            'Asesmen tata kelola TI (COBIT 2019), audit keamanan informasi (ISO 27001), dan penyusunan roadmap transformasi digital.',
                        ],
                    ],
                    [
                        'role' => 'Dosen & Peneliti',
                        'organization' => 'Fakultas Ilmu Komputer',
                        'period' => '2016 - Sekarang',
                        'location' => null,
                        'highlights' => [
                            'Pengajaran dan penelitian di bidang Tata Kelola TI, Kecerdasan Buatan Terapan, dan Manajemen Proyek Perangkat Lunak.',
                        ],
                    ],
                ],
                'educations' => [
                    [
                        'degree' => 'M.Kom',
                        'institution' => 'Universitas Indonesia',
                        'period' => '2015',
                        'note' => null,
                        'display' => 'M.Kom, Universitas Indonesia (2015)',
                    ],
                    [
                        'degree' => 'Ir. Teknik Informatika',
                        'institution' => 'ITB',
                        'period' => '2011',
                        'note' => null,
                        'display' => 'Ir. Teknik Informatika ITB (2011)',
                    ],
                ],
                'certifications' => [
                    [
                        'name' => 'COBIT 2019 Foundation',
                        'year' => null,
                    ],
                    [
                        'name' => 'ISO/IEC 27001 Lead Auditor',
                        'year' => null,
                    ],
                    [
                        'name' => 'ITIL v4 Foundation',
                        'year' => null,
                    ],
                ],
                'technical_skills' => [],
                'trainings_speaking' => [
                    'IT Governance Workshop — Samora Group (Lead Trainer, 2026)',
                    'Risk Sharing Forum — Pertamina RU Dumai (Keynote Speaker, 2026)',
                    'Leveraging AI in Disaster Management — International Journal of Applied AI (2026)',
                ],
            ],
            'crimson-editorial' => [
                'full_name' => 'Olivia Wilson',
                'initials' => 'OW',
                'avatar_url' => null,
                'headline' => 'Marketing Manager',
                'contact' => [
                    'email' => 'olivia.wilson@studio.id',
                    'phone' => '+62 812-3456-7890',
                    'location' => 'Jakarta Selatan, Indonesia',
                    'portfolio_url' => 'portocv.id/p/olivia-wilson',
                ],
                'summary' => 'Profesional pemasaran kreatif dengan pengalaman lebih dari 6 tahun dalam pengembangan strategi merek, kampanye digital lintas kanal, dan kepemimpinan tim pertumbuhan bisnis.',
                'experiences' => [
                    [
                        'role' => 'Marketing Manager',
                        'organization' => 'Arowwai Industries',
                        'period' => '2022 – 2025',
                        'location' => 'Jakarta',
                        'highlights' => [
                            'Memimpin strategi pemasaran omnichannel yang meningkatkan retensi pelanggan sebesar 38%.',
                            'Mengelola tim kreatif 12 orang untuk peluncuran produk regional.',
                        ],
                    ],
                    [
                        'role' => 'Brand Strategist',
                        'organization' => 'Ginyard International Co.',
                        'period' => '2020 – 2022',
                        'location' => 'Bandung',
                        'highlights' => [
                            'Menyusun positioning merek dan panduan komunikasi digital terpadu.',
                        ],
                    ],
                ],
                'educations' => [
                    [
                        'degree' => 'S1 Manajemen Bisnis',
                        'institution' => 'Universitas Rimberio',
                        'period' => '2016 – 2020',
                        'note' => null,
                    ],
                ],
                'certifications' => [],
                'technical_skills' => [
                    'Management Skills',
                    'Negotiation',
                    'Critical Thinking',
                    'Leadership',
                    'Digital Marketing',
                ],
                'trainings_speaking' => [],
                'languages' => [
                    'Bahasa Indonesia',
                    'English',
                ],
                'references' => [
                    [
                        'name' => 'Harumi Kobayashi',
                        'role' => 'Salford & Co. / CEO',
                        'phone' => '+62 811-2233-4455',
                        'email' => 'harumi@salford.co',
                    ],
                    [
                        'name' => 'Bailey Dupont',
                        'role' => 'Arowwai Industries / Director',
                        'phone' => '+62 811-9988-7766',
                        'email' => 'bailey@arowwai.co',
                    ],
                ],
            ],
            'slate-pill' => [
                'full_name' => 'Daniel Gallego',
                'initials' => 'DG',
                'avatar_url' => null,
                'headline' => 'Lulusan Baru Arsitektur',
                'contact' => [
                    'email' => 'daniel.gallego@mail.id',
                    'phone' => '+62 812-4567-8900',
                    'location' => 'Bandung, Jawa Barat',
                    'portfolio_url' => 'portocv.id/p/daniel-gallego',
                ],
                'summary' => 'Profesional muda bidang arsitektur dan perancangan infrastruktur dengan pengalaman magang 3 tahun, terbiasa memimpin koordinasi lapangan serta bekerja efektif dalam tim.',
                'experiences' => [
                    [
                        'role' => 'Asisten Arsitek',
                        'organization' => 'PT Fauget Konstruksi',
                        'period' => '2022 – 2025',
                        'location' => 'Bandung',
                        'highlights' => [
                            'Menganalisis data dan memantau kinerja proyek di lapangan.',
                            'Merancang rencana anggaran belanja dan gambar kerja teknis.',
                        ],
                    ],
                    [
                        'role' => 'Drafter Magang',
                        'organization' => 'PT Borcelle Karya',
                        'period' => '2021 – 2022',
                        'location' => 'Jakarta',
                        'highlights' => [
                            'Membangun dan merancang gambar gudang penyimpanan modern.',
                        ],
                    ],
                ],
                'educations' => [
                    [
                        'degree' => 'S1 Arsitektur',
                        'institution' => 'Universitas Fauget',
                        'period' => '2019–2022',
                        'note' => null,
                    ],
                    [
                        'degree' => 'SMA IPA',
                        'institution' => 'SMA Negeri 1 Fauget',
                        'period' => '2016–2019',
                        'note' => null,
                    ],
                ],
                'certifications' => [],
                'technical_skills' => [
                    'Aktif berbahasa Indonesia dan Inggris',
                    'AutoCAD, SketchUp & software desain',
                    'Komunikasi dan presentasi publik',
                ],
                'trainings_speaking' => [],
                'personal_details' => [
                    ['label' => 'Domisili', 'value' => 'Bandung, Jawa Barat'],
                    ['label' => 'Status', 'value' => 'Siap Bekerja'],
                    ['label' => 'Kewarganegaraan', 'value' => 'Indonesia'],
                ],
                'social_media' => [
                    '@danielgallego',
                    'linkedin.com/in/daniel-gallego',
                ],
            ],
            'gold-ribbon' => [
                'full_name' => 'Sebastian Bennett',
                'initials' => 'SB',
                'avatar_url' => null,
                'headline' => 'Lulusan Baru',
                'contact' => [
                    'email' => 'sebastian.bennett@mail.id',
                    'phone' => '+62 813-4567-8901',
                    'location' => 'Surabaya, Indonesia',
                    'portfolio_url' => 'portocv.id/p/sebastian-bennett',
                ],
                'summary' => 'Lulusan baru yang disiplin, komunikatif, dan aktif berorganisasi dengan minat kuat pada administrasi, manajemen proyek, dan kerja kolaboratif.',
                'experiences' => [
                    [
                        'role' => 'Wakil Ketua OSIS',
                        'organization' => 'SMA Fauget',
                        'period' => '2022 – 2024',
                        'location' => 'Surabaya',
                        'highlights' => [
                            'Mengkoordinasikan kegiatan tahunan sekolah bersama 30 pengurus.',
                        ],
                    ],
                    [
                        'role' => 'Ketua Tim Lomba Cerdas Cermat',
                        'organization' => 'Kompetisi Pelajar Regional',
                        'period' => '2023',
                        'location' => 'Surabaya',
                        'highlights' => [],
                    ],
                ],
                'educations' => [
                    [
                        'degree' => 'SMK Rekayasa Perangkat Lunak',
                        'institution' => 'SMK Fauget',
                        'period' => '2022 – 2025',
                        'note' => null,
                    ],
                    [
                        'degree' => 'SMP',
                        'institution' => 'SMP Salford',
                        'period' => '2019 – 2022',
                        'note' => null,
                    ],
                ],
                'certifications' => [],
                'technical_skills' => [
                    'Manajemen Waktu yang Efektif',
                    'Kolaborasi Tim yang Solid',
                    'Pemecahan Masalah Kreatif',
                ],
                'trainings_speaking' => [],
                'personal_details' => [
                    ['label' => 'Alamat', 'value' => 'Surabaya, Jawa Timur'],
                    ['label' => 'Status', 'value' => 'Belum Menikah'],
                    ['label' => 'Kewarganegaraan', 'value' => 'Indonesia'],
                ],
            ],
            'espresso-grid' => [
                'full_name' => 'Calvin Tariga',
                'initials' => 'CT',
                'avatar_url' => null,
                'headline' => 'Ahli Strategi Merek',
                'contact' => [
                    'email' => 'calvin.tariga@studio.co.id',
                    'phone' => '+62 815-7788-9900',
                    'location' => 'Jl. Mangga Muda 17A, Jakarta Selatan',
                    'portfolio_url' => 'portocv.id/p/calvin-tariga',
                ],
                'summary' => 'Profesional pemasaran dengan lebih dari 6 tahun pengalaman dalam pengembangan strategi merek, komunikasi pemasaran, dan pemasaran digital yang berfokus pada pertumbuhan bisnis.',
                'experiences' => [
                    [
                        'role' => 'Ahli Strategi Merek',
                        'organization' => 'Digdaya Komunikasi',
                        'period' => '2020 – 2024',
                        'location' => 'Jakarta',
                        'highlights' => [],
                    ],
                    [
                        'role' => 'Spesialis Pemasaran',
                        'organization' => 'Menyewa Digital',
                        'period' => '2019 – 2020',
                        'location' => 'Jakarta',
                        'highlights' => [],
                    ],
                ],
                'educations' => [
                    [
                        'degree' => 'Magister Manajemen Bisnis',
                        'institution' => 'Universitas Utama Bangsa',
                        'period' => '2014 – 2016',
                        'note' => null,
                    ],
                    [
                        'degree' => 'Sarjana Manajemen Pemasaran',
                        'institution' => 'Universitas Utama Bangsa',
                        'period' => '2011 – 2014',
                        'note' => null,
                    ],
                ],
                'certifications' => [
                    [
                        'name' => 'Sertifikasi Manajemen Merek yang Strategis',
                        'year' => '2023',
                        'note' => 'Program sertifikasi yang berfokus pada pengembangan strategi merek dan penempatan pasar.',
                    ],
                ],
                'technical_skills' => [
                    'Strategi Merek',
                    'Penceritaan Visual yang Menarik',
                    'Pemasaran Media Sosial',
                    'Riset Pasar',
                    'Perencanaan Kampanye',
                ],
                'trainings_speaking' => [],
            ],
            default => [
                'full_name' => 'Dr. Raka Pratama, M.T.',
                'initials' => 'RP',
                'avatar_url' => null,
                'headline' => 'Associate Professor in Artificial Intelligence & CyberSecurity',
                'contact' => [
                    'email' => 'raka.pratama@univ.ac.id',
                    'phone' => '+62 812-3456-7890',
                    'location' => 'Bandung, Indonesia',
                    'portfolio_url' => 'portocv.id/p/dr-raka-pratama',
                ],
                'summary' => 'Akademisi dan praktisi keamanan siber dengan 12 tahun pengalaman riset machine learning, arsitektur cloud zero-trust, 24 publikasi internasional terindeks Scopus Q1, dan 32 pelatihan teknis enterprise.',
                'experiences' => [
                    [
                        'role' => 'Lektor Kepala & Ketua Lab AI Security',
                        'organization' => 'Institut Teknologi Bandung',
                        'period' => '2020 – Sekarang',
                        'location' => 'Bandung',
                        'highlights' => [
                            'Memimpin 14 peneliti mengembangkan sistem deteksi anomali jaringan perbankan berbasis Federated Learning.',
                            'Membimbing 28 tesis pascasarjana dan menghasilkan 24 publikasi jurnal IEEE & Elsevier Q1.',
                        ],
                    ],
                    [
                        'role' => 'Senior CyberSecurity Advisor',
                        'organization' => 'PT FinTech Nusantara',
                        'period' => '2017 – 2020',
                        'location' => 'Jakarta',
                        'highlights' => [
                            'Merancang arsitektur Zero-Trust dan audit kepatuhan ISO 27001 untuk 12 juta pengguna aktif.',
                        ],
                    ],
                ],
                'educations' => [
                    [
                        'degree' => 'Doktor (S3) Teknik Elektro & Informatika',
                        'institution' => 'Institut Teknologi Bandung',
                        'period' => '2018 – 2022',
                        'note' => 'IPK 3.96/4.00',
                    ],
                    [
                        'degree' => 'Magister (S2) Teknik Informatika',
                        'institution' => 'Institut Teknologi Bandung',
                        'period' => '2014 – 2016',
                        'note' => 'Cum Laude',
                    ],
                ],
                'certifications' => [
                    [
                        'name' => 'AWS Solutions Architect Professional',
                        'year' => '2025',
                    ],
                    [
                        'name' => 'CISSP',
                        'year' => '2024',
                    ],
                    [
                        'name' => 'Lead Auditor ISO 27001',
                        'year' => '2023',
                    ],
                ],
                'technical_skills' => [
                    'Python',
                    'PyTorch',
                    'Federated Learning',
                    'Cloud Security',
                    'Kubernetes',
                    'Penetration Testing',
                    'Zero-Trust',
                ],
                'trainings_speaking' => [],
            ],
        };
    }

    /**
     * Download the specified CV as a PDF.
     */
    public function downloadPdf(Request $request, int $cvId)
    {
        $cv = CvDocument::with([
            'user.profile',
            'sections' => fn ($q) => $q->where('is_visible', true),
            'sections.items.portofolioItem',
            'sections.items.override',
        ])
            ->where('user_id', $request->user()->id)
            ->findOrFail($cvId);

        $slug = str($cv->title)->slug()->value();
        $fileName = ($slug !== '' ? $slug : 'cv').'.pdf';

        if (class_exists(CvExport::class)) {
            CvExport::create([
                'cv_document_id' => $cv->id,
                'file_name' => $fileName,
                'exported_at' => now(),
            ]);
        }

        return Pdf::loadView('cv.pdf', compact('cv'))->download($fileName);
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        //
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        //
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        //
    }
}
