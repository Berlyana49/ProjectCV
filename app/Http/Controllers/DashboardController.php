<?php

namespace App\Http\Controllers;

use App\Support\PortfolioUserResolver;
use Illuminate\Http\Request;
use Illuminate\View\View;

class DashboardController extends Controller
{
    /**
     * Display the Registered User Portfolio Overview dashboard.
     */
    public function registeredUser(Request $request): View
    {
        $user = null;
        $profile = null;

        if ($request->user() !== null || app()->environment('local')) {
            try {
                $user = PortfolioUserResolver::resolve($request);
                $user->loadMissing('profile');
                $profile = $user->profile;
            } catch (\Throwable) {
                $user = null;
                $profile = null;
            }
        }

        $displayName = $profile?->formatted_name ?: ($user?->name ?: 'Ir. Asep Surahmat, M.Kom.');
        if ($displayName === 'Registered User' || $displayName === 'Pengguna Demo') {
            $displayName = 'Ir. Asep Surahmat, M.Kom.';
        }

        $search = trim((string) $request->query('q', ''));
        $distribution = $this->portfolioDistribution();
        $recentCvs = $this->filterBySearch($this->recentCvs(), $search, ['title', 'template', 'updated_at', 'status_label']);
        $recentActivities = $this->filterBySearch($this->recentActivities(), $search, ['description', 'meta']);

        return view('dashboards.registered-user', [
            'user' => $user,
            'profile' => $profile,
            'displayName' => $displayName,
            'search' => $search,
            'stats' => [
                [
                    'label' => 'Total Portofolio',
                    'value' => '128',
                    'caption' => '17 kategori master aktif',
                ],
                [
                    'label' => 'Total CV',
                    'value' => '8',
                    'caption' => '5 draft · 3 versi tersimpan',
                ],
                [
                    'label' => 'CV Published',
                    'value' => '3',
                    'caption' => 'Tautan publik aktif',
                ],
                [
                    'label' => 'Sertifikasi',
                    'value' => '15',
                    'caption' => 'Dokumen bukti terlampir',
                ],
            ],
            'distribution' => $distribution,
            'distributionMax' => max(array_column($distribution, 'count')),
            'recentCvs' => $recentCvs,
            'recentActivities' => $recentActivities,
        ]);
    }

    /**
     * Display the Super Administrator overview dashboard.
     */
    public function superAdmin(Request $request): View
    {
        $search = trim((string) $request->query('q', ''));
        $templateDistribution = $this->templateDistribution();
        $recentUsers = $this->filterBySearch($this->recentUsers(), $search, ['name', 'email', 'role', 'status']);

        return view('dashboards.super-admin', [
            'displayName' => 'Tim Administrator',
            'displayEmail' => 'superadmin@portocv.id',
            'search' => $search,
            'stats' => [
                [
                    'label' => 'Total Pengguna',
                    'value' => '2.480',
                    'caption' => '+124 akun baru bulan ini',
                ],
                [
                    'label' => 'Total Record Portofolio',
                    'value' => '48.920',
                    'caption' => 'Rata-rata 19,7 record / akun',
                ],
                [
                    'label' => 'CV Dipublikasikan',
                    'value' => '1.645',
                    'caption' => 'Snapshot tautan publik aktif',
                ],
                [
                    'label' => 'Template CV Aktif',
                    'value' => '6',
                    'caption' => 'Seluruh template tervalidasi A4',
                ],
            ],
            'recentUsers' => $recentUsers,
            'templateDistribution' => $templateDistribution,
            'templateMax' => max(array_column($templateDistribution, 'count')),
            'storage' => [
                'label' => 'Object Storage (Lampiran)',
                'used_label' => '142 GB / 500 GB',
                'percent' => 28.4,
                'backup_note' => 'Backup otomatis database & dokumen terakhir: Hari ini, 02:00 WIB (Status: Berhasil)',
            ],
        ]);
    }

    /**
     * @return list<array{label: string, count: int, color: string}>
     */
    private function portfolioDistribution(): array
    {
        return [
            ['label' => 'Pelatihan', 'count' => 45, 'color' => '#286CB5'],
            ['label' => 'Proyek', 'count' => 28, 'color' => '#286CB5'],
            ['label' => 'Publikasi', 'count' => 20, 'color' => '#2B77C5'],
            ['label' => 'Sertifikasi', 'count' => 15, 'color' => '#327DC0'],
            ['label' => 'Penelitian', 'count' => 12, 'color' => '#4D92BB'],
            ['label' => 'Penghargaan', 'count' => 8, 'color' => '#4D92BB'],
        ];
    }

    /**
     * @return list<array{title: string, template: string, updated_at: string, status: string, status_label: string, href: string}>
     */
    private function recentCvs(): array
    {
        return [
            [
                'title' => 'CV Akademik 2026',
                'template' => 'Template Academic',
                'updated_at' => 'Diperbarui hari ini',
                'status' => 'published',
                'status_label' => 'Published',
                'href' => route('cv.my-cvs'),
            ],
            [
                'title' => 'CV Professional Trainer',
                'template' => 'Template Corporate',
                'updated_at' => 'Diperbarui 2 hari lalu',
                'status' => 'published',
                'status_label' => 'Published',
                'href' => route('cv.my-cvs'),
            ],
            [
                'title' => 'CV Technopreneur',
                'template' => 'Template Modern',
                'updated_at' => 'Diperbarui 5 hari lalu',
                'status' => 'draft',
                'status_label' => 'Draft',
                'href' => route('cv.my-cvs'),
            ],
        ];
    }

    /**
     * @return list<array{description: string, meta: string, dot_color: string}>
     */
    private function recentActivities(): array
    {
        return [
            [
                'description' => 'Menambahkan publikasi "AI in Disaster Management"',
                'meta' => '2 jam lalu · Scientific Publications',
                'dot_color' => '#132C46',
            ],
            [
                'description' => 'Mengekspor PDF CV Akademik 2026 (v1.2)',
                'meta' => 'Kemarin · Ekspor Dokumen',
                'dot_color' => '#2B77C5',
            ],
            [
                'description' => 'Mengunggah sertifikat IT Governance ke Document Library',
                'meta' => '3 hari lalu · Document Library',
                'dot_color' => '#132C46',
            ],
        ];
    }

    /**
     * @return list<array{name: string, email: string, role: string, portfolio_cv: string, status: string, is_active: bool}>
     */
    private function recentUsers(): array
    {
        return [
            [
                'name' => 'Ir. Asep Surahmat, M.Kom.',
                'email' => 'asep.surahmat@institusi.ac.id',
                'role' => 'Registered User',
                'portfolio_cv' => '128 / 8 CV',
                'status' => 'Aktif',
                'is_active' => true,
            ],
            [
                'name' => 'Dr. Nadia Kusuma, M.T.',
                'email' => 'nadia.kusuma@kampus.ac.id',
                'role' => 'Registered User',
                'portfolio_cv' => '94 / 5 CV',
                'status' => 'Aktif',
                'is_active' => true,
            ],
            [
                'name' => 'Budi Santoso, M.B.A.',
                'email' => 'budi.santoso@teknologi.co.id',
                'role' => 'Registered User',
                'portfolio_cv' => '62 / 4 CV',
                'status' => 'Aktif',
                'is_active' => true,
            ],
            [
                'name' => 'Rina Kartika, S.Kom.',
                'email' => 'rina.kartika@training.id',
                'role' => 'Registered User',
                'portfolio_cv' => '41 / 2 CV',
                'status' => 'Menunggu',
                'is_active' => false,
            ],
            [
                'name' => 'Hendra Wijaya, M.Sc.',
                'email' => 'hendra.wijaya@riset.org',
                'role' => 'Registered User',
                'portfolio_cv' => '78 / 6 CV',
                'status' => 'Aktif',
                'is_active' => true,
            ],
        ];
    }

    /**
     * @return list<array{label: string, count: int, color: string}>
     */
    private function templateDistribution(): array
    {
        return [
            ['label' => 'ATS Friendly', 'count' => 640, 'color' => '#286CB5'],
            ['label' => 'Corporate', 'count' => 520, 'color' => '#286CB5'],
            ['label' => 'Academic', 'count' => 430, 'color' => '#2B77C5'],
            ['label' => 'Modern', 'count' => 360, 'color' => '#327DC0'],
            ['label' => 'Executive', 'count' => 250, 'color' => '#4D92BB'],
            ['label' => 'Minimalist', 'count' => 200, 'color' => '#4D92BB'],
        ];
    }

    /**
     * Filter an array of records by case-insensitive substring across specified keys.
     *
     * @param  list<array<string, mixed>>  $rows
     * @param  list<string>  $keys
     * @return list<array<string, mixed>>
     */
    private function filterBySearch(array $rows, string $search, array $keys): array
    {
        if ($search === '') {
            return $rows;
        }

        $needle = mb_strtolower($search);

        return array_values(array_filter($rows, function (array $row) use ($needle, $keys): bool {
            $haystackParts = [];
            foreach ($keys as $key) {
                $haystackParts[] = (string) ($row[$key] ?? '');
            }

            return str_contains(mb_strtolower(implode(' ', $haystackParts)), $needle);
        }));
    }
}
