<?php

namespace App\Support;

use App\Models\PortofolioCategory;
use App\Models\PortofolioItem;
use App\Models\User;
use Illuminate\Support\Collection;
use Illuminate\Support\Str;

class MasterPortfolioCatalog
{
    /**
     * All 17 Master Portfolio submodules defined in the PortoCV project specification.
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
                'short_description' => 'Riwayat pendidikan formal: institusi, jurusan, jenjang, tahun masuk dan lulus.',
                'is_implemented' => true,
                'is_profile' => false,
                'table_primary_heading' => 'Jurusan & Institusi',
                'title_label' => 'Jurusan / Program Studi',
                'title_placeholder' => 'Contoh: Teknik Informatika',
                'show_organization' => true,
                'organization_label' => 'Institusi / Perguruan Tinggi',
                'organization_placeholder' => 'Contoh: Institut Teknologi Bandung',
                'organization_required' => true,
                'date_mode' => 'range',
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
                'table_primary_heading' => 'Jabatan & Perusahaan',
                'title_label' => 'Jabatan / Posisi',
                'title_placeholder' => 'Contoh: Senior IT Governance Specialist',
                'show_organization' => true,
                'organization_label' => 'Perusahaan / Instansi',
                'organization_placeholder' => 'Contoh: PT Samora Group',
                'organization_required' => true,
                'date_mode' => 'range',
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
                'table_primary_heading' => 'Mata Kuliah & Perguruan Tinggi',
                'title_label' => 'Mata Kuliah',
                'title_placeholder' => 'Contoh: Manajemen Keamanan Informasi',
                'show_organization' => true,
                'organization_label' => 'Perguruan Tinggi / Institusi',
                'organization_placeholder' => 'Contoh: Universitas Pendidikan Indonesia',
                'organization_required' => true,
                'date_mode' => 'range',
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
                'table_primary_heading' => 'Judul & Klien',
                'title_label' => 'Judul Pelatihan / Seminar',
                'title_placeholder' => 'Contoh: IT Governance – Samora Group',
                'show_organization' => true,
                'organization_label' => 'Klien / Penyelenggara',
                'organization_placeholder' => 'Contoh: Samora Group / RU Dumai',
                'organization_required' => true,
                'date_mode' => 'single_or_range',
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
                'table_primary_heading' => 'Nama Proyek & Klien',
                'title_label' => 'Nama Proyek',
                'title_placeholder' => 'Contoh: Sistem Manajemen Portofolio & CV Dinamis',
                'show_organization' => true,
                'organization_label' => 'Klien / Instansi',
                'organization_placeholder' => 'Contoh: PT Nusantara Digital (opsional jika internal)',
                'organization_required' => false,
                'date_mode' => 'range',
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
                'short_description' => 'Riwayat penelitian: judul, skema, pendanaan, tahun, dan peran peneliti.',
                'is_implemented' => true,
                'is_profile' => false,
                'table_primary_heading' => 'Judul Penelitian & Skema',
                'title_label' => 'Judul Penelitian',
                'title_placeholder' => 'Contoh: Adaptive Zero-Trust Architecture for Academic Cloud',
                'show_organization' => true,
                'organization_label' => 'Institusi / Mitra Riset',
                'organization_placeholder' => 'Contoh: LPPM / BRIN (opsional)',
                'organization_required' => false,
                'date_mode' => 'year',
                'year_label' => 'Tahun Penelitian',
                'year_placeholder' => 'Contoh: 2025',
                'short_desc_placeholder' => 'Ringkasan tujuan riset, metodologi, atau temuan utama...',
                'extra_fields' => [
                    [
                        'key' => 'scheme',
                        'label' => 'Skema Penelitian',
                        'type' => 'text',
                        'required' => true,
                        'max' => 150,
                        'placeholder' => 'Contoh: Penelitian Dasar Unggulan Perguruan Tinggi',
                    ],
                    [
                        'key' => 'funding',
                        'label' => 'Pendanaan',
                        'type' => 'text',
                        'required' => true,
                        'max' => 150,
                        'placeholder' => 'Contoh: Kemendikbudristek · Hibah Kompetitif',
                    ],
                    [
                        'key' => 'role',
                        'label' => 'Peran',
                        'type' => 'text',
                        'required' => true,
                        'max' => 100,
                        'placeholder' => 'Contoh: Ketua Peneliti / Anggota Peneliti',
                    ],
                ],
            ],
            'scientific-publications' => [
                'number' => 8,
                'slug' => 'scientific-publications',
                'name' => 'Scientific Publications',
                'short_description' => 'Publikasi ilmiah: judul artikel, jurnal, tahun, posisi penulis, indeksasi, DOI, dan URL.',
                'is_implemented' => true,
                'is_profile' => false,
                'table_primary_heading' => 'Judul Artikel & Jurnal',
                'title_label' => 'Judul Artikel',
                'title_placeholder' => 'Contoh: Federated Learning for Anomaly Detection in Banking',
                'show_organization' => true,
                'organization_label' => 'Nama Jurnal / Prosiding',
                'organization_placeholder' => 'Contoh: IEEE Transactions on Information Forensics (Q1)',
                'organization_required' => true,
                'date_mode' => 'year',
                'year_label' => 'Tahun Terbit',
                'year_placeholder' => 'Contoh: 2026',
                'reference_url_label' => 'URL Artikel / Publikasi',
                'short_desc_placeholder' => 'Ringkasan abstrak atau kontribusi utama artikel ilmiah...',
                'extra_fields' => [
                    [
                        'key' => 'author_position',
                        'label' => 'Posisi Penulis',
                        'type' => 'text',
                        'required' => true,
                        'max' => 100,
                        'placeholder' => 'Contoh: Penulis Pertama / Corresponding Author',
                    ],
                    [
                        'key' => 'indexing',
                        'label' => 'Indeksasi',
                        'type' => 'select',
                        'required' => false,
                        'options' => [
                            'Scopus Q1',
                            'Scopus Q2',
                            'Scopus Q3',
                            'Scopus Q4',
                            'Scopus Non-Q / Prosiding',
                            'Web of Science (WoS)',
                            'SINTA 1',
                            'SINTA 2',
                            'SINTA 3–6',
                            'Google Scholar / Nasional',
                            'Lainnya',
                        ],
                        'placeholder' => 'Pilih indeksasi',
                    ],
                    [
                        'key' => 'doi',
                        'label' => 'DOI',
                        'type' => 'text',
                        'required' => false,
                        'max' => 120,
                        'placeholder' => 'Contoh: 10.1109/TIFS.2026.01',
                    ],
                ],
            ],
            'community-service' => [
                'number' => 9,
                'slug' => 'community-service',
                'name' => 'Community Service',
                'short_description' => 'Pengabdian kepada masyarakat: kegiatan, mitra, tahun, peran, dan luaran.',
                'is_implemented' => true,
                'is_profile' => false,
                'table_primary_heading' => 'Kegiatan & Mitra',
                'title_label' => 'Nama Kegiatan',
                'title_placeholder' => 'Contoh: Pelatihan Keamanan Digital bagi UMKM',
                'show_organization' => true,
                'organization_label' => 'Mitra Kegiatan',
                'organization_placeholder' => 'Contoh: Dinas Koperasi & UMKM Kab. Bandung',
                'organization_required' => true,
                'date_mode' => 'year',
                'year_label' => 'Tahun Pelaksanaan',
                'year_placeholder' => 'Contoh: 2025',
                'short_desc_placeholder' => 'Ringkasan konteks dan dampak pengabdian kepada masyarakat...',
                'extra_fields' => [
                    [
                        'key' => 'role',
                        'label' => 'Peran',
                        'type' => 'text',
                        'required' => true,
                        'max' => 100,
                        'placeholder' => 'Contoh: Ketua Tim / Narasumber Utama',
                    ],
                    [
                        'key' => 'output',
                        'label' => 'Luaran Kegiatan',
                        'type' => 'textarea',
                        'required' => false,
                        'max' => 1500,
                        'placeholder' => 'Contoh: Modul panduan keamanan data dan pendampingan 40 pelaku UMKM.',
                    ],
                ],
            ],
            'certifications' => [
                'number' => 10,
                'slug' => 'certifications',
                'name' => 'Certifications',
                'short_description' => 'Sertifikasi profesional: nama, penerbit, nomor sertifikat, dan masa berlaku.',
                'is_implemented' => true,
                'is_profile' => false,
                'table_primary_heading' => 'Nama Sertifikasi & Penerbit',
                'title_label' => 'Nama Sertifikasi',
                'title_placeholder' => 'Contoh: COBIT 2019 Foundation & Design Certificate',
                'show_organization' => true,
                'organization_label' => 'Penerbit / Lembaga Sertifikasi',
                'organization_placeholder' => 'Contoh: ISACA / BNSP / AWS',
                'organization_required' => true,
                'date_mode' => 'single_or_range',
                'start_date_label' => 'Tanggal Terbit',
                'end_date_label' => 'Masa Berlaku Hingga',
                'end_date_required' => false,
                'current_label' => 'Berlaku seumur hidup (tanpa kedaluwarsa)',
                'reference_url_label' => 'URL Verifikasi Kredensial',
                'short_desc_placeholder' => 'Ringkasan cakupan kompetensi sertifikasi...',
                'extra_fields' => [
                    [
                        'key' => 'credential_number',
                        'label' => 'Nomor Sertifikat / Kredensial',
                        'type' => 'text',
                        'required' => false,
                        'max' => 120,
                        'placeholder' => 'Contoh: ISACA-2025-88412',
                    ],
                ],
            ],
            'skills-competencies' => [
                'number' => 11,
                'slug' => 'skills-competencies',
                'name' => 'Skills & Competencies',
                'short_description' => 'Kompetensi dan keahlian: nama kompetensi, kategori, dan tingkat penguasaan.',
                'is_implemented' => true,
                'is_profile' => false,
                'table_primary_heading' => 'Kompetensi & Kategori',
                'title_label' => 'Kompetensi / Keahlian',
                'title_placeholder' => 'Contoh: IT Governance (COBIT 2019) / Laravel Backend',
                'show_organization' => false,
                'organization_required' => false,
                'date_mode' => 'none',
                'short_desc_placeholder' => 'Contoh penerapan keahlian pada proyek atau pelatihan nyata...',
                'extra_fields' => [
                    [
                        'key' => 'skill_category',
                        'label' => 'Kategori Kompetensi',
                        'type' => 'text',
                        'required' => true,
                        'max' => 100,
                        'placeholder' => 'Contoh: Cyber Security / Software Engineering / Manajemen',
                    ],
                    [
                        'key' => 'proficiency_level',
                        'label' => 'Tingkat Penguasaan',
                        'type' => 'select',
                        'required' => true,
                        'options' => ['Dasar (Beginner)', 'Menengah (Intermediate)', 'Mahir (Advanced)', 'Ahli (Expert)'],
                        'placeholder' => 'Pilih tingkat penguasaan',
                    ],
                ],
            ],
            'awards-achievements' => [
                'number' => 12,
                'slug' => 'awards-achievements',
                'name' => 'Awards & Achievements',
                'short_description' => 'Penghargaan dan prestasi: nama penghargaan, pemberi, dan tahun.',
                'is_implemented' => true,
                'is_profile' => false,
                'table_primary_heading' => 'Penghargaan & Pemberi',
                'title_label' => 'Nama Penghargaan / Prestasi',
                'title_placeholder' => 'Contoh: Best Paper Award — International Cyber Security Conf.',
                'show_organization' => true,
                'organization_label' => 'Pemberi Penghargaan',
                'organization_placeholder' => 'Contoh: IEEE Indonesia Section / Kementerian Pendidikan',
                'organization_required' => true,
                'date_mode' => 'year',
                'year_label' => 'Tahun Diterima',
                'year_placeholder' => 'Contoh: 2025',
                'short_desc_placeholder' => 'Konteks prestasi, kriteria seleksi, atau peringkat yang diraih...',
                'extra_fields' => [
                    [
                        'key' => 'level',
                        'label' => 'Tingkat Penghargaan',
                        'type' => 'select',
                        'required' => false,
                        'options' => ['Internasional', 'Nasional', 'Regional / Provinsi', 'Institusi / Perusahaan'],
                        'placeholder' => 'Pilih tingkat',
                    ],
                ],
            ],
            'organization-experience' => [
                'number' => 13,
                'slug' => 'organization-experience',
                'name' => 'Organization Experience',
                'short_description' => 'Pengalaman organisasi: nama organisasi, jabatan, periode, dan tanggung jawab.',
                'is_implemented' => true,
                'is_profile' => false,
                'table_primary_heading' => 'Jabatan & Organisasi',
                'title_label' => 'Jabatan / Posisi',
                'title_placeholder' => 'Contoh: Ketua Bidang Riset & Pengembangan TI',
                'show_organization' => true,
                'organization_label' => 'Nama Organisasi / Asosiasi',
                'organization_placeholder' => 'Contoh: APTIKOM / ISACA Indonesia Chapter',
                'organization_required' => true,
                'date_mode' => 'range',
                'start_date_label' => 'Tanggal Mulai',
                'end_date_label' => 'Tanggal Selesai',
                'end_date_required' => true,
                'current_label' => 'Masih aktif di organisasi ini',
                'short_desc_placeholder' => 'Ringkasan kontribusi dan program kerja unggulan...',
                'extra_fields' => [
                    [
                        'key' => 'responsibilities',
                        'label' => 'Tanggung Jawab Utama',
                        'type' => 'textarea',
                        'required' => false,
                        'max' => 1500,
                        'placeholder' => 'Contoh: Mengkoordinasikan forum kajian dan kolaborasi industri-kampus.',
                    ],
                ],
            ],
            'intellectual-property' => [
                'number' => 14,
                'slug' => 'intellectual-property',
                'name' => 'Intellectual Property / HKI',
                'short_description' => 'Hak Kekayaan Intelektual: jenis HKI, judul, nomor pencatatan, dan tahun.',
                'is_implemented' => true,
                'is_profile' => false,
                'table_primary_heading' => 'Judul HKI & Nomor Pencatatan',
                'title_label' => 'Judul Ciptaan / Invensi',
                'title_placeholder' => 'Contoh: Sistem Manajemen Portofolio & CV Dinamis',
                'show_organization' => true,
                'organization_label' => 'Instansi Pencatat / Pemegang HKI',
                'organization_placeholder' => 'Contoh: DJKI Kemenkumham / LPPM (opsional)',
                'organization_required' => false,
                'date_mode' => 'year',
                'year_label' => 'Tahun Pencatatan',
                'year_placeholder' => 'Contoh: 2026',
                'short_desc_placeholder' => 'Ringkasan fungsi ciptaan atau ruang lingkup perlindungan HKI...',
                'extra_fields' => [
                    [
                        'key' => 'ip_type',
                        'label' => 'Jenis HKI',
                        'type' => 'select',
                        'required' => true,
                        'options' => ['Hak Cipta', 'Paten', 'Paten Sederhana', 'Merek', 'Desain Industri', 'Rahasia Dagang', 'Lainnya'],
                        'placeholder' => 'Pilih jenis HKI',
                    ],
                    [
                        'key' => 'registration_number',
                        'label' => 'Nomor Pencatatan / Permohonan',
                        'type' => 'text',
                        'required' => true,
                        'max' => 120,
                        'placeholder' => 'Contoh: EC00202612345',
                    ],
                ],
            ],
            'business-entrepreneurship' => [
                'number' => 15,
                'slug' => 'business-entrepreneurship',
                'name' => 'Business & Entrepreneurship',
                'short_description' => 'Pengalaman bisnis dan kewirausahaan: nama usaha, bidang, peran, dan produk/layanan.',
                'is_implemented' => true,
                'is_profile' => false,
                'table_primary_heading' => 'Nama Usaha & Bidang',
                'title_label' => 'Nama Usaha / Startup',
                'title_placeholder' => 'Contoh: PT Nusantara Digital Solusi',
                'show_organization' => false,
                'organization_required' => false,
                'date_mode' => 'optional_range',
                'start_date_label' => 'Tanggal Berdiri (Opsional)',
                'end_date_label' => 'Tanggal Selesai (Opsional)',
                'end_date_required' => false,
                'current_label' => 'Usaha masih beroperasi',
                'short_desc_placeholder' => 'Ringkasan model bisnis, klien utama, atau pencapaian usaha...',
                'extra_fields' => [
                    [
                        'key' => 'business_sector',
                        'label' => 'Bidang Usaha',
                        'type' => 'text',
                        'required' => true,
                        'max' => 120,
                        'placeholder' => 'Contoh: Konsultansi TI & Pengembangan SaaS',
                    ],
                    [
                        'key' => 'role',
                        'label' => 'Peran',
                        'type' => 'text',
                        'required' => true,
                        'max' => 100,
                        'placeholder' => 'Contoh: Founder & CEO / Co-Founder',
                    ],
                    [
                        'key' => 'products_services',
                        'label' => 'Produk / Layanan',
                        'type' => 'textarea',
                        'required' => false,
                        'max' => 1500,
                        'placeholder' => 'Contoh: Aplikasi HR & CV Builder, audit IT Governance, dan pelatihan korporat.',
                    ],
                ],
            ],
            'professional-references' => [
                'number' => 16,
                'slug' => 'professional-references',
                'name' => 'Professional References',
                'short_description' => 'Referensi profesional: nama, jabatan, institusi, kontak, dan hubungan profesional.',
                'is_implemented' => true,
                'is_profile' => false,
                'table_primary_heading' => 'Nama & Institusi Referensi',
                'title_label' => 'Nama Pemberi Referensi',
                'title_placeholder' => 'Contoh: Dr. Budi Santoso, M.T.',
                'show_organization' => true,
                'organization_label' => 'Institusi / Perusahaan',
                'organization_placeholder' => 'Contoh: PT Samora Group',
                'organization_required' => true,
                'date_mode' => 'none',
                'short_desc_placeholder' => 'Catatan konteks kerja sama atau surat rekomendasi (opsional)...',
                'extra_fields' => [
                    [
                        'key' => 'position',
                        'label' => 'Jabatan',
                        'type' => 'text',
                        'required' => true,
                        'max' => 120,
                        'placeholder' => 'Contoh: Direktur Teknologi Informasi',
                    ],
                    [
                        'key' => 'contact',
                        'label' => 'Kontak (Email / Telepon)',
                        'type' => 'text',
                        'required' => true,
                        'max' => 150,
                        'placeholder' => 'Contoh: budi@institusi.co.id · +62 812-xxxx-xxxx',
                    ],
                    [
                        'key' => 'relationship',
                        'label' => 'Hubungan Profesional',
                        'type' => 'text',
                        'required' => true,
                        'max' => 120,
                        'placeholder' => 'Contoh: Atasan Langsung (2022–2025) / Mitra Proyek',
                    ],
                ],
            ],
            'custom-portfolio' => [
                'number' => 17,
                'slug' => 'custom-portfolio',
                'name' => 'Custom Portfolio',
                'short_description' => 'Portofolio kustom: kategori dan informasi tambahan sesuai kebutuhan pengguna.',
                'is_implemented' => true,
                'is_profile' => false,
                'table_primary_heading' => 'Judul & Kategori Kustom',
                'title_label' => 'Judul / Nama Item',
                'title_placeholder' => 'Contoh: Peer Reviewer Jurnal IEEE Access',
                'show_organization' => true,
                'organization_label' => 'Institusi / Penyelenggara',
                'organization_placeholder' => 'Contoh: IEEE / Komunitas Open Source (opsional)',
                'organization_required' => false,
                'date_mode' => 'optional_range',
                'start_date_label' => 'Tanggal Mulai (Opsional)',
                'end_date_label' => 'Tanggal Selesai (Opsional)',
                'end_date_required' => false,
                'current_label' => 'Masih aktif berlangsung',
                'short_desc_placeholder' => 'Ringkasan singkat portofolio kustom untuk ditampilkan di CV...',
                'extra_fields' => [
                    [
                        'key' => 'custom_category',
                        'label' => 'Kategori Kustom',
                        'type' => 'text',
                        'required' => true,
                        'max' => 100,
                        'placeholder' => 'Contoh: Reviewer Jurnal / Karya Kreatif / Komunitas',
                    ],
                    [
                        'key' => 'additional_info',
                        'label' => 'Informasi Tambahan',
                        'type' => 'textarea',
                        'required' => false,
                        'max' => 1500,
                        'placeholder' => 'Detail pelengkap sesuai kebutuhan section khusus di CV Anda...',
                    ],
                ],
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
     * Slugs of active item-based submodules (#2 through #17).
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
     * Build concise, category-specific subtitle segments for table/card display.
     *
     * @return list<string>
     */
    public static function subtitlePartsFor(PortofolioItem $item, string $slug): array
    {
        $parts = match ($slug) {
            'education' => [
                $item->organization,
                $item->extra('degree_level'),
                $item->extra('gpa') ? 'IPK '.$item->extra('gpa') : null,
            ],
            'work-experience' => [
                $item->organization,
                $item->extra('employment_type'),
                $item->extra('location'),
            ],
            'teaching-experience' => [
                $item->organization,
                $item->extra('study_program'),
                $item->extra('teaching_role'),
                $item->extra('credits'),
            ],
            'training-speaking' => [
                $item->extra('role'),
                $item->extra('location') ?? $item->organization,
                $item->extra('location') ? $item->organization : null,
            ],
            'project-experience' => [
                $item->extra('role'),
                $item->organization,
                $item->extra('technologies'),
            ],
            'research' => [
                $item->extra('scheme'),
                $item->extra('role'),
                $item->extra('funding'),
            ],
            'scientific-publications' => [
                $item->organization,
                $item->extra('author_position'),
                $item->extra('indexing'),
                $item->extra('doi') ? 'DOI: '.$item->extra('doi') : null,
            ],
            'community-service' => [
                $item->organization,
                $item->extra('role'),
                $item->extra('output') ? Str::limit((string) $item->extra('output'), 48) : null,
            ],
            'certifications' => [
                $item->organization,
                $item->extra('credential_number') ? 'No. '.$item->extra('credential_number') : null,
                $item->is_current
                    ? 'Berlaku seumur hidup'
                    : ($item->end_date ? 'Berlaku s.d. '.$item->end_date->translatedFormat('M Y') : null),
            ],
            'skills-competencies' => [
                $item->extra('skill_category'),
                $item->extra('proficiency_level'),
            ],
            'awards-achievements' => [
                $item->organization,
                $item->extra('level'),
            ],
            'organization-experience' => [
                $item->organization,
                $item->period_label,
            ],
            'intellectual-property' => [
                $item->extra('ip_type'),
                $item->extra('registration_number') ? 'No. '.$item->extra('registration_number') : null,
                $item->organization,
            ],
            'business-entrepreneurship' => [
                $item->extra('business_sector'),
                $item->extra('role'),
                $item->extra('products_services') ? Str::limit((string) $item->extra('products_services'), 48) : null,
            ],
            'professional-references' => [
                $item->extra('position'),
                $item->organization,
                $item->extra('contact'),
                $item->extra('relationship'),
            ],
            'custom-portfolio' => [
                $item->extra('custom_category'),
                $item->organization,
                $item->extra('additional_info') ? Str::limit((string) $item->extra('additional_info'), 48) : null,
            ],
            default => [$item->organization],
        };

        if ($item->short_description) {
            $parts[] = Str::limit($item->short_description, 48);
        }

        return array_values(array_filter(
            $parts,
            fn (mixed $value): bool => is_string($value) && trim($value) !== '',
        ));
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
