<?php

namespace App\Http\Controllers;

use App\Models\PortofolioAttachment;
use App\Models\PortofolioItem;
use App\Support\PortfolioUserResolver;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class DocumentLibraryController extends Controller
{
    /**
     * Display the user's private Document Library workspace.
     */
    public function index(Request $request): View
    {
        $user = PortfolioUserResolver::resolve($request);
        $user->loadMissing('profile');

        $search = trim((string) $request->query('q', ''));
        $activeTab = (string) $request->query('type', 'all');

        $tabs = $this->categoryTabs();
        if (! array_key_exists($activeTab, $tabs)) {
            $activeTab = 'all';
        }

        $allAttachments = PortofolioAttachment::query()
            ->where('user_id', $user->id)
            ->with(['portofolioItem.category'])
            ->latest('id')
            ->get();

        $totalCount = $allAttachments->count();
        $privateCount = $allAttachments->where('is_public', false)->count();
        $publicCount = $allAttachments->where('is_public', true)->count();
        $totalBytes = (int) $allAttachments->sum('file_size');
        $isPreviewSample = false;

        if ($allAttachments->isEmpty()) {
            $isPreviewSample = true;
            $documents = collect($this->sampleDocuments())
                ->filter(function (array $row) use ($activeTab, $search): bool {
                    if ($activeTab !== 'all' && $row['type_slug'] !== $activeTab) {
                        return false;
                    }

                    if ($search !== '') {
                        $needle = mb_strtolower($search);
                        $haystack = mb_strtolower($row['file_name'].' '.$row['type_label'].' '.$row['relation_label']);

                        return str_contains($haystack, $needle);
                    }

                    return true;
                })
                ->values();

            $stats = [
                'total' => 42,
                'private' => 39,
                'public' => 3,
                'used_capacity' => '128 MB',
            ];
        } else {
            $filteredAttachments = $allAttachments->filter(function (PortofolioAttachment $attachment) use ($activeTab, $search): bool {
                $mappedType = $this->resolveDocumentType($attachment);

                if ($activeTab !== 'all' && $mappedType['slug'] !== $activeTab) {
                    return false;
                }

                if ($search !== '') {
                    $needle = mb_strtolower($search);
                    $haystack = mb_strtolower(implode(' ', array_filter([
                        $attachment->file_name,
                        $attachment->title,
                        $mappedType['label'],
                        $attachment->portofolioItem?->title,
                        $attachment->portofolioItem?->organization,
                        $attachment->portofolioItem?->category?->name,
                    ])));

                    return str_contains($haystack, $needle);
                }

                return true;
            })->values();

            $documents = $filteredAttachments->map(function (PortofolioAttachment $attachment): array {
                $type = $this->resolveDocumentType($attachment);
                $categoryName = $attachment->portofolioItem?->category?->name ?? 'Master Portfolio';
                $uploadedLabel = $attachment->created_at?->translatedFormat('d M Y') ?? '-';
                $metaLabel = $attachment->is_public
                    ? "Relasi: {$categoryName} · Dibagikan di Public CV"
                    : "Relasi: {$categoryName} · Diunggah {$uploadedLabel}";

                return [
                    'model' => $attachment,
                    'file_name' => $attachment->file_name,
                    'type_slug' => $type['slug'],
                    'type_label' => $type['label'],
                    'relation_label' => $categoryName,
                    'meta_label' => $metaLabel,
                    'size_label' => $attachment->formatted_size,
                    'is_public' => (bool) $attachment->is_public,
                ];
            });

            $stats = [
                'total' => $totalCount,
                'private' => $privateCount,
                'public' => $publicCount,
                'used_capacity' => $this->formatBytes($totalBytes),
            ];
        }

        $portfolioItems = PortofolioItem::query()
            ->ownedBy($user)
            ->with('category')
            ->latestFirst()
            ->get();

        return view('document-library.index', [
            'user' => $user,
            'profile' => $user->profile,
            'isLocalPreviewUser' => $request->user() === null,
            'isPreviewSample' => $isPreviewSample,
            'documents' => $documents,
            'portfolioItems' => $portfolioItems,
            'tabs' => $tabs,
            'activeTab' => $activeTab,
            'search' => $search,
            'stats' => $stats,
        ]);
    }

    /**
     * Store a new private attachment linked to one of the user's portfolio records.
     */
    public function store(Request $request): RedirectResponse
    {
        $user = PortfolioUserResolver::resolve($request);

        $validated = $request->validate([
            'portofolio_item_id' => [
                'required',
                'integer',
                Rule::exists('portofolio_items', 'id')->where(fn ($q) => $q->where('user_id', $user->id)),
            ],
            'title' => ['nullable', 'string', 'max:255'],
            'document' => ['required', 'file', 'mimes:pdf,png,jpg,jpeg', 'max:10240'],
        ], [
            'portofolio_item_id.required' => 'Pilih record portofolio terkait terlebih dahulu.',
            'portofolio_item_id.exists' => 'Record portofolio yang dipilih tidak ditemukan.',
            'document.required' => 'Pilih file dokumen untuk diunggah.',
            'document.mimes' => 'Format dokumen harus PDF, PNG, atau JPG.',
            'document.max' => 'Ukuran dokumen maksimal 10 MB.',
        ]);

        $item = PortofolioItem::query()
            ->ownedBy($user)
            ->findOrFail($validated['portofolio_item_id']);

        $file = $request->file('document');
        $path = Storage::disk('local')->putFile(
            "portfolio-attachments/{$user->id}/{$item->id}",
            $file,
        );

        if ($path === false) {
            return back()->withErrors(['document' => 'Gagal menyimpan dokumen ke penyimpanan privat.']);
        }

        $originalName = $file->getClientOriginalName();
        $customTitle = trim((string) ($validated['title'] ?? ''));
        $baseTitle = $customTitle !== ''
            ? $customTitle
            : (pathinfo($originalName, PATHINFO_FILENAME) ?: 'Dokumen');

        PortofolioAttachment::query()->create([
            'user_id' => $user->id,
            'portofolio_item_id' => $item->id,
            'title' => $baseTitle,
            'file_name' => $originalName,
            'file_path' => $path,
            'mime_type' => $file->getClientMimeType() ?: $file->getMimeType(),
            'file_size' => (int) ($file->getSize() ?? 0),
            'is_public' => false,
        ]);

        return redirect()
            ->route('document-library.index')
            ->with('status', "Dokumen \"{$originalName}\" berhasil diunggah dengan status Privat.");
    }

    /**
     * Filter tabs matching the Document Library layout.
     *
     * @return array<string, string>
     */
    private function categoryTabs(): array
    {
        return [
            'all' => 'Semua',
            'sertifikat' => 'Sertifikat',
            'ijazah' => 'Ijazah',
            'surat-tugas' => 'Surat Tugas',
            'bukti-publikasi' => 'Bukti Publikasi',
            'hki' => 'HKI',
        ];
    }

    /**
     * Map an attachment's portfolio category or title to a Document Library category label.
     *
     * @return array{slug: string, label: string}
     */
    private function resolveDocumentType(PortofolioAttachment $attachment): array
    {
        $categorySlug = $attachment->portofolioItem?->category?->slug ?? '';
        $nameText = mb_strtolower($attachment->file_name.' '.$attachment->title);

        return match ($categorySlug) {
            'certifications' => ['slug' => 'sertifikat', 'label' => 'Sertifikat'],
            'education' => ['slug' => 'ijazah', 'label' => 'Ijazah'],
            'training-speaking' => ['slug' => 'surat-tugas', 'label' => 'Surat Tugas'],
            'scientific-publications', 'research' => ['slug' => 'bukti-publikasi', 'label' => 'Bukti Publikasi'],
            'intellectual-property' => ['slug' => 'hki', 'label' => 'HKI'],
            default => $this->inferTypeFromFilename($nameText, $attachment->portofolioItem?->category?->name),
        };
    }

    /**
     * Fallback classification when a record comes from other portfolio categories.
     *
     * @return array{slug: string, label: string}
     */
    private function inferTypeFromFilename(string $text, ?string $fallbackCategory): array
    {
        if (str_contains($text, 'hki') || str_contains($text, 'hak cipta') || str_contains($text, 'paten')) {
            return ['slug' => 'hki', 'label' => 'HKI'];
        }
        if (str_contains($text, 'ijazah') || str_contains($text, 'transkrip')) {
            return ['slug' => 'ijazah', 'label' => 'Ijazah'];
        }
        if (str_contains($text, 'surat') || str_contains($text, 'tugas')) {
            return ['slug' => 'surat-tugas', 'label' => 'Surat Tugas'];
        }
        if (str_contains($text, 'loa') || str_contains($text, 'publikasi') || str_contains($text, 'jurnal')) {
            return ['slug' => 'bukti-publikasi', 'label' => 'Bukti Publikasi'];
        }
        if (str_contains($text, 'sertifikat') || str_contains($text, 'cert')) {
            return ['slug' => 'sertifikat', 'label' => 'Sertifikat'];
        }

        return [
            'slug' => 'lainnya',
            'label' => $fallbackCategory ?: 'Lampiran',
        ];
    }

    /**
     * Sample document rows displayed when no real attachments have been uploaded yet.
     *
     * @return list<array{
     *     model: null,
     *     file_name: string,
     *     type_slug: string,
     *     type_label: string,
     *     relation_label: string,
     *     meta_label: string,
     *     size_label: string,
     *     is_public: bool,
     * }>
     */
    private function sampleDocuments(): array
    {
        return [
            [
                'model' => null,
                'file_name' => 'Sertifikat_COBIT2019_ISACA.pdf',
                'type_slug' => 'sertifikat',
                'type_label' => 'Sertifikat',
                'relation_label' => 'Certifications',
                'meta_label' => 'Relasi: Certifications · Diunggah 12 Des 2026',
                'size_label' => '1.4 MB',
                'is_public' => false,
            ],
            [
                'model' => null,
                'file_name' => 'Surat_Tugas_Samora_Group_2026.pdf',
                'type_slug' => 'surat-tugas',
                'type_label' => 'Surat Tugas',
                'relation_label' => 'Training & Speaking',
                'meta_label' => 'Relasi: Training & Speaking · Diunggah 10 Des 2026',
                'size_label' => '860 KB',
                'is_public' => false,
            ],
            [
                'model' => null,
                'file_name' => 'Ijazah_MKom_Universitas_Indonesia.pdf',
                'type_slug' => 'ijazah',
                'type_label' => 'Ijazah',
                'relation_label' => 'Education',
                'meta_label' => 'Relasi: Education · Diunggah 01 Nov 2026',
                'size_label' => '2.1 MB',
                'is_public' => false,
            ],
            [
                'model' => null,
                'file_name' => 'LOA_IJAI_Disaster_Management_2026.pdf',
                'type_slug' => 'bukti-publikasi',
                'type_label' => 'Bukti Publikasi',
                'relation_label' => 'Scientific Publications',
                'meta_label' => 'Relasi: Scientific Publications · Dibagikan di CV Akademik 2026',
                'size_label' => '1.1 MB',
                'is_public' => true,
            ],
            [
                'model' => null,
                'file_name' => 'Sertifikat_HKI_PortoCV_EC002026.pdf',
                'type_slug' => 'hki',
                'type_label' => 'HKI',
                'relation_label' => 'Intellectual Property',
                'meta_label' => 'Relasi: Intellectual Property · Dibagikan di CV Akademik 2026',
                'size_label' => '940 KB',
                'is_public' => true,
            ],
        ];
    }

    private function formatBytes(int $bytes): string
    {
        if ($bytes >= 1073741824) {
            return number_format($bytes / 1073741824, 1).' GB';
        }

        if ($bytes >= 1048576) {
            return number_format($bytes / 1048576, 1).' MB';
        }

        if ($bytes >= 1024) {
            return (int) ceil($bytes / 1024).' KB';
        }

        return $bytes.' B';
    }
}
