<?php

namespace App\Http\Requests;

use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;

class UpsertUserProfileRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to update their personal profile.
     */
    public function authorize(): bool
    {
        return $this->user() !== null || app()->environment('local');
    }

    /**
     * Normalize user input before running validation rules.
     */
    protected function prepareForValidation(): void
    {
        $phone = $this->trimOrNull($this->input('phone'));
        if ($phone !== null) {
            $phone = preg_replace('/\s+/', ' ', $phone) ?? $phone;
        }

        $this->merge([
            'full_name' => $this->trimOrNull($this->input('full_name')),
            'title_prefix' => $this->trimOrNull($this->input('title_prefix')),
            'title_suffix' => $this->trimOrNull($this->input('title_suffix')),
            'profession' => $this->trimOrNull($this->input('profession')),
            'email' => $this->trimOrNull($this->input('email')),
            'phone' => $phone,
            'address' => $this->trimOrNull($this->input('address')),
            'biography' => $this->trimOrNull($this->input('biography')),
            'linkedin_url' => $this->normalizeUrl($this->input('linkedin_url')),
            'website_url' => $this->normalizeUrl($this->input('website_url')),
            'remove_photo' => $this->boolean('remove_photo'),
        ]);
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        return [
            'full_name' => ['required', 'string', 'max:150'],
            'title_prefix' => ['nullable', 'string', 'max:50'],
            'title_suffix' => ['nullable', 'string', 'max:80'],
            'profession' => ['required', 'string', 'max:150'],
            'email' => ['required', 'string', 'email', 'max:150'],
            'phone' => ['nullable', 'string', 'max:30', 'regex:/^[0-9+\-\s().]{6,30}$/'],
            'address' => ['nullable', 'string', 'max:500'],
            'biography' => ['nullable', 'string', 'max:2000'],
            'linkedin_url' => [
                'nullable',
                'string',
                'max:255',
                'url:http,https',
                function (string $attribute, mixed $value, \Closure $fail): void {
                    if (! is_string($value) || $value === '') {
                        return;
                    }

                    $host = strtolower((string) parse_url($value, PHP_URL_HOST));
                    $isLinkedIn = $host === 'linkedin.com'
                        || str_ends_with($host, '.linkedin.com')
                        || $host === 'lnkd.in';

                    if (! $isLinkedIn) {
                        $fail('Tautan LinkedIn harus mengarah ke domain linkedin.com (contoh: https://linkedin.com/in/username).');
                    }
                },
            ],
            'website_url' => ['nullable', 'string', 'max:255', 'url:http,https'],
            'photo' => ['nullable', 'file', 'image', 'mimes:jpg,jpeg,png,webp', 'max:2048'],
            'remove_photo' => ['nullable', 'boolean'],
        ];
    }

    /**
     * Custom validation messages in Indonesian.
     *
     * @return array<string, string>
     */
    public function messages(): array
    {
        return [
            'full_name.required' => 'Nama lengkap wajib diisi agar identitas Anda dapat ditampilkan di CV.',
            'full_name.max' => 'Nama lengkap maksimal 150 karakter.',
            'title_prefix.max' => 'Gelar depan maksimal 50 karakter.',
            'title_suffix.max' => 'Gelar belakang maksimal 80 karakter.',
            'profession.required' => 'Profesi atau jabatan utama wajib diisi sebagai headline profil Anda.',
            'profession.max' => 'Profesi maksimal 150 karakter.',
            'email.required' => 'Email kontak wajib diisi.',
            'email.email' => 'Format email tidak valid. Contoh: nama@domain.com.',
            'email.max' => 'Email maksimal 150 karakter.',
            'phone.regex' => 'Nomor telepon hanya boleh berisi angka, spasi, +, -, tanda kurung, dan titik (6–30 karakter).',
            'phone.max' => 'Nomor telepon maksimal 30 karakter.',
            'address.max' => 'Alamat maksimal 500 karakter.',
            'biography.max' => 'Biografi maksimal 2.000 karakter.',
            'linkedin_url.url' => 'URL LinkedIn tidak valid. Sertakan alamat lengkap seperti https://linkedin.com/in/username.',
            'linkedin_url.max' => 'URL LinkedIn maksimal 255 karakter.',
            'website_url.url' => 'URL website tidak valid. Contoh: https://portofolioanda.com.',
            'website_url.max' => 'URL website maksimal 255 karakter.',
            'photo.image' => 'File foto profil harus berupa gambar yang valid.',
            'photo.mimes' => 'Format foto harus JPG, JPEG, PNG, atau WebP.',
            'photo.max' => 'Ukuran foto maksimal 2 MB. Kompres gambar terlebih dahulu sebelum mengunggah.',
        ];
    }

    /**
     * Trim string inputs and normalize empty values to null.
     */
    private function trimOrNull(mixed $value): ?string
    {
        if (! is_string($value)) {
            return null;
        }

        $trimmed = trim($value);

        return $trimmed === '' ? null : $trimmed;
    }

    /**
     * Prepend https:// when a URL omits its scheme while leaving explicit schemes untouched for validation.
     */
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
