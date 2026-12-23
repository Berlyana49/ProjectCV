<?php

namespace App\Http\Requests;

use App\Support\MasterPortfolioCatalog;
use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class StorePortfolioItemRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        return $this->user() !== null || app()->environment('local');
    }

    /**
     * Normalize user input prior to running validation rules.
     */
    protected function prepareForValidation(): void
    {
        $categorySlug = $this->trimOrNull($this->input('category_slug'))
            ?? $this->route('portofolioItem')?->category?->slug;

        $definition = MasterPortfolioCatalog::get((string) $categorySlug)
            ?? MasterPortfolioCatalog::get('education')
            ?? [];
        $dateMode = $definition['date_mode'] ?? 'range';
        $showOrganization = (bool) ($definition['show_organization'] ?? true);

        $isCurrent = $this->boolean('is_current');
        $rawExtra = is_array($this->input('extra')) ? $this->input('extra') : [];
        $normalizedExtra = [];

        foreach ($rawExtra as $key => $value) {
            if (is_string($key)) {
                $normalizedExtra[$key] = $this->trimOrNull($value);
            }
        }

        $startDate = $this->trimOrNull($this->input('start_date'));
        $endDate = $isCurrent ? null : $this->trimOrNull($this->input('end_date'));
        $yearInput = $this->trimOrNull($this->input('year'));

        if ($dateMode === 'year') {
            $isCurrent = false;
            $endDate = null;

            if ($yearInput === null && $startDate !== null && preg_match('/^(\d{4})/', $startDate, $matches)) {
                $yearInput = $matches[1];
            }

            if ($yearInput !== null && preg_match('/^\d{4}$/', $yearInput) && (int) $yearInput >= 1900 && (int) $yearInput <= 2100) {
                $startDate = "{$yearInput}-01-01";
            } else {
                $startDate = null;
            }
        } elseif ($dateMode === 'none') {
            $isCurrent = false;
            $startDate = null;
            $endDate = null;
            $yearInput = null;
        }

        $this->merge([
            'category_slug' => $categorySlug,
            'title' => $this->trimOrNull($this->input('title')),
            'organization' => $showOrganization ? $this->trimOrNull($this->input('organization')) : null,
            'year' => $yearInput,
            'start_date' => $startDate,
            'end_date' => $endDate,
            'is_current' => $isCurrent,
            'short_description' => $this->trimOrNull($this->input('short_description')),
            'full_description' => $this->trimOrNull($this->input('full_description')),
            'tags_input' => $this->trimOrNull($this->input('tags_input')),
            'reference_url' => $this->normalizeUrl($this->input('reference_url')),
            'is_featured' => $this->boolean('is_featured'),
            'is_active' => $this->has('is_active') ? $this->boolean('is_active') : true,
            'extra' => $normalizedExtra,
        ]);
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        $definition = $this->categoryDefinition();
        $dateMode = $definition['date_mode'] ?? 'range';
        $isCurrent = $this->boolean('is_current');
        $showOrganization = (bool) ($definition['show_organization'] ?? true);

        $yearRules = ['nullable', 'integer', 'between:1900,2100'];
        $startDateRules = ['nullable', 'date'];
        $endDateRules = ['nullable', 'date'];

        if ($dateMode === 'year') {
            $yearRules = ['required', 'integer', 'between:1900,2100'];
        } elseif ($dateMode === 'range') {
            $startDateRules = ['required', 'date'];
            $endDateRules = $isCurrent
                ? ['nullable', 'date']
                : ['required', 'date', 'after_or_equal:start_date'];
        } elseif ($dateMode === 'single_or_range') {
            $startDateRules = ['required', 'date'];
            $endDateRules = $isCurrent
                ? ['nullable', 'date']
                : ['nullable', 'date', 'after_or_equal:start_date'];
        } elseif ($dateMode === 'optional_range') {
            $startDateRules = ['nullable', 'date'];
            $endDateRules = $isCurrent || blank($this->input('start_date'))
                ? ['nullable', 'date']
                : ['nullable', 'date', 'after_or_equal:start_date'];
        }

        $rules = [
            'category_slug' => ['required', 'string', Rule::in(MasterPortfolioCatalog::activeItemSlugs())],
            'title' => ['required', 'string', 'max:255'],
            'organization' => [
                ($showOrganization && ($definition['organization_required'] ?? false)) ? 'required' : 'nullable',
                'string',
                'max:255',
            ],
            'year' => $yearRules,
            'start_date' => $startDateRules,
            'end_date' => $endDateRules,
            'is_current' => ['nullable', 'boolean'],
            'short_description' => ['nullable', 'string', 'max:1000'],
            'full_description' => ['nullable', 'string', 'max:5000'],
            'tags_input' => [
                'nullable',
                'string',
                'max:300',
                function (string $attribute, mixed $value, \Closure $fail): void {
                    $tags = $this->parsedTags();

                    if (count($tags) > 10) {
                        $fail('Maksimal 10 tag topik per record.');

                        return;
                    }

                    foreach ($tags as $tag) {
                        if (mb_strlen($tag) > 40) {
                            $fail("Tag \"{$tag}\" melebihi batas 40 karakter.");

                            return;
                        }
                    }
                },
            ],
            'reference_url' => ['nullable', 'string', 'max:255', 'url:http,https'],
            'is_featured' => ['nullable', 'boolean'],
            'is_active' => ['nullable', 'boolean'],
            'extra' => ['nullable', 'array'],
            'attachments' => ['nullable', 'array', 'max:5'],
            'attachments.*' => ['file', 'mimes:pdf,jpg,jpeg,png,webp', 'max:10240'],
        ];

        foreach ($definition['extra_fields'] ?? [] as $field) {
            $fieldRules = [($field['required'] ?? false) ? 'required' : 'nullable', 'string'];

            if (($field['type'] ?? 'text') === 'select' && ! empty($field['options'])) {
                $fieldRules[] = Rule::in($field['options']);
            } elseif (isset($field['max'])) {
                $fieldRules[] = 'max:'.(int) $field['max'];
            }

            $rules['extra.'.$field['key']] = $fieldRules;
        }

        return $rules;
    }

    /**
     * Custom Indonesian error messages mapped to active submodule labels.
     *
     * @return array<string, string>
     */
    public function messages(): array
    {
        $definition = $this->categoryDefinition();
        $titleLabel = $definition['title_label'] ?? 'Judul';
        $orgLabel = $definition['organization_label'] ?? 'Institusi / Organisasi';
        $yearLabel = $definition['year_label'] ?? 'Tahun';
        $startLabel = $definition['start_date_label'] ?? 'Tanggal Mulai';
        $endLabel = $definition['end_date_label'] ?? 'Tanggal Selesai';

        $messages = [
            'category_slug.required' => 'Kategori submodul wajib dipilih.',
            'category_slug.in' => 'Kategori submodul belum aktif pada tahap ini.',
            'title.required' => "{$titleLabel} wajib diisi.",
            'title.max' => "{$titleLabel} maksimal 255 karakter.",
            'organization.required' => "{$orgLabel} wajib diisi.",
            'organization.max' => "{$orgLabel} maksimal 255 karakter.",
            'year.required' => "{$yearLabel} wajib diisi.",
            'year.integer' => "{$yearLabel} harus berupa 4 digit angka tahun (contoh: 2025).",
            'year.between' => "{$yearLabel} harus berada di antara tahun 1900 hingga 2100.",
            'start_date.required' => "{$startLabel} wajib diisi.",
            'start_date.date' => "Format {$startLabel} tidak valid.",
            'end_date.required' => "{$endLabel} wajib diisi jika status tidak masih berjalan.",
            'end_date.date' => "Format {$endLabel} tidak valid.",
            'end_date.after_or_equal' => "{$endLabel} harus sama atau setelah {$startLabel}.",
            'short_description.max' => 'Deskripsi singkat maksimal 1.000 karakter.',
            'full_description.max' => 'Deskripsi lengkap maksimal 5.000 karakter.',
            'reference_url.url' => 'URL referensi tidak valid. Contoh: https://github.com/project atau https://doi.org/...',
            'reference_url.max' => 'URL referensi maksimal 255 karakter.',
            'attachments.max' => 'Maksimal 5 file lampiran dalam satu kali unggah.',
            'attachments.*.file' => 'Lampiran harus berupa file yang valid.',
            'attachments.*.mimes' => 'Format lampiran harus PDF, JPG, JPEG, PNG, atau WebP.',
            'attachments.*.max' => 'Ukuran setiap lampiran maksimal 10 MB.',
        ];

        foreach ($definition['extra_fields'] ?? [] as $field) {
            $key = 'extra.'.$field['key'];
            $label = $field['label'];
            $messages["{$key}.required"] = "{$label} wajib diisi.";
            $messages["{$key}.in"] = "Pilihan {$label} tidak valid.";
            if (isset($field['max'])) {
                $messages["{$key}.max"] = "{$label} maksimal {$field['max']} karakter.";
            }
        }

        return $messages;
    }

    /**
     * Parse comma-separated tags input into a deduplicated list without leading `#`.
     *
     * @return list<string>
     */
    public function parsedTags(): array
    {
        $raw = (string) $this->input('tags_input', '');
        if (trim($raw) === '') {
            return [];
        }

        $parts = preg_split('/[,;\n]+/', $raw) ?: [];
        $tags = [];
        $seen = [];

        foreach ($parts as $part) {
            $clean = trim(ltrim(trim($part), '#'));
            if ($clean === '') {
                continue;
            }

            $key = mb_strtolower($clean);
            if (! isset($seen[$key])) {
                $seen[$key] = true;
                $tags[] = $clean;
            }
        }

        return $tags;
    }

    /**
     * Build the structured extra_attributes JSON payload for `portofolio_items`.
     *
     * @return array<string, mixed>
     */
    public function normalizedExtraAttributes(): array
    {
        $definition = $this->categoryDefinition();
        $extra = [];

        foreach ($definition['extra_fields'] ?? [] as $field) {
            $key = $field['key'];
            $value = $this->input("extra.{$key}");
            if (is_string($value) && $value !== '') {
                $extra[$key] = $value;
            }
        }

        $tags = $this->parsedTags();
        if ($tags !== []) {
            $extra['tags'] = $tags;
        }

        $referenceUrl = $this->input('reference_url');
        if (is_string($referenceUrl) && $referenceUrl !== '') {
            $extra['reference_url'] = $referenceUrl;
        }

        return $extra;
    }

    /**
     * @return array<string, mixed>
     */
    private function categoryDefinition(): array
    {
        $slug = (string) $this->input('category_slug', 'education');

        return MasterPortfolioCatalog::get($slug)
            ?? MasterPortfolioCatalog::get('education')
            ?? [];
    }

    private function trimOrNull(mixed $value): ?string
    {
        if (! is_string($value)) {
            return null;
        }

        $trimmed = trim($value);

        return $trimmed === '' ? null : $trimmed;
    }

    private function normalizeUrl(mixed $value): ?string
    {
        $trimmed = $this->trimOrNull($value);

        if ($trimmed === null) {
            return null;
        }

        if (! preg_match('/^[a-zA-Z][a-zA-Z0-9+\-.]*:/', $trimmed)) {
            return 'https://'.$trimmed;
        }

        return $trimmed;
    }
}
