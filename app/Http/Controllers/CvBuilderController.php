<?php

namespace App\Http\Controllers;

use App\Models\CvDocument;
use App\Models\CvExport;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Http\Request;
use Illuminate\View\View;


class CvBuilderController extends Controller
{
    /**
     * Preview a CV template using dummy data.
     */
    public function previewTemplate(string $template = 'ats-friendly'): View
    {
        $catalog = $this->templateCatalog();

        abort_unless(array_key_exists($template, $catalog), 404);

        $meta = $catalog[$template];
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
                'title' => 'Academic — Riset, Publikasi & Pengalaman Akademik',
                'fallback_view' => 'ats-friendly',
            ],
            'executive' => [
                'code' => 'T5',
                'title' => 'Executive — Kepemimpinan & Dampak Strategis',
                'fallback_view' => 'corporate',
            ],
            'minimalist' => [
                'code' => 'T6',
                'title' => 'Minimalist — Bersih, Ringkas & Fokus Portofolio',
                'fallback_view' => 'ats-friendly',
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
     *     }>,
     *     certifications: list<array{
     *         name: string,
     *         year: string|null,
     *     }>,
     *     technical_skills: list<string>,
     *     trainings_speaking: list<string>,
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
                'full_name' => 'Prof. Dr. Hendra Wijaya, M.Sc.',
                'initials' => 'HW',
                'avatar_url' => null,
                'headline' => 'Professor of Data Science & Distributed Systems',
                'contact' => [
                    'email' => 'hendra.wijaya@ugm.ac.id',
                    'phone' => '+62 812-2700-1188',
                    'location' => 'Yogyakarta, Indonesia',
                    'portfolio_url' => 'portocv.id/p/hendra-wijaya',
                ],
                'summary' => 'Guru Besar Ilmu Komputer dengan fokus penelitian sistem terdistribusi, analitik data skala besar, 38 publikasi jurnal bereputasi Scopus Q1/Q2, serta kolaborasi riset internasional di Asia dan Eropa.',
                'experiences' => [
                    [
                        'role' => 'Kepala Pusat Riset Kecerdasan Data',
                        'organization' => 'Universitas Gadjah Mada',
                        'period' => '2019 – Sekarang',
                        'location' => 'Yogyakarta',
                        'highlights' => [
                            'Mengelola hibah riset konsorsium nasional senilai Rp4,5 miliar untuk komputasi edge cerdas.',
                            'Menjadi promotor 18 kandidat doktor dan reviewer tetap jurnal IEEE Transactions.',
                        ],
                    ],
                    [
                        'role' => 'Visiting Researcher',
                        'organization' => 'TU Delft — Distributed Systems Group',
                        'period' => '2016 – 2018',
                        'location' => 'Delft, Belanda',
                        'highlights' => [
                            'Meneliti protokol konsensus hemat energi untuk klaster komputasi berbasis sensor IoT.',
                        ],
                    ],
                ],
                'educations' => [
                    [
                        'degree' => 'Ph.D. in Computer Science',
                        'institution' => 'National University of Singapore',
                        'period' => '2011 – 2015',
                        'note' => 'Best Dissertation Award',
                    ],
                    [
                        'degree' => 'M.Sc. in Informatics',
                        'institution' => 'Universitas Gadjah Mada',
                        'period' => '2008 – 2010',
                        'note' => 'Cum Laude',
                    ],
                ],
                'certifications' => [
                    [
                        'name' => 'Reviewer Bersertifikat IEEE Senior Member',
                        'year' => '2024',
                    ],
                    [
                        'name' => 'NVIDIA Deep Learning Institute Certified Instructor',
                        'year' => '2023',
                    ],
                ],
                'technical_skills' => [
                    'Distributed Systems',
                    'Apache Spark',
                    'Machine Learning',
                    'Graph Analytics',
                    'Python',
                    'LaTeX',
                ],
                'trainings_speaking' => [
                    'Keynote Speaker: International Conference on Big Data & Cloud Computing (2025)',
                ],
            ],
            'executive' => [
                'full_name' => 'Budi Santoso, M.B.A.',
                'initials' => 'BS',
                'avatar_url' => null,
                'headline' => 'Chief Technology Officer & Digital Transformation Leader',
                'contact' => [
                    'email' => 'budi.santoso@exec.id',
                    'phone' => '+62 811-1122-3344',
                    'location' => 'Jakarta, Indonesia',
                    'portfolio_url' => 'portocv.id/p/budi-santoso',
                ],
                'summary' => 'Eksekutif teknologi dengan rekam jejak 15 tahun memimpin transformasi digital, organisasi engineering 250+ talenta, dan ekspansi produk SaaS regional dengan pertumbuhan pendapatan tahunan 3×.',
                'experiences' => [
                    [
                        'role' => 'Chief Technology Officer',
                        'organization' => 'PT Nusantara Pay Digital',
                        'period' => '2021 – Sekarang',
                        'location' => 'Jakarta',
                        'highlights' => [
                            'Menetapkan roadmap teknologi enterprise yang menurunkan biaya infrastruktur cloud sebesar 28% per tahun.',
                            'Mengakuisisi dan mengintegrasikan 2 platform pembayaran B2B dengan total volume transaksi Rp18T/tahun.',
                        ],
                    ],
                    [
                        'role' => 'VP of Engineering',
                        'organization' => 'KaryaCloud Asia',
                        'period' => '2017 – 2021',
                        'location' => 'Jakarta',
                        'highlights' => [
                            'Menskala tim engineering dari 45 menjadi 180 engineer dengan struktur squad lintas fungsi.',
                        ],
                    ],
                ],
                'educations' => [
                    [
                        'degree' => 'Master of Business Administration (M.B.A.)',
                        'institution' => 'SBM Institut Teknologi Bandung',
                        'period' => '2014 – 2016',
                        'note' => null,
                    ],
                ],
                'certifications' => [
                    [
                        'name' => 'TOGAF 9.2 Certified Enterprise Architect',
                        'year' => null,
                    ],
                    [
                        'name' => 'Executive Leadership — INSEAD',
                        'year' => null,
                    ],
                ],
                'technical_skills' => [
                    'Technology Strategy',
                    'Enterprise Architecture',
                    'M&A Tech Due Diligence',
                    'Cloud Governance',
                    'Engineering Leadership',
                ],
                'trainings_speaking' => [
                    'Panelis: Indonesia FinTech CTO Forum — Scaling Resilient Platforms (2025)',
                    'Mentor Eksekutif: Program Akselerasi Startup Digital Kominfo (2024)',
                ],
            ],
            'minimalist' => [
                'full_name' => 'Siti Rahmawati, S.Kom',
                'initials' => 'SR',
                'avatar_url' => null,
                'headline' => 'Full-Stack Product Engineer & UI Systems Designer',
                'contact' => [
                    'email' => 'siti.rahmawati@studio.id',
                    'phone' => '+62 856-7788-9900',
                    'location' => 'Bandung, Indonesia',
                    'portfolio_url' => 'portocv.id/p/siti-rahmawati',
                ],
                'summary' => 'Product Engineer yang berfokus pada pengembangan aplikasi web modern menggunakan Laravel, TypeScript, dan Tailwind CSS dengan perhatian tinggi pada aksesibilitas, performa, dan kejelasan desain.',
                'experiences' => [
                    [
                        'role' => 'Senior Full-Stack Engineer',
                        'organization' => 'RuangKarya Digital',
                        'period' => '2022 – Sekarang',
                        'location' => 'Bandung',
                        'highlights' => [
                            'Merancang arsitektur design system dan portal builder CV berbasis Laravel & Tailwind untuk 120.000 pengguna.',
                            'Memangkas waktu muat halaman dashboard sebesar 48% melalui optimasi query dan asset bundling.',
                        ],
                    ],
                    [
                        'role' => 'Frontend & UI Engineer',
                        'organization' => 'KopiKode Studio',
                        'period' => '2020 – 2022',
                        'location' => 'Bandung',
                        'highlights' => [
                            'Mengembangkan antarmuka responsif dan komponen aksesibel WCAG AA untuk 14 proyek klien SaaS.',
                        ],
                    ],
                ],
                'educations' => [
                    [
                        'degree' => 'S1 Ilmu Komputer',
                        'institution' => 'Universitas Pendidikan Indonesia',
                        'period' => '2016 – 2020',
                        'note' => 'IPK 3.88/4.00',
                    ],
                ],
                'certifications' => [
                    [
                        'name' => 'Laravel Certified Developer',
                        'year' => '2024',
                    ],
                    [
                        'name' => 'Google UX Design Professional Certificate',
                        'year' => '2023',
                    ],
                ],
                'technical_skills' => [
                    'Laravel',
                    'PHP 8',
                    'Tailwind CSS',
                    'TypeScript',
                    'Vue.js',
                    'PostgreSQL',
                    'Design Systems',
                ],
                'trainings_speaking' => [
                    'Pembicara: Laravel Indonesia Meetup — Clean Printable UI dengan Tailwind CSS (2025)',
                ],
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
