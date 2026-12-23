<?php

namespace App\Http\Controllers;

use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Illuminate\View\View;

class PublicCvController extends Controller
{
    /**
<<<<<<< HEAD
     * Reserved path segments that are never valid CV slugs on their own.
     *
     * @var list<string>
     */
    private const RESERVED_SLUGS = [
        'cv',
        'p',
        'public',
        'public-visitor',
        'akses-publik',
    ];

    /**
     * Preset slugs mapped to the Academic A4 snapshot.
     *
     * @var list<string>
     */
    private const ACADEMIC_SLUGS = [
        'asep-surahmat-akademik',
        'asep-surahmat-akademik-2026',
        'asep-akademik',
    ];

    /**
     * Preset slugs mapped to the Corporate IT Trainer A4 snapshot.
     *
     * @var list<string>
     */
    private const TRAINER_SLUGS = [
        'asep-surahmat-trainer',
        'asep-trainer',
        'asep-surahmat',
    ];

    /**
     * Display the dedicated Public Visitor access portal.
     */
    public function portal(Request $request): View
    {
        return view('cv.public-portal', [
            'samplePublicCvs' => $this->defaultPublishedDirectory(),
            'prefillQuery' => trim((string) $request->query('q', '')),
=======
     * Render the Public Visitor access page (open CV by URL or code).
     */
    public function visitorAccess(): View
    {
        return view('public.visitor-access', [
            'sampleLinks' => [
                [
                    'title' => 'CV Akademik 2026 — Ir. Asep Surahmat, M.Kom.',
                    'url_label' => 'portocv.id/cv/asep-surahmat-akademik',
                    'slug' => 'asep-surahmat-akademik',
                ],
                [
                    'title' => 'CV IT Trainer — Ir. Asep Surahmat, M.Kom.',
                    'url_label' => 'portocv.id/cv/asep-surahmat-trainer',
                    'slug' => 'asep-surahmat-trainer',
                ],
            ],
>>>>>>> 1e6dfa5 (test)
        ]);
    }

    /**
<<<<<<< HEAD
     * Parse any pasted URL, prefixed path, or bare slug and redirect to /cv/{slug}.
     */
    public function openByQuery(Request $request): RedirectResponse
    {
        $raw = trim((string) $request->query('q', ''));
        $slug = self::extractSlug($raw);

        if ($slug === '') {
            return redirect()
                ->route('public-visitor')
                ->withInput(['q' => $raw])
                ->withErrors([
                    'q' => 'Masukkan tautan atau kode slug CV publik yang valid, misalnya asep-surahmat-akademik.',
                ]);
        }

        return redirect()->route('cv.public', ['slug' => $slug]);
    }

    /**
     * Extract the final clean CV slug from a URL, prefixed path, or encoded string.
     */
    public static function extractSlug(string $raw): string
    {
        $value = trim($raw);
        if ($value === '') {
            return '';
        }

        for ($i = 0; $i < 2; $i++) {
            if (! str_contains($value, '%')) {
                break;
            }
            $decoded = urldecode($value);
            if ($decoded === $value) {
                break;
            }
            $value = trim($decoded);
        }

        $value = str_replace('\\', '/', $value);

        // Strip fragment (#...) and query string (?...)
        $value = preg_split('/[#?]/', $value, 2)[0] ?? '';
        $value = trim($value);
        if ($value === '') {
            return '';
        }

        if (preg_match('#^https?://[^/]+(/.*)?$#i', $value, $matches) === 1) {
            $value = $matches[1] ?? '';
        } elseif (preg_match('#^(?:localhost|(?:[a-z0-9-]+\.)+[a-z]{2,}|\d{1,3}(?:\.\d{1,3}){3})(?::\d+)?(/.*)?$#i', $value, $matches) === 1) {
            $value = $matches[1] ?? '';
        }

        $segments = array_values(array_filter(
            array_map('trim', explode('/', $value)),
            static fn (string $segment): bool => $segment !== ''
        ));

        if ($segments === []) {
            return '';
        }

        if (count($segments) > 1 && strtolower((string) end($segments)) === 'pdf') {
            array_pop($segments);
        }

        $candidate = trim((string) end($segments));
        if (
            $candidate === ''
            || in_array(strtolower($candidate), self::RESERVED_SLUGS, true)
            || str_contains($candidate, '.')
        ) {
            return '';
        }

        return $candidate;
=======
     * Resolve a pasted public CV URL or slug code and redirect to its snapshot page.
     */
    public function openFromInput(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'target' => ['required', 'string', 'max:255'],
        ], [
            'target.required' => 'Masukkan tautan atau kode CV publik terlebih dahulu.',
        ]);

        $raw = trim($validated['target']);
        $path = parse_url(str_contains($raw, '://') ? $raw : 'https://placeholder.local/'.ltrim($raw, '/'), PHP_URL_PATH);
        $segments = array_values(array_filter(explode('/', (string) $path)));
        $slug = end($segments) ?: '';
        $safeSlug = str($slug)->slug()->value();

        if ($safeSlug === '') {
            return back()
                ->withInput()
                ->withErrors(['target' => 'Format tautan atau kode CV publik tidak valid.']);
        }

        return redirect()->route('cv.public', ['slug' => $safeSlug]);
    }

    /**
     * Render the Public Visitor Directory of published professional profiles.
     */
    public function directory(Request $request): View
    {
        $search = trim((string) $request->query('q', ''));
        $activeCategory = strtolower(trim((string) $request->query('category', 'all')));

        $filters = [
            ['key' => 'all', 'label' => 'Semua (142)'],
            ['key' => 'akademik', 'label' => 'Akademik'],
            ['key' => 'it-trainer', 'label' => 'IT Trainer'],
            ['key' => 'technopreneur', 'label' => 'Technopreneur'],
            ['key' => 'it-governance', 'label' => 'IT Governance'],
        ];

        $validFilterKeys = array_column($filters, 'key');
        if (! in_array($activeCategory, $validFilterKeys, true)) {
            $activeCategory = 'all';
        }

        $allProfiles = $this->directoryProfiles();

        $profiles = array_values(array_filter($allProfiles, function (array $profile) use ($search, $activeCategory): bool {
            if ($activeCategory !== 'all' && ! in_array($activeCategory, $profile['categories'], true)) {
                return false;
            }

            if ($search === '') {
                return true;
            }

            $haystack = mb_strtolower(implode(' ', [
                $profile['name'],
                $profile['role'],
                $profile['bio'],
                implode(' ', $profile['tags']),
            ]));

            return str_contains($haystack, mb_strtolower($search));
        }));

        return view('public.directory', [
            'search' => $search,
            'activeCategory' => $activeCategory,
            'filters' => $filters,
            'profiles' => $profiles,
            'totalPublicCvs' => 142,
        ]);
>>>>>>> 1e6dfa5 (test)
    }

    /**
     * Render the public read-only CV snapshot page.
     */
    public function show(string $slug): View|RedirectResponse
    {
        if (str_contains(urldecode($slug), '/')) {
            $canonical = self::extractSlug($slug);
            if ($canonical !== '' && $canonical !== $slug) {
                return redirect()->route('cv.public', ['slug' => $canonical]);
            }
        }

        $cleanSlug = trim($slug) !== '' ? trim($slug) : 'asep-surahmat-trainer';

        return view('cv.public-visitor', [
            'slug' => $cleanSlug,
            'cv' => $this->snapshotForSlug($cleanSlug),
            'isPreset' => $this->isPresetSlug($cleanSlug),
        ]);
    }

    /**
     * Download the public CV snapshot as an A4 PDF file.
     */
    public function downloadPdf(string $slug): Response
    {
        $cv = $this->snapshotForSlug($slug);
        $safeSlug = str($slug)->slug()->value() ?: 'asep-surahmat-trainer';

        return Pdf::loadView('cv.public-pdf', [
            'cv' => $cv,
        ])->setPaper('a4', 'portrait')->download("cv-{$safeSlug}-{$cv['version']}.pdf");
    }

    /**
     * Default directory entries displayed on the Public Visitor portal.
     *
     * @return list<array{title: string, slug: string, display_url: string, template_name: string, version: string}>
     */
    private function defaultPublishedDirectory(): array
    {
        return [
            [
                'title' => 'CV Akademik 2026 — Ir. Asep Surahmat, M.Kom.',
                'slug' => 'asep-surahmat-akademik',
                'display_url' => 'portocv.id/cv/asep-surahmat-akademik',
                'template_name' => 'Academic A4',
                'version' => 'v1.2',
            ],
            [
                'title' => 'CV IT Trainer — Ir. Asep Surahmat, M.Kom.',
                'slug' => 'asep-surahmat-trainer',
                'display_url' => 'portocv.id/cv/asep-surahmat-trainer',
                'template_name' => 'Corporate A4',
                'version' => 'v2.0',
            ],
        ];
    }

    private function isPresetSlug(string $slug): bool
    {
        $normalized = strtolower(trim($slug));

        return in_array($normalized, self::ACADEMIC_SLUGS, true)
            || in_array($normalized, self::TRAINER_SLUGS, true);
    }

    /**
     * Build the public CV snapshot payload.
     *
     * @return array{
     *     slug: string,
     *     display_url: string,
     *     version: string,
     *     status_label: string,
     *     updated_at: string,
     *     template_name: string,
     *     full_name: string,
     *     headline: string,
     *     contact_line: string,
     *     summary: string,
     *     experiences: list<array{title: string, detail: string, year: string}>,
     *     certifications_education: list<string>,
     *     attachments: list<array{name: string, size: string}>,
     * }
     */
    /**
     * Featured profiles displayed on the Public Visitor Directory page.
     *
     * @return list<array{
     *     initials: string,
     *     name: string,
     *     role: string,
     *     bio: string,
     *     metrics: string,
     *     tags: list<string>,
     *     categories: list<string>,
     *     slug: string,
     *     is_primary: bool,
     * }>
     */
    private function directoryProfiles(): array
    {
        return [
            [
                'initials' => 'AS',
                'name' => 'Ir. Asep Surahmat, M.Kom.',
                'role' => 'Dosen & Professional IT Trainer',
                'bio' => 'Pengajar, peneliti, dan pelatih korporat dengan fokus IT Governance, kecerdasan buatan, dan manajemen proyek TI.',
                'metrics' => '128 Portofolio · 3 CV Publik · 15 Sertifikasi',
                'tags' => ['Akademik', 'IT Governance', 'AI'],
                'categories' => ['akademik', 'it-trainer', 'it-governance'],
                'slug' => 'asep-surahmat-trainer',
                'is_primary' => true,
            ],
            [
                'initials' => 'NK',
                'name' => 'Dr. Nadia Kusuma, M.T.',
                'role' => 'Peneliti Keamanan Siber',
                'bio' => 'Peneliti dan auditor keamanan informasi dengan pengalaman implementasi ISO 27001 dan publikasi jurnal terindeks Scopus.',
                'metrics' => '94 Portofolio · 2 CV Publik · 11 Sertifikasi',
                'tags' => ['Cyber Security', 'Publikasi'],
                'categories' => ['akademik', 'it-governance'],
                'slug' => 'nadia-kusuma-cyber',
                'is_primary' => false,
            ],
            [
                'initials' => 'BS',
                'name' => 'Budi Santoso, M.B.A.',
                'role' => 'Technopreneur & Konsultan TI',
                'bio' => 'Pendiri perusahaan produk digital dan konsultan transformasi sistem informasi enterprise di sektor manufaktur dan energi.',
                'metrics' => '62 Portofolio · 2 CV Publik · 8 Sertifikasi',
                'tags' => ['Technopreneur', 'Proyek'],
                'categories' => ['technopreneur'],
                'slug' => 'budi-santoso-technopreneur',
                'is_primary' => false,
            ],
        ];
    }

    private function snapshotForSlug(string $slug): array
    {
        $cleanSlug = trim($slug) !== '' ? trim($slug) : 'asep-surahmat-trainer';
        $normalized = strtolower($cleanSlug);

        if (in_array($normalized, self::ACADEMIC_SLUGS, true)) {
            return [
                'slug' => $cleanSlug,
                'display_url' => "portocv.id/cv/{$cleanSlug}",
                'version' => 'v1.2',
                'status_label' => 'Aktif (Publik)',
                'updated_at' => '18 Des 2026',
                'template_name' => 'Academic A4',
                'full_name' => 'Ir. Asep Surahmat, M.Kom.',
                'headline' => 'LECTURER & RESEARCHER · FAKULTAS ILMU KOMPUTER',
                'contact_line' => 'asep.surahmat@institusi.ac.id · ORCID: 0000-0002-1842-9104 · SINTA ID: 6124890',
                'summary' => 'Dosen dan peneliti di bidang tata kelola TI, kecerdasan buatan terapan, dan keamanan informasi akademik dengan rekam jejak publikasi internasional bereputasi serta hibah penelitian nasional.',
                'experiences' => [
                    [
                        'title' => 'Leveraging AI in Disaster Management: A Decision Support Framework',
                        'detail' => 'Penulis Utama · International Journal of Applied AI (Scopus Q2) · DOI: 10.1016/ijai.2026.014',
                        'year' => '2026',
                    ],
                    [
                        'title' => 'Model Kesiapan Tata Kelola AI Perguruan Tinggi',
                        'detail' => 'Ketua Peneliti · Hibah Penelitian Nasional bidang tata kelola dan audit sistem informasi.',
                        'year' => '2025',
                    ],
                    [
                        'title' => 'AI-Based Waste Detection and Efficient Classification for Smart Cities',
                        'detail' => 'Penulis Pendamping · IEEE Access (Scopus Q1) · DOI: 10.1109/ACCESS.2025.88412',
                        'year' => '2025',
                    ],
                ],
                'certifications_education' => [
                    'Magister Ilmu Komputer (M.Kom.) Universitas Indonesia (2013–2015) · Sarjana Teknik Informatika (Ir.) ITB (2007–2011)',
                    'Hak Cipta Program Komputer: Sistem Manajemen Portofolio Akademik PortoCV (EC0020261420)',
                ],
                'attachments' => [
                    [
                        'name' => 'LOA_IJAI_Disaster_Management_2026.pdf',
                        'size' => '1.1 MB',
                    ],
                ],
            ];
        }

        if (in_array($normalized, self::TRAINER_SLUGS, true)) {
            return [
                'slug' => $cleanSlug,
                'display_url' => "portocv.id/p/{$cleanSlug}",
                'version' => 'v2.0',
                'status_label' => 'Aktif (Publik)',
                'updated_at' => '16 Des 2026',
                'template_name' => 'Corporate A4',
                'full_name' => 'Ir. Asep Surahmat, M.Kom.',
                'headline' => 'PROFESSIONAL IT TRAINER & GOVERNANCE ADVISOR',
                'contact_line' => 'asep.surahmat@institusi.ac.id · +62 812-3456-7890 · Jakarta, Indonesia · linkedin.com/in/asepsurahmat',
                'summary' => 'Pelatih TI korporat dan konsultan tata kelola TI yang berpengalaman lebih dari 12 tahun dalam implementasi COBIT 2019, manajemen risiko teknologi informasi, serta analitik data bisnis untuk organisasi enterprise.',
                'experiences' => [
                    [
                        'title' => 'IT Governance Framework — Samora Group',
                        'detail' => 'Lead Trainer · Lokakarya penyelarasan strategi TI dan asesmen kinerja COBIT 2019 bagi 35 manajer TI.',
                        'year' => '2026',
                    ],
                    [
                        'title' => 'Risk Sharing Forum — Pertamina RU Dumai',
                        'detail' => 'Keynote Speaker · Mitigasi risiko keamanan informasi dan kontinuitas operasional infrastruktur kritikal.',
                        'year' => '2026',
                    ],
                    [
                        'title' => 'Power Query & Data Analytics Training — Korporat Bandung',
                        'detail' => 'Corporate Trainer · Otomasi pelaporan dan pemodelan data bisnis untuk tim keuangan & operasional.',
                        'year' => '2025',
                    ],
                ],
                'certifications_education' => [
                    'COBIT 2019 Foundation (ISACA) · ISO/IEC 27001 Lead Auditor (BSI) · ITIL v4 Foundation (AXELOS)',
                    'Magister Ilmu Komputer (M.Kom.) Universitas Indonesia (2015) · Ir. Teknik Informatika ITB (2011)',
                ],
                'attachments' => [
                    [
                        'name' => 'LOA_IJAI_Disaster_Management_2026.pdf',
                        'size' => '1.1 MB',
                    ],
                ],
            ];
        }

        $prettyTitle = str($cleanSlug)->replace(['-', '_'], ' ')->title()->value();

        $presets = [
            'asep-surahmat-akademik' => [
                'version' => 'v1.2',
                'template_name' => 'Academic A4',
                'full_name' => 'Ir. Asep Surahmat, M.Kom.',
                'headline' => 'LECTURER & RESEARCHER',
                'summary' => 'Akademisi dan peneliti bidang kecerdasan buatan, tata kelola TI, dan keamanan informasi dengan fokus pengajaran perguruan tinggi, riset terapan, dan publikasi ilmiah.',
                'experiences' => [
                    [
                        'title' => 'Leveraging AI in Disaster Management',
                        'detail' => 'Scientific Publication · Penelitian penerapan kecerdasan buatan untuk mitigasi dan respons bencana.',
                        'year' => '2026',
                    ],
                    [
                        'title' => 'Manajemen Keamanan Informasi',
                        'detail' => 'Teaching Experience · Dosen pengampu mata kuliah S1 Teknik Informatika.',
                        'year' => '2025',
                    ],
                ],
                'certifications_education' => [
                    'Magister Ilmu Komputer (M.Kom.) Universitas Indonesia (2015) · Ir. Teknik Informatika ITB (2011)',
                    'COBIT 2019 Foundation (ISACA) · ISO/IEC 27001 Lead Auditor (BSI)',
                ],
            ],
            'nadia-kusuma-cyber' => [
                'version' => 'v1.4',
                'template_name' => 'Academic A4',
                'full_name' => 'Dr. Nadia Kusuma, M.T.',
                'headline' => 'PENELITI KEAMANAN SIBER & AUDITOR ISO 27001',
                'contact_line' => 'nadia.kusuma@kampus.ac.id · Jakarta, Indonesia',
                'summary' => 'Peneliti dan auditor keamanan informasi dengan pengalaman implementasi ISO 27001 dan publikasi jurnal terindeks Scopus.',
                'experiences' => [
                    [
                        'title' => 'Implementasi ISO/IEC 27001:2022',
                        'detail' => 'Lead Auditor · Asesmen kepatuhan keamanan informasi dan penguatan tata kelola siber organisasi.',
                        'year' => '2026',
                    ],
                    [
                        'title' => 'Publikasi Jurnal Terindeks Scopus',
                        'detail' => 'Penulis Utama · Riset deteksi ancaman siber dan keamanan infrastruktur kritis.',
                        'year' => '2025',
                    ],
                ],
                'certifications_education' => [
                    'ISO/IEC 27001 Lead Auditor · 11 Sertifikasi Keamanan Informasi',
                    'Doktor (Dr.) & Magister Teknik (M.T.) bidang Keamanan Siber',
                ],
                'attachments' => [
                    [
                        'name' => 'Ringkasan_Publikasi_Scopus_2026.pdf',
                        'size' => '840 KB',
                    ],
                ],
            ],
            'budi-santoso-technopreneur' => [
                'version' => 'v1.1',
                'template_name' => 'Modern A4',
                'full_name' => 'Budi Santoso, M.B.A.',
                'headline' => 'TECHNOPRENEUR & KONSULTAN TI',
                'contact_line' => 'budi.santoso@teknologi.co.id · Bandung, Indonesia',
                'summary' => 'Pendiri perusahaan produk digital dan konsultan transformasi sistem informasi enterprise di sektor manufaktur dan energi.',
                'experiences' => [
                    [
                        'title' => 'Transformasi Sistem Informasi Enterprise',
                        'detail' => 'Lead Consultant · Perancangan ulang arsitektur aplikasi dan integrasi operasional sektor manufaktur.',
                        'year' => '2026',
                    ],
                    [
                        'title' => 'Pengembangan Produk Digital B2B',
                        'detail' => 'Founder · Pembangunan platform analitik dan otomasi bisnis untuk klien sektor energi.',
                        'year' => '2025',
                    ],
                ],
                'certifications_education' => [
                    'Master of Business Administration (M.B.A.) · 8 Sertifikasi Manajemen Proyek & TI',
                ],
                'attachments' => [
                    [
                        'name' => 'Portofolio_Produk_Digital_2026.pdf',
                        'size' => '1.4 MB',
                    ],
                ],
            ],
        ];

        $default = [
            'slug' => $cleanSlug,
            'display_url' => "portocv.id/cv/{$cleanSlug}",
            'version' => 'v1.0',
            'status_label' => 'Aktif (Publik)',
            'updated_at' => now()->format('d M Y'),
            'template_name' => 'Corporate A4',
            'full_name' => $prettyTitle !== '' ? $prettyTitle : 'CV Publik PortoCV',
            'headline' => 'SNAPSHOT CV PUBLIK PORTOCV',
            'contact_line' => "portocv.id/cv/{$cleanSlug}",
            'summary' => 'Tautan publik ini siap menampilkan snapshot CV yang telah dipublikasikan secara eksplisit oleh pemilik akun melalui PortoCV. Jika CV baru saja dipublikasikan di perangkat Anda, data versi publik akan dimuat otomatis.',
            'experiences' => [
                [
                    'title' => 'Snapshot Publik Terverifikasi',
                    'detail' => 'Hanya bagian dan pengalaman yang dipilih pemilik CV untuk publikasi yang ditampilkan di halaman ini.',
                    'year' => now()->format('Y'),
                ],
            ],
            'certifications_education' => [
                'Master portfolio, draft CV, dan dokumen privat tidak dapat diakses oleh Public Visitor.',
            ],
            'attachments' => [],
        ];

        return array_replace($default, $presets[$cleanSlug] ?? []);
    }
}
