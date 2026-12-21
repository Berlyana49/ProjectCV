<?php

namespace App\Http\Controllers;

use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Http\Response;
use Illuminate\View\View;

class PublicCvController extends Controller
{
    /**
     * Render the public read-only CV snapshot page.
     */
    public function show(string $slug): View
    {
        $cv = $this->snapshotForSlug($slug);

        return view('cv.public-visitor', [
            'slug' => $slug,
            'cv' => $cv,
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
    private function snapshotForSlug(string $slug): array
    {
        $cleanSlug = trim($slug) !== '' ? trim($slug) : 'asep-surahmat-trainer';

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
}
