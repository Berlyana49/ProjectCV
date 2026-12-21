<?php

namespace App\Http\Controllers;

use App\Support\PortfolioUserResolver;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\View\View;
use Symfony\Component\HttpFoundation\StreamedResponse;

class SettingsController extends Controller
{
    private const SESSION_KEY = 'portocv_settings';

    /**
     * Display the Account Settings & Preferences workspace.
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

        $defaults = $this->defaultSettings($profile?->formatted_name, $profile?->email ?? $user?->email);
        $stored = (array) $request->session()->get(self::SESSION_KEY, []);
        $settings = array_merge($defaults, $stored);

        $activeCategory = (string) $request->query('tab', 'profile');
        $allowedCategories = ['profile', 'security', 'privacy', 'backup'];
        if (! in_array($activeCategory, $allowedCategories, true)) {
            $activeCategory = 'profile';
        }

        return view('settings.index', [
            'user' => $user,
            'profile' => $profile,
            'displayName' => $settings['full_name'],
            'settings' => $settings,
            'activeCategory' => $activeCategory,
            'search' => trim((string) $request->query('q', '')),
            'recordCount' => 128,
        ]);
    }

    /**
     * Save account profile, language, paper size, and privacy preferences.
     */
    public function update(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'full_name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'email', 'max:255'],
            'language' => ['required', 'in:id,en'],
            'paper_size' => ['required', 'in:a4,letter'],
            'private_by_default' => ['nullable', 'boolean'],
            'preserve_snapshot' => ['nullable', 'boolean'],
            'allow_public_pdf' => ['nullable', 'boolean'],
        ], [
            'full_name.required' => 'Nama lengkap dan gelar wajib diisi.',
            'email.required' => 'Email utama akun wajib diisi.',
            'email.email' => 'Format email tidak valid.',
        ]);

        $request->session()->put(self::SESSION_KEY, [
            'full_name' => $validated['full_name'],
            'email' => $validated['email'],
            'language' => $validated['language'],
            'paper_size' => $validated['paper_size'],
            'private_by_default' => $request->boolean('private_by_default'),
            'preserve_snapshot' => $request->boolean('preserve_snapshot'),
            'allow_public_pdf' => $request->boolean('allow_public_pdf'),
        ]);

        return redirect()
            ->route('settings.index')
            ->with('status', 'Perubahan pengaturan akun dan preferensi berhasil disimpan.');
    }

    /**
     * Validate and process password change form on the Security tab.
     */
    public function updatePassword(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'current_password' => ['required', 'string'],
            'password' => ['required', 'string', 'min:8', 'confirmed'],
        ], [
            'current_password.required' => 'Masukkan kata sandi saat ini.',
            'password.required' => 'Masukkan kata sandi baru.',
            'password.min' => 'Kata sandi baru minimal 8 karakter.',
            'password.confirmed' => 'Konfirmasi kata sandi baru tidak sesuai.',
        ]);

        $user = $request->user();
        if ($user !== null) {
            if (! Hash::check($validated['current_password'], $user->password)) {
                return back()->withErrors(['current_password' => 'Kata sandi saat ini tidak sesuai.']);
            }

            $user->forceFill(['password' => $validated['password']])->save();
        }

        return redirect()
            ->route('settings.index', ['tab' => 'security'])
            ->with('status', 'Kata sandi akun berhasil diperbarui.');
    }

    /**
     * Export a structured JSON backup of account settings and portfolio metadata.
     */
    public function exportBackup(Request $request): StreamedResponse|JsonResponse
    {
        $stored = (array) $request->session()->get(self::SESSION_KEY, []);
        $settings = array_merge($this->defaultSettings(), $stored);

        $payload = [
            'application' => 'PortoCV',
            'schema_version' => '1.0',
            'exported_at' => now()->toIso8601String(),
            'summary' => [
                'master_portfolio_records' => 128,
                'documents' => 42,
                'published_snapshots' => 4,
            ],
            'settings' => $settings,
        ];

        $fileName = 'portocv-backup-'.now()->format('Y-m-d').'.json';

        return response()->streamDownload(function () use ($payload): void {
            echo json_encode($payload, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES);
        }, $fileName, [
            'Content-Type' => 'application/json; charset=UTF-8',
        ]);
    }

    /**
     * Validate and restore settings from an uploaded JSON backup archive.
     */
    public function restoreBackup(Request $request): RedirectResponse
    {
        $request->validate([
            'backup_file' => ['required', 'file', 'mimes:json,txt', 'max:5120'],
        ], [
            'backup_file.required' => 'Pilih file arsip JSON backup terlebih dahulu.',
            'backup_file.mimes' => 'Format file backup harus berupa .json.',
            'backup_file.max' => 'Ukuran file backup maksimal 5 MB.',
        ]);

        $rawContent = (string) file_get_contents($request->file('backup_file')->getRealPath());
        $decoded = json_decode($rawContent, true);

        if (! is_array($decoded)) {
            return back()->withErrors(['backup_file' => 'Isi file JSON backup tidak valid.']);
        }

        if (isset($decoded['settings']) && is_array($decoded['settings'])) {
            $request->session()->put(
                self::SESSION_KEY,
                array_merge($this->defaultSettings(), $decoded['settings']),
            );
        }

        return redirect()
            ->route('settings.index')
            ->with('status', 'Arsip JSON backup berhasil dipulihkan.');
    }

    /**
     * Default account & preference values matching the PortoCV design specification.
     *
     * @return array{
     *     full_name: string,
     *     email: string,
     *     language: string,
     *     paper_size: string,
     *     private_by_default: bool,
     *     preserve_snapshot: bool,
     *     allow_public_pdf: bool,
     * }
     */
    private function defaultSettings(?string $profileName = null, ?string $profileEmail = null): array
    {
        return [
            'full_name' => $profileName ?: 'Ir. Asep Surahmat, M.Kom.',
            'email' => $profileEmail ?: 'asep.surahmat@institusi.ac.id',
            'language' => 'id',
            'paper_size' => 'a4',
            'private_by_default' => true,
            'preserve_snapshot' => true,
            'allow_public_pdf' => true,
        ];
    }
}
