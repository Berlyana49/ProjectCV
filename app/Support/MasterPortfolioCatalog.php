<?php

namespace App\Support;

use App\Models\PortofolioCategory;
use App\Models\PortofolioItem;
use App\Models\User;
use Illuminate\Support\Collection;

class MasterPortfolioCatalog
{
    /**
     * All 17 Master Portfolio submodules defined in the PortoCV project specification.
     * Submodules 1-6 are active now; 7-17 are queued for upcoming phases.
     *
     * @return array<string, array<string, mixed>>
     */
    public static function definitions(): array
    {
        return [
            'personal-profile' => [
                'number' => 1,
                'slug' => 'personal-profile',
                'name' => 'Personal Profile',
                'short_description' => 'Identitas diri, gelar, foto profil, kontak, dan ringkasan profesional.',
                'is_implemented' => true,
                'is_profile' => true,
            ],
            'education' => [
                'number' => 2,
                'slug' => 'education',
                'name' => 'Education',
                'short_description' => 'Riwayat pendidikan formal: institusi, jurusan, jenjang, dan periode studi.',
                'is_implemented' => true,
                'is_profile' => false,
                'title_label' => 'Jurusan / Program Studi',
                'title_placeholder' => 'Contoh: Teknik Informatika',
                'organization_label' => 'Institusi / Perguruan Tinggi',
                'organization_placeholder' => 'Contoh: Institut Teknologi Bandung',
                'organization_required' => true,
                'start_date_label' => 'Tanggal Masuk',
                'end_date_label' => 'Tanggal Lulus / Selesai',
                'end_date_required' => true,
                'current_label' => 'Masih menempuh pendidikan',
                'short_desc_placeholder' => 'Ringkasan fokus studi, topik tugas akhir/skripsi, atau konsentrasi...',
                'extra_fields' => [
                    [
                        'key' => 'degree_level',
                        'label' => 'Jenjang Pendidikan',
                        'type' => 'select',
                        'required' => true,
                        'options' => ['SMA / SMK', 'D3', 'D4 / S1', 'S2', 'S3', 'Profesi', 'Lainnya'],
                        'placeholder' => 'Pilih jenjang',
                    ],
                    [
                        'key' => 'gpa',
                        'label' => 'IPK / Predikat',
                        'type' => 'text',
                        'required' => false,
                        'max' => 60,
                        'placeholder' => 'Contoh: 3.85 / 4.00 · Cum Laude',
                    ],
                ],
            ],
            'work-experience' => [
                'number' => 3,
                'slug' => 'work-experience',
                'name' => 'Work Experience',
                'short_description' => 'Pengalaman kerja profesional: perusahaan, jabatan, periode, deskripsi, dan pencapaian.',
                'is_implemented' => true,
                'is_profile' => false,
                'title_label' => 'Jabatan / Posisi',
                'title_placeholder' => 'Contoh: Senior IT Governance Specialist',
                'organization_label' => 'Perusahaan / Instansi',
                'organization_placeholder' => 'Contoh: PT Samora Group',
                'organization_required' => true,
                'start_date_label' => 'Tanggal Mulai',
                'end_date_label' => 'Tanggal Selesai',
                'end_date_required' => true,
                'current_label' => 'Masih bekerja di posisi ini',
                'short_desc_placeholder' => 'Ringkasan tanggung jawab utama untuk tampilan CV ringkas...',
                'extra_fields' => [
                    [
                        'key' => 'employment_type',
                        'label' => 'Status Pekerjaan',
                        'type' => 'select',
                        'required' => false,
                        'options' => ['Full-time', 'Part-time', 'Kontrak', 'Freelance', 'Magang'],
                        'placeholder' => 'Pilih status',
                    ],
                    [
                        'key' => 'location',
                        'label' => 'Lokasi Kerja',
                        'type' => 'text',
                        'required' => false,
                        'max' => 120,
                        'placeholder' => 'Contoh: Jakarta · Hybrid',
                    ],
                    [
                        'key' => 'achievements',
                        'label' => 'Pencapaian Utama',
                        'type' => 'textarea',
                        'required' => false,
                        'max' => 1500,
                        'placeholder' => 'Contoh: Menurunkan risiko audit TI hingga 35% dan memimpin tim 6 engineer.',
                    ],
                ],
            ],
            'teaching-experience' => [
                'number' => 4,
                'slug' => 'teaching-experience',
                'name' => 'Teaching Experience',
                'short_description' => 'Riwayat mengajar di perguruan tinggi: mata kuliah, program studi, dan periode.',
                'is_implemented' => true,
                'is_profile' => false,
                'title_label' => 'Mata Kuliah',
                'title_placeholder' => 'Contoh: Manajemen Keamanan Informasi',
                'organization_label' => 'Perguruan Tinggi / Institusi',
                'organization_placeholder' => 'Contoh: Universitas Pendidikan Indonesia',
                'organization_required' => true,
                'start_date_label' => 'Tanggal Mulai Mengajar',
                'end_date_label' => 'Tanggal Selesai',
                'end_date_required' => true,
                'current_label' => 'Masih aktif mengajar',
                'short_desc_placeholder' => 'Ringkasan silabus, metode pembelajaran, atau capaian mata kuliah...',
                'extra_fields' => [
                    [
                        'key' => 'study_program',
                        'label' => 'Program Studi',
                        'type' => 'text',
                        'required' => true,
                        'max' => 120,
                        'placeholder' => 'Contoh: S1 Teknik Informatika',
                    ],
                    [
                        'key' => 'teaching_role',
                        'label' => 'Peran Pengajar',
                        'type' => 'select',
                        'required' => false,
                        'options' => ['Dosen Pengampu', 'Dosen Tamu', 'Asisten Dosen', 'Instruktur'],
                        'placeholder' => 'Pilih peran',
                    ],
                    [
                        'key' => 'credits',
                        'label' => 'SKS / Semester',
                        'type' => 'text',
                        'required' => false,
                        'max' => 80,
                        'placeholder' => 'Contoh: 3 SKS · Ganjil 2025/2026',
                    ],
                ],
            ],
            'training-speaking' => [
                'number' => 5,
                'slug' => 'training-speaking',
                'name' => 'Training & Speaking',
                'short_description' => 'Pelatihan, workshop, dan seminar: judul, klien, peran, tanggal, lokasi, dan materi.',
                'is_implemented' => true,
                'is_profile' => false,
                'title_label' => 'Judul Pelatihan / Seminar',
                'title_placeholder' => 'Contoh: IT Governance – Samora Group',
                'organization_label' => 'Klien / Penyelenggara',
                'organization_placeholder' => 'Contoh: Samora Group / RU Dumai',
                'organization_required' => true,
                'start_date_label' => 'Tanggal Pelaksanaan',
                'end_date_label' => 'Tanggal Selesai (Opsional)',
                'end_date_required' => false,
                'current_label' => 'Program masih berjalan',
                'short_desc_placeholder' => 'Ringkasan audiens, tujuan pelatihan, atau dampak peserta...',
                'extra_fields' => [
                    [
                        'key' => 'role',
                        'label' => 'Peran',
                        'type' => 'text',
                        'required' => true,
                        'max' => 100,
                        'placeholder' => 'Contoh: Lead Trainer / Keynote Speaker',
                    ],
                    [
                        'key' => 'location',
                        'label' => 'Lokasi',
                        'type' => 'text',
                        'required' => false,
                        'max' => 120,
                        'placeholder' => 'Contoh: Jakarta / Online via Zoom',
                    ],
                    [
                        'key' => 'materials',
                        'label' => 'Materi yang Dibawakan',
                        'type' => 'textarea',
                        'required' => false,
                        'max' => 1500,
                        'placeholder' => 'Contoh: COBIT 2019, IT Risk Management, dan Audit Kepatuhan.',
                    ],
                ],
            ],
            'project-experience' => [
                'number' => 6,
                'slug' => 'project-experience',
                'name' => 'Project Experience',
                'short_description' => 'Proyek teknologi dan konsultasi: nama proyek, klien, peran, teknologi, periode, dan hasil.',
                'is_implemented' => true,
                'is_profile' => false,
                'title_label' => 'Nama Proyek',
                'title_placeholder' => 'Contoh: Sistem Manajemen Portofolio & CV Dinamis',
                'organization_label' => 'Klien / Instansi',
                'organization_placeholder' => 'Contoh: PT Nusantara Digital (opsional jika internal)',
                'organization_required' => false,
                'start_date_label' => 'Tanggal Mulai Proyek',
                'end_date_label' => 'Tanggal Selesai',
                'end_date_required' => true,
                'current_label' => 'Proyek masih berjalan',
                'short_desc_placeholder' => 'Ringkasan arsitektur solusi atau ruang lingkup proyek...',
                'extra_fields' => [
                    [
                        'key' => 'role',
                        'label' => 'Peran dalam Proyek',
                        'type' => 'text',
                        'required' => true,
                        'max' => 100,
                        'placeholder' => 'Contoh: Lead Backend Developer',
                    ],
                    [
                        'key' => 'technologies',
                        'label' => 'Teknologi / Tools',
                        'type' => 'text',
                        'required' => false,
                        'max' => 255,
                        'placeholder' => 'Contoh: Laravel, PostgreSQL, Tailwind CSS, Docker',
                        'hint' => 'Pisahkan dengan tanda koma.',
                    ],
                    [
                        'key' => 'outcomes',
                        'label' => 'Hasil / Dampak Proyek',
                        'type' => 'textarea',
                        'required' => false,
                        'max' => 1500,
                        'placeholder' => 'Contoh: Digunakan oleh 500+ pengguna dan memangkas waktu pembuatan CV hingga 70%.',
                    ],
                ],
            ],
            'research' => [
                'number' => 7,
                'slug' => 'research',
                'name' => 'Research',
                'is_implemented' => false,
                'is_profile' => false,
            ],
            'scientific-publications' => [
                'number' => 8,
                'slug' => 'scientific-publications',
                'name' => 'Scientific Publications',
                'is_implemented' => false,
                'is_profile' => false,
            ],
            'community-service' => [
                'number' => 9,
                'slug' => 'community-service',
                'name' => 'Community Service',
                'is_implemented' => false,
                'is_profile' => false,
            ],
            'certifications' => [
                'number' => 10,
                'slug' => 'certifications',
                'name' => 'Certifications',
                'is_implemented' => false,
                'is_profile' => false,
            ],
            'skills-competencies' => [
                'number' => 11,
                'slug' => 'skills-competencies',
                'name' => 'Skills & Competencies',
                'is_implemented' => false,
                'is_profile' => false,
            ],
            'awards-achievements' => [
                'number' => 12,
                'slug' => 'awards-achievements',
                'name' => 'Awards & Achievements',
                'is_implemented' => false,
                'is_profile' => false,
            ],
            'organization-experience' => [
                'number' => 13,
                'slug' => 'organization-experience',
                'name' => 'Organization Experience',
                'is_implemented' => false,
                'is_profile' => false,
            ],
            'intellectual-property' => [
                'number' => 14,
                'slug' => 'intellectual-property',
                'name' => 'Intellectual Property / HKI',
                'is_implemented' => false,
                'is_profile' => false,
            ],
            'business-entrepreneurship' => [
                'number' => 15,
                'slug' => 'business-entrepreneurship',
                'name' => 'Business & Entrepreneurship',
                'is_implemented' => false,
                'is_profile' => false,
            ],
            'professional-references' => [
                'number' => 16,
                'slug' => 'professional-references',
                'name' => 'Professional References',
                'is_implemented' => false,
                'is_profile' => false,
            ],
            'custom-portfolio' => [
                'number' => 17,
                'slug' => 'custom-portfolio',
                'name' => 'Custom Portfolio',
                'is_implemented' => false,
                'is_profile' => false,
            ],
        ];
    }

    /**
     * Get definition for a single submodule slug.
     *
     * @return array<string, mixed>|null
     */
    public static function get(string $slug): ?array
    {
        return self::definitions()[$slug] ?? null;
    }

    /**
     * Slugs of active item-based submodules (#2 through #6).
     *
     * @return list<string>
     */
    public static function activeItemSlugs(): array
    {
        return collect(self::definitions())
            ->filter(fn (array $item): bool => $item['is_implemented'] && ! $item['is_profile'])
            ->keys()
            ->values()
            ->all();
    }

    /**
     * Classification tag suggestions from PortoCV PDF specification.
     *
     * @return list<string>
     */
    public static function suggestedTags(): array
    {
        return [
            'Akademik',
            'CyberSecurity',
            'ITGovernance',
            'ArtificialIntelligence',
            'Trainer',
            'Consultant',
            'Technopreneur',
        ];
    }

    /**
     * Ensure all 17 categories exist in `portofolio_categories` table.
     *
     * @return Collection<string, PortofolioCategory>
     */
    public static function ensureSeeded(): Collection
    {
        $definitions = self::definitions();
        $existing = PortofolioCategory::query()->get()->keyBy('slug');

        foreach ($definitions as $slug => $meta) {
            if (! $existing->has($slug)) {
                $created = PortofolioCategory::query()->firstOrCreate(
                    ['slug' => $slug],
                    [
                        'name' => $meta['name'],
                        'sort_order' => $meta['number'],
                    ],
                );
                $existing->put($slug, $created);
            }
        }

        return $existing;
    }

    /**
     * Build the 17-submodule navigation list with per-category active record counts.
     *
     * @return list<array<string, mixed>>
     */
    public static function sidebarDataFor(User $user): array
    {
        $categories = self::ensureSeeded();

        $countsByCategoryId = PortofolioItem::query()
            ->ownedBy($user)
            ->active()
            ->selectRaw('portofolio_category_id, COUNT(*) as total')
            ->groupBy('portofolio_category_id')
            ->pluck('total', 'portofolio_category_id');

        $hasProfile = $user->profile()->exists() ? 1 : 0;

        $items = [];
        foreach (self::definitions() as $slug => $meta) {
            $categoryModel = $categories->get($slug);
            $count = $meta['is_profile']
                ? $hasProfile
                : (int) ($categoryModel ? ($countsByCategoryId[$categoryModel->getKey()] ?? 0) : 0);

            $url = null;
            if ($meta['is_implemented']) {
                $url = $meta['is_profile']
                    ? route('master-portfolio.profile.edit')
                    : route('master-portfolio.category', ['category' => $slug]);
            }

            $items[] = [
                'number' => $meta['number'],
                'slug' => $slug,
                'name' => $meta['name'],
                'count' => $count,
                'is_implemented' => $meta['is_implemented'],
                'is_profile' => $meta['is_profile'],
                'url' => $url,
            ];
        }

        return $items;
    }
}
