<?php

namespace App\Http\Controllers;

use App\Support\PortfolioUserResolver;
use Illuminate\Http\Request;
use Illuminate\View\View;
use Symfony\Component\HttpFoundation\StreamedResponse;

class ActivityHistoryController extends Controller
{
    /**
     * Display the Activity History & Audit Log page.
     */
    public function index(Request $request): View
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

        $search = trim((string) $request->query('q', ''));
        $activeTab = (string) $request->query('module', 'all');
        $tabs = $this->filterTabs();

        if (! array_key_exists($activeTab, $tabs)) {
            $activeTab = 'all';
        }

        $logs = $this->filterLogs($this->auditLogEntries(), $activeTab, $search);

        return view('activity-history.index', [
            'user' => $user,
            'profile' => $profile,
            'displayName' => $profile?->formatted_name ?: 'Ir. Asep Surahmat, M.Kom.',
            'tabs' => $tabs,
            'activeTab' => $activeTab,
            'search' => $search,
            'totalCount' => 38,
            'logs' => $logs,
            'summary' => [
                ['label' => 'Pembaruan Portofolio', 'value' => 18],
                ['label' => 'Ekspor Dokumen PDF', 'value' => 9],
                ['label' => 'Snapshot & Publikasi', 'value' => 4],
                ['label' => 'Unggah Dokumen Bukti', 'value' => 7],
            ],
        ]);
    }

    /**
     * Stream the Activity History audit log as a CSV download.
     */
    public function exportCsv(Request $request): StreamedResponse
    {
        $search = trim((string) $request->query('q', ''));
        $activeTab = (string) $request->query('module', 'all');
        $rows = $this->filterLogs($this->auditLogEntries(), $activeTab, $search);

        $fileName = 'portocv-activity-log-'.now()->format('Y-m-d').'.csv';

        return response()->streamDownload(function () use ($rows): void {
            $handle = fopen('php://output', 'w');

            if ($handle === false) {
                return;
            }

            fputcsv($handle, ['Waktu', 'Deskripsi Aktivitas', 'Modul']);

            foreach ($rows as $row) {
                fputcsv($handle, [
                    $row['time'],
                    $row['description'],
                    $row['module'],
                ]);
            }

            fclose($handle);
        }, $fileName, [
            'Content-Type' => 'text/csv; charset=UTF-8',
        ]);
    }

    /**
     * Filter tabs matching the Activity History layout.
     *
     * @return array<string, string>
     */
    private function filterTabs(): array
    {
        return [
            'all' => 'Semua',
            'master-portfolio' => 'Master Portfolio',
            'cv-builder-ekspor' => 'CV Builder & Ekspor',
            'publikasi' => 'Publikasi',
            'dokumen-backup' => 'Dokumen & Backup',
        ];
    }

    /**
     * Chronological audit log dataset matching the PortoCV design specification.
     *
     * @return list<array{
     *     time: string,
     *     description: string,
     *     module: string,
     *     group: string,
     *     badge_class: string,
     * }>
     */
    private function auditLogEntries(): array
    {
        return [
            [
                'time' => '17 Des · 15:20 WIB',
                'description' => 'Menambahkan publikasi “Leveraging AI in Disaster Management”',
                'module' => 'Master Portfolio',
                'group' => 'master-portfolio',
                'badge_class' => 'bg-[#EBF2FA] text-[#2463A8]',
            ],
            [
                'time' => '16 Des · 19:05 WIB',
                'description' => 'Mengekspor dokumen PDF CV Akademik 2026 (Snapshot v1.2)',
                'module' => 'Ekspor PDF',
                'group' => 'cv-builder-ekspor',
                'badge_class' => 'bg-[#EBF2FA] text-[#2463A8]',
            ],
            [
                'time' => '16 Des · 14:40 WIB',
                'description' => 'Mempublikasikan CV Professional Trainer (v2.0) ke Public URL',
                'module' => 'Publikasi CV',
                'group' => 'publikasi',
                'badge_class' => 'bg-[#E6F6EC] text-[#15803D]',
            ],
            [
                'time' => '14 Des · 11:12 WIB',
                'description' => 'Mengunggah Sertifikat_COBIT2019_ISACA.pdf (Status: Privat)',
                'module' => 'Document Library',
                'group' => 'dokumen-backup',
                'badge_class' => 'bg-[#F1F5F9] text-[#334155]',
            ],
            [
                'time' => '12 Des · 16:30 WIB',
                'description' => 'Mengarsipkan record ITSM Bootcamp (Snapshot CV lama dipertahankan)',
                'module' => 'Master Portfolio',
                'group' => 'master-portfolio',
                'badge_class' => 'bg-[#EBF2FA] text-[#2463A8]',
            ],
            [
                'time' => '10 Des · 09:00 WIB',
                'description' => 'Mencadangkan seluruh data Master Portfolio ke JSON Backup',
                'module' => 'Backup Data',
                'group' => 'dokumen-backup',
                'badge_class' => 'bg-[#F1F5F9] text-[#334155]',
            ],
        ];
    }

    /**
     * Filter log entries by module group and search term.
     *
     * @param  list<array{time: string, description: string, module: string, group: string, badge_class: string}>  $entries
     * @return list<array{time: string, description: string, module: string, group: string, badge_class: string}>
     */
    private function filterLogs(array $entries, string $activeTab, string $search): array
    {
        return array_values(array_filter($entries, function (array $entry) use ($activeTab, $search): bool {
            if ($activeTab !== 'all' && $entry['group'] !== $activeTab) {
                return false;
            }

            if ($search !== '') {
                $needle = mb_strtolower($search);
                $haystack = mb_strtolower($entry['time'].' '.$entry['description'].' '.$entry['module']);

                return str_contains($haystack, $needle);
            }

            return true;
        }));
    }
}
