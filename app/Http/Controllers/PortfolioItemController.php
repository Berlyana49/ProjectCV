<?php

namespace App\Http\Controllers;

use App\Http\Requests\StorePortfolioItemRequest;
use App\Models\PortofolioAttachment;
use App\Models\PortofolioCategory;
use App\Models\PortofolioItem;
use App\Models\User;
use App\Support\MasterPortfolioCatalog;
use App\Support\PortfolioUserResolver;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Arr;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Gate;
use Illuminate\Support\Facades\Storage;
use Illuminate\View\View;

class PortfolioItemController extends Controller
{
    /**
     * Display the Master Portfolio workspace for the active submodule (#2-#17).
     */
    public function index(Request $request, ?string $category = null): View
    {
        $user = PortfolioUserResolver::resolve($request);
        $user->loadMissing('profile');
        Gate::forUser($user)->authorize('viewAny', PortofolioItem::class);

        $categories = MasterPortfolioCatalog::ensureSeeded();
        $activeSlug = $category ?? 'education';

        if (! in_array($activeSlug, MasterPortfolioCatalog::activeItemSlugs(), true)) {
            abort(404);
        }

        $activeCategory = $categories->get($activeSlug);
        $definition = MasterPortfolioCatalog::get($activeSlug);

        $search = trim((string) $request->query('q', ''));
        $status = (string) $request->query('status', 'active');
        if (! in_array($status, ['active', 'archived', 'all'], true)) {
            $status = 'active';
        }

        $yearRaw = $request->query('year');
        $year = is_scalar($yearRaw) && ctype_digit((string) $yearRaw) ? (int) $yearRaw : null;

        $tagFilter = ltrim(trim((string) $request->query('tag', '')), '#');
        $featuredOnly = $request->boolean('featured');
        $sort = (string) $request->query('sort', 'featured_latest');
        if (! in_array($sort, ['featured_latest', 'newest', 'oldest', 'title_asc'], true)) {
            $sort = 'featured_latest';
        }

        $baseQuery = PortofolioItem::query()
            ->ownedBy($user)
            ->inCategory($activeCategory);

        $itemsQuery = (clone $baseQuery)
            ->with(['category', 'attachments'])
            ->withCount('cvSectionItems');

        if ($status === 'active') {
            $itemsQuery->active();
        } elseif ($status === 'archived') {
            $itemsQuery->archived();
        }

        if ($featuredOnly) {
            $itemsQuery->featured();
        }

        if ($search !== '') {
            $itemsQuery->search($search);
        }

        if ($year !== null) {
            $itemsQuery->inYear($year);
        }

        if ($tagFilter !== '') {
            $itemsQuery->withTag($tagFilter);
        }

        match ($sort) {
            'newest' => $itemsQuery->orderByDesc('start_date')->orderByDesc('id'),
            'oldest' => $itemsQuery->orderBy('start_date')->orderBy('id'),
            'title_asc' => $itemsQuery->orderBy('title')->orderByDesc('id'),
            default => $itemsQuery->latestFirst(),
        };

        $items = $itemsQuery->get();

        // Gather metadata for filters from all records in this category owned by the user
        $categoryRecords = (clone $baseQuery)
            ->select(['id', 'start_date', 'end_date', 'extra_attributes', 'is_active'])
            ->get();

        $availableYears = $categoryRecords
            ->flatMap(fn (PortofolioItem $record): array => array_filter([
                $record->start_date?->year,
                $record->end_date?->year,
            ]))
            ->unique()
            ->sortDesc()
            ->values()
            ->all();

        $availableTags = $categoryRecords
            ->flatMap(fn (PortofolioItem $record): array => $record->tags)
            ->unique()
            ->sort()
            ->values()
            ->all();

        $activeCount = $categoryRecords->where('is_active', true)->count();
        $archivedCount = $categoryRecords->where('is_active', false)->count();

        $editingItem = null;
        $editId = $request->query('edit');
        if (is_scalar($editId) && ctype_digit((string) $editId)) {
            $candidate = PortofolioItem::query()
                ->with(['category', 'attachments'])
                ->find((int) $editId);

            if ($candidate !== null) {
                Gate::forUser($user)->authorize('view', $candidate);
                if ((int) $candidate->portofolio_category_id === (int) $activeCategory->getKey()) {
                    $editingItem = $candidate;
                }
            }
        }

        $drawerMode = $editingItem !== null || old('_method') === 'PUT' ? 'edit' : 'create';
        $drawerOpen = $editingItem !== null
            || $request->boolean('create')
            || $request->session()->has('errors');

        return view('master-portfolio.items', [
            'user' => $user,
            'profile' => $user->profile,
            'isLocalPreviewUser' => $request->user() === null,
            'sidebarCategories' => MasterPortfolioCatalog::sidebarDataFor($user),
            'activeSubmoduleSlug' => $activeSlug,
            'activeCategory' => $activeCategory,
            'definition' => $definition,
            'items' => $items,
            'activeCount' => $activeCount,
            'archivedCount' => $archivedCount,
            'availableYears' => $availableYears,
            'availableTags' => $availableTags,
            'suggestedTags' => MasterPortfolioCatalog::suggestedTags(),
            'editingItem' => $editingItem,
            'drawerMode' => $drawerMode,
            'drawerOpen' => $drawerOpen,
            'filters' => [
                'q' => $search,
                'status' => $status,
                'year' => $year,
                'tag' => $tagFilter,
                'featured' => $featuredOnly,
                'sort' => $sort,
            ],
        ]);
    }

    /**
     * Store a newly created portfolio record and its private supporting attachments.
     */
    public function store(StorePortfolioItemRequest $request): RedirectResponse
    {
        $user = PortfolioUserResolver::resolve($request);
        Gate::forUser($user)->authorize('create', PortofolioItem::class);

        MasterPortfolioCatalog::ensureSeeded();
        $categorySlug = (string) $request->validated('category_slug');
        $category = PortofolioCategory::query()->where('slug', $categorySlug)->firstOrFail();

        $uploadedPaths = [];
        $item = null;

        try {
            DB::transaction(function () use ($request, $user, $category, &$item, &$uploadedPaths): void {
                $item = PortofolioItem::query()->create([
                    'user_id' => $user->id,
                    'portofolio_category_id' => $category->id,
                    'title' => $request->validated('title'),
                    'organization' => $request->validated('organization'),
                    'start_date' => $request->validated('start_date'),
                    'end_date' => $request->validated('end_date'),
                    'is_current' => $request->boolean('is_current'),
                    'short_description' => $request->validated('short_description'),
                    'full_description' => $request->validated('full_description'),
                    'extra_attributes' => $request->normalizedExtraAttributes(),
                    'is_featured' => $request->boolean('is_featured'),
                    'is_active' => $request->boolean('is_active', true),
                ]);

                $uploadedPaths = $this->storeUploadedAttachments($request, $user, $item);
            });
        } catch (\Throwable $exception) {
            if ($uploadedPaths !== []) {
                Storage::disk('local')->delete($uploadedPaths);
            }

            throw $exception;
        }

        return redirect()
            ->route('master-portfolio.category', ['category' => $category->slug])
            ->with('status', "Record \"{$item->title}\" berhasil ditambahkan ke {$category->name}.");
    }

    /**
     * Update an existing portfolio record and optionally append new private attachments.
     */
    public function update(StorePortfolioItemRequest $request, PortofolioItem $portofolioItem): RedirectResponse
    {
        $user = PortfolioUserResolver::resolve($request);
        Gate::forUser($user)->authorize('update', $portofolioItem);

        MasterPortfolioCatalog::ensureSeeded();
        $categorySlug = (string) $request->validated('category_slug');
        $category = PortofolioCategory::query()->where('slug', $categorySlug)->firstOrFail();

        $uploadedPaths = [];

        try {
            DB::transaction(function () use ($request, $user, $category, $portofolioItem, &$uploadedPaths): void {
                $portofolioItem->update([
                    'portofolio_category_id' => $category->id,
                    'title' => $request->validated('title'),
                    'organization' => $request->validated('organization'),
                    'start_date' => $request->validated('start_date'),
                    'end_date' => $request->validated('end_date'),
                    'is_current' => $request->boolean('is_current'),
                    'short_description' => $request->validated('short_description'),
                    'full_description' => $request->validated('full_description'),
                    'extra_attributes' => $request->normalizedExtraAttributes(),
                    'is_featured' => $request->boolean('is_featured'),
                    'is_active' => $request->boolean('is_active', $portofolioItem->is_active),
                ]);

                $uploadedPaths = $this->storeUploadedAttachments($request, $user, $portofolioItem);
            });
        } catch (\Throwable $exception) {
            if ($uploadedPaths !== []) {
                Storage::disk('local')->delete($uploadedPaths);
            }

            throw $exception;
        }

        return redirect()
            ->route('master-portfolio.category', array_merge(
                ['category' => $category->slug],
                $this->filterQueryFromRequest($request),
            ))
            ->with('status', "Perubahan pada \"{$portofolioItem->title}\" berhasil disimpan.");
    }

    /**
     * Archive or restore a portfolio record without deleting historical CV snapshots.
     */
    public function toggleArchive(Request $request, PortofolioItem $portofolioItem): RedirectResponse
    {
        $user = PortfolioUserResolver::resolve($request);
        Gate::forUser($user)->authorize('update', $portofolioItem);

        $newState = ! $portofolioItem->is_active;
        $portofolioItem->forceFill(['is_active' => $newState])->save();

        $categorySlug = $portofolioItem->category?->slug ?? 'education';
        $message = $newState
            ? "Record \"{$portofolioItem->title}\" dipulihkan ke status Aktif."
            : "Record \"{$portofolioItem->title}\" diarsipkan. Snapshot CV lama tetap aman dan arsip tidak ditawarkan untuk CV baru.";

        return redirect()
            ->route('master-portfolio.category', array_merge(
                ['category' => $categorySlug],
                $this->filterQueryFromRequest($request),
            ))
            ->with('status', $message);
    }

    /**
     * Toggle featured star flag for CV Builder prioritization.
     */
    public function toggleFeatured(Request $request, PortofolioItem $portofolioItem): RedirectResponse
    {
        $user = PortfolioUserResolver::resolve($request);
        Gate::forUser($user)->authorize('update', $portofolioItem);

        $newState = ! $portofolioItem->is_featured;
        $portofolioItem->forceFill(['is_featured' => $newState])->save();

        $categorySlug = $portofolioItem->category?->slug ?? 'education';
        $message = $newState
            ? "Record \"{$portofolioItem->title}\" ditandai sebagai Portofolio Unggulan."
            : "Status Unggulan dihapus dari \"{$portofolioItem->title}\".";

        return redirect()
            ->route('master-portfolio.category', array_merge(
                ['category' => $categorySlug],
                $this->filterQueryFromRequest($request),
            ))
            ->with('status', $message);
    }

    /**
     * Permanently delete a portfolio record and its private attachment files.
     */
    public function destroy(Request $request, PortofolioItem $portofolioItem): RedirectResponse
    {
        $user = PortfolioUserResolver::resolve($request);
        Gate::forUser($user)->authorize('delete', $portofolioItem);

        $categorySlug = $portofolioItem->category?->slug ?? 'education';
        $title = $portofolioItem->title;
        $attachmentPaths = $portofolioItem->attachments()->pluck('file_path')->all();

        $portofolioItem->delete();

        if ($attachmentPaths !== []) {
            Storage::disk('local')->delete($attachmentPaths);
        }

        return redirect()
            ->route('master-portfolio.category', array_merge(
                ['category' => $categorySlug],
                $this->filterQueryFromRequest($request),
            ))
            ->with('status', "Record \"{$title}\" berhasil dihapus dari Master Portfolio.");
    }

    /**
     * Persist uploaded files privately on the `local` disk and create attachment rows.
     *
     * @return list<string>
     */
    private function storeUploadedAttachments(StorePortfolioItemRequest $request, User $user, PortofolioItem $item): array
    {
        $files = $request->file('attachments', []);
        if (! is_array($files) || $files === []) {
            return [];
        }

        $storedPaths = [];

        foreach ($files as $file) {
            if (! $file instanceof UploadedFile) {
                continue;
            }

            $path = Storage::disk('local')->putFile(
                "portfolio-attachments/{$user->id}/{$item->id}",
                $file,
            );

            if ($path === false) {
                throw new \RuntimeException('Gagal menyimpan lampiran dokumen.');
            }

            $storedPaths[] = $path;
            $originalName = $file->getClientOriginalName();
            $baseTitle = pathinfo($originalName, PATHINFO_FILENAME) ?: 'Lampiran';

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
        }

        return $storedPaths;
    }

    /**
     * Preserve active filter query parameters across redirects.
     *
     * @return array<string, mixed>
     */
    private function filterQueryFromRequest(Request $request): array
    {
        $raw = $request->input('filter');
        if (! is_array($raw)) {
            return [];
        }

        return array_filter(
            Arr::only($raw, ['q', 'year', 'status', 'tag', 'featured', 'sort']),
            fn (mixed $value): bool => $value !== null && $value !== '',
        );
    }
}
