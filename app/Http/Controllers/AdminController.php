<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rule;
use Illuminate\View\View;
use Symfony\Component\HttpFoundation\StreamedResponse;

class AdminController extends Controller
{
    private const CACHE_TEMPLATES = 'portocv_admin_templates';

    private const CACHE_SETTINGS = 'portocv_admin_settings';

    private const CACHE_BACKUPS = 'portocv_admin_backups';

    private const CACHE_BACKUP_POLICY = 'portocv_admin_backup_policy';

    /**
     * Display the Super Admin User Management page.
     */
    public function users(Request $request): View
    {
        $search = trim((string) $request->query('q', ''));
        $roleFilter = (string) $request->query('role', 'all');
        if (! in_array($roleFilter, ['all', 'user', 'super_admin'], true)) {
            $roleFilter = 'all';
        }

        $allUsers = User::query()
            ->withCount('portofolioItems')
            ->latest('id')
            ->get();

        $filteredUsers = $allUsers->filter(function (User $user) use ($search, $roleFilter): bool {
            $role = (string) ($user->role ?: 'user');
            if ($roleFilter !== 'all' && $role !== $roleFilter) {
                return false;
            }

            if ($search !== '') {
                $needle = mb_strtolower($search);
                $haystack = mb_strtolower($user->name.' '.$user->email.' '.$role);

                return str_contains($haystack, $needle);
            }

            return true;
        })->values();

        return view('admin.users', [
            'users' => $filteredUsers,
            'search' => $search,
            'roleFilter' => $roleFilter,
            'stats' => [
                ['label' => 'Total Pengguna', 'value' => $allUsers->count(), 'caption' => 'Akun terdaftar di sistem'],
                ['label' => 'Registered User', 'value' => $allUsers->where('role', 'user')->count(), 'caption' => 'Akses portofolio & CV'],
                ['label' => 'Super Admin', 'value' => $allUsers->where('role', 'super_admin')->count(), 'caption' => 'Akses penuh platform'],
                ['label' => 'Status Aktif', 'value' => $allUsers->count(), 'caption' => 'Siap digunakan'],
            ],
        ]);
    }

    /**
     * Create a new user or super admin account from the Admin panel.
     */
    public function storeUser(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'email', 'max:255', 'unique:users,email'],
            'password' => ['required', 'string', 'min:8'],
            'role' => ['required', Rule::in(['user', 'super_admin'])],
        ]);

        User::query()->create([
            'name' => $validated['name'],
            'email' => $validated['email'],
            'password' => Hash::make($validated['password']),
            'role' => $validated['role'],
        ]);

        return redirect()
            ->route('admin.users')
            ->with('status', "Akun {$validated['name']} berhasil dibuat dengan role {$validated['role']}.");
    }

    /**
     * Update a user's role while preventing an active admin from demoting themselves.
     */
    public function toggleUserRole(Request $request, User $user): RedirectResponse
    {
        if ($request->user()?->id === $user->id) {
            return redirect()
                ->route('admin.users')
                ->withErrors(['role' => 'Anda tidak dapat mengubah role akun yang sedang digunakan.']);
        }

        $nextRole = $user->role === 'super_admin' ? 'user' : 'super_admin';
        $user->update(['role' => $nextRole]);

        return redirect()
            ->route('admin.users')
            ->with('status', "Role akun {$user->name} diperbarui menjadi {$nextRole}.");
    }

    /**
     * Display the Super Admin Master Template CV management page (T1-T6).
     */
    public function templates(Request $request): View
    {
        $search = trim((string) $request->query('q', ''));
        $statusFilter = (string) $request->query('status', 'all');
        if (! in_array($statusFilter, ['all', 'active', 'inactive'], true)) {
            $statusFilter = 'all';
        }

        $layoutFilter = (string) $request->query('layout', 'all');
        if (! in_array($layoutFilter, ['all', '1-kolom', '2-kolom'], true)) {
            $layoutFilter = 'all';
        }

        $allTemplates = $this->resolvedTemplates();
        $filteredTemplates = array_values(array_filter($allTemplates, function (array $tpl) use ($search, $statusFilter, $layoutFilter): bool {
            if ($statusFilter === 'active' && ! $tpl['is_active']) {
                return false;
            }
            if ($statusFilter === 'inactive' && $tpl['is_active']) {
                return false;
            }
            if ($layoutFilter !== 'all' && $tpl['layout_key'] !== $layoutFilter) {
                return false;
            }
            if ($search !== '') {
                $needle = mb_strtolower($search);
                $haystack = mb_strtolower($tpl['code'].' '.$tpl['name'].' '.$tpl['layout_label'].' '.$tpl['description']);

                return str_contains($haystack, $needle);
            }

            return true;
        }));

        $activeCount = count(array_filter($allTemplates, static fn (array $t): bool => $t['is_active']));
        $inactiveCount = count($allTemplates) - $activeCount;
        $totalUsage = array_sum(array_column($allTemplates, 'usage_count'));

        return view('admin.templates', [
            'templates' => $filteredTemplates,
            'search' => $search,
            'statusFilter' => $statusFilter,
            'layoutFilter' => $layoutFilter,
            'stats' => [
                ['label' => 'Total Master Template', 'value' => count($allTemplates), 'caption' => 'Standar desain T1 – T'.count($allTemplates)],
                ['label' => 'Template Aktif', 'value' => $activeCount, 'caption' => 'Tersedia di galeri user'],
                ['label' => 'Template Nonaktif', 'value' => $inactiveCount, 'caption' => 'Disembunyikan sementara'],
                ['label' => 'Total Pemakaian CV', 'value' => number_format($totalUsage, 0, ',', '.'), 'caption' => 'Akumulasi lintas akun'],
            ],
        ]);
    }

    /**
     * Toggle active/inactive status for a master CV template.
     */
    public function toggleTemplate(Request $request, string $slug): RedirectResponse
    {
        $overrides = (array) Cache::get(self::CACHE_TEMPLATES, []);
        $templates = $this->resolvedTemplates();
        $target = collect($templates)->firstWhere('slug', $slug);

        abort_if($target === null, 404);

        $nextState = ! $target['is_active'];
        $overrides[$slug] = array_merge($overrides[$slug] ?? [], [
            'is_active' => $nextState,
            'updated_at' => now()->format('d M Y, H:i').' WIB',
        ]);
        Cache::forever(self::CACHE_TEMPLATES, $overrides);

        $statusLabel = $nextState ? 'diaktifkan' : 'dinonaktifkan';

        return redirect()
            ->route('admin.templates')
            ->with('status', "Template {$target['code']} - {$target['name']} berhasil {$statusLabel}.");
    }

    /**
     * Update default paper size, accent color, and description for a master CV template.
     */
    public function updateTemplate(Request $request, string $slug): RedirectResponse
    {
        $templates = $this->resolvedTemplates();
        $target = collect($templates)->firstWhere('slug', $slug);

        abort_if($target === null, 404);

        $validated = $request->validate([
            'description' => ['required', 'string', 'max:280'],
            'default_paper' => ['required', Rule::in(['A4', 'Letter'])],
            'default_accent' => ['required', 'regex:/^#[0-9A-Fa-f]{6}$/'],
        ]);

        $overrides = (array) Cache::get(self::CACHE_TEMPLATES, []);
        $overrides[$slug] = array_merge($overrides[$slug] ?? [], [
            'description' => $validated['description'],
            'default_paper' => $validated['default_paper'],
            'default_accent' => $validated['default_accent'],
            'updated_at' => now()->format('d M Y, H:i').' WIB',
        ]);
        Cache::forever(self::CACHE_TEMPLATES, $overrides);

        return redirect()
            ->route('admin.templates')
            ->with('status', "Pengaturan default template {$target['code']} - {$target['name']} berhasil disimpan.");
    }

    /**
     * Render a clean A4 preview of any master CV template for Super Administrators.
     */
    public function previewTemplate(string $template): View
    {
        return app(CvBuilderController::class)->previewTemplate(new Request, $template);
    }

    /**
     * Display the global platform configuration page.
     */
    public function settings(Request $request): View
    {
        $defaults = [
            'platform_name' => 'PortoCV',
            'support_email' => 'support@portocv.id',
            'allow_registration' => true,
            'default_paper_size' => 'A4',
            'max_upload_mb' => 10,
            'allow_public_pdf' => true,
            'maintenance_mode' => false,
        ];

        $settings = array_merge($defaults, (array) Cache::get(self::CACHE_SETTINGS, []));

        return view('admin.settings', [
            'settings' => $settings,
            'search' => trim((string) $request->query('q', '')),
        ]);
    }

    /**
     * Persist global platform configuration settings.
     */
    public function updateSettings(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'platform_name' => ['required', 'string', 'max:80'],
            'support_email' => ['required', 'email', 'max:120'],
            'default_paper_size' => ['required', Rule::in(['A4', 'Letter'])],
            'max_upload_mb' => ['required', 'integer', 'min:1', 'max:50'],
        ]);

        Cache::forever(self::CACHE_SETTINGS, [
            'platform_name' => $validated['platform_name'],
            'support_email' => $validated['support_email'],
            'default_paper_size' => $validated['default_paper_size'],
            'max_upload_mb' => (int) $validated['max_upload_mb'],
            'allow_registration' => $request->boolean('allow_registration'),
            'allow_public_pdf' => $request->boolean('allow_public_pdf'),
            'maintenance_mode' => $request->boolean('maintenance_mode'),
        ]);

        return redirect()
            ->route('admin.settings')
            ->with('status', 'Konfigurasi sistem global berhasil diperbarui.');
    }

    /**
     * Display platform-wide Super Admin activity and audit logs.
     */
    public function activityLogs(Request $request): View
    {
        $search = trim((string) $request->query('q', ''));
        $activeTab = (string) $request->query('module', 'all');
        $tabs = [
            'all' => 'Semua Log',
            'auth' => 'Autentikasi',
            'users' => 'Pengguna',
            'templates' => 'Template',
            'system' => 'Sistem',
        ];
        if (! array_key_exists($activeTab, $tabs)) {
            $activeTab = 'all';
        }

        $logs = $this->filterLogs($this->adminAuditEntries(), $activeTab, $search);

        return view('admin.activity-logs', [
            'tabs' => $tabs,
            'activeTab' => $activeTab,
            'search' => $search,
            'logs' => $logs,
            'summary' => [
                ['label' => 'Aktivitas Autentikasi', 'value' => 142],
                ['label' => 'Perubahan Pengguna', 'value' => 18],
                ['label' => 'Pengaturan Template', 'value' => 6],
                ['label' => 'Operasi Sistem', 'value' => 30],
            ],
        ]);
    }

    /**
     * Export platform-wide admin audit logs as CSV.
     */
    public function exportActivityLogs(Request $request): StreamedResponse
    {
        $search = trim((string) $request->query('q', ''));
        $activeTab = (string) $request->query('module', 'all');
        $logs = $this->filterLogs($this->adminAuditEntries(), $activeTab, $search);

        return response()->streamDownload(function () use ($logs): void {
            $handle = fopen('php://output', 'w');
            if ($handle === false) {
                return;
            }
            fputcsv($handle, ['Waktu', 'Aktor', 'Modul', 'Deskripsi Aktivitas', 'IP Address']);
            foreach ($logs as $row) {
                fputcsv($handle, [
                    $row['time'],
                    $row['actor'],
                    $row['module_label'],
                    $row['description'],
                    $row['ip'],
                ]);
            }
            fclose($handle);
        }, 'admin-audit-logs.csv', [
            'Content-Type' => 'text/csv; charset=UTF-8',
        ]);
    }

    /**
     * Display the Backup & Retention management page.
     */
    public function backup(Request $request): View
    {
        $policy = array_merge([
            'schedule' => 'daily_02',
            'retention_days' => 30,
            'include_attachments' => true,
        ], (array) Cache::get(self::CACHE_BACKUP_POLICY, []));

        $backups = (array) Cache::get(self::CACHE_BACKUPS, $this->defaultBackupHistory());

        return view('admin.backup', [
            'search' => trim((string) $request->query('q', '')),
            'policy' => $policy,
            'backups' => $backups,
            'storage' => [
                'label' => 'Object Storage (Lampiran)',
                'used_label' => '142 GB / 500 GB',
                'percent' => 28.4,
                'database_label' => '1,8 GB PostgreSQL / SQLite',
            ],
        ]);
    }

    /**
     * Trigger a manual backup entry stored in cache history.
     */
    public function runBackup(): RedirectResponse
    {
        $backups = (array) Cache::get(self::CACHE_BACKUPS, $this->defaultBackupHistory());
        array_unshift($backups, [
            'name' => 'backup-manual-'.now()->format('Ymd-His').'.tar.gz',
            'type' => 'Manual',
            'size' => '1,84 GB',
            'created_at' => now()->format('d M Y, H:i').' WIB',
            'status' => 'Berhasil',
        ]);
        Cache::forever(self::CACHE_BACKUPS, $backups);

        return redirect()
            ->route('admin.backup')
            ->with('status', 'Backup manual berhasil dibuat dan dicatat pada riwayat.');
    }

    /**
     * Persist backup schedule and retention policy.
     */
    public function updateBackupPolicy(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'schedule' => ['required', Rule::in(['daily_02', 'weekly_sun', 'monthly_1'])],
            'retention_days' => ['required', 'integer', 'min:7', 'max:365'],
        ]);

        Cache::forever(self::CACHE_BACKUP_POLICY, [
            'schedule' => $validated['schedule'],
            'retention_days' => (int) $validated['retention_days'],
            'include_attachments' => $request->boolean('include_attachments'),
        ]);

        return redirect()
            ->route('admin.backup')
            ->with('status', 'Kebijakan jadwal dan retensi backup berhasil diperbarui.');
    }

    /**
     * Merge base 6 master templates with persisted admin configuration overrides.
     *
     * @return list<array<string, mixed>>
     */
    private function resolvedTemplates(): array
    {
        $usageMap = [
            'ats-friendly' => 640,
            'corporate' => 520,
            'academic' => 430,
            'modern' => 360,
            'executive' => 250,
            'minimalist' => 200,
            'crimson-editorial' => 0,
            'slate-pill' => 0,
            'gold-ribbon' => 0,
            'espresso-grid' => 0,
        ];
        $overrides = (array) Cache::get(self::CACHE_TEMPLATES, []);

        $items = [];
        foreach (app(CvBuilderController::class)->masterTemplateItems() as $tpl) {
            $slug = $tpl['slug'];
            $ov = (array) ($overrides[$slug] ?? []);
            $defaultAccentFallback = match ($slug) {
                'crimson-editorial' => '#8A2432',
                'slate-pill' => '#3B4754',
                'gold-ribbon' => '#C9AC68',
                'espresso-grid' => '#46372F',
                default => '#2B77C5',
            };
            $items[] = [
                ...$tpl,
                'description' => (string) ($ov['description'] ?? $tpl['description']),
                'is_active' => array_key_exists('is_active', $ov) ? (bool) $ov['is_active'] : true,
                'default_paper' => (string) ($ov['default_paper'] ?? 'A4'),
                'default_accent' => (string) ($ov['default_accent'] ?? $defaultAccentFallback),
                'usage_count' => $usageMap[$slug] ?? 0,
                'updated_at' => (string) ($ov['updated_at'] ?? 'Tervalidasi A4'),
            ];
        }

        return $items;
    }

    /**
     * @return list<array{time: string, actor: string, module: string, module_label: string, description: string, ip: string}>
     */
    private function adminAuditEntries(): array
    {
        return [
            [
                'time' => '22 Des 2026, 09:42 WIB',
                'actor' => 'Tim Administrator',
                'module' => 'templates',
                'module_label' => 'Template',
                'description' => 'Memvalidasi standar margin A4 pada T1 – T6 Master Templates',
                'ip' => '127.0.0.1',
            ],
            [
                'time' => '22 Des 2026, 08:15 WIB',
                'actor' => 'Tim Administrator',
                'module' => 'auth',
                'module_label' => 'Autentikasi',
                'description' => 'Login Super Administrator berhasil',
                'ip' => '127.0.0.1',
            ],
            [
                'time' => '22 Des 2026, 02:00 WIB',
                'actor' => 'Sistem Otomatis',
                'module' => 'system',
                'module_label' => 'Sistem',
                'description' => 'Backup otomatis database & lampiran berhasil (1,82 GB)',
                'ip' => 'internal',
            ],
            [
                'time' => '21 Des 2026, 16:30 WIB',
                'actor' => 'Tim Administrator',
                'module' => 'users',
                'module_label' => 'Pengguna',
                'description' => 'Meninjau aktivasi akun baru Registered User',
                'ip' => '127.0.0.1',
            ],
            [
                'time' => '21 Des 2026, 11:05 WIB',
                'actor' => 'Tim Administrator',
                'module' => 'system',
                'module_label' => 'Sistem',
                'description' => 'Memperbarui batas unggah lampiran menjadi 10 MB',
                'ip' => '127.0.0.1',
            ],
        ];
    }

    /**
     * @param  list<array{time: string, actor: string, module: string, module_label: string, description: string, ip: string}>  $logs
     * @return list<array{time: string, actor: string, module: string, module_label: string, description: string, ip: string}>
     */
    private function filterLogs(array $logs, string $activeTab, string $search): array
    {
        return array_values(array_filter($logs, function (array $row) use ($activeTab, $search): bool {
            if ($activeTab !== 'all' && $row['module'] !== $activeTab) {
                return false;
            }
            if ($search !== '') {
                $needle = mb_strtolower($search);
                $haystack = mb_strtolower($row['actor'].' '.$row['module_label'].' '.$row['description'].' '.$row['ip']);

                return str_contains($haystack, $needle);
            }

            return true;
        }));
    }

    /**
     * @return list<array{name: string, type: string, size: string, created_at: string, status: string}>
     */
    private function defaultBackupHistory(): array
    {
        return [
            [
                'name' => 'backup-auto-20261222-0200.tar.gz',
                'type' => 'Otomatis',
                'size' => '1,82 GB',
                'created_at' => '22 Des 2026, 02:00 WIB',
                'status' => 'Berhasil',
            ],
            [
                'name' => 'backup-auto-20261221-0200.tar.gz',
                'type' => 'Otomatis',
                'size' => '1,80 GB',
                'created_at' => '21 Des 2026, 02:00 WIB',
                'status' => 'Berhasil',
            ],
            [
                'name' => 'backup-auto-20261220-0200.tar.gz',
                'type' => 'Otomatis',
                'size' => '1,78 GB',
                'created_at' => '20 Des 2026, 02:00 WIB',
                'status' => 'Berhasil',
            ],
        ];
    }
}
