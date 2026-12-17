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
     */
    public function attachments(): HasMany
    {
        return $this->hasMany(PortofolioAttachment::class, 'portofolio_item_id')->latest('id');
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
     * Filter records matching a specific classification tag stored in extra_attributes.
     */
    public function scopeWithTag(Builder $query, ?string $tag): Builder
    {
        $cleanTag = ltrim(trim((string) $tag), '#');

        if ($cleanTag === '') {
            return $query;
        }

        return $query->whereJsonContains('extra_attributes->tags', $cleanTag);
    }

    /**
     * Search records across title, organization, descriptions, and extra JSON attributes (tags/fields).
     */
    public function scopeSearch(Builder $query, ?string $term): Builder
    {
        $term = trim((string) $term);

        if ($term === '') {
            return $query;
        }

        $cleanNeedle = ltrim($term, '#');

        return $query->where(function (Builder $subQuery) use ($term, $cleanNeedle): void {
            $like = '%'.$term.'%';
            $jsonLike = '%'.$cleanNeedle.'%';

            $subQuery
                ->where('title', 'like', $like)
                ->orWhere('organization', 'like', $like)
                ->orWhere('short_description', 'like', $like)
                ->orWhere('full_description', 'like', $like);

            if ($subQuery->getConnection()->getDriverName() === 'pgsql') {
                $subQuery->orWhereRaw('CAST(extra_attributes AS TEXT) ILIKE ?', [$jsonLike]);
            } else {
                $subQuery->orWhere('extra_attributes', 'like', $jsonLike);
            }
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
     * Normalized tag list stored in extra_attributes['tags'].
     *
     * @return Attribute<list<string>, never>
     */
    protected function tags(): Attribute
    {
        return Attribute::get(function (): array {
            $raw = data_get($this->extra_attributes, 'tags', []);

            if (! is_array($raw)) {
                return [];
            }

            return array_values(array_filter(array_map(
                fn (mixed $item): string => ltrim(trim((string) $item), '#'),
                $raw,
            )));
        });
    }

    /**
     * Reference URL stored in extra_attributes['reference_url'].
     *
     * @return Attribute<string|null, never>
     */
    protected function referenceUrl(): Attribute
    {
        return Attribute::get(function (): ?string {
            $url = data_get($this->extra_attributes, 'reference_url');

            return is_string($url) && trim($url) !== '' ? trim($url) : null;
        });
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

            if ($this->is_current) {
                return "{$start} – Sekarang";
            }

            if ($this->end_date === null) {
                return $start;
            }

            if ($this->start_date !== null && $this->start_date->isSameDay($this->end_date)) {
                return $this->start_date->translatedFormat('d M Y');
            }

            return "{$start} – ".$this->end_date->translatedFormat('M Y');
        });
    }
}
