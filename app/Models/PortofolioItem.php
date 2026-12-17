<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Casts\Attribute;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class PortofolioItem extends Model
{
    use HasFactory;

    protected $table = 'portofolio_items';

    /**
     * @var list<string>
     */
    protected $fillable = [
        'user_id',
        'portofolio_category_id',
        'title',
        'organization',
        'start_date',
        'end_date',
        'is_current',
        'short_description',
        'full_description',
        'extra_attributes',
        'is_featured',
        'is_active',
    ];

    /**
     * Match column defaults in create_portofolio_items_table migration.
     *
     * @var array<string, mixed>
     */
    protected $attributes = [
        'is_current' => false,
        'is_featured' => false,
        'is_active' => false,
    ];

    /**
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'start_date' => 'date',
            'end_date' => 'date',
            'is_current' => 'boolean',
            'extra_attributes' => 'array',
            'is_featured' => 'boolean',
            'is_active' => 'boolean',
        ];
    }

    /**
     * Get the user who owns this portfolio record.
     */
    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    /**
     * Get the category of this portfolio record (e.g. Education, Work Experience).
     */
    public function category(): BelongsTo
    {
        return $this->belongsTo(PortofolioCategory::class, 'portofolio_category_id');
    }

    /**
     * Get supporting attachments for this portfolio record.
     *
     * @note Requires portofolio_item_id column in portofolio_attachments migration.
     */
    public function attachments(): HasMany
    {
        return $this->hasMany(PortofolioAttachment::class, 'portofolio_item_id');
    }

    /**
     * Get CV section item references pointing to this master portfolio record.
     */
    public function cvSectionItems(): HasMany
    {
        return $this->hasMany(CvSectionItem::class, 'portofolio_item_id');
    }

    /**
     * Scope records to a specific owner (user isolation).
     */
    public function scopeOwnedBy(Builder $query, User|int $user): Builder
    {
        $userId = $user instanceof User ? $user->getKey() : $user;

        return $query->where('user_id', $userId);
    }

    /**
     * Scope only active (non-archived) records.
     */
    public function scopeActive(Builder $query): Builder
    {
        return $query->where('is_active', true);
    }

    /**
     * Scope archived records.
     */
    public function scopeArchived(Builder $query): Builder
    {
        return $query->where('is_active', false);
    }

    /**
     * Scope featured portfolio records.
     */
    public function scopeFeatured(Builder $query): Builder
    {
        return $query->where('is_featured', true);
    }

    /**
     * Filter records by category instance, ID, or slug.
     */
    public function scopeInCategory(Builder $query, PortofolioCategory|int|string $category): Builder
    {
        if ($category instanceof PortofolioCategory) {
            return $query->where('portofolio_category_id', $category->getKey());
        }

        if (is_int($category) || ctype_digit((string) $category)) {
            return $query->where('portofolio_category_id', (int) $category);
        }

        return $query->whereHas('category', fn (Builder $q) => $q->where('slug', $category));
    }

    /**
     * Search records across title, organization, and descriptions.
     */
    public function scopeSearch(Builder $query, ?string $term): Builder
    {
        $term = trim((string) $term);

        if ($term === '') {
            return $query;
        }

        return $query->where(function (Builder $subQuery) use ($term): void {
            $like = '%'.$term.'%';
            $subQuery
                ->where('title', 'like', $like)
                ->orWhere('organization', 'like', $like)
                ->orWhere('short_description', 'like', $like)
                ->orWhere('full_description', 'like', $like);
        });
    }

    /**
     * Filter records active during a given calendar year.
     */
    public function scopeInYear(Builder $query, ?int $year): Builder
    {
        if ($year === null) {
            return $query;
        }

        $yearStart = sprintf('%04d-01-01', $year);
        $yearEnd = sprintf('%04d-12-31', $year);

        return $query->where(function (Builder $subQuery) use ($year, $yearStart, $yearEnd): void {
            $subQuery
                ->whereYear('start_date', $year)
                ->orWhereYear('end_date', $year)
                ->orWhere(function (Builder $range) use ($yearStart, $yearEnd): void {
                    $range
                        ->whereDate('start_date', '<=', $yearEnd)
                        ->where(function (Builder $end) use ($yearStart): void {
                            $end->where('is_current', true)
                                ->orWhereDate('end_date', '>=', $yearStart);
                        });
                });
        });
    }

    /**
     * Default sort order: featured first, ongoing items, then newest start_date.
     */
    public function scopeLatestFirst(Builder $query): Builder
    {
        return $query
            ->orderByDesc('is_featured')
            ->orderByDesc('is_current')
            ->orderByDesc('start_date')
            ->orderByDesc('id');
    }

    /**
     * Safely retrieve a category-specific value from extra_attributes JSON.
     */
    public function extra(string $key, mixed $default = null): mixed
    {
        return data_get($this->extra_attributes, $key, $default);
    }

    /**
     * Human-readable period string (e.g. "Jan 2024 – Sekarang").
     */
    protected function periodLabel(): Attribute
    {
        return Attribute::get(function (): ?string {
            if ($this->start_date === null && $this->end_date === null) {
                return null;
            }

            $start = $this->start_date?->translatedFormat('M Y') ?? '—';
            $end = $this->is_current
                ? 'Sekarang'
                : ($this->end_date?->translatedFormat('M Y') ?? '—');

            return "{$start} – {$end}";
        });
    }
}
